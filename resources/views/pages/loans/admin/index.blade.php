@extends('layouts.main')

@section('header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Manajemen Peminjaman</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                <li class="breadcrumb-item active">Peminjaman</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <script>
            Swal.fire({
                title: "Sukses!",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Gagal!",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endif

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal Pinjam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $loan->user->name }}</td>
                                    <td>{{ $loan->product->name ?? 'Produk tidak tersedia' }}</td>
                                    <td>{{ $loan->jumlah }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($loan->status) {
                                                'approved' => 'success',
                                                'pending' => 'warning',
                                                'returned' => 'primary',
                                                'rejected' => 'secondary',
                                                default => 'info'
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $loan->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if ($loan->status == 'pending')
                                            {{-- Tombol Setujui --}}
                                            <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-success" onclick="return confirm('Setujui peminjaman ini?')">
                                                    Konfirmasi Pinjamkan
                                                </button>
                                            </form>

                                            {{-- Tombol Batalkan --}}
                                            <form action="{{ route('admin.loans.cancel', $loan->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-danger" onclick="return confirm('Batalkan peminjaman ini?')">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @elseif ($loan->status == 'approved')
                                            <span class="text-muted">Disetujui</span>
                                        @elseif ($loan->status == 'returned')
                                            <span class="text-muted">Dikembalikan</span>
                                        @elseif ($loan->status == 'rejected')
                                            <span class="text-muted">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination jika pakai paginate() --}}
                    <div class="mt-3">
                        {{ $loans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
