<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function HomeService(): View
    {
        return view('admin.body.service.index');
    }
}
