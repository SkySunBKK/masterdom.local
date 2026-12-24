@extends('layout.app')
@section('title', 'Обращения — МастерДом')
@section('content')
<div class="page-heading">
<span class="eyebrow">Поддержка</span>
<h1>Мои обращения</h1>
<p class="text-secondary">Создайте обращение или продолжите переписку с поддержкой.</p>
</div>
<div class="row g-4">
<div class="col-lg-7">
<div class="simple-card">
<h2 class="h5">История обращений</h2>
@forelse($petitions as $petition)<div class="ticket-row">
<div class="d-flex justify-content-between gap-2">
<a href="{{ route('support.show', $petition) }}">
<strong>{{ $petition->subject }}</strong>
</a>
<x-status-badge :status="$petition->status" />
</div>
<span class="small text-muted">{{ $petition->created_at->format('d.m.Y H:i') }}</span>
</div>
@empty<p class="text-muted small">Вы ещё не создавали обращений.</p>
@endforelse<div class="mt-3">{{ $petitions->links() }}</div>
</div>
</div>
<div class="col-lg-5">
<div class="simple-card">
<h2 class="h5">Новое обращение</h2>
<form method="post" action="{{ route('support.store') }}">
@csrf<div class="mb-3">
<label class="form-label">Тема</label>
<input class="form-control" name="subject" required maxlength="200">
</div>
<div class="mb-3">
<label class="form-label">Связанный заказ (необязательно)</label>
<input class="form-control" type="number" min="1" name="application_id" value="{{ old('application_id', request('application_id')) }}" placeholder="Номер заявки">
</div>
<div class="mb-3">
<label class="form-label">Описание проблемы</label>
<textarea class="form-control" name="description" rows="5" required>
</textarea>
</div>
<button class="btn btn-primary">
<x-icon name="plus" />Создать обращение</button>
</form>
</div>
</div>
</div>
@endsection
