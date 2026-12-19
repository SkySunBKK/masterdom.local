<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Notification;
use App\Models\Status;
use App\Models\StatusHistory;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use AuthorizesRequests, ValidatesRequests;

    protected function notify(User $user, string $title, string $message, string $type = 'info'): void
    {
        Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
            'created_at' => now(),
        ]);
    }

    protected function changeApplicationStatus(Application $application, string $statusName, ?string $comment = null): void
    {
        $newStatus = Status::where('name', $statusName)->firstOrFail();
        $oldStatusId = $application->status_id;
        $application->status_id = $newStatus->id;
        $application->save();

        if ($oldStatusId !== $newStatus->id) {
            StatusHistory::create([
                'application_id' => $application->id,
                'old_status_id' => $oldStatusId,
                'new_status_id' => $newStatus->id,
                'changed_by_user_id' => auth()->id(),
                'changed_at' => now(),
                'comment' => $comment,
            ]);
        }
    }
}
