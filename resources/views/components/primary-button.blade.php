<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#002045] focus:outline-none focus:ring-2 focus:ring-[#1a365d] focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
