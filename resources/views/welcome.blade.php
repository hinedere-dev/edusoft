<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'EduOkul' }} | Academic Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <link rel="icon" type="image/png" href="{{ asset($settings['favicon'] ?? 'assets/img/default-favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body class="bg-slate-50 text-slate-900">
@auth
    @if(session('verified') || request()->has('verified'))
    <div id="welcome-toast" class="fixed top-24 right-5 z-[9999]">
        <div class="bg-white border-l-4 border-blue-600 shadow-2xl rounded-xl p-5 flex items-center space-x-4 max-w-sm border border-slate-100 animate-pulse">
            <div class="bg-blue-600 p-2 rounded-full text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 italic">Verification successful.</h4>
                <p class="text-sm text-slate-600">Click <a href="{{ url('/') }}" class="underline font-bold hover:text-blue-700">here</a> for the main page.</p>
            </div>
        </div>
    </div>
    @endif
@endauth
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <!--<div class="container mx-auto px-6 py-4 flex justify-between items-center">-->
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
              
            <a href="/" class="flex items-center space-x-3">
            @if(isset($settings['logo']) && filled($settings['logo']))
            <img src="{{ asset($settings['logo']) }}" alt="Logo" class="h-10 object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div style="display:none;" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                 E
            </div>
            @else
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                     E
                </div>
                    @endif
            </a>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ $settings['site_name'] ?? 'EduOkul' }}</span>
            </div>
<nav class="flex items-center space-x-4 relative z-50">
    @auth
        <div class="relative ml-auto flex items-center gap-3">
            <button id="userDropdownButton" class="flex items-center gap-3 focus:outline-none group">
                <span class="text-sm font-bold text-gray-500 uppercase hidden sm:block group-hover:text-blue-600 transition">
                    Hello, {{ Auth::user()->name }}
                </span>
                
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-sm ring-2 ring-transparent group-hover:ring-blue-100 transition">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>

                <svg id="dropdownArrow" class="w-4 h-4 text-gray-400 transition-transform duration-200 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div id="userDropdownMenu" class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-2xl border border-slate-100 py-2 z-[999]">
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
        @else
        
        
        <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-bold shadow-lg hover:bg-blue-700 transition">Sign Up</a>
        <a href="{{ route('login') }}" class="px-5 py-2 text-sm bg-slate-100 rounded-full text-blue-600 font-bold text-gray-600 hover:text-blue-600 transition">Login</a>
        
    @endauth
</nav>
        </div>
    </header>
    
        <!--Hero Section-->
        @php $hero = $contents->where('section_name', 'hero')->first(); @endphp
        <section class="hero-section relative py-24 overflow-hidden bg-white">
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-block px-4 py-1.5 mb-6 text-sm font-bold tracking-wider text-blue-600 uppercase bg-blue-50 rounded-full">
                    Welcome to {{ $settings['site_name'] ?? 'EduOkul' }}
                </span>
                <h2 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">
                    {{ $hero->title ?? 'Your Academic Future Starts Here' }}
                </h2>
                <p class="text-xl text-slate-600 mb-10 leading-relaxed">
                    {{ $hero->description ?? 'We provide integrated educational consultancy to secure your university seat in Turkey.' }}
                </p>
              <div class="flex flex-col sm:flex-row justify-center gap-4 mt-8 space-y-4 sm:space-y-0">
        {{-- Main Call to Action: Contact Us --}}
   
        <a href="mailto:{{ $settings['email'] ?? 'info@eduokul.com' }}" 
       class="px-8 py-4 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 flex items-center justify-center">
        
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        Contact Us
        </a>

        {{-- Secondary Action: Our Services --}}
        <a href="#services" 
       class="px-8 py-4 bg-slate-100 text-slate-800 font-bold rounded-xl hover:bg-slate-200 transition flex items-center justify-center">
        Explore Services
     </a>
    </div>
            </div>
        </div>
    </section>
    <!--End Hero Section-->
    
    <!--Our Services Section-->
            <section id="services" class="py-24 bg-slate-50">
                 <div class="container mx-auto px-6 text-center mb-16">
                 <h3 class="text-3xl font-bold text-slate-900 mb-4">Our Professional Services</h3>
                 <div class="w-20 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
            </div>
    
                <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Filter and loop through content sections that start with 'service_' --}}
                 @foreach($contents->filter(fn($c) => str_starts_with($c->section_name, 'service_')) as $service)
                <div class="group bg-white p-10 rounded-3xl shadow-sm border border-slate-200 hover:border-blue-300 hover:shadow-2xl transition duration-300 flex flex-col justify-between">
            
            <div>
                {{-- Icon Container: Dynamic icon selection based on title or loop index --}}
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-8 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    {{-- Display education icon for the first card or if title contains 'admissions' --}}
                    @if(Str::contains(strtolower($service->title), 'admissions') || $loop->first)
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    
                    {{-- Display support icon if title contains 'support' --}}
                    @elseif(Str::contains(strtolower($service->title), 'support'))
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    
                    {{-- Default icon for other services --}}
                    @else
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.364-6.364l-.707-.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M12 7a5 5 0 015 5 5 5 0 01-5 5 5 5 0 01-5-5 5 5 0 015-5z"></path></svg>
                    @endif
                </div>

                {{-- Service Content --}}
                <h4 class="text-2xl font-bold mb-4 text-slate-800">{{ $service->title }}</h4>
                <p class="text-slate-600 leading-relaxed mb-6">{{ $service->description }}</p>
            </div>

            {{-- Download button: Only visible for the first service card --}}
            <!--@if($loop->first)-->
            <!--<div class="mt-auto">-->
            <!--    <a href="{{ asset('assets/files/DİSİPLİN KURULU.xlsx') }}" -->
            <!--       download-->
            <!--       class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex items-center justify-center text-sm">-->
            <!--        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
            <!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>-->
            <!--        </svg>-->
            <!--        Download Details-->
            <!--    </a>-->
            <!--</div>-->
            <!--@endif-->
            @if($loop->first)
<div class="mt-auto">
    {{-- نغير الرابط ليوجه لصفحة التحقق أولاً --}}
    <a href="{{ route('download.verify', ['id' => 'discipline-files']) }}" 
       class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex items-center justify-center text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
        </svg>
        Download Details
    </a>
</div>
@endif

        </div>
        @endforeach
    </div>
</div>
    </section>
            <!--End Our Services Section-->

<!--File Download Section-->

<!--            <section id="downloads" class="py-24 bg-white">-->
<!--    <div class="container mx-auto px-6">-->
        
<!--        @foreach($contents->where('section_name', 'Download Files') as $download)-->
<!--            <div class="text-center mb-16">-->
<!--                <h3 class="text-3xl font-bold text-slate-900 mb-4">{{ $download->title }}</h3>-->
<!--                <p class="text-slate-600 max-w-2xl mx-auto">{{ $download->description }}</p>-->
<!--                <div class="w-20 h-1.5 bg-blue-600 mx-auto rounded-full mt-4"></div>-->
<!--            </div>-->
<!--            @endforeach-->
        

<!--        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">-->
<!--            @foreach($files as $file)-->
<!--            <div class="bg-slate-50 border border-slate-200 p-6 rounded-2xl hover:shadow-xl transition-all duration-300">-->
<!--                <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 mb-4">-->
<!--                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>-->
<!--                    </svg>-->
<!--                </div>-->
<!--                <h5 class="text-lg font-bold text-slate-800 mb-2 truncate">{{ $file->title }}</h5>-->
<!--                <p class="text-sm text-slate-500 mb-6 line-clamp-2">{{ $file->description }}</p>-->

<!--                @auth-->
<!--                    <a href="{{ route('admin.download-files.download', $file->id) }}" -->
<!--                       class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition">-->
<!--                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>-->
<!--                        </svg>-->
<!--                        Download File-->
<!--                    </a>-->
<!--                @else-->
<!--                    <a href="{{ route('register') }}" -->
<!--                       class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-200 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-300 transition">-->
<!--                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>-->
<!--                        </svg>-->
<!--                        Login to Download-->
<!--                    </a>-->
<!--                @endauth-->
<!--            </div>-->
<!--            @endforeach-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<!--End File Download section-->
<!--File Download Section-->
<section id="downloads" class="relative py-24 bg-white overflow-hidden">
    {{-- soft bg accents --}}
    <div class="pointer-events-none absolute -top-24 left-10 h-72 w-72 rounded-full bg-blue-200/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-10 h-72 w-72 rounded-full bg-indigo-200/20 blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">

        @foreach($contents->where('section_name', 'Download') as $download)
            <div class="text-center mb-16">
                <span class="inline-flex items-center justify-center px-4 py-1.5 mb-5 text-sm font-bold tracking-wider text-blue-600 uppercase bg-blue-50 rounded-full">
                    Downloads
                </span>

                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">
                    {{ $download->title }}
                </h3>

                <p class="text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    {{ $download->description }}
                </p>

                <div class="w-20 h-1.5 bg-blue-600 mx-auto rounded-full mt-6"></div>
            </div>
        @endforeach

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($files as $file)
                <div class="group bg-white border border-slate-200/60 rounded-3xl p-6 shadow-sm hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                    {{-- Icon + Badge --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center
                                    group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>

                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 bg-slate-50 border border-slate-200/50 px-2.5 py-1 rounded-full">
                            File
                        </span>
                    </div>

                    {{-- Title + Desc --}}
                    <h5 class="text-lg font-extrabold text-slate-900 mb-2 truncate">
                        {{ $file->title }}
                    </h5>

                    <p class="text-sm text-slate-600 mb-6 leading-relaxed line-clamp-3">
                        {{ $file->description }}
                    </p>

                    {{-- Action --}}
                    @auth
                        <a href="{{ route('admin.download-files.download', $file->id) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-3
                                  bg-blue-600 text-white text-sm font-extrabold rounded-2xl
                                  hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download File
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-3
                                  bg-slate-100 text-slate-700 text-sm font-extrabold rounded-2xl
                                  hover:bg-slate-200 transition border border-slate-200/60">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Login to Download
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>

    </div>
</section>
<!--End File Download section-->

    
    <section class="py-20 bg-blue-900 text-white">
        <div class="container mx-auto px-6 grid md:grid-cols-3 gap-12 text-center">
            @foreach($contents->where('section_name', 'features') as $feature)
            <div class="p-6">
                <h5 class="text-2xl font-bold mb-3 italic text-blue-300 tracking-wide">{{ $feature->title }}</h5>
                <p class="text-blue-100 opacity-80">{{ $feature->description }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <footer class="bg-slate-900 text-white py-16">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8">{{ $settings['site_name'] ?? 'EduOkul' }}</h2>
            <div class="flex justify-center space-x-8 mb-10 text-slate-400">
                <span>{{ $settings['address'] ?? 'Istanbul, Turkey' }}</span>
                <span>{{ $settings['phone'] ?? '+90 5XX XXX XX XX' }}</span>
                <span>{{ $settings['email'] ?? 'info@eduokul.com' }}</span>
            </div>
            <div class="pt-8 border-t border-slate-800 text-slate-500 text-sm">
                &copy; 2026 {{ $settings['site_name'] ?? 'EduOkul' }}. Leading Educational Consultancy.
            </div>
        </div>
    </footer>
@if(session('success') || session('status') || $errors->any())
    <div id="toast-notification" class="fixed top-20 right-5 z-[100] animate-bounce">
        <div class="bg-white border-b-4 border-blue-600 shadow-2xl rounded-lg p-4 flex items-center space-x-3">
            <div class="bg-blue-100 p-2 rounded-full text-blue-600">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-800">
                    {{ session('status') ?? 'Welcome to EduOkul!' }}
                </p>
                <p class="text-xs text-slate-500">You are successfully logged in.</p>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-notification');
            if(toast) toast.classList.add('opacity-0', 'transition-opacity', 'duration-1000');
            setTimeout(() => toast?.remove(), 1000);
        }, 4000);
        
  
    </script>
@endif
<script>
    document.addEventListener('DOMContentLoaded', function() {
        /**
         * 1. User Dropdown Logic
         */
        const dropdownButton = document.getElementById('userDropdownButton');
        const dropdownMenu = document.getElementById('userDropdownMenu');
        const dropdownArrow = document.getElementById('dropdownArrow');

        if (dropdownButton && dropdownMenu) {
            // Toggle dropdown visibility
            dropdownButton.addEventListener('click', function(event) {
                event.stopPropagation();
                dropdownMenu.classList.toggle('hidden');
                if (dropdownArrow) dropdownArrow.classList.toggle('rotate-180');
            });

            // Close dropdown when clicking outside
            window.addEventListener('click', function(e) {
                if (!dropdownMenu.contains(e.target) && !dropdownButton.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                    if (dropdownArrow) dropdownArrow.classList.remove('rotate-180');
                }
            });
        }

        /**
         * 2. Notifications Logic (Toast & Welcome)
         */
        const urlParams = new URLSearchParams(window.location.search);
        const welcomeToast = document.getElementById('welcome-toast');
        const generalToast = document.getElementById('toast-notification');

        // Show welcome message only if URL contains 'verified'
        if (welcomeToast && urlParams.has('verified')) {
            welcomeToast.style.display = 'block';
            autoHideNotification(welcomeToast);
        }

        // Handle general toast notifications if they exist
        if (generalToast) {
            autoHideNotification(generalToast);
        }

        /**
         * Unified function to hide notifications after 5 seconds
         */
        function autoHideNotification(element) {
            setTimeout(() => {
                element.style.transition = 'opacity 1s ease, transform 1s ease';
                element.style.opacity = '0';
                element.style.transform = 'translateY(-20px)';
                setTimeout(() => element.remove(), 1000);
            }, 5000);
        }
    });
//     // التأكد من أن الصفحة حملت بالكامل قبل البحث عن العناصر
//     document.addEventListener('DOMContentLoaded', function() {
        
//         const dropdownButton = document.getElementById('userDropdownButton');
//         const dropdownMenu = document.getElementById('userDropdownMenu');
//         const dropdownArrow = document.getElementById('dropdownArrow');

//         // نتحقق أولاً من وجود العناصر لتجنب أخطاء Console
//         if (dropdownButton && dropdownMenu) {
            
//             // Toggle dropdown on button click
//             dropdownButton.addEventListener('click', function(event) {
//                 event.preventDefault(); // منع أي سلوك افتراضي
//                 event.stopPropagation();
                
//                 // تبديل ظهور القائمة
//                 dropdownMenu.classList.toggle('hidden');
                
//                 // تدوير السهم
//                 if (dropdownArrow) {
//                     dropdownArrow.classList.toggle('rotate-180');
//                 }
//             });

//             // إغلاق القائمة عند النقر في الخارج
//             window.addEventListener('click', function(e) {
//                 if (!dropdownMenu.contains(e.target) && !dropdownButton.contains(e.target)) {
//                     dropdownMenu.classList.add('hidden');
//                     if (dropdownArrow) dropdownArrow.classList.remove('rotate-180');
//                 }
//             });
//         }

//         // كود التوست الخاص بك (Toast Notification)
//         setTimeout(() => {
//             const toast = document.getElementById('toast-notification');
//             if(toast) {
//                 toast.classList.add('opacity-0', 'transition-opacity', 'duration-1000');
//                 setTimeout(() => toast.remove(), 1000);
//             }
//         }, 4000);
        
//         // Welcome Message
//          const urlParams = new URLSearchParams(window.location.search);
        
//         if (urlParams.has('verified')) {
//             // إظهار العنصر قسرياً لأننا متأكدون أن المستخدم أتم التحقق الآن
//             const toast = document.getElementById('welcome-toast');
//             if (toast) {
//                 toast.style.display = 'block';
                
//                 // إضافة لمسة جمالية للإختفاء
//                 setTimeout(() => {
//                     toast.style.transition = 'opacity 1s ease, transform 1s ease';
//                     toast.style.opacity = '0';
//                     toast.style.transform = 'translateY(-20px)';
//                     setTimeout(() => toast.remove(), 1000);
//                 }, 5000);
//             }
//         }
//     });
    
</script>
</body>
</html>