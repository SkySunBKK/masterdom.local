<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Application;
use App\Models\Petition;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppealController extends Controller
{
    public function index()
    {
        $petitions = Petition::where('user_id', Auth::id())->latest()->paginate(10);
        return view('appeals', ['petitions' => $petitions]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'application_id' => ['nullable', 'exists:applications,id'],
        ], ['required' => 'Заполните обязательное поле']);

        if ($request->filled('application_id')) {
            $application = Application::findOrFail($request->application_id);
            $ownsApplication = $application->customer_id === Auth::id()
                || $application->proposals()->where('executor_id', Auth::id())->where('status', 'Принято')->exists();
            if (!($ownsApplication)) {
            abort(403);
        }
        }

        $user = Auth::user();
        $petition = Petition::create([
            'user_id' => $user->id,
            'application_id' => $request->application_id,
            'sender_name' => trim($user->surname . ' ' . $user->name . ' ' . $user->patronymic),
            'sender_email' => $user->email,
            'subject' => $request->subject,
            'description' => $request->description,
            'status' => 'Новое',
        ]);

        Appeal::create([
            'petition_id' => $petition->id,
            'author_id' => $user->id,
            'message' => $request->description,
            'created_at' => now(),
            'is_admin_reply' => false,
        ]);

        $admin = User::whereHas('role', fn ($query) => $query->where('name', 'admin'))->first();
        if ($admin) {
            $this->notify($admin, 'Новое обращение', 'Поступило обращение «' . $petition->subject . '».', 'support');
        }

        return redirect()->route('support.show', $petition)->with('success', 'Обращение создано.');
    }

    public function show(Petition $petition)
    {
        if (!($petition->user_id === Auth::id())) {
            abort(403);
        }
        $petition->load(['messages.author', 'application']);
        return view('support.show', ['petition' => $petition]);
    }

    public function message(Request $request, Petition $petition)
    {
        if (!($petition->user_id === Auth::id())) {
            abort(403);
        }
        if ($petition->status === 'Закрыто') {
            abort(403, 'Обращение уже закрыто.');
        }
        $request->validate(['message' => ['required', 'string', 'max:5000']], ['required' => 'Введите сообщение.']);

        Appeal::create([
            'petition_id' => $petition->id,
            'author_id' => Auth::id(),
            'message' => $request->message,
            'created_at' => now(),
            'is_admin_reply' => false,
        ]);
        $petition->status = 'В обработке';
        $petition->save();

        $admin = User::whereHas('role', fn ($query) => $query->where('name', 'admin'))->first();
        if ($admin) {
            $this->notify(
                $admin,
                'Новое сообщение в обращении',
                'Пользователь ответил в обращении «' . $petition->subject . '».',
                'support'
            );
        }

        return back()->with('success', 'Сообщение отправлено.');
    }
}
