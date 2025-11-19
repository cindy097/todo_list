<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8 border border-gray-200">

    <!-- Logo -->
    <div class="flex justify-center mb-6">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br 
        from-violet-500 via-blue-500 to-teal-500 shadow-md"></div>
    </div>

    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Welcome Back 👋
    </h1>

    <!-- Error -->
    @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" required
    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 
           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>

        <div>
            <label class="text-sm font-medium">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-blue-500">
        </div>

        <button class="w-full py-2.5 mt-2 rounded-full text-white font-semibold
            bg-gradient-to-r from-violet-500 to-blue-500 
            hover:opacity-90 transition">
            Login
        </button>
    </form>

    <p class="text-center text-gray-600 text-sm mt-6">
        Don't have an account?
        <a href="/register" class="text-blue-600 font-medium hover:underline">
            Register
        </a>
    </p>

</div>

</body>
</html>
