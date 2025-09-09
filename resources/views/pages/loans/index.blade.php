@extends('layouts.main')

@section('header')
    <h1>Daftar Pinjaman Saya</h1>
@endsection

@section('content')
<table class="table">
    <thead>
        <tr>
            <th>Barang</th>
            <th>Status</th>
            <th>Tanggal Pinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($loans as $loan)
            <tr>
                <td>{{ $loan->product->name }}</td>
                <td>{{ $loan->status }}</td>
                <td>{{ $loan->created_at->format('d M Y') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
