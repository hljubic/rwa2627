<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return 'Knjižnica – vježbe iz kolegija Razvoj web aplikacija';
    }

    public function greet(string $name)
    {
        return 'Pozdrav, ' . e($name) . '!';
    }

    public function info()
    {
        return [
            'aplikacija' => 'Knjižnica',
            'laravel' => app()->version(),
            'vrijeme' => now()->toDateTimeString(),
        ];
    }
}
