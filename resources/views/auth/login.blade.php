<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-semibold text-slate-900">Welcome Back</h2>
        <p class="mt-2 text-sm text-slate-500">Sign in to access your cafeteria dashboard and manage orders, inventory, and sales.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative">
                <x-text-input id="password" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm pr-12" type="password" name="password" required autocomplete="current-password" />
                <button type="button" class="position-absolute btn btn-sm btn-light" id="togglePassword" style="top:10px;right:10px;position:absolute;padding:6px 8px;border-radius:8px;">
                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-600 hover:text-indigo-700" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="flex flex-col gap-3">
            <x-primary-button class="w-full py-3 text-base rounded-xl">
                {{ __('Log in') }}
            </x-primary-button>

            <a href="{{ route('register') }}" class="text-center text-sm text-slate-600 hover:text-slate-900">
                {{ __('Need an account? Register now.') }}
            </a>
        </div>
    </form>
</x-guest-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('togglePassword');
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        if (toggle && input) {
            toggle.addEventListener('click', function () {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        }
    });
</script>
@endpush
