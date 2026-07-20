<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-semibold text-slate-900">Register Your Cafeteria</h2>
        <p class="mt-2 text-sm text-slate-500">Set up your own cafeteria on Cafeteria MIS and manage it as its administrator.</p>
        <span class="mt-3 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">New business account</span>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="tenant_name" :value="__('Cafeteria / Business Name')" />
            <x-text-input id="tenant_name" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm" type="text" name="tenant_name" :value="old('tenant_name')" required autofocus autocomplete="organization" />
            <x-input-error :messages="$errors->get('tenant_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Your Name')" />
            <x-text-input id="name" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm" type="text" name="name" :value="old('name')" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative">
                <x-text-input id="password" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm pr-12" type="password" name="password" required autocomplete="new-password" />
                <button type="button" class="position-absolute btn btn-sm btn-light" id="toggleRegPassword" style="top:10px;right:10px;position:absolute;padding:6px 8px;border-radius:8px;">
                    <i class="bi bi-eye" id="toggleRegPasswordIcon"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="relative">
                <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl border-slate-300 shadow-sm pr-12" type="password" name="password_confirmation" required autocomplete="new-password" />
                <button type="button" class="position-absolute btn btn-sm btn-light" id="toggleRegPasswordConfirm" style="top:10px;right:10px;position:absolute;padding:6px 8px;border-radius:8px;">
                    <i class="bi bi-eye" id="toggleRegPasswordConfirmIcon"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-3">
            <x-primary-button class="w-full py-3 text-base rounded-xl">
                {{ __('Register') }}
            </x-primary-button>

            <a href="{{ route('login') }}" class="text-center text-sm text-slate-600 hover:text-slate-900">
                {{ __('Already registered? Log in instead.') }}
            </a>
        </div>
    </form>
</x-guest-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function wire(toggleId, inputId, iconId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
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
        }

        wire('toggleRegPassword', 'password', 'toggleRegPasswordIcon');
        wire('toggleRegPasswordConfirm', 'password_confirmation', 'toggleRegPasswordConfirmIcon');
    });
</script>
@endpush
