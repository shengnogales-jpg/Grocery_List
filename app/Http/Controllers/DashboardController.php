<?php

namespace App\Http\Controllers;

use App\Models\GroceryItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers        = User::count();
        $totalItems        = GroceryItem::where('user_id', Auth::id())->count();
        $purchasedItems    = GroceryItem::where('user_id', Auth::id())->where('is_purchased', true)->count();
        $pendingItems      = GroceryItem::where('user_id', Auth::id())->where('is_purchased', false)->count();

        // Items per category for chart
        $categoryData = GroceryItem::where('user_id', Auth::id())
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        // Monthly items added (last 6 months)
        $monthlyData = GroceryItem::where('user_id', Auth::id())
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('count(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('dashboard.index', compact(
            'totalUsers',
            'totalItems',
            'purchasedItems',
            'pendingItems',
            'categoryData',
            'monthlyData'
        ));
    }
}
