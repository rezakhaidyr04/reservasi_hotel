@extends('layouts.admin')

@section('title', 'Edit Kamar')
@section('page-title', 'Edit Kamar')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Kamar <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $room->name) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="description" id="description" rows="4" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">{{ old('description', $room->description) }}</textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga per Malam (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" id="price" value="{{ old('price', $room->price) }}" required min="0" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    </div>
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">Kapasitas (Tamu) <span class="text-red-500">*</span></label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $room->capacity) }}" required min="1" max="10" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    </div>
                </div>
                
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Foto Kamar</label>
                    @if($room->image)
                        <div class="mb-2">
                            <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-32 h-24 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    <p class="text-gray-500 text-xs mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas Kamar</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach(['AC', 'TV', 'WiFi', 'Minibar', 'Bathtub', 'Balkon', 'Safe Box', 'Coffee Maker'] as $facility)
                            <label class="flex items-center">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}" class="rounded border-gray-300 text-hotel-gold focus:ring-hotel-gold" {{ in_array($facility, old('facilities', $room->facilities ?? [])) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600">{{ $facility }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_available" value="1" class="rounded border-gray-300 text-hotel-gold focus:ring-hotel-gold" {{ old('is_available', $room->is_available) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Kamar tersedia untuk reservasi</span>
                    </label>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="bg-hotel-gold text-white px-6 py-2 rounded-md hover:bg-yellow-600 transition">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                    <a href="{{ route('admin.rooms.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
