<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        // Produtos em destaque (mais vendidos ou com melhor avaliação)
        $featuredProducts = Product::with(['category', 'reviews'])
            ->where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Categorias ativas
        $categories = Category::where('active', true)
            ->withCount('products')
            ->get();

        // Avaliações recentes aprovadas
        $recentReviews = Review::with(['user', 'product'])
            ->where('approved', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', compact('featuredProducts', 'categories', 'recentReviews'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000'
        ]);

        // Aqui você pode implementar o envio de email
        // Por enquanto, apenas retornamos uma resposta de sucesso
        
        return response()->json([
            'success' => true,
            'message' => 'Mensagem enviada com sucesso! Entraremos em contato em breve.'
        ]);
    }
}
