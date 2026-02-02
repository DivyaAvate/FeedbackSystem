<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 antialiased">
    <div class="relative min-h-screen flex flex-col items-center justify-center">
        <!-- Navigation -->
        <nav class="absolute top-0 right-0 p-6 text-right w-full">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 px-4">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 font-semibold text-white bg-indigo-600 px-4 py-2 rounded-md hover:bg-indigo-700">Register</a>
                    @endif
                @endauth
            @endif
        </nav>

        <!-- Hero Section -->
        <div class="max-w-4xl mx-auto text-center px-6">
            <div class="bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full inline-block mb-4 text-sm font-bold uppercase tracking-widest">
                Assignment Project
            </div>
            <h1 class="text-5xl font-extrabold text-gray-900 mb-6">
                User Feedback <span class="text-indigo-600">Management System</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                A simple, secure platform for users to submit feedback and for administrators to review and manage them efficiently.
            </p>

            <div class="flex justify-center gap-4">
                @auth
                    <a href="{{ route('feedback.create') }}" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-700 transition">Submit New Feedback</a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-700 transition">Get Started</a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>