<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form method="POST" action="{{ route('post.update', $post->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Título -->
                        <div class="mb-4">
                            <label for="title" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Título:
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" 
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <!-- Descrição -->
                        <div class="mb-6">
                            <label for="text" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Conteúdo:
                            </label>
                            <textarea name="text" id="text" rows="8" 
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('text', $post->text) }}</textarea>
                        </div>

                        <div class="mb-4">
                            @if($post->image)
                                <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-100 dark:border-gray-700/50 inline-block">
                                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-2">Imagem atual:</p>
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="max-h-40 rounded-lg shadow-sm">
                                </div>
                            @endif

                            <div class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                <label for="image">Substituir Imagem:</label>
                            </div>

                            <div class="mt-1 flex items-center">
                                <input type="file" name="image" id="image" accept="image/*" 
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400 cursor-pointer
                                        file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-md
                                        file:text-xs file:font-semibold file:uppercase file:tracking-widest
                                        file:bg-gray-800 file:text-white 
                                        hover:file:bg-gray-700 
                                        dark:file:bg-gray-200 dark:file:text-gray-800 
                                        dark:hover:file:bg-gray-300
                                        file:transition file:ease-in-out file:duration-150 file:cursor-pointer"> 
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">PNG, JPG, GIF até 2MB (deixe em branco para não alterar)</p>
                            
                            <img id="preview" class="mt-4 max-h-64 rounded-lg shadow-sm" style="display:none;" alt="Preview">
                        </div>

                        <!-- Categoria -->
                        <div class="mb-4">
                            <label for="categorias_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Categoria:
                            </label>

                            <select name="categorias_id" id="categorias_id" required
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categorias_id', $post->categorias_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-gray-300 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Salvar Alterações
                            </button>
                            
                            <a href="{{ route('post.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest transition">
                                Cancelar
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>