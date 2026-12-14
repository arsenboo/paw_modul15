<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->get();
        $labels = $positions->pluck('name');
        $data = $positions->pluck('employees_count');

        return view('home', compact('pageTitle', 'labels', 'data'));
    }
}