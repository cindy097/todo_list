<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'ToDo App') }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ route('todolists.index') }}" class="flex items-center gap-2 font-semibold text-xl">
                <div class="w-6 h-6 rounded-full bg-gradient-to-br 
                    from-violet-500 via-blue-500 to-teal-500"></div>
                To-Do App
            </a>

            <div class="flex items-center gap-4">
                @auth
                    <span class="text-gray-700">
                        Hi, <b>{{ Auth::user()->name }}</b>
                    </span>

                    <form action="/logout" method="POST">
                        @csrf
                        <button class="px-4 py-1.5 rounded-full text-white font-medium 
                                bg-gradient-to-r from-pink-500 to-violet-500
                                hover:opacity-90 transition">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="/login" class="text-blue-600 font-medium hover:underline">Login</a>
                @endguest
            </div>
        </div>
    </nav>


    <!-- content -->
    <main class="max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-gray-500 text-sm py-10">
        To-do App
    </footer>

    <!-- SORTABLEJS HARUS DI BAWAH SINI !!! -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

</body>
</html>
