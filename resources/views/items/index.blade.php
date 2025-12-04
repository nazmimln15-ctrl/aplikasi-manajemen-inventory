@extends('layout')

@section('content')

<h1>Daftar Barang</h1>

<a href="{{ route('items.create') }}" class="btn btn-primary mb-3">Tambah Barang</a>

@if(session('success'))

<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Kode</th>
            <th>Satuan</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->code }}</td>
            <td>{{ $item->unit }}</td>
            <td>{{ $item->stock }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->location }}</td>
            <td>
                <a href="{{ route('items.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>


            <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Yakin?')" class="btn btn-danger btn-sm">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>


</table>

{{ $items->links() }}

@endsection
