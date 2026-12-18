<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'surname' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'name' => ['required', 'regex:/^[А-Яа-яЁё\s\-]+$/u', 'min:2', 'max:50'],
            'patronymic' => ['required', 'regex:/^[А-Яа-яЁё\s]+$/u', 'max:100'],
            'login' => ['required', 'regex:/^[A-Za-z0-9\-]+$/', 'min:6', 'max:50', 'unique:users'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:20'],
            'email' => ['required', 'unique:users', 'email:rfc,dns', 'max:100'],
            'password' => ['required', 'min:6'],
            'password_repeat' => ['required', 'same:password'],
            'role' => ['required', 'in:customer,executor'],
            'rules' => ['required'],
            'organization_name' => ['nullable', 'max:150', 'required_if:role,executor'],
            'city' => ['nullable', 'max:100', 'required_if:role,executor'],
            'category_id' => ['nullable', 'exists:categories,id', 'required_if:role,executor'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'required_if' => 'Поле обязательно для исполнителя',
                'login.unique' => 'Такой логин уже занят',
                'login.regex' => 'Логин может содержать только латиницу, цифры и тире',
                'email.unique' => 'Такая почта уже зарегистрирована',
                'email.email' => 'Некорректный формат почты',
                'password.min' => 'Пароль должен быть не менее 6 символов',
                'password_repeat.same' => 'Пароли не совпадают',
                'surname.regex' => 'Фамилия может содержать только кириллицу, пробелы и тире',
                'name.regex' => 'Имя может содержать только кириллицу, пробелы и тире',
                'patronymic.regex' => 'Отчество может содержать только кириллицу и пробелы',
                'phone.regex' => 'Телефон может содержать только цифры',
                'role.in' => 'Выберите корректный тип аккаунта',
                'category_id.exists' => 'Такой категории не существует',
            ]);
        $user = new User();
        $user->role_id = 1;
        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->patronymic = $request->patronymic;
        $user->login = $request->login;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = md5($request->password);
        $user->rules_accepted = true;
        if ($request->role === 'executor') {
            $user->organization_name = $request->organization_name;
            $user->city = $request->city;
            $user->category_id = $request->category_id;
        }
        $user->save();
        return redirect()->route("index");
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'regex:/^[A-Za-z0-9\-]+$/', 'min:6', 'max:50'],
            'password' => ['required', 'min:6'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'login.regex' => 'Логин может содержать только латиницу, цифры и тире',
                'password.min' => 'Пароль должен быть не менее 6 символов',
            ]);
        $user = User::where('login', $request->login)->first();
        if (!$user || $user->password !== md5($request->password)) {
            return back()->withInput($request->only('login'))->with('error', 'Неверный логин или пароль');
        }
        if ($user->is_blocked) {
            return back()->withInput($request->only('login'))->with('error', 'Аккаунт заблокирован: ' . ($user->block_reason ?? 'без причины'));
        }
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('profile');
    }
}
