@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
<h2 class="font-display text-2xl font-bold text-hotel-dark text-center mb-4">Lupa Password?</h2>
<p class="text-gray-600 text-center text-sm mb-6">Masukkan email Anda dan kami akan mengirimkan link untuk reset password.</p>

@if (session('status'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    
    <div class="mb-6">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="email@example.com">
    </div>
    
    <button type="submit" class="w-full bg-hotel-gold text-white py-3 rounded-md font-semibold hover:bg-yellow-600 transition">
        <i class="fas fa-envelope mr-2"></i> Kirim Link Reset
    </button>
</form>

<div class="mt-6 text-center">
    <a href="{{ route('login') }}" class="text-hotel-gold hover:underline text-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Login
    </a>
</div>
@endsection
