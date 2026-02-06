<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" id="register-form">
        @csrf

        <!-- Name -->
        <div>
                        <x-input-label for="name" :value="__('Full Name')"
                            class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />
                        <x-text-input id="name"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                                   focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                            type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

        <!-- School Name -->
        <div class="mt-4">
                        <x-input-label for="school_name" :value="__('School Name')"
                            class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />
                        <x-text-input id="school_name"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                                   focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                            type="text" name="school_name" :value="old('school_name')" required placeholder="Enter your school name" />
                        <x-input-error :messages="$errors->get('school_name')" class="mt-2" />
                    </div>

        <!-- Email Address -->
        <div class="mt-4">
                        <x-input-label for="email" :value="__('Email Address')"
                            class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />
                        <x-text-input id="email"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                                   focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                            type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

        <!-- Password -->
        <div>
                        <x-input-label for="password" :value="__('Password')"
                            class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />
                        <x-text-input id="password"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                                   focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                            type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

        <!-- Confirm Password -->
        <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')"
                            class="text-[11px] font-extrabold text-slate-500 mb-2 ml-1 uppercase tracking-wider" />
                        <x-text-input id="password_confirmation"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200/25 rounded-xl text-slate-800 placeholder:text-slate-400
                                   focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                            type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
<input type="hidden" name="g_recaptcha_response" id="g_recaptcha_response">
        {{-- Actions --}}
                <div class="mt-8 space-y-4">
                    <x-primary-button
                        class="w-full justify-center py-3.5 rounded-xl font-bold
                                bg-gradient-to-r from-blue-600 to-blue-700 
                                hover:from-blue-500 hover:to-blue-600
                                transition-all duration-300
                                shadow-[0_0_15px_rgba(37,99,235,0.3)] 
                                hover:shadow-[0_0_25px_rgba(37,99,235,0.6)]
                                active:scale-[0.98] uppercase tracking-wider text-white">
                        {{ __('Google reCAPTCHA') }}
                        <input type="hidden" name="g_recaptcha_response" id="g_recaptcha_response">

                        {{ __('Create Account') }}
                    </x-primary-button>

                    <div class="text-center">
                        <a class="text-sm font-semibold text-slate-600 hover:text-blue-700 transition-colors"
                           href="{{ route('login') }}">
                            {{ __('Already registered?') }}
                            <span class="text-blue-600">Log In</span>
                        </a>
                    </div>
                </div>
    </form>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <script>
    document.getElementById('register-form').addEventListener('submit', function(e) {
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
