<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Project;
use App\Models\News;
use App\Models\Multipic;
use App\Models\Brand;
use App\Models\User;
use App\Models\Log;

class AdminController extends Controller
{
    public function index(): View
    {
        // Fetch real statistics
        $projectCount = Project::count();
        $newsCount = News::where('type', 'news')->count();
        $blogCount = News::where('type', 'blog')->count();
        $eventCount = News::where('type', 'event')->count();
        $mediaCount = News::where('type', 'media')->count();
        $partnerCount = Multipic::count();
        $teamCount = Brand::count();
        $userCount = User::count();
        
        // Recent activity (last 5 logs)
        $recentLogs = Log::latest()->limit(5)->get();

        // Traffic Data - Weekly (Last 7 Days)
        $weeklyTraffic = DB::table('visitors')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $weekDates = $weeklyTraffic->pluck('date');
        $weekCounts = $weeklyTraffic->pluck('count');

        // Traffic Data - Monthly (Last 12 Months)
        $monthlyTraffic = DB::table('visitors')
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->get();

        $monthLabels = $monthlyTraffic->pluck('month');
        $monthCounts = $monthlyTraffic->pluck('count');

        return view('admin.index', compact(
            'projectCount', 'newsCount', 'blogCount', 'eventCount', 
            'mediaCount', 'partnerCount', 'teamCount', 'userCount', 
            'recentLogs', 'weekDates', 'weekCounts', 'monthLabels', 'monthCounts'
        ));
    }
}
