<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Seu carrinho está vazio');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return view('orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address.name' => 'required|string|max:255',
            'shipping_address.address' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.state' => 'required|string|max:255',
            'shipping_address.zip_code' => 'required|string|max:10',
            'shipping_address.phone' => 'required|string|max:20',
            'payment_method' => 'required|string|in:credit_card,debit_card,pix,boleto'
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Carrinho vazio'
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Verificar estoque
            foreach ($cartItems as $item) {
                if ($item->product->stock < $item->quantity) {
                    throw new \Exception("Estoque insuficiente para o produto: {$item->product->name}");
                }
            }

            // Calcular total
            $total = $cartItems->sum(function ($item) {
                return $item->quantity * $item->price;
            });

            // Preparar itens do pedido
            $orderItems = $cartItems->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total' => $item->quantity * $item->price
                ];
            })->toArray();

            // Criar pedido
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
                'items' => $orderItems,
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending'
            ]);

            // Atualizar estoque
            foreach ($cartItems as $item) {
                $item->product->decrement('stock', $item->quantity);
            }

            // Limpar carrinho
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('orders.confirmation')->with([
                'order_number' => $order->order_number,
                'success' => 'Pedido criado com sucesso'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function confirmation()
    {
        if (!session('order_number')) {
            return redirect()->route('products.index');
        }

        $orderNumber = session('order_number');
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->first();

        return view('orders.confirmation', compact('order'));
    }
}
