<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class Button extends Component
{
    public $name;
    public $isRed;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(string $name, bool $isRed)
    {
        $this->name = $name;
        $this->isRed = $isRed;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.button');
    }
}
