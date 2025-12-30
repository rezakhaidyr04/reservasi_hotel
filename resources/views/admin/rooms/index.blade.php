@extends('layouts.admin')

@section('title', 'Kelola Kamar')
@section('page-title', 'Kelola Kamar')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Kelola semua kamar hotel</p>
    <a href="{{ route('admin.rooms.create') }}" class="bg-hotel-gold text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
        <i class="fas fa-plus mr-2"></i> Tambah Kamar
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kapasitas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($rooms as $room)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-16 h-12 bg-cover bg-center rounded" style="background-image: url('{{ $room->image ? Storage::url($room->image) : 'https://via.placeholder.com/100x75' }}');"></div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $room->name }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($room->description, 50) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        Rp {{ number_format($room->price, 0, ',', '.') }}/malam
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        {{ $room->capacity }} tamu
                    </td>
                    <td class="px-6 py-4">
                        @if($room->is_available)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Tidak Tersedia
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        Belum ada kamar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $rooms->links() }}
</div>
@endsection
