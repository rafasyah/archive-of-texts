<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Work') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-800 dark:to-gray-900 overflow-hidden shadow-xl sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('works.update', $work) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <x-input-label for="title" :value="__('Title')" class="text-lg font-semibold text-gray-800 dark:text-gray-200" />
                            <x-text-input id="title" class="block mt-2 w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-lg shadow-lg transition-all duration-200" type="text" name="title" :value="old('title', $work->title)" required autofocus autocomplete="title" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2 text-red-600 dark:text-red-400" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="summary" :value="__('Summary')" class="text-lg font-semibold text-gray-800 dark:text-gray-200" />
                            <textarea id="summary" class="block mt-2 w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-lg shadow-lg transition-all duration-200" name="summary" rows="5" placeholder="Tell readers what your story is about...">{{ old('summary', $work->summary) }}</textarea>
                            <x-input-error :messages="$errors->get('summary')" class="mt-2 text-red-600 dark:text-red-400" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="language" :value="__('Language')" class="text-lg font-semibold text-gray-800 dark:text-gray-200" />
                            <x-text-input id="language" class="block mt-2 w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-lg shadow-lg transition-all duration-200" type="text" name="language" :value="old('language', $work->language)" placeholder="e.g., English, Spanish, French" />
                            <x-input-error :messages="$errors->get('language')" class="mt-2 text-red-600 dark:text-red-400" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="status" :value="__('Status')" class="text-lg font-semibold text-gray-800 dark:text-gray-200" />
                            <select id="status" name="status" class="block mt-2 w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-lg shadow-lg transition-all duration-200">
                                <option value="ongoing" {{ old('status', $work->status) == 'ongoing' ? 'selected' : '' }}>📝 Ongoing</option>
                                <option value="completed" {{ old('status', $work->status) == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                <option value="hiatus" {{ old('status', $work->status) == 'hiatus' ? 'selected' : '' }}>⏸️ Hiatus</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2 text-red-600 dark:text-red-400" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="tags" :value="__('Tags')" class="text-lg font-semibold text-gray-800 dark:text-gray-200" />
                            <div class="mt-2">
                                <input type="text" id="tag-input" class="block w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-lg shadow-lg transition-all duration-200" placeholder="Type a tag and press Enter or comma to add (e.g., romance, fantasy, mystery)" style="border-radius: 8px;">
                                <div id="tag-list" class="mt-4 flex flex-wrap gap-3">
                                    @foreach($work->tags as $tag)
                                        <span class="inline-flex items-center px-4 py-2 text-sm bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900 dark:to-pink-900 text-purple-800 dark:text-purple-200 border border-purple-300 dark:border-purple-600 rounded-full shadow-sm">
                                            #{{ $tag->name }}
                                            <button type="button" class="ml-2 text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-200 remove-tag font-bold text-lg" data-tag="{{ $tag->name }}">×</button>
                                        </span>
                                    @endforeach
                                </div>
                                <input type="hidden" name="tags" id="tags-hidden" value="{{ $work->tags->pluck('name')->join(',') }}">
                            </div>
                            <x-input-error :messages="$errors->get('tags')" class="mt-2 text-red-600 dark:text-red-400" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('works.show', $work) }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">Cancel</a>
                            <x-primary-button class="px-8 py-3 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                                {{ __('Update Work') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <!-- JavaScript for tag management -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const tagInput = document.getElementById('tag-input');
                            const tagList = document.getElementById('tag-list');
                            const tagsHidden = document.getElementById('tags-hidden');
                            let tags = @json($work->tags->pluck('name')->toArray());

                            function updateHiddenInput() {
                                tagsHidden.value = tags.join(',');
                            }

                            function addTag(tagName) {
                                if (tagName.trim() === '' || tags.includes(tagName.trim())) return;

                                const tagElement = document.createElement('span');
                                tagElement.className = 'inline-flex items-center px-4 py-2 text-sm bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900 dark:to-pink-900 text-purple-800 dark:text-purple-200 border border-purple-300 dark:border-purple-600 rounded-full shadow-sm';
                                tagElement.innerHTML = `#${tagName.trim()} <button type="button" class="ml-2 text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-200 remove-tag font-bold text-lg" data-tag="${tagName.trim()}">×</button>`;

                                tagList.appendChild(tagElement);
                                tags.push(tagName.trim());
                                updateHiddenInput();
                            }

                            function removeTag(tagName) {
                                tags = tags.filter(tag => tag !== tagName);
                                updateHiddenInput();

                                // Remove from DOM
                                const tagElements = tagList.querySelectorAll('.remove-tag');
                                tagElements.forEach(btn => {
                                    if (btn.dataset.tag === tagName) {
                                        btn.closest('span').remove();
                                    }
                                });
                            }

                            tagInput.addEventListener('keydown', function(e) {
                                if (e.key === 'Enter' || e.key === ',') {
                                    e.preventDefault();
                                    const tagName = tagInput.value.trim();
                                    if (tagName) {
                                        addTag(tagName);
                                        tagInput.value = '';
                                    }
                                }
                            });

                            tagList.addEventListener('click', function(e) {
                                if (e.target.classList.contains('remove-tag')) {
                                    const tagName = e.target.dataset.tag;
                                    removeTag(tagName);
                                }
                            });

                            // Initialize existing tags
                            updateHiddenInput();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>