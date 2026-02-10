@extends('layouts.app')

@section('title', 'Edit Mahasiswa')
@section('max-width', '600px')

@section('content')
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4>Edit Data Mahasiswa</h4>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" 
                           id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
                    @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="prodi" class="form-label">Prodi</label>
                    <input type="text" class="form-control @error('prodi') is-invalid @enderror" 
                           id="prodi" name="prodi" value="{{ old('prodi', $mahasiswa->prodi) }}" required>
                    @error('prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection