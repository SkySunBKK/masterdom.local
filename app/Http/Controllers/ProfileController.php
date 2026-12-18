<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }
        $user = Auth::user();
        $profile = Profile::where('user_id', $user->id)->first();
        if (!$profile) {
            $profile = new Profile();
            $profile->user_id = $user->id;
            $profile->moderation_status = 'draft';
            $profile->save();
        }
        $categories = Category::all();
        $portfolio = Portfolio::where('profile_id', $profile->id)->orderBy('created_at', 'desc')->get();
        return view('profile', compact('user', 'profile', 'categories', 'portfolio'));
    }
    public function update(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }
        $user = Auth::user();
        $is_executor = $user->category_id !== null;
        $request->validate([
            'surname' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'name' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'patronymic' => ['required', 'regex:/^[А-Яа-яЁё\s]+$/u', 'max:100'],
            'organization_name' => ['nullable', 'max:150'],
            'city' => $is_executor ? ['required', 'max:100'] : ['nullable', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:20'],
            'email' => ['required', 'email:rfc,dns', 'max:100', 'unique:users,email,' . Auth::id()],
            'category_id' => $is_executor ? ['required', 'exists:categories,id'] : ['nullable', 'exists:categories,id'],
            'description' => $is_executor ? ['required', 'max:2000'] : ['nullable', 'max:2000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'email.email' => 'Некорректный формат почты',
                'email.unique' => 'Такая почта уже зарегистрирована',
                'surname.regex' => 'Фамилия может содержать только кириллицу, пробелы и тире',
                'name.regex' => 'Имя может содержать только кириллицу, пробелы и тире',
                'patronymic.regex' => 'Отчество может содержать только кириллицу и пробелы',
                'phone.regex' => 'Телефон может содержать только цифры',
                'category_id.exists' => 'Такой категории не существует',
                'avatar.image' => 'Файл должен быть изображением',
                'avatar.max' => 'Размер файла не более 2 МБ',
            ]);
        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->patronymic = $request->patronymic;
        $user->organization_name = $request->organization_name;
        $user->city = $request->city;
        $user->phone = $request->phone;
        $user->email = $request->email;
        if ($is_executor) {
            $user->category_id = $request->category_id;
        }
        $user->save();
        $profile = Profile::where('user_id', $user->id)->first();
        if (!$profile) {
            $profile = new Profile();
            $profile->user_id = $user->id;
            $profile->moderation_status = 'draft';
        }
        $profile->description = $request->description;
        if ($request->hasFile('avatar')) {
            File::ensureDirectoryExists(public_path('images/avatars'));
            $file = $request->file('avatar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);
            $profile->avatar_url = 'images/avatars/' . $filename;
        }
        if ($profile->moderation_status === 'approved') {
            $profile->moderation_status = 'draft';
        }
        if ($request->action === 'submit') {
            $profile->moderation_status = 'pending';
            $profile->submitted_at = now();
        }
        $profile->save();
        return redirect()->route('profile');
    }
    public function addPortfolio(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        $request->validate([
            'image' => ['required', 'image', 'max:2048'],
            'description' => ['nullable', 'max:500'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'image.image' => 'Файл должен быть изображением',
                'image.max' => 'Размер файла не более 2 МБ',
            ]);

        $profile = Profile::where('user_id', Auth::id())->first();
        if (!$profile) {
            return redirect()->route('profile');
        }

        File::ensureDirectoryExists(public_path('images/portfolio'));
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images/portfolio'), $filename);

        $item = new Portfolio();
        $item->profile_id = $profile->id;
        $item->image_url = 'images/portfolio/' . $filename;
        $item->description = $request->description;
        $item->created_at = now();
        $item->save();

        return redirect()->route('profile');
    }

    public function deletePortfolio(Portfolio $portfolio)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        $profile = Profile::where('user_id', Auth::id())->first();
        if (!$profile || $portfolio->profile_id !== $profile->id) {
            return redirect()->route('profile');
        }

        if (file_exists(public_path($portfolio->image_url))) {
            unlink(public_path($portfolio->image_url));
        }

        $portfolio->delete();

        return redirect()->route('profile');
    }
}
