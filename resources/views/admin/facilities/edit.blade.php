@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('page-title', 'Edit Fasilitas')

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
        
        <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Fasilitas <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $facility->name) }}" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="description" id="description" rows="4" required class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">{{ old('description', $facility->description) }}</textarea>
                </div>
                
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (Font Awesome)</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $facility->icon) }}" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold" placeholder="Contoh: swimming-pool, utensils, spa">
                </div>
                
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Foto Fasilitas</label>
                    @if($facility->image)
                        <div class="mb-2">
                            <img src="{{ Storage::url($facility->image) }}" alt="{{ $facility->name }}" class="w-32 h-24 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-hotel-gold focus:border-hotel-gold">
                    <p class="text-gray-500 text-xs mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                </div>
                
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-hotel-gold focus:ring-hotel-gold" {{ old('is_active', $facility->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Fasilitas aktif</span>
                    </label>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="bg-hotel-gold text-white px-6 py-2 rounded-md hover:bg-yellow-600 transition">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                    <a href="{{ route('admin.facilities.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
