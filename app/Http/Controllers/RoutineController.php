<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoutineController extends Controller
{
    public function index(Request $request): View
    {
        return view('routine.index', [
            'profile' => $request->user()->skinProfile,
            'routines' => [
                [
                    'key' => 'morning',
                    'title' => 'Rutinitas pagi',
                    'subtitle' => 'Lindungi kulit sebelum beraktivitas.',
                    'steps' => Category::forTime('morning')->orderBy('step_order')->get(),
                ],
                [
                    'key' => 'night',
                    'title' => 'Rutinitas malam',
                    'subtitle' => 'Beri kulit waktu untuk pulih.',
                    'steps' => Category::forTime('night')->orderBy('step_order')->get(),
                ],
            ],
        ]);
    }
}