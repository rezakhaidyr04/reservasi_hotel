@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<h2 class="font-display text-2xl font-bold text-hotel-dark text-center mb-6">Buat Akun Baru</h2>

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Nama Anda">
    </div>
    
    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="email@example.com">
    </div>
    
    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="password" name="password" id="password" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Minimal 8 karakter">
    </div>
    
    <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Ulangi password">
    </div>
    
    <button type="submit" class="w-full bg-hotel-gold text-white py-3 rounded-md font-semibold hover:bg-yellow-600 transition">
        <i class="fas fa-user-plus mr-2"></i> Daftar
    </button>
</form>

<div class="mt-6 text-center">
    <p class="text-gray-600 text-sm">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-hotel-gold hover:underline font-semibold">Masuk</a>
    </p>
</div>
@endsection
