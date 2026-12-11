{{--
    Tombol simpan lowongan, untuk tamu dan pelamar (tamu diarahkan ke halaman masuk).
    ['job' => $job, 'iconOnly' => true] untuk versi ikon di kartu.
--}}
@php
    $viewer = auth()->user();
    $saved = (bool) $viewer?->savedJobs->contains('id', $job->id);
    $iconOnly = $iconOnly ?? false;
@endphp
@if (! $viewer || $viewer->isSeeker())
    <form method="POST" action="{{ route($saved ? 'seeker.saved.destroy' : 'seeker.saved.store', $job) }}" class="m-0">
        @csrf
        @if ($saved) @method('DELETE') @endif

        @if ($iconOnly)
            <button type="submit" class="icon-btn @if ($saved) is-saved @endif"
                    aria-label="{{ $saved ? 'Hapus '.$job->title.' dari tersimpan' : 'Simpan lowongan '.$job->title }}">
                <img src="{{ asset('img/icons/bookmark.svg') }}" width="18" height="18" alt="">
            </button>
        @else
            <button type="submit" class="btn btn--secondary btn-outline-dark">
                {{ $saved ? 'Tersimpan ✓' : 'Simpan' }}
                <span class="visually-hidden">{{ $saved ? '(klik untuk menghapus)' : 'lowongan ini' }}</span>
            </button>
        @endif
    </form>
@endif
