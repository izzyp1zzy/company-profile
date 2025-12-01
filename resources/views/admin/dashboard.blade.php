<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Simple Navigation -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Admin Panel</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-4">Selamat Datang di Admin Dashboard!</h2>
            <p class="text-gray-600">Anda berhasil login sebagai admin.</p>
            
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-4 rounded">
                    <h3 class="font-semibold">Total Pengunjung</h3>
                    <p class="text-2xl">1,234</p>
                </div>
                <div class="bg-green-50 p-4 rounded">
                    <h3 class="font-semibold">Pesan</h3>
                    <p class="text-2xl">56</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded">
                    <h3 class="font-semibold">Produk</h3>
                    <p class="text-2xl">24</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>