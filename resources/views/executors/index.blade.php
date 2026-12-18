<div class="card p-3 mb-2">
    <h5 class="mb-1">{{ $application->title }}</h5>
    <p class="mb-1 small text-muted">
        {{ $application->category->name }} / {{ $application->subcategory->name }}
    </p>
    <p class="mb-1 small">
        {{ $application->city }} · {{ $application->created_at }}
    </p>
    <p class="mb-0 small">
        Статус: {{ $application->status->name }}
    </p>
    @if(Auth::id() === $application->customer_id && in_array($application->status->name, ['Открыта', 'Выбор исполнителя']))
        <div class="mt-2">
            <a href="{{ route('applications.edit', $application) }}" class="btn btn-sm btn-primary">Редактировать</a>
        </div>
    @endif
</div>
