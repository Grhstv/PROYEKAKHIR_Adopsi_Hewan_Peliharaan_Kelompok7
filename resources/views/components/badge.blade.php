@props(['status'])
@php
    $warna = match ($status) {
        'tersedia', 'disetujui', 'approved' => 'bg-green-100 text-green-800',
        'menunggu', 'pending_verification', 'pending_review', 'dalam_proses_seleksi' => 'bg-yellow-100 text-yellow-800',
        'ditolak', 'rejected' => 'bg-red-100 text-red-800',
        'teradopsi' => 'bg-indigo-100 text-indigo-800',
        default => 'bg-gray-100 text-gray-700',
    };
    $label = match ($status) {
        'dalam_proses_seleksi' => 'Dalam proses seleksi',
        'pending_verification' => 'Menunggu verifikasi',
        'pending_review' => 'Menunggu moderasi',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warna }}">{{ $label }}</span>
