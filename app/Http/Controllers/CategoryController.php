<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ServiceType;
use App\Models\Subcategory;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with(['subcategories.serviceTypes'])->orderBy('name')->paginate(20);
        return view('admin.categories', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);
        $this->saveCategoryImage($request, $category);
        return back()->with('success', 'Категория добавлена.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->name = $request->name;
        $category->description = $request->description;
        $category->is_active = $request->boolean('is_active');
        $category->save();
        $this->saveCategoryImage($request, $category);
        return back()->with('success', 'Категория обновлена.');
    }

    public function destroy(Request $request, Category $category)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите деактивацию категории.']);
        $hasApplications = $category->applications()->exists();
        $hasExecutors = User::where('category_id', $category->id)->exists();
        $hasServices = Service::whereHas('serviceType.subcategory', fn ($query) => $query->where('category_id', $category->id))->exists();

        if (!$hasApplications && !$hasExecutors && !$hasServices) {
            $category->delete();
            return back()->with('success', 'Категория удалена.');
        }

        $category->is_active = false;
        $category->save();
        $category->subcategories()->update(['is_active' => false]);
        foreach ($category->subcategories as $subcategory) {
            $subcategory->serviceTypes()->update(['is_active' => false]);
        }
        return back()->with('success', 'Категория деактивирована. Связанные заявки, услуги и заказы сохранены.');
    }

    public function storeSubcategory(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $category = Category::where('is_active', true)->findOrFail($request->category_id);
        Subcategory::create([
            'category_id' => $category->id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);
        return back()->with('success', 'Подкатегория добавлена.');
    }

    public function updateSubcategory(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $subcategory->name = $request->name;
        $subcategory->description = $request->description;
        $subcategory->is_active = $request->boolean('is_active') && $subcategory->category?->is_active;
        $subcategory->save();
        return back()->with('success', 'Подкатегория обновлена.');
    }

    public function destroySubcategory(Subcategory $subcategory)
    {
        $subcategory->is_active = false;
        $subcategory->save();
        $subcategory->serviceTypes()->update(['is_active' => false]);
        return back()->with('success', 'Подкатегория деактивирована.');
    }

    public function storeServiceType(Request $request)
    {
        $request->validate([
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $subcategory = Subcategory::where('is_active', true)->findOrFail($request->subcategory_id);
        if (!($subcategory->category?->is_active)) {
            abort(422);
        }

        ServiceType::create([
            'subcategory_id' => $subcategory->id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);
        return back()->with('success', 'Вид услуги добавлен.');
    }

    public function updateServiceType(Request $request, ServiceType $serviceType)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $serviceType->name = $request->name;
        $serviceType->description = $request->description;
        $serviceType->is_active = $request->boolean('is_active') && $serviceType->subcategory?->is_active && $serviceType->subcategory?->category?->is_active;
        $serviceType->save();
        return back()->with('success', 'Вид услуги обновлён.');
    }

    public function destroyServiceType(ServiceType $serviceType)
    {
        $serviceType->is_active = false;
        $serviceType->save();
        $serviceType->services()->update(['is_active' => false]);
        return back()->with('success', 'Вид услуги деактивирован.');
    }

    private function saveCategoryImage(Request $request, Category $category): void
    {
        if (!$request->hasFile('image')) {
            return;
        }
        File::ensureDirectoryExists(public_path('images/categories'));
        $filename = Str::uuid() . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('images/categories'), $filename);
        $category->image_url = 'images/categories/' . $filename;
        $category->save();
    }
}
