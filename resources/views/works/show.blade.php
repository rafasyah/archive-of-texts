<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100">
                {{ $work->title }}
            </h2>
            @if(auth()->check() && auth()->id() === $work->user_id)
                <div class="flex space-x-2">
                    <a href="{{ route('works.edit', $work) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold tracking-wide transition" style="border-radius:0;">Edit</a>
                    <form method="POST" action="{{ route('works.destroy', $work) }}" onsubmit="return confirm('Delete this work and all its chapters and images?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold tracking-wide transition" style="border-radius:0;">Delete</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 overflow-hidden shadow-2xl border border-gray-200 dark:border-gray-700 rounded-xl">
                <div class="p-10 text-gray-900 dark:text-gray-100 space-y-12">

                    <!-- Header Info -->
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 p-8 rounded-xl border border-blue-200 dark:border-blue-800">
                        <h3 class="text-4xl font-bold mb-3 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ $work->title }}</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-lg mb-6">
                            by <span class="font-semibold text-gray-800 dark:text-gray-100">{{ $work->user->name }}</span>
                            • Published {{ $work->created_at->format('M j, Y') }}
                        </p>

                        @if($work->summary)
                            <p class="text-xl leading-relaxed text-gray-800 dark:text-gray-200 border-l-4 border-gradient-to-r from-blue-500 to-purple-500 pl-6 italic">
                                "{{ $work->summary }}"
                            </p>
                        @endif
                    </div>

                    <!-- Tags + Status -->
                    <div class="flex flex-wrap gap-3">
                        <span class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 text-sm font-bold uppercase rounded-full shadow-lg">{{ ucfirst($work->status) }}</span>
                        @if($work->language)
                            <span class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 text-sm font-bold uppercase rounded-full shadow-lg">{{ $work->language }}</span>
                        @endif
                        @foreach($work->tags as $tag)
                            <span class="bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900 dark:to-pink-900 text-purple-800 dark:text-purple-200 px-4 py-2 text-sm font-semibold rounded-full shadow-md border border-purple-300 dark:border-purple-600">#{{ $tag->name }}</span>
                        @endforeach
                    </div>

                    <!-- Reusable collapsible component -->
                    @php
                        $sections = [
                            ['id' => 'illustrations', 'title' => 'Illustrations', 'count' => $work->images->count()],
                            ['id' => 'chapters', 'title' => 'Chapters', 'count' => $work->chapters->count()],
                            ['id' => 'comments', 'title' => 'Comments', 'count' => $work->comments->count()],
                        ];
                    @endphp

                    @foreach($sections as $section)
                        <div class="border-t dark:border-gray-700 pt-6">
                            <button type="button"
                                class="flex justify-between items-center w-full px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 hover:from-blue-50 hover:to-purple-50 dark:hover:from-blue-900/30 dark:hover:to-purple-900/30 transition-all duration-300 font-bold text-lg shadow-md hover:shadow-lg rounded-xl border border-gray-200 dark:border-gray-600"
                                data-toggle="{{ $section['id'] }}-content">
                                <span class="flex items-center gap-2">
                                    <span class="text-2xl">{{ $section['id'] === 'illustrations' ? '🖼️' : ($section['id'] === 'chapters' ? '📖' : '💬') }}</span>
                                    {{ $section['title'] }} ({{ $section['count'] }})
                                </span>
                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-300 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div id="{{ $section['id'] }}-content"
                                class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out mt-4">
                                <div class="p-6 border-l-4 border-gradient-to-b from-blue-400 to-purple-400 bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 space-y-6 rounded-xl shadow-inner">
                                    
                                    @if($section['id'] === 'illustrations')
                                        @if(auth()->check() && auth()->id() === $work->user_id)
                                            <a href="{{ route('images.create', ['work_id' => $work->id]) }}"
                                               class="bg-green-600 hover:bg-green-700 text-white text-sm px-3 py-1 font-semibold" style="border-radius:0;">Add Illustration</a>
                                        @endif

                                        @if($work->images->count() > 0)
                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                                @foreach($work->images as $image)
                                                    <div class="relative border-2 border-gray-200 dark:border-gray-600 bg-gradient-to-br from-white to-gray-50 dark:from-gray-700 dark:to-gray-800 p-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                                        <img src="{{ asset('storage/'.$image->image_url) }}" alt="{{ $image->caption ?? 'Image' }}" class="w-full h-48 object-cover rounded-lg">
                                                        @if($image->caption)
                                                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-3 font-medium">{{ $image->caption }}</p>
                                                        @endif
                                                        @if(auth()->check() && auth()->id() === $work->user_id)
                                                            <form method="POST" action="{{ route('images.destroy', $image) }}" class="absolute top-3 right-3" onsubmit="return confirm('Delete this image?')">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-full shadow-md hover:shadow-lg transition-all duration-200">×</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-gray-500 dark:text-gray-400 italic text-lg">No illustrations yet. Add some visual inspiration!</p>
                                        @endif

                                    @elseif($section['id'] === 'chapters')
                                        @if(auth()->check() && auth()->id() === $work->user_id)
                                            <a href="{{ route('chapters.create', ['work_id' => $work->id]) }}"
                                               class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1 font-semibold" style="border-radius:0;">Add Chapter</a>
                                        @endif

                                        @forelse($work->chapters->sortBy('chapter_number') as $chapter)
                                            <div class="border-2 border-gray-200 dark:border-gray-600 bg-gradient-to-r from-white to-blue-50 dark:from-gray-700 dark:to-blue-900/20 p-4 hover:from-blue-100 hover:to-purple-100 dark:hover:from-blue-800/30 dark:hover:to-purple-800/30 transition-all duration-300 rounded-xl shadow-md hover:shadow-lg transform hover:scale-102">
                                                <a href="{{ route('chapters.show', $chapter) }}" class="text-blue-600 dark:text-blue-400 font-bold text-lg hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200">
                                                    {{ $chapter->title }}
                                                </a>
                                                <span class="text-sm text-gray-600 dark:text-gray-400 ml-3 bg-gray-200 dark:bg-gray-600 px-2 py-1 rounded-full">Chapter {{ $chapter->chapter_number }}</span>
                                            </div>
                                        @empty
                                            <p class="text-gray-500 dark:text-gray-400 italic text-lg">No chapters yet. Start writing your story!</p>
                                        @endforelse

                                    @elseif($section['id'] === 'comments')
                                        @if(auth()->check())
                                            <form method="POST" action="{{ route('comments.store') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border-2 border-gray-200 dark:border-gray-600">
                                                @csrf
                                                <input type="hidden" name="work_id" value="{{ $work->id }}">
                                                <textarea name="content" rows="4" placeholder="Share your thoughts about this story..."
                                                          class="w-full p-4 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-inner transition-all duration-200"
                                                          required></textarea>
                                                <button type="submit" class="mt-4 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 text-base font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">Post Comment</button>
                                            </form>
                                        @endif

                                        @forelse($work->comments->sortByDesc('created_at') as $comment)
                                            <div class="border-2 border-gray-200 dark:border-gray-600 bg-gradient-to-r from-white to-gray-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                                                <div class="flex justify-between items-start mb-3">
                                                    <span class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ $comment->user->name }}</span>
                                                    <span class="text-sm text-gray-500 dark:text-gray-400 bg-gray-200 dark:bg-gray-600 px-2 py-1 rounded-full">{{ $comment->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-base text-gray-700 dark:text-gray-300 leading-relaxed">{{ $comment->content }}</p>
                                            </div>
                                        @empty
                                            <p class="text-gray-500 dark:text-gray-400 italic text-lg">No comments yet. Be the first to share your thoughts!</p>
                                        @endforelse
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-toggle]').forEach(button => {
                button.addEventListener('click', () => {
                    const content = document.getElementById(button.dataset.toggle);
                    const icon = button.querySelector('svg');
                    const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';
                    if (isOpen) {
                        content.style.maxHeight = '0px';
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        content.style.maxHeight = content.scrollHeight + 'px';
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });
        });
    </script>
</x-app-layout>
