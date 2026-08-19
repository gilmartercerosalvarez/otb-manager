<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-brand border border-transparent rounded-sm font-medium text-sm text-white hover:bg-black focus:bg-black active:bg-black focus:outline-none focus:ring-2 focus:ring-brand-accent focus:ring-offset-2 dark:focus:ring-offset-[#161615] transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
