<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Status;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->withCount(['applications as completed_count' => function ($query) {$query->whereHas('status', fn ($status) => $status->where('name', 'Завершена'));}])->orderByDesc('completed_count')->limit(4)->get();
        $searchCategories = Category::where('is_active', true)->orderBy('name')->get();
        $executors = User::whereHas('role', fn ($query) => $query->where('name', 'executor'))
            ->where('is_blocked', false)
            ->whereHas('profile', fn ($query) => $query->where('moderation_status', 'approved'))
            ->with('profile')
            ->withAvg(['reviewsReceived as average_rating' => fn ($query) => $query->where('is_hidden', false)], 'rating')
            ->withCount(['reviewsReceived as positive_reviews_count' => fn ($query) => $query->where('is_hidden', false)->where('rating', '>=', 4)])
            ->withCount(['proposals as completed_orders_count' => function ($query) {
                $query->where('status', 'Принято')
                    ->whereHas('application.status', fn ($status) => $status->where('name', 'Завершена'));
            }])
            ->orderByDesc('average_rating')
            ->orderByDesc('positive_reviews_count')
            ->orderByDesc('completed_orders_count')
            ->limit(4)
            ->get();

        $openStatus = Status::where('name', 'Открыта')->value('id');
        $applications = Application::with(['category', 'subcategory', 'status'])
            ->where('status_id', $openStatus)
            ->where('is_blocked', false)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->whereHas('subcategory', fn ($query) => $query->where('is_active', true))
            ->latest()
            ->limit(5)
            ->get();

        return view('index', ['categories' => $categories, 'searchCategories' => $searchCategories, 'executors' => $executors, 'applications' => $applications]);
    }

    public function auth()
    {
        return view('auth');
    }

    public function registration()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('registration', ['categories' => $categories]);
    }

    public function toggleTheme(Request $request)
    {
        $currentTheme = $request->session()->get('theme', 'light');
        $newTheme = $currentTheme === 'dark' ? 'light' : 'dark';

        $request->session()->put('theme', $newTheme);

        return redirect()->back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }

    public function services(Request $request)
    {
        $availableServices = function ($query) use ($request) {
            $query->where('is_active', true)
                ->where('moderation_status', 'approved')
                ->whereHas('executor', function ($executor) use ($request) {
                    $executor->where('is_blocked', false)
                        ->whereHas('profile', fn ($profile) => $profile->where('moderation_status', 'approved'));
                    if ($request->filled('city')) {
                        $executor->where('city', 'like', '%' . $request->city . '%');
                    }
                });

            if ($request->filled('price_min')) {
                $query->where('min_price', '>=', $request->price_min);
            }
            if ($request->filled('price_max')) {
                $query->where('min_price', '<=', $request->price_max);
            }
        };

        $serviceTypes = ServiceType::with(['subcategory.category', 'services' => function ($query) use ($availableServices) {
                $availableServices($query);
                $query->with('executor')->orderBy('min_price')->limit(1);
            }])
            ->where('is_active', true)
            ->whereHas('subcategory', fn ($query) => $query->where('is_active', true)->whereHas('category', fn ($category) => $category->where('is_active', true)))
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->whereHas('subcategory', fn ($subcategory) => $subcategory->where('category_id', $request->category_id));
            })
            ->when($request->filled('subcategory_id'), function ($query) use ($request) {
                $query->where('subcategory_id', $request->subcategory_id);
            })
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->filled('keywords'), function ($query) use ($request, $availableServices) {
                $query->where(function ($search) use ($request, $availableServices) {
                    $search->where('description', 'like', '%' . $request->keywords . '%')
                        ->orWhereHas('services', function ($service) use ($request, $availableServices) {
                            $availableServices($service);
                            $service->where('description', 'like', '%' . $request->keywords . '%');
                        });
                });
            })
            ->when($request->filled('city') || $request->filled('price_min') || $request->filled('price_max'), function ($query) use ($availableServices) {
                $query->whereHas('services', $availableServices);
            })
            ->withCount(['services as executor_count' => $availableServices])
            ->withMin(['services as min_price' => $availableServices], 'min_price')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $subcategories = Subcategory::where('is_active', true)->whereHas('category', fn ($query) => $query->where('is_active', true))->orderBy('name')->get();

        return view('services.index', ['serviceTypes' => $serviceTypes, 'categories' => $categories, 'subcategories' => $subcategories]);
    }

    public function serviceShow(ServiceType $serviceType)
    {
        if (!($serviceType->is_active)) {
            abort(404);
        }
        $serviceType->load('subcategory.category');
        if (!($serviceType->subcategory?->is_active && $serviceType->subcategory?->category?->is_active)) {
            abort(404);
        }
        $services = Service::with(['executor.profile'])
            ->where('service_type_id', $serviceType->id)
            ->where('is_active', true)
            ->where('moderation_status', 'approved')
            ->whereHas('executor', fn ($query) => $query->where('is_blocked', false)->whereHas('profile', fn ($profile) => $profile->where('moderation_status', 'approved')))
            ->paginate(12);

        return view('services.show', ['serviceType' => $serviceType, 'services' => $services]);
    }

    public function executors(Request $request)
    {
        $executors = User::whereHas('role', fn ($query) => $query->where('name', 'executor'))
            ->where('is_blocked', false)
            ->whereHas('profile', fn ($query) => $query->where('moderation_status', 'approved'))
            ->with(['profile.portfolio', 'services' => fn ($service) => $service->where('is_active', true)->where('moderation_status', 'approved')->with('serviceType.subcategory.category')])
            ->withAvg(['reviewsReceived as average_rating' => fn ($query) => $query->where('is_hidden', false)], 'rating')
            ->withCount(['reviewsReceived as positive_reviews_count' => fn ($query) => $query->where('is_hidden', false)->where('rating', '>=', 4)])
            ->withCount(['proposals as completed_orders_count' => function ($query) {
                $query->where('status', 'Принято')->whereHas('application.status', fn ($status) => $status->where('name', 'Завершена'));
            }]);

        if ($request->filled('category_id')) {
            $executors->where(function ($query) use ($request) {
                $query->where('category_id', $request->category_id)
                    ->orWhereHas('services', function ($service) use ($request) {
                        $service->where('is_active', true)
                            ->where('moderation_status', 'approved')
                            ->whereHas('serviceType', fn ($type) => $type->where('is_active', true)
                                ->whereHas('subcategory', fn ($subcategory) => $subcategory->where('category_id', $request->category_id)
                                    ->where('is_active', true)
                                    ->whereHas('category', fn ($category) => $category->where('is_active', true))));
                    });
            });
        }
        if ($request->filled('city')) {
            $executors->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('rating')) {
            $executors->whereRaw('(SELECT AVG(reviews.rating) FROM reviews WHERE reviews.executor_id = users.id AND reviews.is_hidden = 0) >= ?', [$request->rating]);
        }
        if ($request->filled('price_min') || $request->filled('price_max')) {
            $executors->whereHas('services', function ($service) use ($request) {
                $service->where('is_active', true)->where('moderation_status', 'approved')
                    ->whereHas('serviceType', fn ($type) => $type->where('is_active', true)
                        ->whereHas('subcategory', fn ($subcategory) => $subcategory->where('is_active', true)
                            ->whereHas('category', fn ($category) => $category->where('is_active', true))));
                if ($request->filled('price_min')) {
                    $service->where('min_price', '>=', $request->price_min);
                }
                if ($request->filled('price_max')) {
                    $service->where('min_price', '<=', $request->price_max);
                }
            });
        }

        $executors = $executors->orderByDesc('average_rating')
            ->orderByDesc('positive_reviews_count')
            ->orderByDesc('completed_orders_count')
            ->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('executors.index', ['executors' => $executors, 'categories' => $categories]);
    }

    public function executorShow(User $executor)
    {
        if ($executor->role?->name !== 'executor' && !$executor->is_blocked) {
            abort(404);
        }
        if ($executor->profile?->moderation_status !== 'approved') {
            abort(404);
        }

        $executor->load(['profile.portfolio', 'services.serviceType.subcategory.category']);
        $reviews = $executor->reviewsReceived()->where('is_hidden', false)->with('customer')->latest('published_at')->paginate(10);
        $rating = $executor->reviewsReceived()->where('is_hidden', false)->avg('rating');
        $completedOrders = $executor->proposals()->where('status', 'Принято')
            ->whereHas('application.status', fn ($query) => $query->where('name', 'Завершена'))->count();

        return view('executors.show', ['executor' => $executor, 'reviews' => $reviews, 'rating' => $rating, 'completedOrders' => $completedOrders]);
    }

    public function howItWorks()
    {
        return view('how-it-works');
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ], ['required' => 'Заполните обязательное поле', 'email' => 'Укажите корректную электронную почту']);

        ContactMessage::create([
            'user_id' => Auth::id(),
            'sender_name' => $request->name,
            'sender_email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'Новое',
            'created_at' => now(),
        ]);

        return redirect()->route('contacts')->with('success', 'Сообщение отправлено. Мы свяжемся с вами после рассмотрения.');
    }
}
