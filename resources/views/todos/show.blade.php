@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-blue-50 border-b">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $todo->title }}</h1>
                        <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600">
                            <span>Dibuat {{ $todo->created_at?->format('d M Y, H:i') }}</span>
                            <span class="text-gray-400">•</span>
                            <span class="px-2 py-1 text-xs font-medium rounded {{ $todo->is_completed ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $todo->is_completed ? '✓ Selesai' : '⏳ Proses' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('todos.edit', $todo) }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Edit
                        </a>
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Hapus todo ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                @if ($todo->description)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $todo->description }}</p>
                    </div>
                @else
                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                        <p class="text-gray-500">Tidak ada deskripsi</p>
                    </div>
                @endif

                <div class="flex items-center justify-between text-sm text-gray-600 border-t pt-4">
                    <span>Terakhir diperbarui {{ $todo->updated_at?->diffForHumans() }}</span>
                    <a href="{{ route('todos.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        ← Kembali ke daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
