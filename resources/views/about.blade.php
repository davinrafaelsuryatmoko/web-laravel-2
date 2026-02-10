@extends('layouts.app')

@section('title', 'About - MVC PHP')
@section('max-width', '800px')

@section('content')
    <div class="card-custom" style="background: white; padding: 40px;">
        <h1 style="color: #2d3748; margin-bottom: 20px;">Tentang Aplikasi</h1>
        <p style="color: #4a5568; line-height: 1.8; font-size: 1.05rem;">
            Aplikasi ini adalah sistem manajemen data mahasiswa yang dibangun menggunakan framework Laravel. 
            Aplikasi ini menyediakan fitur CRUD (Create, Read, Update, Delete) untuk mengelola data mahasiswa 
            dengan mudah dan efisien.
        </p>
        <p style="color: #4a5568; line-height: 1.8; font-size: 1.05rem;">
            Dikembangkan dengan menggunakan teknologi modern seperti Laravel, Bootstrap, dan MySQL untuk 
            memberikan pengalaman pengguna yang optimal.
        </p>
    </div>
@endsection