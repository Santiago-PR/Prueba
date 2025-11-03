<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class alert2 extends Component
{
    public $class;

    public function __construct($type = 'info')
    {

        switch ($type) {
            case 'Info':
                $class = 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400';
                break;

            case 'Danger':
                $class = 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400';            # code...
                break;

            case 'Success':
                $class = 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400';           # code...
                break;

            case 'Warning':
                $class = 'text-yellow-800 bg-yellow-50 dark:bg-gray-800 dark:text-yellow-400';
                break;

            case 'Dark':
                $class = 'text-gray-800 bg-gray-50 dark:bg-gray-800 dark:text-gray-400';
                break;

            default:
                $class = 'text-blue-800 bg-blue-50 dark:bg-gray-800 dark:text-blue-400';
                break;
        }
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert2');
    }
}
