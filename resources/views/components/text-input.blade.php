@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'w-full border-gray-300 bg-gray-100
        dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300
        focus:border-blue-500 dark:focus:border-blue-600
        focus:ring-blue-500 dark:focus:ring-blue-600
        rounded-md shadow-sm'
        ])
    }}
/>
