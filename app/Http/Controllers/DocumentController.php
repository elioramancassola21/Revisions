<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Fiche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function store(Request $request, Fiche $fiche)
    {
        $request->validate([
            'fichier' => 'required|file|max:10240|mimes:pdf,png,jpg,jpeg,txt,docx,pptx,xlsx,zip',
        ]);

        $fichier = $request->file('fichier');

        $fiche->documents()->create([
            'nom'    => Str::limit($fichier->getClientOriginalName(), 200, ''),
            'chemin' => $fichier->store('documents', 'public'),
        ]);

        return back()->with('success', 'Document ajouté.');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->chemin);
        $document->delete();

        return back()->with('success', 'Document supprimé.');
    }
}