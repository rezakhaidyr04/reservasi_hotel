@extends('layouts.app')

@section('title', 'Reservasi Saya')
@section('meta_description', 'Lihat dan kelola reservasi hotel Anda di Grand Hotel.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="font-display text-3xl font-bold text-white mb-2">
            Reservasi <span class="text-hotel-gold">Saya</span>
        </h1>
        <p class="text-gray-300">Kelola semua reservasi Anda di sini</p>
    </div>
</section>

<!-- Reservations List -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        @if($reservations->count() > 0)
            <div class="space-y-6">
                @foreach($reservations as $reservation)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <div class="flex flex-col md:flex-row">
                            <!-- Room Image -->
                            <div class="md:w-64 h-48 md:h-auto bg-cover bg-center" style="background-image: url('{{ $reservation->room->image ? Storage::url($reservation->room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}');">
                            </div>
                            
                            <!-- Reservation Details -->
                            <div class="flex-1 p-6">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                                    <div>
                                        <h3 class="font-display text-xl font-semibold text-hotel-dark mb-1">
                                            {{ $reservation->room->name }}
                                        </h3>
                                        <p class="text-gray-500 text-sm">
                                            Reservasi #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </div>
                                    <div class="mt-2 md:mt-0">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            @if($reservation->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($reservation->status == 'confirmed') bg-green-100 text-green-800
                                            @elseif($reservation->status == 'cancelled') bg-red-100 text-red-800
                                            @else bg-blue-100 text-blue-800
                                            @endif">
                                            @if($reservation->status == 'pending')
                                                <i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi
                                            @elseif($reservation->status == 'confirmed')
                                                <i class="fas fa-check mr-1"></i> Dikonfirmasi
                                            @elseif($reservation->status == 'cancelled')
                                                <i class="fas fa-times mr-1"></i> Dibatalkan
                                            @else
                                                <i class="fas fa-check-double mr-1"></i> Selesai
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                    <div>
                                        <p class="text-gray-500 text-sm">Check-in</p>
                                        <p class="font-semibold text-hotel-dark">{{ $reservation->check_in->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Check-out</p>
                                        <p class="font-semibold text-hotel-dark">{{ $reservation->check_out->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Durasi</p>
                                        <p class="font-semibold text-hotel-dark">{{ $reservation->nights }} Malam</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Tamu</p>
                                        <p class="font-semibold text-hotel-dark">{{ $reservation->guests }} Orang</p>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between pt-4 border-t">
                                    <div>
                                        <span class="text-gray-500 text-sm">Total:</span>
                                        <span class="text-2xl font-bold text-hotel-gold ml-2">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex gap-2 mt-4 md:mt-0">
                                        <a href="{{ route('reservations.show', $reservation) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                        @if($reservation->status == 'pending')
                                            <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition">
                                                    <i class="fas fa-times mr-1"></i> Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $reservations->links() }}
            </div>
        @else
            <div class="text-center py-16 bg-white rounded-lg shadow">
                <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada reservasi</h3>
                <p class="text-gray-500 mb-6">Anda belum melakukan reservasi kamar</p>
                <a href="{{ route('rooms.index') }}" class="inline-flex items-center bg-hotel-gold text-white px-6 py-3 rounded-md hover:bg-yellow-600 transition">
                    <i class="fas fa-search mr-2"></i> Cari Kamar
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
