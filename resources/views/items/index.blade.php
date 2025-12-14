@extends('layout')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-warehouse me-2"></i>Daftar Barang
            </h4>
            <a href="{{ route('items.create') }}" class="btn btn-light text-primary fw-semibold">
                <i class="fas fa-plus me-1"></i>Tambah Barang
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr class="text-center">
                    <th width="5%">No</th>
                    <th>Nama Barang</th>
                    <th width="15%">Stok</th>
                    <th>Deskripsi</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $key => $item)
                <tr>
                    <td class="text-center">{{ $items->firstItem() + $key }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">
                            {{ $item->stok }} pcs
                        </span>
                    </td>
                    <td>{{ $item->deskripsi }}</td>
                    <td class="text-center">
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('items.destroy', $item->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Data barang belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari {{ $items->total() }} data
            </small>
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
