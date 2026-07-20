<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-red-500 to-amber-500 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-normal shadow-lg shadow-red-500/20 hover:from-red-600 hover:to-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
