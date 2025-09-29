<button type="{{ $type ?? 'submit' }}" class="btn btn-{{ $variant ?? 'primary' }}">
    {{ $slot }}
</button>
