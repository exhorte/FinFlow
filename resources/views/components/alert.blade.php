@props(['type' => 'info', 'message'])

@php
    $config = [
        'success' => ['class' => 'alert-success', 'icon' => 'check-circle-fill'],
        'error'   => ['class' => 'alert-danger',  'icon' => 'exclamation-triangle-fill'],
        'danger'  => ['class' => 'alert-danger',  'icon' => 'exclamation-triangle-fill'],
        'warning' => ['class' => 'alert-warning', 'icon' => 'exclamation-circle-fill'],
        'info'    => ['class' => 'alert-info',    'icon' => 'info-circle-fill'],
    ][$type] ?? ['class' => 'alert-info', 'icon' => 'info-circle-fill'];
@endphp

<div class="alert {{ $config['class'] }} alert-dismissible fade show d-flex align-items-center gap-3 shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
    <i class="bi bi-{{ $config['icon'] }} fs-5"></i>
    <div class="flex-grow-1">
        {{ $message }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
