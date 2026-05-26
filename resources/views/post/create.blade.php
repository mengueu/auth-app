<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Criar Novo Post') }} 
        </h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data"> 
                        @csrf
                   
                        <!-- Título -->
                        <div class="mb-4">
                            <label for="title" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Título:
                            </label>
                            <input type="text" name="title" id="title" value="{{ 'title' }}" placeholder="Digite o título do post..."
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"> 
                        </div>

                        <!-- Descrição -->
                        <div class="mb-6">
                            <label for="text" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Conteúdo:
                            </label>
                            <textarea name="text" id="text" rows="8" placeholder="Escreva o conteúdo..."
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('text', $post->text ?? '') }}</textarea>
                        </div>

                        <!-- NOVO INPUT DE IMAGEM -->
                        <div class="mb-4">
                            <div class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                <label for="image">Imagem do Post:</label>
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
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">PNG, JPG, GIF até 2MB</p>
                            
                            <!-- Preview da Imagem -->
                            <img id="preview" class="mt-4 max-h-64 rounded-lg shadow-sm" style="display:none;" alt="Preview">
                        </div>

                        <!-- Categoria -->
                        <div class="mb-4">
                            <label for="categorias_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                Categoria:
                            </label>
                            <select name="categorias_id" id="categorias_id" required
                                class="w-full px-3 py-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="" disabled selected>Selecione uma categoria...</option>
                                
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categorias_id', $post->categorias_id ?? '') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-gray-300 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Publicar Post
                            </button>

                            <a href="{{ route('post.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest transition">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Preview de imagem
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>