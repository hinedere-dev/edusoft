<x-guest-layout>
    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl shadow-sm text-sm">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <span>Verification successful. Click <a href="{{ url('/') }}" class="underline font-bold hover:text-green-900">here</a> for the main page.</span>
        </div>
    </div>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button class="w-full justify-center py-3.5 rounded-xl font-bold
                                         bg-gradient-to-r from-blue-600 to-blue-700 
                                         hover:from-blue-500 hover:to-blue-600
                                         transition-all duration-300
                                         shadow-[0_0_15px_rgba(37,99,235,0.3)] 
                                         hover:shadow-[0_0_25px_rgba(37,99,235,0.6)]
                                         active:scale-[0.98] uppercase tracking-wider text-white">
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
