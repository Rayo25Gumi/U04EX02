<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Editar categoria</h1>
        <form method="POST" action="{{ route('categories.update', $categoria) }}">
            @csrf
            @method('PUT')
            <label>Nom categoria</label>
            <input type="text" name="name" value="{{ $categoria->name }}" class="border w-full p-2 mb-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Actualitzar</button>
        </form>
        <a href="{{ route('categories.index') }}" class="mt-4 block text-blue-600">Tornar</a>
    </div>
</x-app-layout>