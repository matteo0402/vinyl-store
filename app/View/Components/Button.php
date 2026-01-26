<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $variant = 'solid',
        public string $color = 'primary',
        public string $size = 'md',
        public bool $disabled = false,
    ) {}

    public function classes(): string
    {
        $base = 'inline-flex items-center justify-center';

        $sizes = [
            'sm' => 'px-3 py-1.5 text-sm',
            'md' => 'px-4 py-2 text-sm',
            'lg' => 'px-6 py-3 text-base',
        ];

        $variants = [
            'solid' => [
                'primary' => 'bg-orange-500 text-white hover:bg-orange-600 focus:ring-orange-500',
                'danger'  => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
                'gray'    => 'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500',
            ],
            'outline' => [
                'primary' => 'border border-orange-600 text-orange-600 hover:bg-orange-50 focus:ring-orange-500',
                'danger'  => 'border border-red-600 text-red-600 hover:bg-red-50 focus:ring-red-500',
                'gray'    => 'border border-gray-400 text-gray-700 hover:bg-gray-50 focus:ring-gray-400',
            ],
            'ghost' => [
                'primary' => 'text-orange-600 hover:bg-orange-50 focus:ring-orange-500',
                'danger'  => 'text-red-600 hover:bg-red-50 focus:ring-red-500',
                'gray'    => 'text-gray-700 hover:bg-gray-100 focus:ring-gray-400',
            ],
        ];

        $disabled = $this->disabled
            ? 'opacity-50 cursor-not-allowed'
            : '';

        return implode(' ', [
            $base,
            $sizes[$this->size] ?? $sizes['md'],
            $variants[$this->variant][$this->color] ?? '',
            $disabled,
        ]);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
