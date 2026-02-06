@if(auth()->user()-> rool==1)
<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    <div class="py-12 bg-slate-50 min-h-screen" id="profile-form">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="mb-4">
                <h2 class="text-2xl font-black text-slate-800">My Profile Settings</h2>
                <p class="text-slate-500 text-sm italic font-medium">Manage your personal information and security.</p>
            </div>

            <div class="admin-card p-8 bg-white">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-blue-700 uppercase tracking-tight border-b border-slate-50 pb-2">1. Personal Information</h3>
                </div>
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="admin-card p-8 bg-white">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-blue-700 uppercase tracking-tight border-b border-slate-50 pb-2">2. Change Password</h3>
                </div>
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
@else
    {{-- REGULAR USER VIEW: Using 'guest' layout to get Tailwind without Sidebar --}}
    <x-guest-layout>
        <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">
            
            {{-- Navigation Header --}}
            <div class="w-full  mb-8 flex justify-between items-center">
                 <a href="{{ url('/') }}" class="text-sm font-black text-blue-600 flex items-center gap-2 hover:bg-blue-50 px-3 py-2 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    BACK TO HOME
                </a>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Profile Settings</span>
            </div>

            <div class="w-full  space-y-8">
                {{-- Information Section --}}
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <div class="mb-6 border-b border-slate-50 pb-4">
                        <h3 class="text-xl font-black text-slate-800 tracking-tight text-left">Personal Information</h3>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- Security Section --}}
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <div class="mb-6 border-b border-slate-50 pb-4">
                        <h3 class="text-xl font-black text-slate-800 tracking-tight text-left">Security</h3>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="mt-12 text-center text-[10px] font-bold text-slate-300 uppercase tracking-widest">
                © {{ date('Y') }} EduOkul System
            </div>
        </div>
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <script>
    document.getElementById('profile-form').addEventListener('submit', function(e) {
        e.preventDefault();

        grecaptcha.ready(function() {
            grecaptcha.execute("{{ config('services.recaptcha.site_key') }}", {action: 'register'}).then(function(token) {
                document.getElementById('g_recaptcha_response').value = token;
                document.getElementById('register-form').submit();
            });
        });
    });
</script>
    </x-guest-layout>
@endif