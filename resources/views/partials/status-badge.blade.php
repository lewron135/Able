{{--
    Badge status. Label teks selalu tampil, jadi status tidak dibedakan hanya lewat warna.

        @include('partials.status-badge', ['status' => $application->status])   // applied, in_review, interview, accepted, rejected
        @include('partials.status-badge', ['status' => $job->status])           // open, closed
        @include('partials.status-badge', ['status' => $company->is_verified ? 'verified' : 'unverified'])

    Opsional: ['badgeLabel' => 'Teks lain'] untuk mengganti label bawaan.
--}}
@php
    $badges = [
        'applied'    => 'Applied',
        'in_review'  => 'In Review',
        'interview'  => 'Interview',
        'accepted'   => '✓ Accepted',
        'rejected'   => 'Rejected',
        'open'       => 'Dibuka',
        'closed'     => 'Ditutup',
        'verified'   => '✓ Terverifikasi',
        'unverified' => 'Belum terverifikasi',
    ];
    $status = (string) ($status ?? '');
@endphp
<span class="badge rounded-pill badge--{{ $status }}">{{ $badgeLabel ?? ($badges[$status] ?? \Illuminate\Support\Str::headline($status)) }}</span>
