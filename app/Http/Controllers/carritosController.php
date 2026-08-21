<?php

namespace App\Http\Controllers;
use App\Models\Perfumes;
use App\Models\Carritos;

use Illuminate\Http\Request;

class carritosController extends Controller
{
    public function index(){
        if(auth()->guest()){
            return redirect()->route('hub')->with('error', 'Debes iniciar sesión para ver el carrito.');
        }
        return view('carrito.index')->
        with('productos', Carritos::where('cliente_id', auth()->user()->id)->get());
    }

    public function add(Request $request, $id){
        if(auth()->guest()){
            return redirect()->route('hub')->with('error', 'Debes iniciar sesión para agregar productos al carrito.');
        }
        
        $usuario = auth()->user();
        $perfume = Perfumes::find($id);
        $carrito = Carritos::where('cliente_id', $usuario->id)->where('perfume_id', $id)->first();
        
        if($perfume->cantidad <=0){
            return redirect()->back()->with('error', 'No hay suficiente stock.');
        }

        if($carrito){
            if($carrito->cantidad >= $request->cant ){
                $carrito->cantidad = $request->cant;
                $carrito->save();
                return redirect()->back()->with('info', 'Carrito actualizado.');
            }else{
                $carrito->cantidad = $request->cant;
                $carrito->save();
                return redirect()->back()->with('info', 'Carrito actualizado.');
            }
        }

        Carritos::create([
            'cantidad' => $request->cant,
            'total' => $request->cant * $perfume->precio,
            'cliente_id' => $usuario->id,
            'perfume_id' => $id,
        ]);
        return redirect()->back()->with('success', 'Producto agregado a la bolsa.');
        
    }

    public function destroy($id){
        $carrito = Carritos::find($id);
        if($carrito){
            $carrito->delete();
            return redirect()->back()->with('error', 'Producto eliminado de la bolsa.');
        }
        return redirect()->back()->with('error', 'No se pudo eliminar el producto.');
    }
}
