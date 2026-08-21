<?php

namespace App\Http\Controllers;
use App\Models\Perfumes;

use Illuminate\Http\Request;

class perfumesController extends Controller
{
    public function index()
    {
        if(!auth()->check()){
            return redirect('/hub');
        }
        return view('parfums.index')->with([
            'perfumes' => Perfumes::all(),
        ]);
        
    }

    public function create(){
        return view('parfums.create');
    }

    public function edit($id){
        $perfume = Perfumes::find($id);
        return view('parfums.edit')->with([
            'perfume' => $perfume,
        ]);
    }

    public function show($id){
        $perfume = Perfumes::find($id);
        return view('parfums.show')->with([
            'perfume' => $perfume,
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'nombre' => 'required',
            'brand' => 'required',
            'concentracion' => 'required|in:EDC,EDT,EDP,P',
            'tipo' => 'required|in:D,N,A',
            'size' => 'required|in:50,100,150,200',
            'precio' => 'required|numeric',
            'cantidad' => 'required|integer',
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $originalName = $request->file('image')->getClientOriginalName();
            
            $request->file('image')->move(public_path('images'), $originalName);
            $imagePath = 'images/' . $originalName; 
        }

        Perfumes::create([
            'name' => $request->nombre,
            'marca' => $request->brand,
            'tipo' => $request->tipo,
            'concentracion' => $request->concentracion,
            'precio' => $request->precio,
            'tamano' => $request->size,
            'cantidad' => $request->cantidad,
            'imagen' => $imagePath,
        ]);

        return redirect()->route('perfumes.index')->with('success', 'Perfume registrado correctamente');
    }

    public function update(Request $request, $id){
        $request->validate([
            'nombre' => 'required',
            'brand' => 'required',
            'tipo' => 'required',
            'concentracion' => 'required',
            'precio' => 'required|numeric',
            'size' => 'required',
            'cantidad' => 'required|integer',
        ]);

        Perfumes::where('id', $id)->update([
            'name' => $request->nombre,
            'marca' => $request->brand,
            'tipo' => $request->tipo,
            'concentracion' => $request->concentracion,
            'precio' => $request->precio,
            'tamano' => $request->size,
            'cantidad' => $request->cantidad,
        ]);

        
        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);
            $perfume = Perfumes::find($id);
            if ($perfume->imagen) {
                $imagePath = public_path($perfume->imagen);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $originalName = $request->file('image')->getClientOriginalName();
            
            $request->file('image')->move(public_path('images'), $originalName);
            $imagePath = 'images/' . $originalName; 

            $perfume->imagen = $imagePath;
            $perfume->save();

        }
        
        return redirect()->route('perfumes.index')->with('success', 'Perfume actualizado correctamente');
    }
    
    public function destroy($id){
        $perfume = Perfumes::find($id);
        if ($perfume->imagen) {
            $imagePath = public_path($perfume->imagen);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $perfume->delete();
        return redirect()->route('perfumes.index')->with('success', 'Perfume eliminado correctamente');
    }
}
