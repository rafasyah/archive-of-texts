<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Welcome Section -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-800 dark:to-purple-900/20 shadow-2xl rounded-2xl border-2 border-blue-200 dark:border-purple-700">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-3xl font-bold mb-2 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Welcome back, {{ auth()->user()->name }}! 🎉</h3>
                    <p class="text-lg text-gray-600 dark:text-gray-400">Manage your creative works and connect with the storytelling community.</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $cards = [
                        [
                            'color' => 'blue',
                            'label' => '📚 Your Works',
                            'value' => auth()->user()->works()->count(),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>',
                        ],
                        [
                            'color' => 'green',
                            'label' => '📖 Total Chapters',
                            'value' => auth()->user()->works()->with('chapters')->get()->sum(fn($w) => $w->chapters->count()),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>',
                        ],
                        [
                            'color' => 'purple',
                            'label' => '💬 Comments Received',
                            'value' => auth()->user()->works()->with('comments')->get()->sum(fn($w) => $w->comments->count()),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>',
                        ],
                    ];
                @endphp

                @foreach ($cards as $card)
                <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-700 shadow-xl rounded-xl p-8 transition-all duration-300 hover:shadow-2xl transform hover:scale-105 border-2 border-gray-200 dark:border-gray-600">
                    <div class="flex items-center">
                        <div class="p-3 bg-gradient-to-r from-{{ $card['color'] }}-500 to-{{ $card['color'] }}-600 rounded-xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $card['icon'] !!}
                            </svg>
                        </div>
                        <div class="ml-6">
                            <p class="text-base font-semibold text-gray-600 dark:text-gray-400">{{ $card['label'] }}</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $card['value'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 shadow-2xl rounded-2xl p-8 border-2 border-gray-200 dark:border-gray-700">
                <h3 class="text-2xl font-bold mb-6 text-center bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">🚀 Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $actions = [
                            [
                                'route' => 'works.create',
                                'color' => 'blue',
                                'title' => '✨ Create Work',
                                'desc' => 'Start a new story',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>'
                            ],
                            [
                                'route' => 'works.index',
                                'color' => 'green',
                                'title' => '🔍 Browse Works',
                                'desc' => 'Explore stories',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>'
                            ],
                            [
                                'route' => 'profile.edit',
                                'color' => 'purple',
                                'title' => '👤 Edit Profile',
                                'desc' => 'Update your info',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>'
                            ],

                        ];
                    @endphp

                    @foreach ($actions as $a)
                    <a href="{{ route($a['route']) }}"
                        class="flex items-center p-6 bg-gradient-to-br from-{{ $a['color'] }}-50 to-{{ $a['color'] }}-100 dark:from-{{ $a['color'] }}-900/20 dark:to-{{ $a['color'] }}-800/30 hover:from-{{ $a['color'] }}-100 hover:to-{{ $a['color'] }}-200 dark:hover:from-{{ $a['color'] }}-800/30 dark:hover:to-{{ $a['color'] }}-700/40 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 border border-{{ $a['color'] }}-200 dark:border-{{ $a['color'] }}-700">
                        <div class="p-3 bg-gradient-to-r from-{{ $a['color'] }}-500 to-{{ $a['color'] }}-600 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $a['icon'] !!}
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-gray-900 dark:text-gray-100 text-lg">{{ $a['title'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $a['desc'] }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Recent Activity -->
            @if(auth()->user()->works()->count() > 0)
            <div class="bg-gradient-to-br from-white to-blue-50 dark:from-gray-800 dark:to-blue-900/20 shadow-2xl rounded-2xl p-8 border-2 border-gray-200 dark:border-blue-700">
                <h3 class="text-2xl font-bold mb-6 text-center bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">📚 Your Recent Works</h3>
                <div class="space-y-6">
                    @foreach(auth()->user()->works()->latest()->take(3)->get() as $work)
                    <div class="flex items-center justify-between p-6 bg-gradient-to-r from-white to-gray-50 dark:from-gray-700 dark:to-gray-800 rounded-xl transition-all duration-300 hover:from-blue-50 hover:to-purple-50 dark:hover:from-blue-800/30 dark:hover:to-purple-800/30 shadow-lg hover:shadow-xl transform hover:scale-102 border border-gray-200 dark:border-gray-600">
                        <div class="flex-1">
                            <h4 class="font-bold text-xl text-gray-900 dark:text-gray-100 mb-2">
                                <a href="{{ route('works.show', $work) }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">{{ $work->title }}</a>
                            </h4>
                            <p class="text-base text-gray-600 dark:text-gray-400">
                                📖 {{ $work->chapters->count() }} chapters • {{ ucfirst($work->status) }} • Updated {{ $work->updated_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex space-x-4">
                            <a href="{{ route('works.edit', $work) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-200 transform hover:scale-105 shadow-md">✏️ Edit</a>
                            <a href="{{ route('chapters.create', ['work_id' => $work->id]) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-200 transform hover:scale-105 shadow-md">➕ Add Chapter</a>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if(auth()->user()->works()->count() > 3)
                <div class="mt-8 text-center">
                    <a href="{{ route('works.index') }}" class="inline-block bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                        📚 View All Your Works →
                    </a>
                </div>
                @endif
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
