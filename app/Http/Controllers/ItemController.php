<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\item;
use Illuminate\Http\Request; 
use Illuminate\Http\Response;


class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        return response()->json($items, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([ 
            'kode' => 'required|string|max:15', 
            'nama' => 'required|string|max:100', 
            'satuan' => 'nullable|string|max:20',
            'hargabeli' => 'nullable|numeric|min:0', 
            'hargajual' => 'nullable|numeric|min:0',
        ]);
         $item = Item::create($validatedData);
          return response()->json($item, Response::HTTP_CREATED); 
    }
     

    /**
     * Display the specified resource.
     */
    public function show(item $item)
    {
        return response()->json($item, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $m)
    {
        $validatedData = $request->validate([ 
            'kode' => 'required|string|max:15', 
            'nama' => 'required|string|max:100',
            'satuan' => 'nullable|string|max:20', 
            'hargabeli' => 'nullable|numeric|min:0', 
            'hargajual' => 'nullable|numeric|min:0',
        ]);
        $m->update($validatedData);
        return response()->json($m, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(item $item)
    {
        $item->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
