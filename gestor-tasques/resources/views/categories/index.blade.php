<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Categories</h1>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nova categoria</a>

        <ul class="mt-5">
            @foreach($categories as $categoria)
            <li class="flex items-center gap-4 p-2 border-b">
                {{ $categoria->name }}
                <a href="{{ route('categories.edit', $categoria) }}" class="text-blue-600">Editar</a>
                <form action="{{ route('categories.destroy', $categoria) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Eliminar</button>
                </form>
            </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>