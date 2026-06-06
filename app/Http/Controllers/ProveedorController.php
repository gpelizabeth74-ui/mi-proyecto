<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
    public function index(){
        $proveedores = Proveedor::orderBy('id', 'desc')->get();

        $stats = [
            'total' => $proveedores->count(),
            'activos' => $proveedores->where('estado_activo', 1)->count(),
            'inactivos' => $proveedores->where('estado_activo', 0)->count(),
        ];
        
        return view('proveedores.index', compact('proveedores', 'stats'));
    }
}
