@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi #' . str_pad($reservation->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-4xl">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Reservation Info -->
        <div class="md:col-span-2 space-y-6">
            <!-- Guest Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-user text-hotel-gold mr-2"></i>Informasi Tamu</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Nama</p>
                        <p class="font-medium">{{ $reservation->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email</p>
                        <p class="font-medium">{{ $reservation->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Telepon</p>
                        <p class="font-medium">{{ $reservation->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Jumlah Tamu</p>
                        <p class="font-medium">{{ $reservation->guests }} orang</p>
                    </div>
                </div>
                @if($reservation->special_requests)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-gray-500 text-sm">Permintaan Khusus</p>
                        <p class="font-medium">{{ $reservation->special_requests }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Room Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-bed text-hotel-gold mr-2"></i>Informasi Kamar</h3>
                <div class="flex items-start">
                    <div class="w-24 h-20 bg-cover bg-center rounded" style="background-image: url('{{ $reservation->room->image ? Storage::url($reservation->room->image) : 'https://via.placeholder.com/100x80' }}');"></div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-900">{{ $reservation->room->name }}</p>
                        <p class="text-gray-500 text-sm">Kapasitas: {{ $reservation->room->capacity }} tamu</p>
                        <p class="text-hotel-gold font-semibold">Rp {{ number_format($reservation->room->price, 0, ',', '.') }}/malam</p>
                    </div>
                </div>
            </div>
            
            <!-- Reservation Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-calendar-alt text-hotel-gold mr-2"></i>Detail Reservasi</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Check-in</p>
                        <p class="font-medium">{{ $reservation->check_in->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">14:00 WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Check-out</p>
                        <p class="font-medium">{{ $reservation->check_out->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">12:00 WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Durasi</p>
                        <p class="font-medium">{{ $reservation->nights }} malam</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Reservasi</p>
                        <p class="font-medium">{{ $reservation->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Status</h3>
                <form action="{{ route('admin.reservations.updateStatus', $reservation) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="w-full border border-gray-300 rounded-md px-4 py-2 mb-4">
                        <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <button type="submit" class="w-full bg-hotel-gold text-white py-2 rounded-md hover:bg-yellow-600 transition">
                        Update Status
                    </button>
                </form>
            </div>
            
            <!-- Payment Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Pembayaran</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga/malam</span>
                        <span>Rp {{ number_format($reservation->room->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jumlah malam</span>
                        <span>× {{ $reservation->nights }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t font-bold">
                        <span>Total</span>
                        <span class="text-hotel-gold">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Aksi</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.reservations.index') }}" class="block w-full text-center bg-gray-200 text-gray-700 py-2 rounded-md hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-md hover:bg-red-600 transition">
                            <i class="fas fa-trash mr-1"></i> Hapus Reservasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
