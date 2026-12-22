<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class ProposalController extends Controller
{
    public function store(Request $request, Application $application)
    {
        $request->validate([
            'total_cost' => ['required', 'numeric', 'min:0.01'],
            'estimated_duration' => ['required', 'string', 'max:100'],
            'work_description' => ['required', 'string', 'max:4000'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], ['required' => 'Заполните обязательное поле', 'total_cost.min' => 'Стоимость должна быть больше нуля']);

        $user = Auth::user();
        abort_unless($user->profile?->moderation_status === 'approved', 403, 'Профиль не прошёл модерацию.');
        abort_if($application->is_blocked || $application->status?->name !== 'Открыта', 403, 'Эта заявка больше не доступна.');

        $hasService = $user->services()->where('is_active', true)
            ->where('moderation_status', 'approved')
            ->whereHas('serviceType', fn ($query) => $query->where('subcategory_id', $application->subcategory_id)
                ->where('is_active', true)
                ->whereHas('subcategory', fn ($subcategory) => $subcategory->where('is_active', true)
                    ->whereHas('category', fn ($category) => $category->where('is_active', true))))
            ->exists();
        abort_unless($hasService, 403, 'Добавьте одобренную услугу этой подкатегории в своём профиле.');

        try {
            $proposal = DB::transaction(function () use ($request, $application, $user) {
                $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
                if ($lockedApplication->is_blocked || $lockedApplication->status?->name !== 'Открыта') {
                    abort(403, 'Заявка больше не открыта.');
                }

                $proposal = Proposal::where('application_id', $lockedApplication->id)
                    ->where('executor_id', $user->id)
                    ->first();

                if ($proposal && in_array($proposal->status, ['Ожидает рассмотрения', 'Принято'], true)) {
                    abort(403, 'По этой заявке у вас уже есть активное предложение.');
                }

                if (!$proposal) {
                    $proposal = new Proposal();
                    $proposal->application_id = $lockedApplication->id;
                    $proposal->executor_id = $user->id;
                }

                $proposal->total_cost = $request->total_cost;
                $proposal->estimated_duration = $request->estimated_duration;
                $proposal->work_description = $request->work_description;
                $proposal->comment = $request->comment;
                $proposal->sent_at = now();
                $proposal->status = 'Ожидает рассмотрения';
                $proposal->updated_at = now();
                $proposal->save();

                return $proposal;
            });
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Предложение уже отправлено. Обновите страницу и проверьте его статус.');
        }

        $this->notify($application->customer, 'Новое предложение', 'Исполнитель ' . $user->surname . ' ' . $user->name . ' отправил предложение по заявке «' . $application->title . '».', 'proposal');
        return redirect()->route('executor.applications')->with('success', 'Предложение отправлено заказчику.');
    }

    public function update(Request $request, Proposal $proposal)
    {
        abort_unless($proposal->executor_id === Auth::id(), 403);
        abort_unless($proposal->status === 'Ожидает рассмотрения', 403);
        abort_unless(in_array($proposal->application->status?->name, ['Открыта', 'Выбор исполнителя'], true) && !$proposal->application->is_blocked, 403);

        $request->validate([
            'total_cost' => ['required', 'numeric', 'min:0.01'],
            'estimated_duration' => ['required', 'string', 'max:100'],
            'work_description' => ['required', 'string', 'max:4000'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $proposal->total_cost = $request->total_cost;
        $proposal->estimated_duration = $request->estimated_duration;
        $proposal->work_description = $request->work_description;
        $proposal->comment = $request->comment;
        $proposal->updated_at = now();
        $proposal->save();

        return back()->with('success', 'Предложение обновлено.');
    }

    public function withdraw(Request $request, Proposal $proposal)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите отзыв предложения.']);
        abort_unless($proposal->executor_id === Auth::id(), 403);
        abort_unless($proposal->status === 'Ожидает рассмотрения', 403);
        abort_unless(in_array($proposal->application->status?->name, ['Открыта', 'Выбор исполнителя'], true), 403);

        $proposal->status = 'Отозвано';
        $proposal->updated_at = now();
        $proposal->save();
        $this->notify($proposal->application->customer, 'Предложение отозвано', 'Исполнитель отозвал предложение по заявке «' . $proposal->application->title . '».', 'proposal');

        if ($proposal->application->status?->name === 'Выбор исполнителя' && !$proposal->application->proposals()->where('status', 'Ожидает рассмотрения')->exists()) {
            $this->changeApplicationStatus($proposal->application, 'Открыта', 'Все предложения отозваны. Заявка снова открыта для исполнителей.');
        }

        return back()->with('success', 'Предложение отозвано.');
    }

    public function accept(Request $request, Proposal $proposal)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите выбор исполнителя.']);
        $application = $proposal->application;
        abort_unless($application->customer_id === Auth::id(), 403);

        $rejectedProposals = collect();
        try {
            DB::transaction(function () use ($proposal, $application, &$rejectedProposals) {
                $lockedApplication = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
                abort_if($lockedApplication->proposals()->where('status', 'Принято')->exists(), 403, 'Исполнитель уже выбран.');
                abort_unless($proposal->status === 'Ожидает рассмотрения', 403);
                abort_unless(in_array($lockedApplication->status?->name, ['Открыта', 'Выбор исполнителя'], true) && !$lockedApplication->is_blocked, 403);
                $executor = $proposal->executor()->with('profile')->firstOrFail();
                abort_if($executor->is_blocked || $executor->profile?->moderation_status !== 'approved', 403, 'Этот исполнитель больше не может принимать заказы.');

                $proposal->status = 'Принято';
                $proposal->updated_at = now();
                $proposal->save();

                $rejectedProposals = $lockedApplication->proposals()
                    ->where('id', '!=', $proposal->id)
                    ->where('status', 'Ожидает рассмотрения')
                    ->with('executor')
                    ->get();

                $lockedApplication->proposals()->where('id', '!=', $proposal->id)
                    ->where('status', 'Ожидает рассмотрения')
                    ->update(['status' => 'Отклонено', 'updated_at' => now()]);

                $this->changeApplicationStatus($lockedApplication, 'В работе', 'Заказчик выбрал исполнителя.');
            });
        } catch (QueryException $e) {
            return back()->with('error', 'Исполнитель уже выбран для этой заявки. Обновите страницу.');
        }

        $this->notify($proposal->executor, 'Предложение принято', 'Ваше предложение по заявке «' . $application->title . '» принято. Можно приступать к планированию этапов.', 'success');
        foreach ($rejectedProposals as $other) {
            if ($other->executor) {
                $this->notify($other->executor, 'Предложение отклонено', 'Заказчик выбрал другого исполнителя по заявке «' . $application->title . '».', 'proposal');
            }
        }
        $this->notify($application->customer, 'Исполнитель выбран', 'Вы выбрали исполнителя для заявки «' . $application->title . '».', 'success');

        return redirect()->route('applications.show', $application)->with('success', 'Исполнитель выбран. Остальные предложения отклонены.');
    }

    public function reject(Request $request, Proposal $proposal)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите отклонение предложения.']);
        $application = $proposal->application;
        abort_unless($application->customer_id === Auth::id(), 403);
        abort_unless($proposal->status === 'Ожидает рассмотрения', 403);
        abort_unless(in_array($application->status?->name, ['Открыта', 'Выбор исполнителя'], true) && !$application->is_blocked, 403);

        $proposal->status = 'Отклонено';
        $proposal->updated_at = now();
        $proposal->save();
        $this->notify($proposal->executor, 'Предложение отклонено', 'Заказчик отклонил ваше предложение по заявке «' . $application->title . '».', 'proposal');

        if ($application->status?->name === 'Выбор исполнителя' && !$application->proposals()->where('status', 'Ожидает рассмотрения')->exists()) {
            $this->changeApplicationStatus($application, 'Открыта', 'Все предложения отклонены. Заявка снова открыта для исполнителей.');
        }

        return back()->with('success', 'Предложение отклонено.');
    }
}
