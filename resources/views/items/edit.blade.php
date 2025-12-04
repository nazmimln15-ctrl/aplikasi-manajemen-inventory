@extends('layout')

@section('content')

<h1>Edit Barang</h1>

<form action="{{ route('items.update', $item) }}" method="POST">
    @csrf
    @method('PUT')
    @include('items.partial.form')


<button class="btn btn-primary mt-3">Update</button>
<a href="{{ route('items.index') }}" class="btn btn-secondary ms-2">Batal</a>
</form>

@endsection
