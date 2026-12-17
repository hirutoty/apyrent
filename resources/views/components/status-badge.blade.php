@props(['status', 'size' => 'default'])

@php
$sizeClasses = match($size) {
    'sm' => 'px-1.5 py-0.5 text-[10px]',
    'lg' => 'px-3 py-1.5 text-sm',
    default => 'px-2.5 py-1 text-xs',
};

$iconSize = match($size) {
    'sm' => 'text-[8px]',
    'lg' => 'text-xs',
    default => 'text-[10px]',
};

$config = match($status) {
    'Menunggu Approve PO' => [
        'bg' => 'bg-purple-100',
        'text' => 'text-purple-700',
        'icon' => 'fa-clock',
        'label' => 'Menunggu Approve PO'
    ],
    'Menunggu Approve Pembayaran' => [
        'bg' => 'bg-indigo-100',
        'text' => 'text-indigo-700',
        'icon' => 'fa-hourglass-half',
        'label' => 'Menunggu Approve Pembayaran'
    ],
    'Diajukan ke Pembayaran' => [
        'bg' => 'bg-blue-100',
        'text' => 'text-blue-700',
        'icon' => 'fa-paper-plane',
        'label' => 'Diajukan ke Pembayaran'
    ],
    'Disetujui' => [
        'bg' => 'bg-green-100',
        'text' => 'text-green-700',
        'icon' => 'fa-circle-check',
        'label' => 'Disetujui'
    ],
    'Ditolak' => [
        'bg' => 'bg-red-100',
        'text' => 'text-red-700',
        'icon' => 'fa-times',
        'label' => 'Ditolak'
    ],
    'Ditolak Pembayaran' => [
        'bg' => 'bg-orange-100',
        'text' => 'text-orange-700',
        'icon' => 'fa-ban',
        'label' => 'Ditolak Pembayaran'
    ],
    'Pending' => [
        'bg' => 'bg-yellow-100',
        'text' => 'text-yellow-700',
        'icon' => 'fa-clock',
        'label' => 'Pending'
    ],
    'Diajukan' => [
        'bg' => 'bg-blue-100',
        'text' => 'text-blue-700',
        'icon' => 'fa-paper-plane',
        'label' => 'Diajukan'
    ],
    default => [
        'bg' => 'bg-gray-100',
        'text' => 'text-gray-600',
        'icon' => 'fa-question',
        'label' => $status ?? '-'
    ]
};
@endphp

<span class="inline-flex items-center gap-1 {{ $sizeClasses }} rounded-full font-semibold {{ $config['bg'] }} {{ $config['text'] }}">
    <i class="fa-solid {{ $config['icon'] }} {{ $iconSize }}"></i> {{ $config['label'] }}
</span>
