<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $chapter->title }}
            </h2>
            @if(auth()->check() && auth()->id() === $chapter->work->user_id)
                <div class="flex space-x-2">
                    <a href="{{ route('chapters.edit', $chapter) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Edit Chapter
                    </a>
                    <form method="POST" action="{{ route('chapters.destroy', $chapter) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this chapter and all its illustrations?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Delete Chapter
                        </button>
                    </form>
                    <a href="{{ route('images.create', ['work_id' => $chapter->work_id, 'chapter_id' => $chapter->id]) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Add Illustration
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <nav class="text-sm mb-4">
                            <a href="{{ route('works.show', $chapter->work) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $chapter->work->title }}
                            </a>
                            <span class="mx-2">></span>
                            <span>{{ $chapter->title }}</span>
                        </nav>

                        <h3 class="text-2xl font-bold mb-2">{{ $chapter->title }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">by {{ $chapter->work->user->name }}</p>

                        @if($chapter->chapter_number)
                            <p class="text-sm text-gray-500 mb-4">Chapter {{ $chapter->chapter_number }}</p>
                        @endif
                    </div>

                    <div class="prose dark:prose-invert max-w-none mb-6">
                        {!! nl2br(e($chapter->content)) !!}
                    </div>

                    @if($chapter->images->count() > 0)
                        <div class="mb-6">
                            <h4 class="font-semibold mb-4">Illustration</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($chapter->images as $image)
                                    <div class="border dark:border-gray-600 rounded p-4 relative">
                                        <img src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $image->caption ?? 'Chapter image' }}" class="w-full h-auto rounded mb-2">
                                        @if($image->caption)
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $image->caption }}</p>
                                        @endif
                                        @if(auth()->check() && auth()->id() === $chapter->work->user_id)
                                            <form method="POST" action="{{ route('images.destroy', $image) }}" class="absolute top-2 right-2" onsubmit="return confirm('Are you sure you want to delete this illustration?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white text-xs py-1 px-2 rounded">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="border-t dark:border-gray-600 pt-6">
                        <a href="{{ route('works.show', $chapter->work) }}" class="text-blue-600 hover:text-blue-800">
                            ← Back to {{ $chapter->work->title }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>