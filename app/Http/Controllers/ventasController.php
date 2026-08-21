<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ventas;
use App\Models\User;
use App\Models\carritos;
use App\Models\perfumes;
use Illuminate\Support\Facades\Auth;

class ventasController extends Controller
{
    public function pedidos($id){
            return view('user.pedidos')->with([
                'compras' => Ventas::where('cliente_id', $id)->get(),
            ]);
    }

    public function index(){
        return view('ventas.index')->with([
            'ventas' => Ventas::all(),
        ]);
    }

    public function show($id){
        return view('ventas.show')->with([
            'productos' => Ventas::where('id', $id)->get(),
        ]);
    }

    public function createOne(Request $request, $id){
        $carrito = Carritos::where('id', $id)->first();
        $perfume = Perfumes::where('id', $carrito->perfume_id)->first();
        $perfume->cantidad-= $carrito->cantidad;
        $perfume->save();
        $carrito->delete();
        return redirect()->back()->with('info', 'Tu compra esta siendo procesada.');
    }
}
