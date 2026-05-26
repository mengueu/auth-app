<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Meus Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-end mb-6">
                <a href="{{ route('post.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white dark:text-white-600 uppercase tracking-widest hover:bg-blue-700 dark:hover:bg-blue-300 transition shadow-sm hover:shadow-md">
                    Novo Post
                </a>
            </div>

            @if($posts->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                    Nenhum post encontrado. Que tal escrever o primeiro?
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    @foreach($posts as $post)
                        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700/70 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 p-6 flex flex-col justify-between">
                            <!-- Mostrar imagem -->
                            @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover rounded-lg mb-4">
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                    <span class="text-gray-500">Sem imagem</span>
                                </div>
                            @endif
                            <div>
                                <div class="mb-3">
                                    <span class="inline-block px-6 py-1 text-xs font-semibold text-white bg-blue-600 rounded-full">
                                        @foreach ($categorias as $categoria)
                                            @if($categoria->id == $post->categorias_id)
                                                {{ $categoria->name }}
                                            @endif
                                        @endforeach
                                    </span>
                                </div>

                                <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-4">
                                    {{ $post->title }}
                                </h3>

                                <div class="text-gray-600 dark:text-gray-300 text-sm">
                                    {{ $post->text }}
                                </div>
                            </div>

                            <div class="flex items-center justify-end border-t border-gray-100 dark:border-gray-700 pt-4 mt-6 gap-4">
                                
                                <a href="{{ route('post.edit', $post->id) }}" class="text-sm font-semibold text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 transition-colors">
                                    Editar
                                </a>
                                
                                <form method="POST" action="{{ route('post.destroy', $post->id) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir a categoria?')" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-900">
                                        Deletar
                                    </button>
                                </form>
                                
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </div>
</x-app-layout>