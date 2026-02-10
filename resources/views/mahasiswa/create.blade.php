@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('max-width', '600px')

@section('content')
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4>Tambah Data Mahasiswa</h4>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" 
                           id="nim" name="nim" value="{{ old('nim') }}" required>
                    @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="prodi" class="form-label">Prodi</label>
                    <input type="text" class="form-control @error('prodi') is-invalid @enderror" 
                           id="prodi" name="prodi" value="{{ old('prodi') }}" required>
                    @error('prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection