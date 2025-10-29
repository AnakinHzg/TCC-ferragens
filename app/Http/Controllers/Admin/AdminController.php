<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->is_admin) {
                abort(403, 'Acesso negado');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'monthly_sales' => Order::whereMonth('created_at', now()->month)->sum('total'),
            'active_users' => User::where('is_admin', false)->count(),
        ];

        $salesData = [
            'labels' => [],
            'data' => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $salesData['labels'][] = $date->format('d/m');
            $salesData['data'][] = Order::whereDate('created_at', $date)->sum('total');
        }

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 5)->where('stock', '>', 0)->take(5)->get();

        // Dados para gráfico de categorias
        $categories = Category::withCount('products')->get();
        $categoryData = [
            'labels' => $categories->pluck('name')->toArray(),
            'data' => $categories->pluck('products_count')->toArray(),
        ];

        return view('admin.dashboard', compact('stats', 'salesData', 'recentOrders', 'lowStockProducts', 'categoryData'));
    }

    // Gerenciamento de Pedidos
    public function orders()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status do pedido atualizado'
        ]);
    }

    // Gerenciamento de Avaliações
    public function reviews()
    {
        $reviews = Review::with(['user', 'product'])->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['approved' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Avaliação aprovada'
        ]);
    }

    public function rejectReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Avaliação rejeitada'
        ]);
    }
}
