<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'default' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col h-screen">
    <header class="flex justify-between items-center px-6 py-2 bg-cyan-500 text-cyan-100">
        <a href="{{ route('home') }}" class="flex items-center">
            <x-heroicon-c-home class="w-6" />
                Home</a>
                <nav class="flex gap-x-4">
                <a href="{{ route('categories.index') }}" class="hover:text-orange-300">Category</a>
                <a href="">Posts</a>
                <a href="">Login</a>
                <a href="">Register</a>
                <a href="">Exit</a>
                </nav>
    </header>
    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer>
        footer
    </footer>
</body>
</html>
