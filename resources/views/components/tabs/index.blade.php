<div {{ $attributes->merge(['class' => 'grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit mb-4 border border-gray-200 shadow-sm']) }}>
    {{ $slot }}
</div>