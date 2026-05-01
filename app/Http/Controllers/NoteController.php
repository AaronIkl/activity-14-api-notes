<?php
namespace App\Http\Controllers;
use App\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index() {
        return response()->json(Note::all(), 200);
    }

    public function store(Request $request) {
        $note = Note::create($request->all());
        return response()->json([
            'message' => 'Nota creada con éxito',
            'note' => $note
        ], 201);
    }

    public function show($id) {
        $note = Note::find($id);
        if(is_null($note)) return response()->json(['message' => 'Nota no encontrada'], 404);
        return response()->json($note, 200);
    }

    public function update(Request $request, $id) {
        $note = Note::find($id);
        if(is_null($note)) return response()->json(['message' => 'Nota no encontrada'], 404);
        $note->update($request->all());
        return response()->json([
            'message' => 'Nota actualizada con éxito',
            'note' => $note
        ], 200);
    }

    public function destroy($id) {
        $note = Note::find($id);
        if(is_null($note)) return response()->json(['message' => 'Nota no encontrada'], 404);
        $note->delete();
        return response()->json(['message' => 'Nota eliminada'], 200);
    }
}