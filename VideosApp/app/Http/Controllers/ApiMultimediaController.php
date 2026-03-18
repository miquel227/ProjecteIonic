<?php

namespace App\Http\Controllers;

use App\Models\Multimedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiMultimediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retornem tots els arxius ordenats del més nou al més antic
        $multimedia = Multimedia::orderBy('created_at', 'desc')->get();
        return response()->json($multimedia, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validem que ens enviïn un títol i un arxiu vàlid (fotos o vídeos)
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:mp4,mov,avi,jpeg,png,jpg,webp|max:102400', // Màxim 100MB aprox
        ]);

        // 2. Comprovem si hi ha un arxiu a la petició
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Guardem l'arxiu a la carpeta 'multimedia' del disc 'public' (localStorage)
            $path = $file->store('multimedia', 'public'); 
            $type = $file->getClientMimeType();

            // 3. Creem el registre a la base de dades
            $multimedia = Multimedia::create([
                'user_id' => $request->user()->id,
                'title' => $request->title,
                'file_path' => $path,
                'file_type' => $type,
            ]);

            return response()->json([
                'message' => 'Arxiu multimèdia pujat correctament!',
                'data' => $multimedia
            ], 201);
        }

        return response()->json(['message' => 'No s\'ha rebut cap arxiu.'], 400);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $multimedia = Multimedia::findOrFail($id);
        return response()->json($multimedia, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $multimedia = Multimedia::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $multimedia->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'message' => 'Arxiu actualitzat correctament',
            'data' => $multimedia
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $multimedia = Multimedia::findOrFail($id);

        // 1. Esborrem l'arxiu físic del disc 'public'
        if (Storage::disk('public')->exists($multimedia->file_path)) {
            Storage::disk('public')->delete($multimedia->file_path);
        }

        // 2. Esborrem el registre de la base de dades
        $multimedia->delete();

        return response()->json(['message' => 'Arxiu eliminat correctament'], 200);
    }
}
