<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application)
    {
        abort_unless($application->customer_id === Auth::id(), 403);
        abort_unless($application->status?->name === 'Завершена', 403, 'Отзыв можно оставить только после завершения заказа.');
        abort_if($application->review()->exists(), 403, 'По этому заказу отзыв уже оставлен.');

        $proposal = $application->proposals()->where('status', 'Принято')->firstOrFail();
        $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
        ], ['required' => 'Заполните обязательное поле', 'rating.between' => 'Оценка должна быть от 1 до 5']);

        try {
            Review::create([
                'application_id' => $application->id,
                'customer_id' => Auth::id(),
                'executor_id' => $proposal->executor_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'published_at' => now(),
                'is_hidden' => false,
            ]);
        } catch (QueryException $e) {
            return back()->with('error', 'Отзыв по этому заказу уже оставлен.');
        }

        $this->notify($proposal->executor, 'Новый отзыв', 'Заказчик оставил отзыв по заказу «' . $application->title . '».', 'review');
        return back()->with('success', 'Спасибо! Ваш отзыв опубликован.');
    }
}
