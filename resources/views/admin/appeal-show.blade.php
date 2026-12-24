@extends('layout.app')
@section('title', 'Обращение — Администратор')
@section('content')
<div class="page-heading">
    <a class="text-link" href="{{ route('admin.appeals') }}">
<x-icon name="arrow-left" class="icon-before" /> К обращениям</a>
    <h1 class="mt-3">{{ $petition->subject }}</h1>
    <x-status-badge :status="$petition->status" size="large" />
    <p class="text-muted mb-0">{{ $petition->sender_name }} · {{ $petition->sender_email }} · {{ $petition->created_at->format('d.m.Y H:i') }}</p>
    @if($petition->application)
        <p class="small mt-2 mb-0">
            Связанный заказ:
            <a href="{{ route('admin.applications.show', $petition->application) }}">#{{ $petition->application->id }} {{ $petition->application->title }}</a>
        </p>
    @endif
</div>

<div class="simple-card">
    <div class="conversation-list">
        @foreach($petition->messages as $message)
            <div class="conversation-message {{ $message->is_admin_reply ? 'admin-message' : '' }}">
                <div class="d-flex justify-content-between">
                    <strong>{{ $message->is_admin_reply ? 'Администратор' : $message->author->surname . ' ' . $message->author->name }}</strong>
                    <span class="small text-muted">{{ $message->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <p class="mb-0 mt-2">{{ $message->message }}</p>
            </div>
        @endforeach
    </div>

    @if($petition->status !== 'Закрыто')
        <form method="post" action="{{ route('admin.appeals.reply', $petition) }}" class="mt-4">
            @csrf
            <label class="form-label">Ответ пользователю</label>
            <textarea class="form-control mb-2" name="message" rows="4" required>
</textarea>
            <button class="btn btn-primary">
<x-icon name="message" />Отправить ответ</button>
        </form>
    @endif

    <form method="post" action="{{ route('admin.appeals.status', $petition) }}" class="d-flex flex-wrap gap-2 mt-4">
        @csrf
        <select class="form-select status-select" name="status">
            @foreach(['Новое', 'В обработке', 'Ожидает ответа пользователя', 'Решено', 'Закрыто'] as $status)
                <option @selected($petition->status === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary">Изменить статус</button>
    </form>
</div>
@endsection
