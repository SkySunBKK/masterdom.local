<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'surname' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'name' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'patronymic' => ['nullable', 'regex:/^[А-Яа-яЁё\s\-]*$/u', 'max:100'],
            'login' => ['required', 'regex:/^[A-Za-z0-9\-]+$/', 'min:3', 'max:50', 'unique:users,login'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'password_repeat' => ['required', 'same:password'],
            'role' => ['required', 'in:customer,executor'],
            'rules' => ['accepted'],
            'organization_name' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'max:100', 'required_if:role,executor'],
            'category_id' => ['nullable', 'exists:categories,id', 'required_if:role,executor'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'accepted' => 'Необходимо согласиться с правилами платформы',
            'login.regex' => 'Логин может содержать только латиницу, цифры и тире',
            'login.unique' => 'Такой логин уже занят',
            'email.unique' => 'Такая почта уже зарегистрирована',
            'email.email' => 'Некорректный формат почты',
            'password.min' => 'Пароль должен быть не менее 6 символов',
            'password_repeat.same' => 'Пароли не совпадают',
            'surname.regex' => 'Фамилия может содержать только кириллицу, пробелы и тире',
            'name.regex' => 'Имя может содержать только кириллицу, пробелы и тире',
            'patronymic.regex' => 'Отчество может содержать только кириллицу, пробелы и тире',
            'phone.regex' => 'Телефон может содержать только цифры',
            'category_id.exists' => 'Выберите существующую категорию',
        ]);

        if ($request->role === 'executor') {
            Category::where('is_active', true)->findOrFail($request->category_id);
        }

        $role = Role::where('name', $request->role)->firstOrFail();
        $user = new User();
        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->patronymic = $request->patronymic ?? '';
        $user->login = $request->login;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->rules_accepted = true;
        $user->role_id = $role->id;

        if ($request->role === 'executor') {
            $user->organization_name = $request->organization_name;
            $user->city = $request->city;
            $user->category_id = $request->category_id;
        }

        $user->save();

        if ($request->role === 'executor') {
            Profile::create([
                'user_id' => $user->id,
                'moderation_status' => 'draft',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->role === 'executor') {
            return redirect()->route('profile')->with('success', 'Регистрация прошла успешно. Заполните профиль исполнителя и отправьте его на модерацию.');
        }

        return redirect()->route('profile')->with('success', 'Регистрация прошла успешно.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'regex:/^[A-Za-z0-9\-]+$/', 'max:50'],
            'password' => ['required', 'string', 'max:100'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'login.regex' => 'Логин может содержать только латиницу, цифры и тире',
        ]);

        $user = User::where('login', $request->login)->with('role')->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withInput($request->only('login'))->with('error', 'Неверный логин или пароль');
        }

        if ($user->is_blocked) {
            return back()->withInput($request->only('login'))->with('error', 'Аккаунт заблокирован: ' . ($user->block_reason ?? 'без причины'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.index');
        }

        return redirect()->route('profile');
    }
}
