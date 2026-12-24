<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'description' => ['required', 'string', 'max:3000'],
            'min_price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'required' => 'Заполните обязательное поле',
            'min_price.min' => 'Стоимость не может быть отрицательной',
            'image.mimes' => 'Разрешены JPG, JPEG, PNG и WEBP',
            'image.max' => 'Размер файла не более 5 МБ',
        ]);

        $serviceType = ServiceType::where('is_active', true)->whereHas('subcategory', function ($query) {$query->where('is_active', true)->whereHas('category', function ($category) {$category->where('is_active', true);});})->findOrFail($request->service_type_id);
        $profile = Auth::user()->profile;
        $status = $profile?->moderation_status === 'approved' ? 'approved' : 'pending';

        $service = Service::updateOrCreate([
            'executor_id' => Auth::id(),
            'service_type_id' => $serviceType->id,
        ], [
            'description' => $request->description,
            'min_price' => $request->min_price,
            'unit' => $request->unit,
            'is_active' => true,
            'moderation_status' => $status,
        ]);

        $this->saveImage($request, $service);
        return redirect()->route('profile')->with('success', 'Услуга добавлена.');
    }

    public function update(Request $request, Service $service)
    {
        if ($service->executor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'description' => ['required', 'string', 'max:3000'],
            'min_price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $serviceType = ServiceType::where('is_active', true)
            ->whereHas('subcategory', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('category', function ($category) {
                        $category->where('is_active', true);
                    });
            })->findOrFail($request->service_type_id);
        $duplicate = Service::where('executor_id', Auth::id())->where('service_type_id', $serviceType->id)->where('id', '!=', $service->id)->exists();
        if ($duplicate) {
            abort(422, 'У вас уже есть предложение по этому виду услуги. Отредактируйте его вместо создания второго.');
        }
        $service->service_type_id = $serviceType->id;
        $service->description = $request->description;
        $service->min_price = $request->min_price;
        $service->unit = $request->unit;
        $service->moderation_status = Auth::user()->profile?->moderation_status === 'approved' ? 'approved' : 'pending';
        $service->save();

        $this->saveImage($request, $service);
        return redirect()->route('profile')->with('success', 'Услуга обновлена.');
    }

    public function destroy(Request $request, Service $service)
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'Подтвердите изменение статуса услуги.']);
        if ($service->executor_id !== Auth::id()) {
            abort(403);
        }
        $service->is_active = !$service->is_active;
        $service->save();
        if ($service->is_active) {
            return redirect()->route('profile')->with('success', 'Предложение услуги восстановлено.');
        }

        return redirect()->route('profile')->with('success', 'Предложение услуги скрыто. История заказов сохранена.');
    }

    private function saveImage(Request $request, Service $service): void
    {
        if (!$request->hasFile('image')) {
            return;
        }
        File::ensureDirectoryExists(public_path('images/services'));
        $filename = Str::uuid() . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('images/services'), $filename);
        $service->image_url = 'images/services/' . $filename;
        $service->save();
    }
}
