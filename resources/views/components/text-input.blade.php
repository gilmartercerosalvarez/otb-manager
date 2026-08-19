@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#e3e3e0] dark:border-[#3E3E3A] dark:bg-[#0a0a0a] dark:text-[#EDEDEC] focus:border-brand-accent focus:ring-brand-accent rounded-sm shadow-sm']) }}>
