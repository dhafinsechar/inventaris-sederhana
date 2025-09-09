@extends('layouts.main')

@section('content')
    <h2>Pinjaman Saya</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($loans->contains('rejected'))
        <div class="alert alert-danger">
            Ada peminjaman yang ditolak oleh admin. Silakan cek detailnya di bawah.
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Tanggal Pinjam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loan->product->name }}</td>
                    <td>{{ $loan->jumlah }}</td>
                    <td>
                        @if ($loan->status == 'rejected')
                            <span class="badge badge-danger">Ditolak</span>
                        @elseif ($loan->status == 'approved')
                            <span class="badge badge-success">Disetujui</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($loan->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $loan->created_at->format('d M Y') }}</td>
                    <td>
                        @if ($loan->status == 'approved')
                            <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-success">Kembalikan</button>
                            </form>
                        @elseif ($loan->status == 'rejected')
                            <span class="text-muted">Tidak dapat dikembalikan</span>
                        @else
                            Menunggu persetujuan
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
