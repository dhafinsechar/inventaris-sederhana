@extends('layouts.app')

@section('content')
<h2>Form Peminjaman Barang</h2>

<form method="POST" action="{{ route('loans.store') }}">
    @csrf
    <label for="product_id">Pilih Barang:</label>
    <select name="product_id" id="product_id">
        @foreach ($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
        @endforeach
    </select>
    <button type="submit">Pinjam</button>
</form>
@endsection
