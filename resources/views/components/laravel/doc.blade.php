

<div {{ $attributes->class(['p-6']) }}>
    <div class="flex items-center">
        {{ $title }}
    </div>

    <div class="ml-12">
        <div class="mt-2 text-gray-600 dark:text-gray-400 text-sm">
            {{ $slot }}
        </div>
    </div>
</div>
