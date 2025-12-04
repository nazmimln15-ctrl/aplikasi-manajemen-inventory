@extends('layout')

@section('content')

<h1>Tambah Barang</h1>

<form action="{{ route('items.store') }}" method="POST">
    @csrf
    @include('items.partial.form')


<button class="btn btn-success mt-3">Simpan</button>
<a href="{{ route('items.index') }}" class="btn btn-secondary ms-2">Batal</a>

</form>

@endsection
