<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Archive of Stories') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|instrument-serif:400,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body class="bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950 text-gray-200 font-[Instrument_Sans] min-h-screen flex flex-col">

    <main class="flex-1 flex flex-col justify-center items-center text-center px-6 py-16">
      <h1 class="text-5xl sm:text-6xl font-semibold text-gray-100 mb-6">
        {{ config('app.name', 'Archive of Stories') }}
      </h1>
      <p class="max-w-2xl text-gray-400 text-lg sm:text-xl leading-relaxed mb-12">
        A quiet place to share your words, explore stories, and celebrate creativity.
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
        @guest
          <a href="{{ route('login') }}"
             class="bg-amber-500 hover:bg-amber-600 text-black font-semibold py-2.5 px-6 transition-all duration-200 rounded-md shadow">
             Log In
          </a>
          <a href="{{ route('register') }}"
             class="bg-transparent border border-amber-500 text-amber-400 hover:bg-amber-500 hover:text-black font-semibold py-2.5 px-6 transition-all duration-200 rounded-md">
             Register
          </a>
        @else
          <a href="{{ url('/dashboard') }}"
             class="bg-amber-500 hover:bg-amber-600 text-black font-semibold py-2.5 px-6 transition-all duration-200 rounded-md shadow">
             Go to Dashboard
          </a>
        @endguest
      </div>
    </main>

    <footer class="border-t border-gray-800 bg-gray-900/60 backdrop-blur-sm py-8 text-center text-sm text-gray-500">
      <p>© {{ date('Y') }} {{ config('app.name', 'Archive of Stories') }}. All rights reserved.</p>
    </footer>

  </body>
</html>
