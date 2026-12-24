@extends('layout.app')
@section('title', $petition->subject . ' — Поддержка')
@section('content')
<div class="page-heading">
<a class="text-link" href="{{ route('support.index') }}">
<x-icon name="arrow-left" class="icon-before" /> Мои обращения</a>
<h1 class="mt-3">{{ $petition->subject }}</h1>
<x-status-badge :status="$petition->status" />
</div>
<div class="simple-card">
<div class="conversation-list">
@foreach($petition->messages as $message)<div class="conversation-message {{ $message->is_admin_reply ? 'admin-message' : '' }}">
<div class="d-flex justify-content-between gap-2">
<strong>{{ $message->is_admin_reply ? 'Служба поддержки' : 'Вы' }}</strong>
<span class="small text-muted">{{ $message->created_at->format('d.m.Y H:i') }}</span>
</div>
<p class="mb-0 mt-2">{{ $message->message }}</p>
</div>
@endforeach</div>
@if(!in_array($petition->status, ['Решено','Закрыто'], true))<form method="post" action="{{ route('support.message', $petition) }}" class="mt-4">
@csrf<label class="form-label">Ваше сообщение</label>
<textarea class="form-control mb-2" name="message" rows="4" required>
</textarea>
<button class="btn btn-primary">
<x-icon name="message" />Отправить</button>
</form>
@else<p class="text-muted small mt-3 mb-0">Обращение закрыто. Создайте новое обращение, если нужна дополнительная помощь.</p>
@endif</div>
@endsection
