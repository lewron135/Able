@extends('layouts.app')

@section('title', 'Kategori pekerjaan')

@section('content')
    <div class="page-head d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1>Kategori pekerjaan</h1>
            <p>Dipakai perusahaan saat membuat lowongan.</p>
        </div>
        <a class="btn btn--primary btn-dark" href="{{ route('admin.categories.create') }}">Tambah kategori</a>
    </div>

    <div class="table-wrap table-responsive">
        <table class="table">
            <caption>{{ $categories->total() }} kategori</caption>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Jumlah lowongan</th>
                    <th scope="col"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <th scope="row">{{ $category->name }}</th>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->job_listings_count }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn--secondary btn-outline-dark" href="{{ route('admin.categories.edit', $category) }}">
                                    Ubah<span class="visually-hidden"> kategori {{ $category->name }}</span>
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori {{ e($category->name) }}?{{ $category->job_listings_count ? ' '.$category->job_listings_count.' lowongan akan menjadi tanpa kategori.' : '' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn-outline-danger">
                                        Hapus<span class="visually-hidden"> kategori {{ $category->name }}</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $categories->links() }}
@endsection
