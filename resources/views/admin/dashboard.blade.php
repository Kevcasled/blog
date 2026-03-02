<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-indigo-600">{{ $stats['posts'] }}</div>
                    <div class="text-gray-500 mt-1">Posts</div>
                    <a href="{{ route('admin.posts.index') }}" class="text-indigo-600 text-sm hover:underline mt-2 inline-block">Ver todos &rarr;</a>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-green-600">{{ $stats['users'] }}</div>
                    <div class="text-gray-500 mt-1">Usuarios</div>
                    <a href="{{ route('admin.users.index') }}" class="text-green-600 text-sm hover:underline mt-2 inline-block">Ver todos &rarr;</a>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-yellow-600">{{ $stats['comments'] }}</div>
                    <div class="text-gray-500 mt-1">Comentarios</div>
                    <a href="{{ route('admin.comments.index') }}" class="text-yellow-600 text-sm hover:underline mt-2 inline-block">Ver todos &rarr;</a>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-purple-600">{{ $stats['categories'] }}</div>
                    <div class="text-gray-500 mt-1">Categorías</div>
                    <a href="{{ route('admin.categories.index') }}" class="text-purple-600 text-sm hover:underline mt-2 inline-block">Ver todas &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
