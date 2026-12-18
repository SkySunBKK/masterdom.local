<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ApplicationController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        if (Auth::user()->category_id === null) {
            $applications = Application::where('customer_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $open_status_id = Status::where('name', 'Открыта')->value('id');
            $applications = Application::where('status_id', $open_status_id)
                ->where('category_id', Auth::user()->category_id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        if (Auth::user()->category_id !== null) {
            return redirect()->route('index');
        }

        $categories = Category::with('subcategories')->get();

        return view('applications.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        if (Auth::user()->category_id !== null) {
            return redirect()->route('index');
        }

        $request->validate([
            'title' => ['required', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'max:5000'],
            'city' => ['required', 'max:100'],
            'address' => ['nullable', 'max:300'],
            'desired_start_date' => ['nullable', 'date'],
            'planned_end_date' => ['nullable', 'date', 'after_or_equal:desired_start_date'],
            'budget_min' => ['nullable', 'numeric', 'min:0'],
            'budget_max' => ['nullable', 'numeric', 'min:0', 'gte:budget_min'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:2048'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'title.max' => 'Название не более 200 символов',
                'description.max' => 'Описание не более 5000 символов',
                'city.max' => 'Город не более 100 символов',
                'address.max' => 'Адрес не более 300 символов',
                'category_id.exists' => 'Такой категории не существует',
                'subcategory_id.exists' => 'Такой подкатегории не существует',
                'desired_start_date.date' => 'Некорректная дата начала',
                'planned_end_date.date' => 'Некорректная дата завершения',
                'planned_end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала',
                'budget_min.numeric' => 'Бюджет должен быть числом',
                'budget_min.min' => 'Бюджет не может быть отрицательным',
                'budget_max.numeric' => 'Бюджет должен быть числом',
                'budget_max.min' => 'Бюджет не может быть отрицательным',
                'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального',
                'photos.max' => 'Не более 10 фотографий',
                'photos.*.image' => 'Файл должен быть изображением',
                'photos.*.max' => 'Размер файла не более 2 МБ',
            ]);

        $subcategory = Subcategory::find($request->subcategory_id);

        if ($subcategory->category_id != $request->category_id) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Подкатегория не относится к выбранной категории']);
        }

        $application = new Application();
        $application->customer_id = Auth::id();
        $application->category_id = $subcategory->category_id;
        $application->subcategory_id = $subcategory->id;
        $application->status_id = Status::where('name', 'Открыта')->value('id');
        $application->title = $request->title;
        $application->description = $request->description;
        $application->city = $request->city;
        $application->address = $request->address;
        $application->desired_start_date = $request->desired_start_date;
        $application->planned_end_date = $request->planned_end_date;
        $application->budget_min = $request->budget_min;
        $application->budget_max = $request->budget_max;
        $application->save();

        if ($request->hasFile('photos')) {
            $paths = [];
            File::ensureDirectoryExists(public_path('images/applications/' . $application->id));
            foreach ($request->file('photos') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/applications/' . $application->id), $filename);
                $paths[] = 'images/applications/' . $application->id . '/' . $filename;
            }
            $application->photo_urls = $paths;
            $application->save();
        }

        return redirect()->route('applications.index');
    }

    public function edit(Application $application)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        if ($application->customer_id !== Auth::id()) {
            return redirect()->route('applications.index');
        }

        $allowed = Status::whereIn('name', ['Открыта', 'Выбор исполнителя'])->pluck('id')->toArray();
        if (!in_array($application->status_id, $allowed)) {
            return redirect()->route('applications.index');
        }

        $categories = Category::with('subcategories')->get();

        return view('applications.edit', compact('application', 'categories'));
    }

    public function update(Request $request, Application $application)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        if ($application->customer_id !== Auth::id()) {
            return redirect()->route('applications.index');
        }

        $allowed = Status::whereIn('name', ['Открыта', 'Выбор исполнителя'])->pluck('id')->toArray();
        if (!in_array($application->status_id, $allowed)) {
            return redirect()->route('applications.index');
        }

        $request->validate([
            'title' => ['required', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'max:5000'],
            'city' => ['required', 'max:100'],
            'address' => ['nullable', 'max:300'],
            'desired_start_date' => ['nullable', 'date'],
            'planned_end_date' => ['nullable', 'date', 'after_or_equal:desired_start_date'],
            'budget_min' => ['nullable', 'numeric', 'min:0'],
            'budget_max' => ['nullable', 'numeric', 'min:0', 'gte:budget_min'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:2048'],
            'delete_photos' => ['nullable', 'array'],
        ],
            [
                'required' => 'Поле обязательно для заполнения',
                'title.max' => 'Название не более 200 символов',
                'description.max' => 'Описание не более 5000 символов',
                'category_id.exists' => 'Такой категории не существует',
                'subcategory_id.exists' => 'Такой подкатегории не существует',
                'planned_end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала',
                'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального',
                'photos.max' => 'Не более 10 фотографий',
                'photos.*.image' => 'Файл должен быть изображением',
                'photos.*.max' => 'Размер файла не более 2 МБ',
            ]);

        $subcategory = Subcategory::find($request->subcategory_id);
        if ($subcategory->category_id != $request->category_id) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Подкатегория не относится к выбранной категории']);
        }

        $application->category_id = $subcategory->category_id;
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

        if ($request->delete_photos) {
            foreach ($request->delete_photos as $path) {
                if (($key = array_search($path, $paths)) !== false) {
                    unset($paths[$key]);
                    if (file_exists(public_path($path))) {
                        unlink(public_path($path));
                    }
                }
            }
            $paths = array_values($paths);
        }
        if ($request->hasFile('photos')) {
            File::ensureDirectoryExists(public_path('images/applications/' . $application->id));
            foreach ($request->file('photos') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/applications/' . $application->id), $filename);
                $paths[] = 'images/applications/' . $application->id . '/' . $filename;
            }
        }
        $application->photo_urls = $paths;
        $application->save();

        return redirect()->route('applications.index');
    }
}
