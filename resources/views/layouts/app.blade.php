<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/x-icon" href="{{ isset($settings['favicon']) ? asset('storage/' . $settings['favicon']) : asset('default-favicon.ico') }}">
</head>

<body class="font-sans antialiased bg-slate-50">
    @if (session('verified') || session('status') == 'verified' || request()->has('verified'))
    <div id="welcome-toast" class="fixed top-5 right-5 z-[100] transform transition-all duration-500 ease-in-out translate-y-0 opacity-100">
        <div class="bg-white border-l-4 border-blue-600 shadow-2xl rounded-xl p-5 flex items-center space-x-4 max-w-sm">
            <div class="bg-blue-100 p-2 rounded-full">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-slate-800">Welcome to EduoKul!</h4>
                <p class="text-sm text-slate-600">Your account is verified successfully.</p>
            </div>
        </div>
    </div>
    @endif
    
    <div class="admin-wrapper flex flex-col md:flex-row min-h-screen">
        
        <aside id="sidebar" class="hidden md:flex flex-col w-full md:w-64 bg-white border-r border-slate-100 flex-shrink-0 z-40">
            <div class="h-16 hidden md:flex items-center px-6 border-b border-slate-50">
                <span class="text-xl font-black text-blue-800 tracking-tighter uppercase">EDUOKUL</span>
            </div>
            
            @include('layouts.navigation')
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            
            <header class="bg-white border-b border-slate-100 h-16 flex items-center justify-between px-4 md:px-8 flex-shrink-0">
        <div class="col">
    <a href="https://eduokul.com/" target="_blank" class="px-8 py-4 bg-slate-100 text-slate-800 font-bold rounded-xl hover:bg-slate-200 transition flex items-center justify-center gap-2">
        <i class="fas fa-eye text-blue-600 font-black"></i>
        <span class="ms-1">Preview</span>
    </a>
</div>
                <div class="flex items-center">
                    <button id="mobile-menu-button" class="md:hidden mr-4 p-2 text-slate-600 border rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <span class="text-xl font-black text-blue-800 md:hidden">EDUOKUL</span>
                </div>
         <div class="relative ml-auto flex items-center gap-3">
    <button id="userDropdownButton" class="flex items-center gap-3 focus:outline-none group">
        <span class="text-sm font-bold text-gray-500 uppercase hidden sm:block group-hover:text-blue-600 transition">
            Hello, {{ Auth::user()->name }}
        </span>
        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-sm ring-2 ring-transparent group-hover:ring-blue-100 transition">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
        <svg id="dropdownArrow" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <div id="userDropdownMenu" 
         class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
        
        <div class="px-4 py-2 border-b border-slate-50 mb-1">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Account Settings</p>
        </div>

        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-700 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            My Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-2 text-sm font-bold text-red-500 hover:bg-red-50 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17 16l4-4m4 4H7"></path></svg>
                Sign Out
            </button>
        </form>
    </div>
</div>

            </header>

            <main class="flex-1 p-6 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    
    <script>
        // 1-Mobile Menue
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex', 'active');
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex', 'active');
            }
        });
        
        // 2-DropDown Toggle
        const dropdownButton = document.getElementById('userDropdownButton');
    const dropdownMenu = document.getElementById('userDropdownMenu');
    const dropdownArrow = document.getElementById('dropdownArrow');

    // Toggle dropdown on button click
    dropdownButton.addEventListener('click', function(event) {
        event.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
        dropdownArrow.classList.toggle('rotate-180');
    });

    // Close dropdown when clicking anywhere else on the screen
    window.addEventListener('click', function() {
        if (!dropdownMenu.classList.contains('hidden')) {
            dropdownMenu.classList.add('hidden');
            dropdownArrow.classList.remove('rotate-180');
        }
    });

    // Stop propagation inside menu so it doesn't close when clicking inside
    dropdownMenu.addEventListener('click', function(event) {
        event.stopPropagation();
    });
    
    // Welcom Message
    document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('welcome-toast');
            if (toast) {
                setTimeout(function() {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-20px)';
                    setTimeout(() => toast.remove(), 500);
                }, 5000); 
            }
        });
    </script>
</body>
</html>