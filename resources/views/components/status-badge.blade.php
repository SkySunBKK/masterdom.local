@props(['status', 'label' => null, 'size' => 'normal'])
@php
    $statusClasses = [
        'Открыта' => 'status-open',
        'Выбор исполнителя' => 'status-selecting',
        'В работе' => 'status-progress',
        'На проверке' => 'status-review',
        'Завершена' => 'status-completed',
        'Выполнен' => 'status-completed',
        'Отменена' => 'status-cancelled',
        'Ожидает рассмотрения' => 'status-pending',
        'Принято' => 'status-completed',
        'Отклонено' => 'status-cancelled',
        'Отозвано' => 'status-muted',
        'Запланирован' => 'status-pending',
        'На доработке' => 'status-revision',
        'Новое' => 'status-open',
        'В обработке' => 'status-progress',
        'Ожидает ответа пользователя' => 'status-review',
        'Решено' => 'status-completed',
        'Закрыто' => 'status-muted',
        'Черновик' => 'status-muted',
        'draft' => 'status-muted',
        'На модерации' => 'status-review',
        'pending' => 'status-review',
        'Одобрен' => 'status-completed',
        'approved' => 'status-completed',
        'Отклонён' => 'status-cancelled',
        'rejected' => 'status-cancelled',
        'Заблокирован' => 'status-blocked',
        'blocked' => 'status-blocked',
        'Активен' => 'status-completed',
        'Опубликован' => 'status-completed',
        'Опубликована' => 'status-completed',
        'Одобрена' => 'status-completed',
        'Скрыт' => 'status-muted',
        'Скрыта' => 'status-muted',
        'Неактивна' => 'status-muted',
    ];
    $statusLabel = $label ?? $status;
    $statusClass = $statusClasses[$status] ?? 'status-neutral';
@endphp
<span {{ $attributes->class(['status-badge', $statusClass, 'status-badge--large' => $size === 'large']) }}>{{ $statusLabel }}</span>
