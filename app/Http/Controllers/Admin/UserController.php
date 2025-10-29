<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has("search") && $request->search != "") {
            $query->where("name", "like", "%" . $request->search . "%")
                  ->orWhere("email", "like", "%" . $request->search . "%");
        }

        if ($request->has("role") && $request->role != "") {
            if ($request->role == "admin") {
                $query->where("is_admin", true);
            } elseif ($request->role == "customer") {
                $query->where("is_admin", false);
            }
        }

        $users = $query->paginate(15);

        return view("admin.users.index", compact("users"));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Prevenir a exclusão do próprio usuário logado ou do último admin
        if ($user->id == auth()->id() || (User::where("is_admin", true)->count() == 1 && $user->is_admin)) {
            return response()->json([
                "success" => false,
                "message" => "Não é possível excluir este usuário."
            ], 403);
        }
        $user->delete();

        return response()->json([
            "success" => true,
            "message" => "Usuário removido com sucesso",
        ]);
    }
}


