@extends('layouts.main')

@section('header')
    <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Kategori</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                <li class="breadcrumb-item active">Kategori</li>
                </ol>
            </div>
            </div>
@endsection

@extends('layouts.main')

@section('header')
    <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Tambah Kategori</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                <li class="breadcrumb-item active">Kategori</li>
                </ol>
            </div>
            </div>
@endsection

@section('content')
    @if ($errors->any())
        <script>
            Swal.fire({
            title: "BRUH...",
            text: "@foreach ($errors->all() as $error) {{ $error }}@endforeach",
            icon: "error"
            });
        </script>   
    @endif
    <div class="row">
        <div class="col">
            <form action="/categories/{{ $category->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">
                        <div class="from-group">

                            <label for="name" class="form-label">Nama Kategori</label>
                            <input type="text" name="name" id="name" class="form-control @error ('name') is-invalid @enderror" value="{{ old('name', $category->name) }}">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end">
                            <a href="/products" class="btn btn-sm btn-outline-secondary mr-2">BATAL</a>
                            <button type="submit" class="btn btn-sm btn-primary">SIMPAN</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('content')

@endsection

@extends('layouts.main')

@section('header')
    <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Kategori</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                <li class="breadcrumb-item active">Kategori</li>
                </ol>
            </div>
            </div>
@endsection

@section('content')
    <div class="row">
        <div class="col">
            {{--@if ($errors->any())
                dd($errors->all())
            @endif--}}
            <form action="/categories/{{ $category->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">
                        <div class="from-group">

                            <label for="name" class="form-label">Nama Kategori</label>
                            <input type="text" name="name" id="name" class="form-control @error ('name') is-invalid @enderror" value="{{ old('name', $category->name) }}">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end">
                            <a href="/products" class="btn btn-sm btn-outline-secondary mr-2">BATAL</a>
                            <button type="submit" class="btn btn-sm btn-primary">SIMPAN</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('content')

@endsection

@section('content')

@endsection