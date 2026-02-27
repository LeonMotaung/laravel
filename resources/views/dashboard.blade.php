<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mafube Municipality</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="https://upload.wikimedia.org/wikipedia/en/b/b2/Mafube_CoA.png" alt="Mafube Logo" class="h-10 w-auto">
                    <h1 class="text-xl font-bold text-green-700">Mafube Municipal CMS</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">Logged in as: <strong class="text-green-700">{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium transition shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Welcome to your Dashboard</h2>
            <p class="text-gray-600">You have successfully authenticated via Laravel Auth. Role-based routing and complaint data will be populated here.</p>
        </div>
    </main>
</body>
</html>
