@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6 pb-6 border-b">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ $contact->subject ?? 'Tanpa Subjek' }}</h2>
                @if($contact->is_read)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check mr-1"></i> Dibaca
                    </span>
                @endif
            </div>
            <div class="flex items-center text-sm text-gray-500">
                <span>Dari: <strong>{{ $contact->name }}</strong> ({{ $contact->email }})</span>
            </div>
            <div class="text-sm text-gray-400">
                {{ $contact->created_at->format('d M Y H:i') }}
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Pesan:</h3>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-700 whitespace-pre-wrap">{{ $contact->message }}</div>
        </div>
        
        <div class="flex gap-4">
            <a href="{{ route('admin.contacts.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="bg-hotel-gold text-white px-6 py-2 rounded-md hover:bg-yellow-600 transition">
                <i class="fas fa-reply mr-2"></i> Balas via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')" class="ml-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-md hover:bg-red-600 transition">
                    <i class="fas fa-trash mr-2"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
