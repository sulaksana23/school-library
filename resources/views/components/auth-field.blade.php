@props(['name', 'label', 'icon', 'type' => 'text', 'value' => null])
<div>
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <div class="relative">
        <i class="bi {{ $icon }} pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" aria-hidden="true"></i>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" {{ $attributes->class(['field min-h-11 pl-9', 'pr-11' => $type === 'password', 'border-danger-text' => $errors->has($name)]) }}>
        @if($type === 'password')
            <button type="button" data-reveal="{{ $name }}" aria-label="Tampilkan {{ strtolower($label) }}" aria-pressed="false" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-muted hover:text-ink"><i class="bi bi-eye" aria-hidden="true"></i></button>
        @endif
    </div>
</div>
