@extends('layout.app')
@section('title', 'Обращения — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Обращения и сообщения</h1>
</div>

<div class="simple-card mb-4">
    <h2 class="h5">Обращения зарегистрированных пользователей</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Тема</th>
                    <th>Пользователь</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>
</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petitions as $petition)
                    <tr>
                        <td>{{ $petition->subject }}</td>
                        <td>{{ $petition->user->login }}<div class="small text-muted">{{ $petition->sender_email }}</div>
</td>
                        <td>
<x-status-badge :status="$petition->status" />
</td>
                        <td>{{ $petition->created_at->format('d.m.Y') }}</td>
                        <td>
<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.appeals.show', $petition) }}">Открыть</a>
</td>
                    </tr>
                @empty
                    <tr>
<td colspan="5" class="text-muted">Обращений нет.</td>
</tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $petitions->links() }}
</div>

<div class="simple-card">
    <h2 class="h5">Сообщения с формы обратной связи</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Отправитель</th>
                    <th>Тема и сообщение</th>
                    <th>Дата</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contactMessages as $message)
                    <tr>
                        <td>{{ $message->sender_name }}<div class="small text-muted">{{ $message->sender_email }}</div>
</td>
                        <td>
                            <strong>{{ $message->subject }}</strong>
                            <details class="small">
                                <summary>{{ Str::limit($message->message, 180) }}</summary>
                                <div class="mt-1">{{ $message->message }}</div>
                            </details>
                        </td>
                        <td>{{ $message->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="contact-status-control">
                                <x-status-badge :status="$message->status" />
                                <form method="post" action="{{ route('admin.contacts.status', $message) }}" class="d-flex flex-wrap gap-1">
                                    @csrf
                                    <select class="form-select form-select-sm" name="status">
                                        <option @selected($message->status === 'Новое')>Новое</option>
                                        <option @selected($message->status === 'В обработке')>В обработке</option>
                                        <option @selected($message->status === 'Решено')>Решено</option>
                                        <option @selected($message->status === 'Закрыто')>Закрыто</option>
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary">Сохранить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
<td colspan="4" class="text-muted">Сообщений нет.</td>
</tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $contactMessages->links() }}
</div>
@endsection
