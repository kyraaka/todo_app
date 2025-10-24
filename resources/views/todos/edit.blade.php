@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-orange-50 border-b flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Todo</h1>
                    <p class="text-sm text-gray-600">Sesuaikan rencana Anda</p>
                </div>
                <a href="{{ route('todos.show', $todo) }}" class="px-3 py-1.5 text-sm text-gray-600 hover:text-gray-800 border rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @include('todos._form')

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-6 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
