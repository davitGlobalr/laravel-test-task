<?php

namespace App\View\Components\form\FormElements;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DefaultInputs extends Component
{
    /**
     * Create a new component instance.
     *
     * @param string|null $formId   Optional form id for widget AJAX (e.g. widget-ticket-form).
     * @param bool        $apiNames When true, add name attributes for API (name, email, phone, subject, message, attachment).
     */
    public function __construct(
        public ?string $formId = null,
        public bool $apiNames = false,
    ) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.form-elements.default-inputs');
    }
}
