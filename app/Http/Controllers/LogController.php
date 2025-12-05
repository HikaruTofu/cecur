<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Log;

class LogController extends Controller
{
    public function ShowLog(): View
    {
        $log = Log::all();
        
        return view('admin.log.index', compact('log'));
    }
}
