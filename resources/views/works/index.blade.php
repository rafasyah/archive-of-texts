<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Works') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gradient-to-br from-white to-blue-50 dark:from-gray-800 dark:to-blue-900/20 shadow-2xl rounded-2xl overflow-hidden border-2 border-gray-200 dark:border-gray-700">
                <div class="p-8 text-gray-900 dark:text-gray-100">

                    <!-- Search Toggle Button -->
                    <div class="mb-8">
                        <button
                            type="button"
                            id="search-toggle"
                            class="flex items-center bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <span id="search-toggle-text" class="text-lg">🔍 Show Search & Filters</span>
                            <svg id="search-toggle-icon" class="w-5 h-5 ml-3 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Search and Filter Form -->
                    <form
                        method="GET"
                        action="{{ route('works.index') }}"
                        id="search-form"
                        class="hidden bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-700 dark:to-purple-900/20 p-6 rounded-xl shadow-inner transition-all duration-500 mb-8 border-2 border-blue-200 dark:border-purple-700">

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Search Input -->
                            <div>
                                <x-input-label for="search" :value="__('Search')" />
                                <x-text-input id="search" class="block mt-1 w-full" type="text" name="search"
                                    :value="request('search')" placeholder="Title, summary, or author" />
                            </div>

                            <!-- Tags Filter -->
                            <div>
                                <x-input-label for="tags" :value="__('Tags')" />
                                <select id="tags" name="tags[]" multiple
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md shadow-sm">
                                    @foreach($availableTags as $tag)
                                        <option value="{{ $tag }}" {{ in_array($tag, request('tags', [])) ? 'selected' : '' }}>{{ $tag }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <x-input-label for="status" :value="__('Status')" />
                                <select id="status" name="status"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md shadow-sm">
                                    <option value="">All Status</option>
                                    <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="hiatus" {{ request('status') == 'hiatus' ? 'selected' : '' }}>Hiatus</option>
                                </select>
                            </div>

                            <!-- Language Filter -->
                            <div>
                                <x-input-label for="language" :value="__('Language')" />
                                <x-text-input id="language" class="block mt-1 w-full" type="text" name="language"
                                    :value="request('language')" placeholder="e.g., English, Spanish" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <div class="flex space-x-3">
                                <x-primary-button class="px-6 py-3 bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                    {{ __('🔍 Search') }}
                                </x-primary-button>
                                <a href="{{ route('works.index') }}"
                                    class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                    {{ __('🗑️ Clear Filters') }}
                                </a>
                            </div>
                            <a href="{{ route('works.create') }}"
                                class="bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                ✨ Create New Work
                            </a>
                        </div>
                    </form>

                    <!-- JavaScript for toggle functionality -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const toggleBtn = document.getElementById('search-toggle');
                            const form = document.getElementById('search-form');
                            const text = document.getElementById('search-toggle-text');
                            const icon = document.getElementById('search-toggle-icon');
                            const urlParams = new URLSearchParams(window.location.search);
                            const hasFilters = ['search', 'tags', 'status', 'language'].some(param => urlParams.has(param));

                            if (hasFilters) {
                                form.classList.remove('hidden');
                                text.textContent = 'Hide Search & Filters';
                                icon.classList.add('rotate-180');
                            }

                            toggleBtn.addEventListener('click', () => {
                                form.classList.toggle('hidden');
                                icon.classList.toggle('rotate-180');
                                text.textContent = form.classList.contains('hidden')
                                    ? 'Show Search & Filters'
                                    : 'Hide Search & Filters';
                            });
                        });
                    </script>

                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">
                            @if(request('search') || request('tags') || request('status') || request('language'))
                                Search Results
                            @else
                                All Works
                            @endif
                            @if($works->total() > 0)
                                ({{ $works->total() }})
                            @endif
                        </h3>
                    </div>

                    <!-- Works List -->
                    @if($works->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($works as $work)
                                <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border-2 border-gray-200 dark:border-gray-600">
                                    <h4 class="font-bold text-xl mb-3">
                                        <a href="{{ route('works.show', $work) }}" class="text-blue-600 hover:text-purple-600 dark:text-blue-400 dark:hover:text-purple-400 transition-colors duration-200">
                                            📖 {{ $work->title }}
                                        </a>
                                    </h4>
                                    <p class="text-base text-gray-600 dark:text-gray-400 mb-3 font-medium">
                                        by {{ $work->user->name }}
                                    </p>
                                    @if($work->summary)
                                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-4 italic leading-relaxed">{{ Str::limit($work->summary, 120) }}</p>
                                    @endif
                                    <div class="flex justify-between items-center text-sm mb-4">
                                        <span class="px-3 py-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full font-semibold capitalize shadow-md">
                                            {{ $work->status }}
                                        </span>
                                        <span class="text-gray-600 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 px-3 py-1 rounded-full font-medium">{{ $work->chapters->count() }} chapters</span>
                                    </div>
                                    @if($work->tags->count() > 0)
                                        <div class="flex flex-wrap gap-2 mt-3">
                                            @foreach($work->tags as $tag)
                                                <span class="bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900 dark:to-pink-900 text-purple-800 dark:text-purple-200 px-3 py-1 text-sm rounded-full font-medium shadow-sm">
                                                    #{{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $works->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">📚</div>
                            <p class="text-xl text-gray-500 dark:text-gray-400 mb-4">
                                No works found matching your criteria.
                            </p>
                            <a href="{{ route('works.create') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                ✨ Create the First Story!
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
