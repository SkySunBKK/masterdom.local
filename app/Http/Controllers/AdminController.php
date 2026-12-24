<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Application;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Petition;
use App\Models\Profile;
use App\Models\Review;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'all');
        $date = null;

        if ($period === 'month') {
            $date = now()->startOfMonth();
        } elseif ($period === '3months') {
            $date = now()->subMonths(3);
        } elseif ($period === '6months') {
            $date = now()->subMonths(6);
        } elseif ($period === 'year') {
            $date = now()->startOfYear();
        }

        $users = User::query();
        $applications = Application::query();
        if ($date) {
            $users->where('created_at', '>=', $date);
            $applications->where('created_at', '>=', $date);
        }

        $approvedProfiles = Profile::where('moderation_status', 'approved')
            ->whereHas('user', fn ($query) => $query->whereHas('role', fn ($role) => $role->where('name', 'executor')));
        $reviews = Review::where('is_hidden', false);
        if ($date) {
            $approvedProfiles->whereHas('user', fn ($query) => $query->where('created_at', '>=', $date));
            $reviews->where('published_at', '>=', $date);
        }

        $stats = [
            'customers' => (clone $users)->whereHas('role', fn ($query) => $query->where('name', 'customer'))->count(),
            'executors' => (clone $users)->whereHas('role', fn ($query) => $query->where('name', 'executor'))->count(),
            'approved_executors' => $approvedProfiles->count(),
            'applications' => (clone $applications)->count(),
            'open_applications' => (clone $applications)->whereHas('status', fn ($query) => $query->where('name', 'Открыта'))->count(),
            'active_orders' => (clone $applications)->whereHas('status', fn ($query) => $query->whereIn('name', ['В работе', 'На проверке']))->count(),
            'completed_orders' => (clone $applications)->whereHas('status', fn ($query) => $query->where('name', 'Завершена'))->count(),
            'cancelled_orders' => (clone $applications)->whereHas('status', fn ($query) => $query->where('name', 'Отменена'))->count(),
            'average_rating' => round($reviews->avg('rating') ?? 0, 2),
        ];

        $popularCategories = Category::withCount(['applications as completed_count' => function ($query) use ($date) {
            $query->whereHas('status', fn ($status) => $status->where('name', 'Завершена'));
            if ($date) {
                $query->where('created_at', '>=', $date);
            }
        }])->orderByDesc('completed_count')->limit(6)->get();

        $statusStats = Status::withCount(['applications' => function ($query) use ($date) {
            if ($date) {
                $query->where('created_at', '>=', $date);
            }
        }])->orderBy('sort_order')->get();

        return view('admin.index', ['stats' => $stats, 'period' => $period, 'popularCategories' => $popularCategories, 'statusStats' => $statusStats]);
    }

    public function users(Request $request)
    {
        $users = User::with('role', 'profile');
        if ($request->filled('role')) {
            $users->whereHas('role', fn ($query) => $query->where('name', $request->role));
        }
        if ($request->filled('q')) {
            $users->where(function ($query) use ($request) {
                $query->where('login', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%')
                    ->orWhere('surname', 'like', '%' . $request->q . '%')
                    ->orWhere('name', 'like', '%' . $request->q . '%');
            });
        }
        $users = $users->latest()->paginate(15)->withQueryString();
        return view('admin.users', ['users' => $users]);
    }

    public function updateUser(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Изменять учётную запись администратора через эту форму нельзя.');
        }
        $request->validate([
            'surname' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:50'],
            'patronymic' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . $user->id],
            'city' => ['nullable', 'max:100'],
        ]);
        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->patronymic = $request->patronymic ?? '';
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->city = $request->city;
        $user->save();
        return back()->with('success', 'Данные пользователя обновлены.');
    }

    public function toggleUser(Request $request, User $user)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите действие.']);
        if ($user->id === Auth::id() || $user->isAdmin()) {
            abort(403, 'Нельзя блокировать текущего администратора.');
        }
        if (!$user->is_blocked) {
            $request->validate(['block_reason' => ['required', 'string', 'max:1000']], ['required' => 'Укажите причину блокировки.']);
            $user->is_blocked = true;
            $user->block_reason = $request->block_reason;
        } else {
            $user->is_blocked = false;
            $user->block_reason = null;
        }
        $user->save();
        $this->notify(
            $user,
            $user->is_blocked ? 'Аккаунт заблокирован' : 'Аккаунт разблокирован',
            $user->is_blocked ? 'Причина: ' . $user->block_reason : 'Доступ к аккаунту восстановлен.',
            $user->is_blocked ? 'warning' : 'success'
        );
        return back()->with('success', $user->is_blocked ? 'Пользователь заблокирован.' : 'Пользователь разблокирован.');
    }

    public function applications(Request $request)
    {
        $applications = Application::with(['customer', 'category', 'subcategory', 'status'])->withCount('proposals');
        if ($request->filled('category_id')) $applications->where('category_id', $request->category_id);
        if ($request->filled('city')) $applications->where('city', 'like', '%' . $request->city . '%');
        if ($request->filled('status')) $applications->whereHas('status', fn ($query) => $query->where('name', $request->status));
        if ($request->filled('date')) $applications->whereDate('created_at', $request->date);
        if ($request->filled('customer')) {
            $applications->whereHas('customer', function ($query) use ($request) {
                $query->where('login', 'like', '%' . $request->customer . '%')
                    ->orWhere('email', 'like', '%' . $request->customer . '%')
                    ->orWhere('surname', 'like', '%' . $request->customer . '%')
                    ->orWhere('name', 'like', '%' . $request->customer . '%');
            });
        }
        $applications = $applications->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('admin.applications', ['applications' => $applications, 'categories' => $categories]);
    }

    public function applicationShow(Application $application)
    {
        $application->load([
            'customer', 'category', 'subcategory', 'status',
            'proposals.executor.profile', 'steps.stage',
            'statusHistory.oldStatus', 'statusHistory.newStatus', 'statusHistory.changedBy',
            'review.executor',
        ]);

        return view('admin.application-show', ['application' => $application]);
    }

    public function toggleApplication(Request $request, Application $application)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите действие.']);
        if (!$application->is_blocked) {
            $request->validate(['block_reason' => ['required', 'string', 'max:1000']], ['required' => 'Укажите причину блокировки.']);
            $application->is_blocked = true;
            $application->block_reason = $request->block_reason;
        } else {
            $application->is_blocked = false;
            $application->block_reason = null;
        }
        $application->save();
        $this->notify(
            $application->customer,
            $application->is_blocked ? 'Заявка заблокирована' : 'Заявка разблокирована',
            $application->is_blocked ? 'Заявка «' . $application->title . '» скрыта администратором.' : 'Заявка «' . $application->title . '» снова доступна.',
            'application'
        );
        return back()->with('success', 'Статус заявки обновлён.');
    }

    public function userShow(User $user)
    {
        $user->load(['role', 'profile.portfolio', 'category']);
        $applications = $user->applications()
            ->with(['category', 'status'])
            ->latest()
            ->paginate(10, ['*'], 'applications_page');
        $orders = $user->proposals()
            ->where('status', 'Принято')
            ->with(['application.customer', 'application.status'])
            ->latest('sent_at')
            ->paginate(10, ['*'], 'orders_page');
        $services = $user->services()->with('serviceType.subcategory.category')->get();

        return view('admin.user-show', ['user' => $user, 'applications' => $applications, 'orders' => $orders, 'services' => $services]);
    }

    public function executors(Request $request)
    {
        $profiles = Profile::with(['portfolio', 'user.services.serviceType.subcategory.category'])
            ->whereIn('moderation_status', ['pending', 'rejected', 'approved', 'blocked']);
        if ($request->filled('status')) $profiles->where('moderation_status', $request->status);
        $profiles = $profiles->latest('submitted_at')->paginate(15)->withQueryString();
        return view('admin.executors', ['profiles' => $profiles]);
    }

    public function moderateExecutor(Request $request, User $user)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите выбранное решение.']);
        if (!($user->isExecutor())) {
            abort(404);
        }
        $request->validate([
            'decision' => ['required', 'in:approved,rejected,blocked,active'],
            'reason' => ['nullable', 'string', 'max:2000', 'required_if:decision,rejected'],
        ], ['required_if' => 'Укажите причину отклонения.']);

        $profile = Profile::firstOrCreate(['user_id' => $user->id], ['moderation_status' => 'draft']);
        if ($request->decision === 'approved') {
            $profile->moderation_status = 'approved';
            $profile->moderation_comment = null;
            $user->services()->update(['moderation_status' => 'approved']);
        } elseif ($request->decision === 'rejected') {
            $profile->moderation_status = 'rejected';
            $profile->moderation_comment = $request->reason;
        } elseif ($request->decision === 'blocked') {
            $profile->moderation_status = 'blocked';
            $profile->moderation_comment = $request->reason;
            $user->is_blocked = true;
            $user->block_reason = $request->reason ?: 'Деятельность приостановлена администратором';
            $user->save();
        } else {
            $profile->moderation_status = 'approved';
            $profile->moderation_comment = null;
            $user->is_blocked = false;
            $user->block_reason = null;
            $user->save();
            $user->services()->update(['moderation_status' => 'approved']);
        }
        $profile->moderated_at = now();
        $profile->save();

        $this->notify(
            $user,
            'Изменён статус модерации профиля',
            'Новый статус: ' . $profile->moderation_status . '. ' . ($profile->moderation_comment ?? ''),
            'moderation'
        );
        return back()->with('success', 'Решение по профилю сохранено.');
    }

    public function reviews(Request $request)
    {
        $reviews = Review::with(['customer', 'executor', 'application']);
        if ($request->filled('rating')) $reviews->where('rating', $request->rating);
        if ($request->filled('executor')) $reviews->whereHas('executor', fn ($query) => $query->where('login', 'like', '%' . $request->executor . '%'));
        if ($request->filled('date')) $reviews->whereDate('published_at', $request->date);
        $reviews = $reviews->latest('published_at')->paginate(15)->withQueryString();
        return view('admin.reviews', ['reviews' => $reviews]);
    }

    public function toggleReview(Request $request, Review $review)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите действие.']);
        if (!$review->is_hidden) {
            $request->validate(['hidden_reason' => ['required', 'string', 'max:1000']], ['required' => 'Укажите причину скрытия.']);
            $review->is_hidden = true;
            $review->hidden_reason = $request->hidden_reason;
        } else {
            $review->is_hidden = false;
            $review->hidden_reason = null;
        }
        $review->save();
        $this->notify(
            $review->executor,
            $review->is_hidden ? 'Отзыв скрыт' : 'Отзыв восстановлен',
            $review->is_hidden ? 'Ваш отзыв скрыт администратором. Причина: ' . $review->hidden_reason : 'Отзыв снова опубликован.',
            'review'
        );
        return back()->with('success', 'Отзыв обновлён.');
    }

    public function appeals()
    {
        $petitions = Petition::with('user')->latest()->paginate(15, ['*'], 'petitions_page');
        $contactMessages = ContactMessage::latest('created_at')->paginate(15, ['*'], 'contacts_page');
        return view('admin.appeals', ['petitions' => $petitions, 'contactMessages' => $contactMessages]);
    }

    public function appealShow(Petition $petition)
    {
        $petition->load(['user', 'application', 'messages.author']);
        return view('admin.appeal-show', ['petition' => $petition]);
    }

    public function appealReply(Request $request, Petition $petition)
    {
        if ($petition->status === 'Закрыто') {
            abort(403);
        }
        $request->validate(['message' => ['required', 'string', 'max:5000']], ['required' => 'Введите ответ.']);
        Appeal::create([
            'petition_id' => $petition->id,
            'author_id' => Auth::id(),
            'message' => $request->message,
            'created_at' => now(),
            'is_admin_reply' => true,
        ]);
        $petition->status = 'Ожидает ответа пользователя';
        $petition->save();
        $this->notify(
            $petition->user,
            'Ответ службы поддержки',
            'Администратор ответил на обращение «' . $petition->subject . '».',
            'support'
        );
        return back()->with('success', 'Ответ отправлен пользователю.');
    }

    public function appealStatus(Request $request, Petition $petition)
    {
        $request->validate(['status' => ['required', 'in:Новое,В обработке,Ожидает ответа пользователя,Решено,Закрыто']]);
        $petition->status = $request->status;
        $petition->save();
        $this->notify(
            $petition->user,
            'Изменён статус обращения',
            'Статус обращения «' . $petition->subject . '»: ' . $petition->status . '.',
            'support'
        );
        return back()->with('success', 'Статус обращения изменён.');
    }
    public function contactStatus(Request $request, ContactMessage $contactMessage)
    {
        $request->validate(['status' => ['required', 'in:Новое,В обработке,Решено,Закрыто']]);
        $contactMessage->status = $request->status;
        $contactMessage->save();
        if ($contactMessage->user) {
            $this->notify(
                $contactMessage->user,
                'Изменён статус сообщения',
                'Статус вашего сообщения «' . $contactMessage->subject . '»: ' . $contactMessage->status . '.',
                'support'
            );
        }
        return back()->with('success', 'Статус сообщения обновлён.');
    }

}
