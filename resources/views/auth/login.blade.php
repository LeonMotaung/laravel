<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mafube Municipality</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-between items-center h-auto py-3">
                <div class="flex items-center w-full md:w-auto justify-between">
                    <a href="/" class="flex items-center space-x-3">
                        <img src="https://upload.wikimedia.org/wikipedia/en/b/b2/Mafube_CoA.png" alt="Mafube Logo" class="h-10 sm:h-14 w-auto">
                        <h1 class="text-lg sm:text-2xl font-bold text-green-700">Mafube Municipality</h1>
                    </a>
                    <button 
                        type="button" 
                        onclick="toggleMenu()" 
                        class="md:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path id="menuIcon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <div id="mobileMenu" class="hidden md:flex w-full md:w-auto flex-col md:flex-row items-start md:items-center space-y-2 md:space-y-0 mt-4 md:mt-0">
                    <div class="flex flex-col md:flex-row w-full md:w-auto space-y-1 md:space-y-0">
                        <a href="/" class="text-gray-600 hover:text-green-600 px-3 py-2 rounded font-medium">Home</a>
                        <a href="#" class="text-gray-600 hover:text-green-600 px-3 py-2 rounded font-medium">About</a>
                        <a href="#" class="text-gray-600 hover:text-green-600 px-3 py-2 rounded font-medium">Services</a>
                        <a href="#" class="text-gray-600 hover:text-green-600 px-3 py-2 rounded font-medium">Contact</a>
                    </div>

                    <div class="flex flex-col md:flex-row w-full md:w-auto space-y-2 md:space-y-0 md:ml-6 border-t md:border-t-0 pt-2 md:pt-0">
                        <a href="/login" class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700 text-center font-medium transition shadow-sm">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full bg-white rounded-xl shadow-xl p-8 border border-gray-100">
            <div class="flex flex-col items-center mb-8">
                <img src="https://upload.wikimedia.org/wikipedia/en/b/b2/Mafube_CoA.png" alt="Mafube Coat of Arms" class="h-24 w-auto mb-4">
                <h2 class="text-2xl font-bold text-gray-800">Welcome Back</h2>
                <p class="text-gray-500 mt-1">Access your municipal portal</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Email Address</label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 px-4 py-2 bg-gray-50 outline-none"
                        placeholder="admin@mafube.gov.za"
                    >
                    @error('email')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 px-4 py-2 bg-gray-50 outline-none"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-600">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md shadow transition-all">
                    Sign In
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">New to the portal?</p>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center md:text-left">
                    <h4 class="text-white text-lg font-bold mb-4">Mafube Municipality</h4>
                    <p class="text-sm leading-relaxed">Providing quality service delivery to Frankfort, Villiers, Cornelia, and Tweeling.</p>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-white text-lg font-bold mb-4">Contact Info</h4>
                    <p class="text-sm">📍 64 Church Street, Frankfort, 9830</p>
                    <p class="text-sm mt-1">📞 (058) 813 1051</p>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-white text-lg font-bold mb-4">Social Media</h4>
                    <div class="flex justify-center md:justify-start space-x-4">
                        <span class="text-xs border border-gray-700 px-2 py-1 rounded">Facebook</span>
                        <span class="text-xs border border-gray-700 px-2 py-1 rounded">Twitter</span>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Mafube Local Municipality. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            const isHidden = menu.classList.toggle('hidden');
            menuIcon.setAttribute('d', isHidden ? 'M4 6h16M4 12h16M4 18h16' : 'M6 18L18 6M6 6l12 12');
        }
    </script>
</body>
</html>
