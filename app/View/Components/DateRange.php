<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DateRange extends Component
{
    public string $id;
    public string $action;

    public function __construct($id = 'date', $action = '#')
    {
        $this->id = $id;
        $this->action = $action;
    }

    public function render(): view
    {
        return view('components.date-range');
    }
}
