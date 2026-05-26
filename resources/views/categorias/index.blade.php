<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Categorias') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('categorias.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white dark:text-white-600 uppercase tracking-widest hover:bg-blue-700 dark:hover:bg-blue-300 transition shadow-sm hover:shadow-md">
                    Adicione uma nova categoria
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="min-w-full border-collapse border border-gray-300 dark:border-gray-700">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                <th class="border border-gray-300 dark:border-gray-600 px-6 py-3 text-left font-semibold">Nome</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-6 py-3 text-left font-semibold">Editar</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-6 py-3 text-left font-semibold">Deletar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $categoria)
                                <tr>
                                    <td class="border border-gray-300 dark:border-gray-700 px-6 py-3">{{ $categoria->name }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-6 py-3">
                                        <a href="{{ route('categorias.edit', $categoria) }}" class="text-sm font-semibold text-yellow-500 dark:text-yellow-400 hover:text-yellow-600 transition-colors">Editar</a>
                                    </td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-6 py-3">
                                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este post?')" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-900">
                                                Deletar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>