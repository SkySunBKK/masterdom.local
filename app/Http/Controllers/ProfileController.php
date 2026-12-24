<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = Profile::firstOrCreate(['user_id' => $user->id], ['moderation_status' => 'draft']);
        $categories = Category::where('is_active', true)->with(['subcategories' => fn ($query) => $query->where('is_active', true)])->orderBy('name') ->get();
        $portfolio = Portfolio::where('profile_id', $profile->id)->latest('created_at')->get();
        $services = Service::with('serviceType.subcategory.category')->where('executor_id', $user->id)->get();
        $serviceTypes = ServiceType::where('is_active', true)->whereHas('subcategory', fn ($query) => $query->where('is_active', true)->whereHas('category', fn ($category) => $category->where('is_active', true)))->with('subcategory.category')->orderBy('name')->get();
        $notifications = $user->notifications()->limit(5)->get();
        $unreadCount = $user->notifications()->where('is_read', false)->count();
        return view('profile', ['user' => $user, 'profile' => $profile, 'categories' => $categories, 'portfolio' => $portfolio, 'services' => $services, 'serviceTypes' => $serviceTypes, 'notifications' => $notifications, 'unreadCount' => $unreadCount]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $isExecutor = $user->isExecutor();
        $oldProfile = $user->profile;
        $profileNeedsReview = $isExecutor && (
            $user->organization_name !== $request->organization_name
            || $user->city !== $request->city
            || (string) $user->category_id !== (string) $request->category_id
            || $oldProfile?->description !== $request->description
            || $request->hasFile('avatar')
        );

        $request->validate([
            'surname' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'max:50'],
            'name' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'max:50'],
            'patronymic' => ['nullable', 'regex:/^[А-Яа-яЁё\s\-]*$/u', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . $user->id],
            'organization_name' => ['nullable', 'max:150'],
            'city' => [$isExecutor ? 'required' : 'nullable', 'max:100'],
            'category_id' => [$isExecutor ? 'required' : 'nullable', 'exists:categories,id'],
            'description' => [$isExecutor ? 'required' : 'nullable', 'max:3000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'email.email' => 'Некорректный формат почты',
            'email.unique' => 'Такая почта уже зарегистрирована',
            'phone.regex' => 'Телефон может содержать только цифры',
            'avatar.image' => 'Файл должен быть изображением',
            'avatar.mimes' => 'Разрешены JPG, JPEG, PNG и WEBP',
            'avatar.max' => 'Размер файла не более 5 МБ',
        ]);

        if ($isExecutor) {
            Category::where('is_active', true)->findOrFail($request->category_id);
        }

        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->patronymic = $request->patronymic ?? '';
        $user->phone = $request->phone;
        $user->email = $request->email;

        if ($isExecutor) {
            $user->organization_name = $request->organization_name;
            $user->city = $request->city;
            $user->category_id = $request->category_id;
        }
        $user->save();

        $profile = Profile::firstOrCreate(['user_id' => $user->id], ['moderation_status' => 'draft']);
        if ($isExecutor) {
            $profile->description = $request->description;
        }

        if ($request->hasFile('avatar')) {
            File::ensureDirectoryExists(public_path('images/avatars'));
            $filename = Str::uuid() . '.' . $request->file('avatar')->extension();
            $request->file('avatar')->move(public_path('images/avatars'), $filename);
            $profile->avatar_url = 'images/avatars/' . $filename;
        }

        if ($request->input('action') === 'submit' && $isExecutor) {
            $profile->moderation_status = 'pending';
            $profile->moderation_comment = null;
            $profile->submitted_at = now();
            $this->notifyAdmin('Новый профиль на модерации', 'Исполнитель ' . $user->surname . ' ' . $user->name . ' отправил профиль на проверку.');
        } elseif ($isExecutor && $profile->moderation_status === 'approved' && $profileNeedsReview) {
            $profile->moderation_status = 'draft';
            $profile->moderated_at = null;
        }

        $profile->save();

        return redirect()->route('profile')->with('success', 'Данные профиля сохранены.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Текущий пароль указан неверно',
            'password.confirmed' => 'Пароли не совпадают',
            'password.min' => 'Пароль должен содержать не менее 6 символов',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile')->with('success', 'Пароль изменён.');
    }

    public function addPortfolio(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'max:500'],
        ], [
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Разрешены JPG, JPEG, PNG и WEBP',
            'image.max' => 'Размер файла не более 5 МБ',
        ]);

        $profile = Profile::where('user_id', Auth::id())->firstOrFail();
        File::ensureDirectoryExists(public_path('images/portfolio'));
        $filename = Str::uuid() . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('images/portfolio'), $filename);

        Portfolio::create([
            'profile_id' => $profile->id,
            'image_url' => 'images/portfolio/' . $filename,
            'description' => $request->description,
            'created_at' => now(),
        ]);

        return redirect()->route('profile')->with('success', 'Фотография добавлена в портфолио.');
    }

    public function deletePortfolio(Request $request, Portfolio $portfolio)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите удаление фотографии.']);
        $profile = Profile::where('user_id', Auth::id())->first();
        if ($profile && $portfolio->profile_id !== $profile->id) {
            abort(403);
        }

        if (file_exists(public_path($portfolio->image_url))) {
            unlink(public_path($portfolio->image_url));
        }
        $portfolio->delete();

        return redirect()->route('profile')->with('success', 'Фотография удалена.');
    }

    private function notifyAdmin(string $title, string $message): void
    {
        $admin = User::whereHas('role', fn ($query) => $query->where('name', 'admin'))->first();
        if ($admin) {
            $this->notify($admin, $title, $message, 'moderation');
        }
    }
}
