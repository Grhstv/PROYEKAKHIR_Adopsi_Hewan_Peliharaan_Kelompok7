@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-[#dfe5dc] text-[#33483a] shadow-sm focus:border-[#52735c] focus:ring-[#52735c]/30']) }}>
