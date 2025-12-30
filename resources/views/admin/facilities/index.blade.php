@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('page-title', 'Kelola Fasilitas')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Kelola semua fasilitas hotel</p>
    <a href="{{ route('admin.facilities.create') }}" class="bg-hotel-gold text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
        <i class="fas fa-plus mr-2"></i> Tambah Fasilitas
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fasilitas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($facilities as $facility)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-16 h-12 bg-cover bg-center rounded" style="background-image: url('{{ $facility->image ? Storage::url($facility->image) : 'https://via.placeholder.com/100x75' }}');"></div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $facility->name }}</div>
                                @if($facility->icon)
                                    <div class="text-sm text-gray-500"><i class="fas fa-{{ $facility->icon }} mr-1"></i>{{ $facility->icon }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ Str::limit($facility->description, 80) }}
                    </td>
                    <td class="px-6 py-4">
                        @if($facility->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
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
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        Belum ada fasilitas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $facilities->links() }}
</div>
@endsection
