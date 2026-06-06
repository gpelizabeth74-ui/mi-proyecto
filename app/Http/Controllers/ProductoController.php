<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index(){
        $productos = Producto::orderBy('id','desc')->get();

        $stats =[
            'total' => $productos->count(),
            'valor_total'=> $productos->sum(fn($p)=> $p->precio * $p->stock),
            'sin_stock' => $productos -> where('stock',0)->count(),
            'en_stock' => $productos -> where('stock','>',0)->count(),
        ];
        return view('productos.index', compact('productos','stats'));
    }
}
