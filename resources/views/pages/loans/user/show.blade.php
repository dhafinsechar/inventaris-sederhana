@extends('layouts.main')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Detail Barang</h3>
        </div>
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $product->name }}</p>
            <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }}</p>

            <form action="{{ route('loans.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="form-group">
                    <label for="jumlah">Jumlah yang dipinjam (maks 5):</label>
                    <input type="number" name="jumlah" class="form-control" max="5" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Pinjam</button>
            </form>
        </div>
    </div>
@endsection
