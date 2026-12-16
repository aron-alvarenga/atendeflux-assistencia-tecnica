@foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $variant)
    @if (session()->has($key))
        <x-alert :variant="$variant" dismissible>{{ session($key) }}</x-alert>
    @endif
@endforeach
