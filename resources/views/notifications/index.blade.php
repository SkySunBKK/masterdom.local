@extends('layout.app')
@section('title', 'Уведомления — МастерДом')
@section('content')
<div class="page-heading">
<span class="eyebrow">Личный кабинет</span>
<h1>Уведомления</h1>
<p>Важные события по вашим заявкам, заказам и обращениям.</p>
</div>
<div class="page-actions">
<form method="post" action="{{ route('notifications.readAll') }}">
@csrf<button class="btn btn-outline-primary notification-read-all-button">
<x-icon name="check" />Отметить все прочитанными</button>
</form>
</div>
<div class="row g-3">
@forelse($notifications as $notification)<div class="col-12">
<div class="notification-card {{ $notification->is_read ? 'is-read' : '' }}">
<div class="d-flex justify-content-between gap-2">
<strong>{{ $notification->title }}</strong>
<span class="small text-muted">{{ $notification->created_at->format('d.m.Y H:i') }}</span>
</div>
<p class="mb-2 mt-2">{{ $notification->message }}</p>
@if(!$notification->is_read)<form method="post" action="{{ route('notifications.read', $notification) }}">
@csrf<button class="btn btn-sm btn-outline-primary notification-read-button">
<x-icon name="check" />Отметить прочитанным</button>
</form>
@endif</div>
</div>
@empty<div class="col-12">
<div class="empty-state">Уведомлений пока нет.</div>
</div>
@endforelse</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
