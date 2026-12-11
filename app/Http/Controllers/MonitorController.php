<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class MonitorController extends Controller
{
    /**
     * Display live MySQL status, table row counts, and recent records for inspection.
     */
    public function index(): View
    {
        $dbConnected = false;
        $mysqlVersion = 'Unavailable';
        $dbError = null;

        $counts = [
            'users' => 0,
            'categories' => 0,
            'listings' => 0,
            'orders' => 0,
            'order_items' => 0,
            'sessions' => 0,
            'cache' => 0,
            'jobs' => 0,
        ];

        $recentListings = collect();
        $recentOrders = collect();

        try {
            $versionRow = DB::selectOne('SELECT VERSION() AS version');
            $mysqlVersion = $versionRow?->version ?? 'Connected';
            $dbConnected = true;

            foreach (array_keys($counts) as $table) {
                $counts[$table] = DB::table($table)->count();
            }

            $recentListings = Listing::query()
                ->with(['seller', 'category'])
                ->latest()
                ->take(10)
                ->get();

            $recentOrders = Order::query()
                ->with('buyer')
                ->latest()
                ->take(5)
                ->get();
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('monitor.index', [
            'dbConnected' => $dbConnected,
            'mysqlVersion' => $mysqlVersion,
            'dbError' => $dbError,
            'counts' => $counts,
            'recentListings' => $recentListings,
            'recentOrders' => $recentOrders,
        ]);
    }
}
