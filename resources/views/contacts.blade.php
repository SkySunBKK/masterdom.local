@extends('layout.app')
@section('title', 'Контакты — МастерДом')
@section('content')
<div class="page-heading">
<span class="eyebrow">На связи</span>
<h1>Контакты</h1>
<p class="text-secondary">Напишите нам — сообщение сохранится в системе и будет передано администратору.</p>
</div>
<div class="row g-4 section-block">
<div class="col-lg-5">
<div class="contact-info-card">
<h2 class="h4">МастерДом</h2>
<p class="text-secondary">Онлайн-платформа заказа строительных, ремонтных и бытовых услуг.</p>
<div class="contact-line">
<strong>Адрес</strong>
<span>Онлайн-сервис, работающий по всей России</span>
</div>
<div class="contact-line">
<strong>Электронная почта</strong>
<a href="mailto:support@masterdom.local">support@masterdom.local</a>
</div>
<div class="contact-line">
<strong>Телефон</strong>
<a href="tel:+78000000000">8 800 000-00-00</a>
</div>
<p class="small text-muted mt-3">Контактные данные указаны как демонстрационные и могут быть заменены на реальные данные компании.</p>
</div>
</div>
<div class="col-lg-7">
<div class="map-frame">
<iframe title="Карта" src="https://www.openstreetmap.org/export/embed.html?bbox=30.20%2C54.50%2C38.10%2C56.10&amp;layer=mapnik" loading="lazy">
</iframe>
</div>
</div>
</div>
<div class="row justify-content-center section-block">
<div class="col-lg-8">
<div class="simple-card">
<h2 class="h4 mb-3">Форма обратной связи</h2>
<form method="post" action="{{ route('contacts.store') }}">
@csrf<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Имя</label>
<input class="form-control" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Электронная почта</label>
<input class="form-control" type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" required>
</div>
<div class="col-12">
<label class="form-label">Тема обращения</label>
<input class="form-control" name="subject" value="{{ old('subject') }}" required>
</div>
<div class="col-12">
<label class="form-label">Сообщение</label>
<textarea class="form-control" name="message" rows="5" required>{{ old('message') }}</textarea>
</div>
<div class="col-12">
<button class="btn btn-primary">
<x-icon name="message" />Отправить сообщение</button>
</div>
</div>
</form>
</div>
</div>
</div>
@endsection
