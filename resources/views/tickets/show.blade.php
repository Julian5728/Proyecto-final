<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $ticket->title }}
            </h2>
            <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 hover:underline">Volver al listado</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $ticket->priority == 'high' ? 'bg-red-100 text-red-800' : ($ticket->priority == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                        Prioridad: {{ $ticket->priority }}
                    </span>
                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                        Estado: {{ $ticket->status }}
                    </span>
                </div>
                <div class="prose max-w-none text-gray-700">
                    <p class="whitespace-pre-line">{{ $ticket->description }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>