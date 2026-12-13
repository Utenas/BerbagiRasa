@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-hijau focus:ring-hijau rounded-md shadow-sm']) }}>
