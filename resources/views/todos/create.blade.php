@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-green-50 border-b flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Tambah Todo Baru</h1>
                    <p class="text-sm text-gray-600">Tulis tugas yang ingin Anda selesaikan</p>
                </div>
                <a href="{{ route('todos.index') }}" class="px-3 py-1.5 text-sm text-gray-600 hover:text-gray-800 border rounded-lg hover:bg-gray-50 transition">
                    Kembali
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @include('todos._form')

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                            Simpan Todo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
