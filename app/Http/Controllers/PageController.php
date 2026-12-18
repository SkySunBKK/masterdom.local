<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function auth()
    {
        return view('auth');
    }
    public function registration()
    {
        $categories = Category::all();
        return view('registration', compact('categories'));
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('index');
    }
}
