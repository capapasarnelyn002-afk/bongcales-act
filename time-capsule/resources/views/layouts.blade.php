<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Capsule Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-black text-sm">TC</span>
                </div>
                <h1 class="text-xl font-extrabold tracking-tighter text-slate-800 uppercase">
                    Time Capsule Collection
                </h1>
            </div>

            <form action="/time" method="GET" class="w-full max-w-xs">
                <div class="relative">
                    <!-- Conditionally set the search value based on request -->
                    <input type="text" name="search" placeholder="Search time capsules..." 
                        class="w-full pl-4 pr-10 py-2 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition bg-slate-50"
                        value="{{ request('search') ? request('search') : '' }}">
                    <button type="submit" class="absolute right-3 top-2 text-slate-400 hover:text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto w-full px-6 py-12 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-8 text-center text-slate-400 text-[10px] font-bold uppercase tracking-widest">
        &copy; 2026 Time Capsule Collection
    </footer>
</body>
</html>