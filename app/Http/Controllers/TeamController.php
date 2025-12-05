<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Brand;

class TeamController extends Controller
{
    public function ShowTeam(): View
    {
        $brands = Brand::all();
        return view('team.index', compact('brands'));
    }
}
