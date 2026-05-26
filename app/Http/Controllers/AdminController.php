<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $totalItemsSold = Order::sum('quantity');
        
        $recentOrders = Order::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $topProducts = Order::selectRaw('product_id, SUM(quantity) as total_sold, SUM(total) as revenue')
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'totalItemsSold',
            'recentOrders',
            'topProducts'
        ));
    }

    public function products()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function sales()
    {
        $orders = Order::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalRevenue = Order::sum('total');
        $totalItemsSold = Order::sum('quantity');
        $totalOrders = Order::count();

        return view('admin.sales', compact('orders', 'totalRevenue', 'totalItemsSold', 'totalOrders'));
    }
}
