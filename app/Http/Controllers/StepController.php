<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Proposal;
use App\Models\Stage;
use App\Models\Step;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StepController extends Controller
{
    public function store(Request $request, Application $application)
    {
        $this->checkExecutor($application);
        $proposal = $this->acceptedProposal($application);
        if (!($proposal)) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
            'planned_end_date' => ['required', 'date'],
            'cost' => ['required', 'numeric', 'min:0'],
        ], ['required' => 'Заполните обязательное поле']);

        $currentCost = $application->steps()->sum('cost');
        if (($currentCost + (float) $request->cost) > (float) $proposal->total_cost + 0.01) {
            abort(422, 'Стоимость этапов не может превышать сумму принятого предложения.');
        }

        $stage = Stage::firstOrCreate(['name' => 'Запланирован']);
        Step::create([
            'application_id' => $application->id,
            'stage_id' => $stage->id,
            'title' => $request->title,
            'description' => $request->description,
            'planned_end_date' => $request->planned_end_date,
            'cost' => $request->cost,
            'updated_at' => now(),
        ]);

        $this->notify(
            $application->customer,
            'Добавлен этап работ',
            'Исполнитель добавил этап «' . $request->title . '» по вашему заказу.',
            'stage'
        );
        return back()->with('success', 'Этап добавлен.');
    }

    public function update(Request $request, Step $step)
    {
        $application = $step->application;
        $this->checkExecutor($application);
        $proposal = $this->acceptedProposal($application);
        if (!($proposal)) {
            abort(403);
        }
        if (!(($step->stage?->name === 'Запланирован' || $step->stage?->name === 'В работе' || $step->stage?->name === 'На доработке'))) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
            'planned_end_date' => ['required', 'date'],
            'cost' => ['required', 'numeric', 'min:0'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $otherCost = $application->steps()->where('id', '!=', $step->id)->sum('cost');
        if (($otherCost + (float) $request->cost) > (float) $proposal->total_cost + 0.01) {
            abort(422, 'Стоимость этапов не может превышать сумму принятого предложения.');
        }

        $oldDate = optional($step->planned_end_date)->format('Y-m-d');
        $step->title = $request->title;
        $step->description = $request->description;
        $step->planned_end_date = $request->planned_end_date;
        $step->cost = $request->cost;
        $step->updated_at = now();
        $this->saveStepPhotos($request, $step);
        $step->save();

        if ($oldDate !== $step->planned_end_date->format('Y-m-d')) {
            $this->notify(
                $application->customer,
                'Изменён срок этапа',
                'Исполнитель изменил плановую дату завершения этапа «' . $step->title . '».',
                'stage'
            );
        }

        return back()->with('success', 'Этап обновлён.');
    }

    public function start(Step $step)
    {
        $this->checkExecutor($step->application);
        if (!(($step->stage?->name === 'Запланирован' || $step->stage?->name === 'На доработке'))) {
            abort(403);
        }
        $step->stage()->associate(Stage::firstOrCreate(['name' => 'В работе']));
        $step->revision_reason = null;
        $step->updated_at = now();
        $step->save();
        $this->notify(
            $step->application->customer,
            'Этап начат',
            'Исполнитель приступил к этапу «' . $step->title . '».',
            'stage'
        );
        return back()->with('success', 'Этап переведён в работу.');
    }

    public function submit(Request $request, Step $step)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите отправку этапа на проверку.']);
        $this->checkExecutor($step->application);
        if (!(($step->stage?->name === 'Запланирован' || $step->stage?->name === 'В работе' || $step->stage?->name === 'На доработке'))) {
            abort(403);
        }
        $step->stage()->associate(Stage::firstOrCreate(['name' => 'На проверке']));
        $step->updated_at = now();
        $step->save();
        $this->notify(
            $step->application->customer,
            'Этап на проверке',
            'Этап «' . $step->title . '» отправлен на проверку.'
        );
        return back()->with('success', 'Этап отправлен заказчику на проверку.');
    }

    public function confirm(Request $request, Step $step)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите выполнение этапа.']);
        $application = $step->application;
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($step->stage?->name !== 'На проверке') {
            abort(403);
        }
        $step->stage()->associate(Stage::firstOrCreate(['name' => 'Выполнен']));
        $step->actual_end_date = now()->toDateString();
        $step->revision_reason = null;
        $step->updated_at = now();
        $step->save();

        $proposal = $this->acceptedProposal($application);
        if ($proposal) {
            $this->notify(
                $proposal->executor,
                'Этап подтверждён',
                'Заказчик подтвердил выполнение этапа «' . $step->title . '».',
                'success'
            );
        }
        return back()->with('success', 'Этап подтверждён.');
    }

    public function revision(Request $request, Step $step)
    {
        $application = $step->application;
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($step->stage?->name !== 'На проверке') {
            abort(403);
        }
        $request->validate(['revision_reason' => ['required', 'string', 'max:2000']], ['required' => 'Укажите причину доработки.']);

        $step->stage()->associate(Stage::firstOrCreate(['name' => 'На доработке']));
        $step->revision_reason = $request->revision_reason;
        $step->updated_at = now();
        $step->save();

        $proposal = $this->acceptedProposal($application);
        if ($proposal) {
            $this->notify(
                $proposal->executor,
                'Этап возвращён на доработку',
                'Этап «' . $step->title . '» необходимо исправить. Причина: ' . $request->revision_reason,
                'warning'
            );
        }
        return back()->with('success', 'Этап возвращён исполнителю на доработку.');
    }

    public function submitOrder(Request $request, Application $application)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите отправку заказа на проверку.']);
        $this->checkExecutor($application);
        $proposal = $this->acceptedProposal($application);
        if (!($proposal)) {
            abort(403);
        }
        if (!($application->steps()->count() > 0)) {
            abort(422, 'Добавьте хотя бы один этап.');
        }

        $notCompleted = $application->steps()->whereHas('stage', fn ($query) => $query->where('name', '!=', 'Выполнен'))->exists();
        if ($notCompleted) {
            abort(422, 'Сначала необходимо получить подтверждение всех этапов от заказчика.');
        }

        $sum = (float) $application->steps()->sum('cost');
        if (abs($sum - (float) $proposal->total_cost) > 0.01) {
            abort(422, 'Сумма этапов должна точно соответствовать принятому предложению.');
        }

        $this->changeApplicationStatus($application, 'На проверке', 'Исполнитель отправил заказ на итоговую проверку.');
        $this->notify(
            $application->customer,
            'Заказ на итоговой проверке',
            'Исполнитель завершил все этапы заказа «' . $application->title . '» и ожидает подтверждения.',
            'stage'
        );

        return back()->with('success', 'Заказ отправлен на итоговую проверку.');
    }

    public function confirmOrder(Request $request, Application $application)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите завершение заказа.']);
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->status?->name !== 'На проверке') {
            abort(403);
        }
        if ($application->steps()->count() === 0 || $application->steps()->whereHas('stage', fn ($query) => $query->where('name', '!=', 'Выполнен'))->exists()) {
            abort(422);
        }

        DB::transaction(function () use ($application) {
            $this->changeApplicationStatus($application, 'Завершена', 'Заказчик подтвердил завершение работ.');
        });

        $proposal = $this->acceptedProposal($application);
        if ($proposal) {
            $this->notify(
                $proposal->executor,
                'Заказ завершён',
                'Заказчик подтвердил завершение работ по заявке «' . $application->title . '».',
                'success'
            );
        }

        return redirect()->route('applications.show', $application)->with('success', 'Заказ завершён. Теперь можно оставить отзыв.');
    }

    public function returnOrder(Request $request, Application $application)
    {
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->status?->name !== 'На проверке') {
            abort(403);
        }
        $request->validate(['revision_reason' => ['required', 'string', 'max:2000']], ['required' => 'Укажите причину доработки.']);

        $this->changeApplicationStatus($application, 'В работе', 'Заказ возвращён на доработку: ' . $request->revision_reason);
        $lastStep = $application->steps()->latest('id')->first();
        if ($lastStep) {
            $lastStep->stage()->associate(Stage::firstOrCreate(['name' => 'На доработке']));
            $lastStep->revision_reason = $request->revision_reason;
            $lastStep->updated_at = now();
            $lastStep->save();
        }

        $proposal = $this->acceptedProposal($application);
        if ($proposal) {
            $this->notify(
                $proposal->executor,
                'Заказ возвращён на доработку',
                'Заказ «' . $application->title . '» возвращён. Причина: ' . $request->revision_reason,
                'warning'
            );
        }

        return back()->with('success', 'Заказ возвращён на доработку.');
    }

    private function acceptedProposal(Application $application): ?Proposal
    {
        return $application->proposals()->where('status', 'Принято')->first();
    }

    private function checkExecutor(Application $application): void
    {
        $proposal = $this->acceptedProposal($application);
        if (!($proposal && $proposal->executor_id === Auth::id())) {
            abort(403);
        }
        if ($application->status?->name !== 'В работе') {
            abort(403);
        }
    }

    private function saveStepPhotos(Request $request, Step $step): void
    {
        if (!$request->hasFile('photos')) {
            return;
        }

        $paths = $step->result_photo_urls ?? [];
        File::ensureDirectoryExists(public_path('images/steps/' . $step->id));
        foreach ($request->file('photos') as $file) {
            $filename = Str::uuid() . '.' . $file->extension();
            $file->move(public_path('images/steps/' . $step->id), $filename);
            $paths[] = 'images/steps/' . $step->id . '/' . $filename;
        }
        $step->result_photo_urls = $paths;
    }
}
