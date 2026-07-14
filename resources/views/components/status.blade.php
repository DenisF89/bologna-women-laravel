{{-- <div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div> --}}

@props(['status'])

@php
    $states = [
        'scheduled' => [
            'label' => 'Programmata',
            'class' => 'text-bg-primary',
        ],
        'played' => [
            'label' => 'Giocata',
            'class' => 'text-bg-success',
        ],
        'to_reschedule' => [
            'label' => 'Da riprogrammare',
            'class' => 'text-bg-warning',
        ],
    ];

    $currentStatus = $states[$status] ?? [
        'label' => ucfirst($status),
        'class' => 'text-bg-secondary',
    ];
@endphp

<span class="badge {{ $currentStatus['class'] }}">
    {{ $currentStatus['label'] }}
</span>
