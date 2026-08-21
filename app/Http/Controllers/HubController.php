<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\perfumes;
use App\Models\Carritos;

class HubController extends Controller
{
    public function index()
    {
        if(!auth()->check()) {
            return view('hub')->with([
                'perfumes' => perfumes::all(),
            ]);
        }
        return view('hub')->with([
            'usuarios' => User::where('id',auth()->user()->id)->get(),
            'perfumes' => perfumes::all(),
            'carrito'=> Carritos::where('cliente_id', auth()->user()->id)->get(),
        ]);
    }
    
    public function tipo($tipo)
    {
        $perfumes = perfumes::where('tipo', $tipo)->get();

        if(!auth()->check()) {
            return view('hub')->with([
                'perfumes' => perfumes::all(),
            ]);
        }
        
        $usuarios = User::where('id', auth()->user()->id)->get();
        return view('hub')->with([
            'usuarios' => $usuarios,
            'perfumes' => $perfumes,
            'carrito'=> Carritos::where('cliente_id', auth()->user()->id)->get(),
        ]);
    }
}
