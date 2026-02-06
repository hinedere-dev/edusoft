<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Welcome Back</h2>
        <p class="text-slate-500 text-sm mt-2 font-medium">Please enter your details to sign in to EDUOKUL</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email Address')"
                class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />

            <x-text-input id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@gmail.com"
                class="block w-full px-4 py-3 bg-slate-50  border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                       focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-bold" />
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <x-input-label for="password" :value="__('Password')"
                    class="text-[11px] font-extrabold text-slate-500 ml-1 uppercase tracking-wider" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-[11px] font-semibold text-slate-600 hover:text-blue-700 transition-colors">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>

            <div class="relative">
                <x-text-input id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="block w-full px-4 py-3 pr-12 bg-slate-50 border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                           focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />

                {{-- Eye Button --}}
                <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                    <svg id="eyeIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path id="eyePath" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.413m4.846-1.585A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.413M15 12a3 3 0 11-6 0 3 3 0 016 0zm-9.908 7.092l13.816-13.816" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-bold" />
        </div>

        <input type="hidden" name="g_recaptcha_response" id="g_recaptcha_response">

        {{-- Remember me --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox"
                       class="rounded-lg border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500/20 w-5 h-5 transition cursor-pointer"
                       name="remember">
                <span class="ms-3 text-sm font-semibold text-slate-600 group-hover:text-slate-800 transition">
                    {{ __('Keep me logged in') }}
                </span>
            </label>
        </div>

        {{-- Submit --}}
        <div class="mt-8">
            
            <button type="submit"
                class="w-full justify-center py-3.5 rounded-xl font-bold text-white
                       bg-gradient-to-r from-blue-600 to-blue-700  hover:from-blue-500 hover:to-blue-600
                       transition-all duration-300
                       shadow-[0_0_15px_rgba(37,99,235,0.3)] 
                       hover:shadow-[0_0_25px_rgba(37,99,235,0.6)]
                       active:scale-[0.95] flex items-center justify-center">
                {{ __('Log in to Dashboard') }}
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </button>
        </div>

        {{-- Bottom Register Link (NEW) --}}
        <div class="pt-2 text-center">
            <a class="text-sm font-semibold text-slate-600 hover:text-blue-700 transition-colors"
               href="{{ route('register') }}">
                {{ __("Don't have an account?") }}
                <span class="text-blue-600">{{ __('Create one') }}</span>
            </a>
        </div>
    </form>

    {{-- Script for reCAPTCHA and Password Toggle --}}
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyePath = document.querySelector('#eyePath');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            if (type === 'text') {
                eyePath.setAttribute('d',
                    'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'
                );
            } else {
                eyePath.setAttribute('d',
                    'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.413m4.846-1.585A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.413M15 12a3 3 0 11-6 0 3 3 0 016 0zm-9.908 7.092l13.816-13.816'
                );
            }
        });

        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            grecaptcha.ready(function() {
                grecaptcha.execute("{{ config('services.recaptcha.site_key') }}", {action: 'login'}).then(function(token) {
                    document.getElementById('g_recaptcha_response').value = token;
                    document.getElementById('login-form').submit();
                });
            });
        });
    </script>
</x-guest-layout>
