<div class="space-y-1">
    <label for="title" class="text-sm font-medium text-gray-700">
        Judul
    </label>
    <input 
        type="text" 
        name="title" 
        id="title" 
        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
        placeholder="Masukkan judul tugas..."
        value="{{ old('title', $todo->title ?? '') }}" 
        required
    >
</div>

<div class="space-y-1">
    <label for="description" class="text-sm font-medium text-gray-700">
        Deskripsi <span class="text-gray-400 font-normal">(opsional)</span>
    </label>
    <textarea 
        name="description" 
        id="description" 
        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
        placeholder="Masukkan deskripsi tugas..."
        rows="4"
    >{{ old('description', $todo->description ?? '') }}</textarea>
</div>

<div class="flex items-center gap-2 p-3 rounded-lg bg-green-50 border border-green-200">
    <input 
        type="checkbox" 
        name="is_completed" 
        id="is_completed" 
        class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500" 
        value="1" 
        {{ old('is_completed', $todo->is_completed ?? false) ? 'checked' : '' }}
    >
    <label for="is_completed" class="text-sm font-medium text-gray-700 cursor-pointer">
        Tandai sebagai selesai
    </label>
</div>
