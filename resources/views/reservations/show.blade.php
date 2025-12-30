@extends('layouts.app')

@section('title', 'Detail Reservasi')
@section('meta_description', 'Detail reservasi Anda di Grand Hotel.')

@section('content')
<!-- Page Header -->
<section class="bg-hotel-dark py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="font-display text-3xl font-bold text-white mb-2">
            Detail <span class="text-hotel-gold">Reservasi</span>
        </h1>
        <p class="text-gray-300">Reservasi #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>
</section>

<!-- Reservation Details -->
<section class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Status Banner -->
        <div class="mb-6 p-4 rounded-lg text-center
            @if($reservation->status == 'pending') bg-yellow-100 border border-yellow-300
            @elseif($reservation->status == 'confirmed') bg-green-100 border border-green-300
            @elseif($reservation->status == 'cancelled') bg-red-100 border border-red-300
            @else bg-blue-100 border border-blue-300
            @endif">
            @if($reservation->status == 'pending')
                <i class="fas fa-clock text-yellow-600 text-2xl mb-2"></i>
                <p class="font-semibold text-yellow-800">Menunggu Konfirmasi</p>
                <p class="text-yellow-700 text-sm">Reservasi Anda sedang diproses. Kami akan segera menghubungi Anda.</p>
            @elseif($reservation->status == 'confirmed')
                <i class="fas fa-check-circle text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold text-green-800">Reservasi Dikonfirmasi</p>
                <p class="text-green-700 text-sm">Selamat! Reservasi Anda telah dikonfirmasi. Sampai jumpa di Grand Hotel!</p>
            @elseif($reservation->status == 'cancelled')
                <i class="fas fa-times-circle text-red-600 text-2xl mb-2"></i>
                <p class="font-semibold text-red-800">Reservasi Dibatalkan</p>
                <p class="text-red-700 text-sm">Reservasi ini telah dibatalkan.</p>
            @else
                <i class="fas fa-check-double text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold text-blue-800">Reservasi Selesai</p>
                <p class="text-blue-700 text-sm">Terima kasih telah menginap di Grand Hotel!</p>
            @endif
        </div>
        
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Room Info -->
            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/3 h-48 md:h-auto bg-cover bg-center" style="background-image: url('{{ $reservation->room->image ? Storage::url($reservation->room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}');">
                </div>
                <div class="md:w-2/3 p-6">
                    <h2 class="font-display text-2xl font-bold text-hotel-dark mb-2">{{ $reservation->room->name }}</h2>
                    <p class="text-gray-600 mb-4">{{ Str::limit($reservation->room->description, 150) }}</p>
                    <a href="{{ route('rooms.show', $reservation->room) }}" class="text-hotel-gold hover:underline text-sm">
                        <i class="fas fa-external-link-alt mr-1"></i> Lihat Detail Kamar
                    </a>
                </div>
            </div>
            
            <!-- Reservation Info -->
            <div class="p-6 border-t">
                <h3 class="font-display text-lg font-semibold text-hotel-dark mb-4">Informasi Reservasi</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-gray-500 text-sm">Check-in</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->check_in->format('d M Y') }}</p>
                        <p class="text-gray-500 text-xs">14:00 WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Check-out</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->check_out->format('d M Y') }}</p>
                        <p class="text-gray-500 text-xs">12:00 WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Durasi</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->nights }} Malam</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Jumlah Tamu</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->guests }} Orang</p>
                    </div>
                </div>
            </div>
            
            <!-- Guest Info -->
            <div class="p-6 border-t bg-gray-50">
                <h3 class="font-display text-lg font-semibold text-hotel-dark mb-4">Informasi Tamu</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-gray-500 text-sm">Nama</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Telepon</p>
                        <p class="font-semibold text-hotel-dark">{{ $reservation->phone ?? '-' }}</p>
                    </div>
                </div>
                @if($reservation->special_requests)
                    <div class="mt-4">
                        <p class="text-gray-500 text-sm">Permintaan Khusus</p>
                        <p class="text-hotel-dark">{{ $reservation->special_requests }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Payment Summary -->
            <div class="p-6 border-t">
                <h3 class="font-display text-lg font-semibold text-hotel-dark mb-4">Rincian Pembayaran</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Harga per malam</span>
                        <span>Rp {{ number_format($reservation->room->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Jumlah malam</span>
                        <span>× {{ $reservation->nights }}</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t font-bold text-lg">
                        <span>Total</span>
                        <span class="text-hotel-gold">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="p-6 border-t bg-gray-50 flex flex-wrap gap-4">
                <a href="{{ route('reservations.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
                @if($reservation->status == 'pending')
                    <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-md hover:bg-red-600 transition">
                            <i class="fas fa-times mr-2"></i> Batalkan Reservasi
                        </button>
                    </form>
                @endif
                <div class="ml-auto flex gap-2">
                    <a href="{{ route('reservations.pdf', $reservation) }}" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                        <i class="fas fa-file-pdf mr-2"></i> Download PDF
                    </a>
                    <button onclick="window.print()" class="bg-hotel-gold text-white px-6 py-2 rounded-md hover:bg-yellow-600 transition">
                        <i class="fas fa-print mr-2"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
