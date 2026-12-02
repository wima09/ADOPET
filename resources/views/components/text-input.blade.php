@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-bark-light focus:border-bark focus:ring-bark rounded-xl shadow-sm']) }}>