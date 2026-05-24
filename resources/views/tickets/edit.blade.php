<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Ticket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('tickets.update', $ticket) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                        <input type="text" name="title" value="{{ $ticket->title }}" class="border-gray-300 rounded-md shadow-sm w-full" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                        <textarea name="description" rows="4" class="border-gray-300 rounded-md shadow-sm w-full" required>{{ $ticket->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Categorías</label>
                        <div class="flex space-x-4">
                            @foreach($categories as $category)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                    {{ $ticket->categories->contains($category->id) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <span class="ml-2 text-gray-700">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                        <select name="status" class="border-gray-300 rounded-md shadow-sm w-full">
                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Abierto</option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En Progreso</option>
                            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resuelto</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioridad</label>
                        <select name="priority" class="border-gray-300 rounded-md shadow-sm w-full">
                            <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Baja</option>
                            <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Media</option>
                            <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reemplazar evidencia (Opcional)</label>
                        @if($ticket->attachment)
                            <p class="text-sm text-green-600 mb-2">📁 <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="underline">Ver archivo actual</a></p>
                        @endif
                        <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700">
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 hover:underline mt-2">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 rounded-md font-semibold text-xs text-white uppercase hover:bg-indigo-700">Actualizar Ticket</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>