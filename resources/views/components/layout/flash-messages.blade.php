{{-- "status" é a chave que o Fortify usa (ex.: link de senha enviado, senha redefinida). --}}
@foreach (['status' => 'success', 'success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $variant)
    @if (session()->has($key))
        <x-alert :variant="$variant" dismissible>{{ session($key) }}</x-alert>
    @endif
@endforeach
