@extends('layouts.app')

@section('title', 'Kategori Hewan')

@section('content')

<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET ADMIN</span>
                <h1>Kategori Hewan</h1>
                <p>Kelola kategori hewan yang tersedia di ADOPET.</p>
            </div>

            <a href="{{ route('management.categories.create') }}"
               class="btn-primary">
                + Tambah Kategori
            </a>
        </div>

        @if(session('success'))
            <div class="notice-box">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="notice-box">
                {{ session('error') }}
            </div>
        @endif

        <div class="management-table-wrapper">

            <table class="management-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Hewan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>

                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            <td>
                                {{ $category->pets_count }} hewan
                            </td>

                            <td>
                                <div class="table-actions">

                                    <a
                                        href="{{ route('management.categories.edit', $category) }}"
                                        class="btn-small-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('management.categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-small-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="table-empty">
                                Belum ada kategori hewan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

    </div>
</section>

@endsection
