<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pendaftaran = Pendaftaran::all();
        return response()->json(['success' => true, 'data' => $pendaftaran], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'ekskul' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $user = Auth::user(); // 🔥 AUTO USER

    // ❌ Cegah daftar 2x
    $cek = Pendaftaran::where('user_id', $user->id)->first();
    if ($cek) {
        return response()->json([
            'message' => 'Kamu sudah daftar ekskul'
        ], 400);
    }

    $pendaftaran = Pendaftaran::create([
        'user_id' => $user->id,
        'ekskul' => $request->ekskul,
    ]);

    return response()->json([
        'success' => true,
        'data' => $pendaftaran
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $pendaftaran = Pendaftaran::with('user')->find($id);

        if (!$pendaftaran) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    return response()->json([
            'success' => true,
            'data' => $pendaftaran
        ], 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'ekskul' => 'required|string|max:255',
    ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $pendaftaran = Pendaftaran::find($id);

        if (!$pendaftaran) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pendaftaran->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $pendaftaran
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(string $id)
{
    $user = Auth::user();

    $pendaftaran = Pendaftaran::find($id);

    if (!$pendaftaran) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    // 🔥 Pastikan cuma user sendiri yang bisa hapus
    if ($pendaftaran->user_id != $user->id) {
        return response()->json([
            'message' => 'Tidak punya akses'
        ], 403);
    }

    $pendaftaran->delete();

    return response()->json([
        'success' => true,
        'message' => 'Berhasil dihapus'
    ], 200);
}
    }
