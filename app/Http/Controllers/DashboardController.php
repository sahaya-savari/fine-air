<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Blog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get statistics
        $stats = $this->getStats();
        
        // Get top selling products
        $topProducts = $this->getTopProducts();
        
        // Get recent activities
        $activities = $this->getRecentActivities();
        
        // Get low stock items
        $lowStockItems = $this->getLowStockItems();
        
        return view('dashboard', compact('stats', 'topProducts', 'activities', 'lowStockItems'));
    }

    /**
     * Get dashboard statistics.
     *
     * @return array
     */
    private function getStats()
    {
        return [
            'total_products' => Products::count(),
            'new_products' => Products::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'total_blogs' => Blog::count(),
            'published_blogs' => Blog::where('status', 'published')->count(),
            'total_users' => User::count(),
            'new_users' => User::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'low_stock' => Products::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock' => Products::where('stock', 0)->count(),
        ];
    }

    /**
     * Get top selling products.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getTopProducts()
    {
        return Products::latest()->take(5)->get();
    }

    /**
     * Get recent activities.
     *
     * @return array
     */
    private function getRecentActivities()
    {
        $activities = [];
        
        // Get recent products
        $recentProducts = Products::latest()->take(3)->get();
        foreach ($recentProducts as $product) {
            $activities[] = [
                'message' => 'New product "' . $product->name . '" added',
                'time' => $product->created_at->diffForHumans(),
                'color' => 'blue'
            ];
        }
        
        // Get recent blogs
        $recentBlogs = Blog::latest()->take(3)->get();
        foreach ($recentBlogs as $blog) {
            $activities[] = [
                'message' => 'New blog post "' . $blog->title . '" published',
                'time' => $blog->created_at->diffForHumans(),
                'color' => 'purple'
            ];
        }
        
        // Sort activities by time (newest first)
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        // Take only latest 5 activities
        $activities = array_slice($activities, 0, 5);
        
        // If no activities, add welcome message
        if (empty($activities)) {
            $activities[] = [
                'message' => 'Welcome to your dashboard! Start adding products.',
                'time' => 'Just now',
                'color' => 'green'
            ];
        }
        
        return $activities;
    }

    /**
     * Get low stock items.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getLowStockItems()
    {
        return Products::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();
    }
}