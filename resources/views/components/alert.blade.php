@props(['type' => 'success'])

<div {{ $attributes->class(['alert', 'alert-' . $type, 'alert-dismissible']) }} role="alert">
    {{ $slot }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>