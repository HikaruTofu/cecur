<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Multipic;

class PartnerController extends Controller
{
    public function ShowPartner(): View
    {
        $funding = Multipic::where('type', 'funding')->get();
        $city = Multipic::where('type', 'city')->get();
        $implementing = Multipic::where('type', 'implementing')->get();
        $university = Multipic::where('type', 'university')->get();
        
        // Combine all for the view
        $images = Multipic::all();
        
        return view('partner.index', compact('funding', 'implementing', 'city', 'university', 'images'));
    }
}
