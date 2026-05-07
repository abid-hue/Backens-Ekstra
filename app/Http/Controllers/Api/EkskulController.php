<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EkskulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eskul = Ekskul::all();
        return response()->json([
            'success' => true,
            'data' => $eskul
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */


public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255|unique:ekskuls,nama',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $ekskul = Ekskul::create([
        'nama' => $request->nama,
    ]);

    return response()->json([
        'success' => true,
        'data' => $ekskul
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
  return Ekskul::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $ekskul = Ekskul::find($id);

    if (!$ekskul) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255|unique:ekskuls,nama,' . $id,
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $ekskul->update([
        'nama' => $request->nama,
    ]);

    return response()->json([
        'success' => true,
        'data' => $ekskul
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $ekskul = Ekskul::find($id);

    if (!$ekskul) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    $ekskul->delete();

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil dihapus'
    ], 200);
}
}
