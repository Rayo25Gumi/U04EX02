<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Editar tasca</h1>

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <label>Nom</label>
            <input name="name" value="{{ $task->name }}" class="border w-full p-2 mb-3">

            <label>Comentari</label>
            <textarea name="comment" class="border w-full p-2 mb-3">{{ $task->comment }}</textarea>

            <label>Categoria</label>
            <select name="categoria_id" class="border w-full p-2 mb-3">
                <option value="">Sense categoria</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" @if($task->categoria_id == $c->id) selected @endif>
                    {{ $c->name }}
                </option>
                @endforeach
            </select>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">Actualitzar</button>
        </form>
    </div>
</x-app-layout>