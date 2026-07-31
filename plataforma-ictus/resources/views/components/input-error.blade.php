@props(['messages'])

@if ($messages)
    @php($isAdminAlert = str_contains($attributes->get('class', ''), 'admin-alert'))
    @if ($isAdminAlert)
        <div {{ $attributes->merge(['class' => 'admin-alert admin-alert-danger']) }} role="alert">
            @foreach ((array) $messages as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @else
        <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
            @foreach ((array) $messages as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
@endif
