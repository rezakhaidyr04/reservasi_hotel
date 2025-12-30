@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-bed text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total Kamar</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_rooms'] }}</p>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-green-600">{{ $stats['available_rooms'] }} tersedia</span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total Reservasi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_reservations'] }}</p>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-yellow-600">{{ $stats['pending_reservations'] }} pending</span>
            <span class="text-green-600 ml-2">{{ $stats['confirmed_reservations'] }} confirmed</span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total Pendapatan</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="mt-4 text-sm text-gray-500">
            Dari reservasi terkonfirmasi
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Total User</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
            </div>
        </div>
        <div class="mt-4 text-sm">
            <span class="text-red-600">{{ $stats['unread_contacts'] }} pesan belum dibaca</span>
        </div>
    </div>
</div>

<!-- Recent Reservations -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Reservasi Terbaru</h2>
            <a href="{{ route('admin.reservations.index') }}" class="text-hotel-gold hover:underline text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tamu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentReservations as $reservation)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">#{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $reservation->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $reservation->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $reservation->room->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $reservation->check_in->format('d M') }} - {{ $reservation->check_out->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($reservation->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($reservation->status == 'confirmed') bg-green-100 text-green-800
                                @elseif($reservation->status == 'cancelled') bg-red-100 text-red-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-hotel-gold hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            Belum ada reservasi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
