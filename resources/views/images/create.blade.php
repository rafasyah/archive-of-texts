<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Upload Image for {{ $work->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="work_id" value="{{ $work->id }}">
                        @if(isset($chapterId) && $chapterId)
                            <input type="hidden" name="chapter_id" value="{{ $chapterId }}">
                        @endif

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <x-input-label for="image" :value="__('Image')" />
                            <input id="image" type="file" name="image" accept="image/*" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Caption -->
                        <div class="mb-4">
                            <x-input-label for="caption" :value="__('Caption (Optional)')" />
                            <x-text-input id="caption" class="block mt-1 w-full" type="text" name="caption" :value="old('caption')" placeholder="Add a caption for the image" />
                            <x-input-error :messages="$errors->get('caption')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            @if(isset($chapterId) && $chapterId)
                                <a href="{{ route('chapters.show', $chapterId) }}" class="mr-4 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">Cancel</a>
                            @else
                                <a href="{{ route('works.show', $work) }}" class="mr-4 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">Cancel</a>
                            @endif
                            <x-primary-button>
                                {{ __('Upload Image') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>