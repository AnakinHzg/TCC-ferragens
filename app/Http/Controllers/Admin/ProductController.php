<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with("category");

        if ($request->has("search") && $request->search != "") {
            $query->where("name", "like", "%" . $request->search . "%")
                  ->orWhere("sku", "like", "%" . $request->search . "%");
        }

        if ($request->has("category") && $request->category != "") {
            $query->where("category_id", $request->category);
        }

        if ($request->has("stock_status") && $request->stock_status != "") {
            if ($request->stock_status == "in_stock") {
                $query->where("stock", ">", 0);
            } elseif ($request->stock_status == "low_stock") {
                $query->where("stock", ">", 0)->where("stock", "<=", 5);
            } elseif ($request->stock_status == "out_of_stock") {
                $query->where("stock", 0);
            }
        }

        if ($request->has("sort") && $request->sort != "") {
            $query->orderBy($request->sort);
        } else {
            $query->orderBy("created_at", "desc");
        }

        $products = $query->paginate(15);
        $categories = Category::all();

        return view("admin.products.index", compact("products", "categories"));
    }

    public function create()
    {
        $categories = Category::where("active", true)->get();
        return view("admin.products.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "sku" => "required|string|unique:products,sku",
            "category_id" => "required|exists:categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "image_url" => "nullable|url|max:2048",
        ]);

        $data = $request->all();
        $data["slug"] = Str::slug($request->name);

        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("products", "public");
            $data["image"] = $imagePath;
        } elseif ($request->filled("image_url")) {
            try {
                $response = Http::get($request->image_url);
                if ($response->successful()) {
                    $contents = $response->body();
                    $name = basename($request->image_url);
                    $path = 'products/' . Str::random(40) . '.' . pathinfo($name, PATHINFO_EXTENSION);
                    Storage::disk('public')->put($path, $contents);
                    $data['image'] = $path;
                }
            } catch (\Exception $e) {
                // Log the error or handle it as needed
            }
        }

        Product::create($data);

        return redirect()
            ->route("admin.products.index")
            ->with("success", "Produto criado com sucesso");
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where("active", true)->get();
        return view("admin.products.edit", compact("product", "categories"));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            "name" => "required|string|max:255",
            "description" => "required|string",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "sku" => "required|string|unique:products,sku," . $id,
            "category_id" => "required|exists:categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "image_url" => "nullable|url|max:2048",
        ]);

        $data = $request->all();
        $data["slug"] = Str::slug($request->name);

        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("products", "public");
            $data["image"] = $imagePath;
        } elseif ($request->filled("image_url")) {
            try {
                $response = Http::get($request->image_url);
                if ($response->successful()) {
                    $contents = $response->body();
                    $name = basename($request->image_url);
                    $path = 'products/' . Str::random(40) . '.' . pathinfo($name, PATHINFO_EXTENSION);
                    Storage::disk('public')->put($path, $contents);
                    $data['image'] = $path;
                }
            } catch (\Exception $e) {
                // Log the error or handle it as needed
            }
        }

        $product->update($data);

        return redirect()
            ->route("admin.products.index")
            ->with("success", "Produto atualizado com sucesso");
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            "success" => true,
            "message" => "Produto removido com sucesso",
        ]);
    }
}

