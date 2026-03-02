<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @if($post->image_path)
                    <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}" class="w-full h-64 object-cover">
                @endif

                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            @if($post->category)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $post->category->name }}</span>
                            @endif
                            <span>Por {{ $post->user->name }}</span>
                            <span>{{ $post->created_at->format('d/m/Y') }}</span>
                        </div>

                        @auth
                            @can('update', $post)
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:text-blue-800 text-sm">Editar</a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('¿Eliminar este post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Eliminar</button>
                                    </form>
                                </div>
                            @endcan
                        @endauth
                    </div>

                    <div class="prose max-w-none">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>

            {{-- Sección de comentarios --}}
            <div class="mt-8 bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Comentarios ({{ $post->comments->count() }})</h3>

                @foreach($post->comments as $comment)
                    <div class="border-b border-gray-200 py-4 last:border-0">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm">
                                <span class="font-semibold">{{ $comment->user->name }}</span>
                                <span class="text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            @auth
                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('¿Eliminar comentario?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Eliminar</button>
                                    </form>
                                @endcan
                            @endauth
                        </div>
                        <p class="text-gray-700">{{ $comment->text }}</p>
                    </div>
                @endforeach

                @auth
                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-6">
                        @csrf
                        <div class="mb-4">
                            <label for="text" class="block text-sm font-medium text-gray-700 mb-1">Añadir comentario</label>
                            <textarea name="text" id="text" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('text') }}</textarea>
                            @error('text')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            Comentar
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-gray-500 text-sm">
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Inicia sesión</a> para comentar.
                    </p>
                @endauth
            </div>

            <div class="mt-4">
                <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:underline">&larr; Volver al blog</a>
            </div>
        </div>
    </div>
</x-app-layout>
