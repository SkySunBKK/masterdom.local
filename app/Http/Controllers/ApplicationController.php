<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Status;
use App\Models\StatusHistory;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::with(['category', 'subcategory', 'status'])
            ->withCount('proposals')
            ->where('customer_id', Auth::id());

        if ($request->filled('status')) {
            $applications->whereHas('status', fn ($query) => $query->where('name', $request->status));
        }

        $applications = $applications->latest()->paginate(10)->withQueryString();
        return view('applications.index', ['applications' => $applications]);
    }

    public function create(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $selectedCategoryId = old('category_id', $request->query('category_id'));

        if (!$categories->contains('id', (int) $selectedCategoryId)) {
            $selectedCategoryId = null;
        }

        $subcategories = collect();
        if ($selectedCategoryId) {
            $subcategories = Subcategory::where('category_id', $selectedCategoryId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('applications.create', ['categories' => $categories, 'selectedCategoryId' => $selectedCategoryId, 'subcategories' => $subcategories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:300'],
            'desired_start_date' => ['required', 'date', 'after_or_equal:today'],
            'planned_end_date' => ['required', 'date', 'after_or_equal:desired_start_date'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'min:0', 'gte:budget_min'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'planned_end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала',
            'desired_start_date.after_or_equal' => 'Дата начала не может быть в прошлом',
            'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального',
            'photos.max' => 'Можно добавить не более 10 фотографий',
            'photos.*.mimes' => 'Разрешены JPG, JPEG, PNG и WEBP',
            'photos.*.max' => 'Размер одного изображения не более 5 МБ',
        ]);

        $category = Category::where('is_active', true)->findOrFail($request->category_id);
        $subcategory = Subcategory::where('is_active', true)->where('category_id', $category->id)->findOrFail($request->subcategory_id);
        $status = Status::where('name', 'Открыта')->firstOrFail();

        $application = Application::create([
            'customer_id' => Auth::id(),
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'status_id' => $status->id,
            'title' => $request->title,
            'description' => $request->description,
            'city' => $request->city,
            'address' => $request->address,
            'desired_start_date' => $request->desired_start_date,
            'planned_end_date' => $request->planned_end_date,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'is_blocked' => false,
        ]);

        $this->saveApplicationPhotos($request, $application);
        StatusHistory::create([
            'application_id' => $application->id,
            'old_status_id' => null,
            'new_status_id' => $status->id,
            'changed_by_user_id' => Auth::id(),
            'changed_at' => now(),
            'comment' => 'Заявка создана.',
        ]);

        $executors = User::whereHas('role', fn ($query) => $query->where('name', 'executor'))
            ->where('is_blocked', false)
            ->whereHas('profile', fn ($query) => $query->where('moderation_status', 'approved'))
            ->where(function ($query) use ($category, $subcategory) {
                $query->where('category_id', $category->id)
                    ->orWhereHas('services.serviceType', fn ($service) => $service->where('subcategory_id', $subcategory->id));
            })
            ->get();
        foreach ($executors as $executor) {
            $this->notify(
                $executor,
                'Новая заявка',
                'Появилась новая заявка «' . $application->title . '» в городе ' . $application->city . '.',
                'application'
            );
        }

        return redirect()->route('applications.index')->with('success', 'Заявка создана и опубликована.');
    }

    public function show(Application $application)
    {
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        $application->load(['category', 'subcategory', 'status', 'proposals.executor.profile', 'steps.stage', 'statusHistory.oldStatus', 'statusHistory.newStatus', 'review']);
        return view('applications.show', ['application' => $application]);
    }

    public function edit(Request $request, Application $application)
    {
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->is_blocked || $application->proposals()->where('status', 'Принято')->exists()) {
            abort(403);
        }
        if (!(($application->status?->name === 'Открыта' || $application->status?->name === 'Выбор исполнителя'))) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $selectedCategoryId = old('category_id', $request->query('category_id', $application->category_id));

        if (!$categories->contains('id', (int) $selectedCategoryId)) {
            $selectedCategoryId = $application->category_id;
        }

        $subcategories = Subcategory::where('category_id', $selectedCategoryId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('applications.edit', ['application' => $application, 'categories' => $categories, 'selectedCategoryId' => $selectedCategoryId, 'subcategories' => $subcategories]);
    }

    public function update(Request $request, Application $application)
    {
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->is_blocked || $application->proposals()->where('status', 'Принято')->exists()) {
            abort(403);
        }
        if (!(($application->status?->name === 'Открыта' || $application->status?->name === 'Выбор исполнителя'))) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:300'],
            'desired_start_date' => ['required', 'date', 'after_or_equal:today'],
            'planned_end_date' => ['required', 'date', 'after_or_equal:desired_start_date'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'min:0', 'gte:budget_min'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['string'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'planned_end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала',
            'desired_start_date.after_or_equal' => 'Дата начала не может быть в прошлом',
            'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального',
            'photos.*.mimes' => 'Разрешены JPG, JPEG, PNG и WEBP',
            'photos.*.max' => 'Размер одного изображения не более 5 МБ',
        ]);

        $category = Category::where('is_active', true)->findOrFail($request->category_id);
        $subcategory = Subcategory::where('is_active', true)->where('category_id', $category->id)->findOrFail($request->subcategory_id);

        $application->category_id = $category->id;
        $application->subcategory_id = $subcategory->id;
        $application->title = $request->title;
        $application->description = $request->description;
        $application->city = $request->city;
        $application->address = $request->address;
        $application->desired_start_date = $request->desired_start_date;
        $application->planned_end_date = $request->planned_end_date;
        $application->budget_min = $request->budget_min;
        $application->budget_max = $request->budget_max;

        $paths = $application->photo_urls ?? [];
        if ($request->filled('delete_photos')) {
            foreach ($request->delete_photos as $path) {
                if (in_array($path, $paths, true)) {
                    $paths = array_values(array_diff($paths, [$path]));
                    if (file_exists(public_path($path))) {
                        unlink(public_path($path));
                    }
                }
            }
        }
        $application->photo_urls = $paths;
        $application->save();

        $this->saveApplicationPhotos($request, $application);
        return redirect()->route('applications.show', $application)->with('success', 'Заявка обновлена.');
    }

    public function cancel(Request $request, Application $application)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите отмену заявки.']);
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->is_blocked) {
            abort(403, 'Заявка заблокирована администратором.');
        }
        if ($application->proposals()->where('status', 'Принято')->exists()) {
            abort(403, 'После выбора исполнителя отмена возможна через обращение в поддержку.');
        }
        if (!(($application->status?->name === 'Открыта' || $application->status?->name === 'Выбор исполнителя'))) {
            abort(403);
        }

        $this->changeApplicationStatus($application, 'Отменена', 'Заявка отменена заказчиком.');
        $pendingProposals = $application->proposals()->where('status', 'Ожидает рассмотрения')->with('executor')->get();
        $application->proposals()->where('status', 'Ожидает рассмотрения')->update([
            'status' => 'Отклонено',
            'updated_at' => now(),
        ]);
        foreach ($pendingProposals as $proposal) {
            if ($proposal->executor) {
                $this->notify(
                    $proposal->executor,
                    'Заявка отменена',
                    'Заказчик отменил заявку «' . $application->title . '».',
                    'application'
                );
            }
        }

        return redirect()->route('applications.show', $application)->with('success', 'Заявка отменена.');
    }

    public function chooseExecutor(Request $request, Application $application)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите переход к выбору исполнителя.']);
        if (!($application->customer_id === Auth::id())) {
            abort(403);
        }
        if ($application->status?->name !== 'Открыта' && !$application->is_blocked) {
            abort(403);
        }
        if (!($application->proposals()->where('status', 'Ожидает рассмотрения')->exists())) {
            abort(422, 'Сначала получите хотя бы одно предложение.');
        }

        $this->changeApplicationStatus($application, 'Выбор исполнителя', 'Заказчик перешёл к выбору исполнителя.');
        foreach ($application->proposals()->where('status', 'Ожидает рассмотрения')->with('executor')->get() as $proposal) {
            if ($proposal->executor) {
                $this->notify(
                    $proposal->executor,
                    'Заказчик выбирает исполнителя',
                    'Заказчик рассматривает предложения по заявке «' . $application->title . '».',
                    'proposal'
                );
            }
        }
        return redirect()->route('applications.show', $application)->with('success', 'Выберите подходящее предложение.');
    }

    public function available(Request $request)
    {
        $user = Auth::user();
        $canPropose = $user->profile?->moderation_status === 'approved';

        $applications = Application::with(['category', 'subcategory', 'status', 'customer', 'proposals' => fn ($query) => $query->where('executor_id', $user->id)])
            ->withCount('proposals')
            ->where('is_blocked', false)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->whereHas('subcategory', fn ($query) => $query->where('is_active', true))
            ->whereHas('status', fn ($query) => $query->where('name', 'Открыта'))
            ->whereHas('subcategory.serviceTypes.services', fn ($service) => $service->where('executor_id', $user->id)
                ->where('is_active', true)
                ->whereHas('serviceType', fn ($type) => $type->where('is_active', true)));

        if ($request->filled('category_id')) {
            $applications->where('category_id', $request->category_id);
        }
        if ($request->filled('subcategory_id')) {
            $applications->where('subcategory_id', $request->subcategory_id);
        }
        if ($request->filled('city')) {
            $applications->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('created_date')) {
            $applications->whereDate('created_at', $request->created_date);
        }
        if ($request->filled('budget_min')) {
            $applications->where('budget_max', '>=', $request->budget_min);
        }
        if ($request->filled('budget_max')) {
            $applications->where('budget_min', '<=', $request->budget_max);
        }

        $applications = $applications->latest()->paginate(10)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $subcategories = Subcategory::where('is_active', true)->orderBy('name')->get();

        return view('applications.available', ['applications' => $applications, 'categories' => $categories, 'subcategories' => $subcategories, 'canPropose' => $canPropose]);
    }

    public function executorOrders()
    {
        $proposals = Auth::user()->proposals()
            ->where('status', 'Принято')
            ->with(['application.customer', 'application.category', 'application.subcategory', 'application.status', 'application.steps.stage'])
            ->latest('sent_at')
            ->paginate(10);

        return view('applications.executor-orders', ['proposals' => $proposals]);
    }

    private function saveApplicationPhotos(Request $request, Application $application): void
    {
        if (!$request->hasFile('photos')) {
            return;
        }

        $paths = $application->photo_urls ?? [];
        File::ensureDirectoryExists(public_path('images/applications/' . $application->id));
        foreach ($request->file('photos') as $file) {
            $filename = Str::uuid() . '.' . $file->extension();
            $file->move(public_path('images/applications/' . $application->id), $filename);
            $paths[] = 'images/applications/' . $application->id . '/' . $filename;
        }
        $application->photo_urls = $paths;
        $application->save();
    }
}
