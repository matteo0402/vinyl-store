<button
    {{ $attributes
        ->merge([
            'class' => $classes(),
            'type' => 'button',
            'disabled' => $disabled,
        ])
    }}
>
    {{ $slot }}
</button>
