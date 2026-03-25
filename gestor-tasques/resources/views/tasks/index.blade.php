<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Les meves tasques</h1>

        <a href="{{ route('tasks.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Nova tasca
        </a>

        @if(session('success'))
        <p class="mt-4 text-green-600">{{ session('success') }}</p>
        @endif

        <table class="w-full mt-5 border">
            <tr class="bg-gray-100">
                <th class="p-2">Nom</th>
                <td class="p-2">{{ $task->categoria->name ?? 'Sense categoria' }}</td>
                <th class="p-2">Comentari</th>
                <th class="p-2">Accions</th>
            </tr>

            @foreach($tasks as $task)
            <tr>
                <td class="p-2">{{ $task->name }}</td>
                <td class="p-2">{{ $task->category }}</td>
                <td class="p-2">{{ $task->comment }}</td>
                <td class="p-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600">Editar</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>