@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-600 hover:text-gray-800 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Detail User</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap pengguna</p>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-6 bg-blue-50 border-b">
                <div class="flex items-center gap-4">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-md">
                    @else
                        <div class="w-20 h-20 rounded-full bg-blue-600 flex items-center justify-center border-4 border-white shadow-md">
                            <span class="text-3xl font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                        <p class="text-gray-600">{{ $user->email }}</p>
                        @if($user->id === auth()->id())
                            <span class="inline-block mt-1 px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded">Akun Anda</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Nama Lengkap</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->email }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Bergabung Sejak</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Terakhir Diupdate</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->updated_at->format('d M Y, H:i') }}</p>
                        <p class="text-sm text-gray-500">{{ $user->updated_at->diffForHumans() }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Total Todo</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->todos()->count() }} tugas</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Todo Selesai</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $user->todos()->where('completed', true)->count() }} tugas</p>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <a href="{{ route('users.edit', $user) }}" class="flex-1 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium transition text-center">
                        Edit User
                    </a>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition">
                                Hapus User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
