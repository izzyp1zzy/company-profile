<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-xl p-8">

        <!-- Logo Admin -->
        <div class="flex flex-col items-center mb-6">
            <div class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     fill="none" viewBox="0 0 24 24" stroke-width="1.8" 
                     stroke="currentColor" class="w-10 h-10">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mt-3">
                Admin Login
            </h2>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.login.process') }}">
            @csrf

            <!-- Email -->
            <label class="block mb-2 font-medium text-gray-700">Email</label>
            <input type="email" name="email"
                   class="w-full px-4 py-3 mb-4 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Masukkan email admin" required>

            <!-- Password -->
            <label class="block mb-2 font-medium text-gray-700">Password</label>
            <input type="password" name="password"
                   class="w-full px-4 py-3 mb-4 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Masukkan password" required>

            <!-- Error -->
            @if(session('error'))
                <p class="text-red-600 text-sm mb-3">{{ session('error') }}</p>
            @endif

            <!-- Submit -->
            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold
                       transition transform duration-300 shadow-[0_6px_0_rgba(0,0,0,0.2)]
                       hover:bg-blue-700 hover:translate-y-1 hover:shadow-[0_2px_0_rgba(0,0,0,0.2)]">
                Login
            </button>
        </form>

        <!-- Back to Home -->
        <div class="text-center mt-5">
            <a href="{{ route('home') }}" 
               class="text-blue-600 hover:underline text-sm">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>

</body>
</html>
