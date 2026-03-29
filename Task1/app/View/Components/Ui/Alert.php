<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public string $classes;

    public function __construct(
        public string $type = 'success'
    ) {
        $this->classes = match ($this->type) {
            'error' => 'mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800',
            default => 'mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800',
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.ui.alert');
    }
}
