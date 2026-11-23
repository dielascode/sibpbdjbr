@props(['status'])
@php
    $map = [
        'pending'  => ['Belum Tervalidasi', 'bg-yellow-100 text-yellow-700'],
        'approved' => ['Tervalidasi',       'bg-green-100 text-green-700'],
        'rejected' => ['Ditolak',           'bg-red-100 text-red-700'],
    ];
    [$label, $class] = $map[$status] ?? $map['pending'];
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">{{ $label }}</span>