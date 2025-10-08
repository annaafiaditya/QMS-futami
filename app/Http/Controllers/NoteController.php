<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\SopItem;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request, SopItem $sopItem)
    {
        $data = $request->validate(['content' => 'required|string']);
        $data['user_id'] = $request->user()->id ?? null;
        $sopItem->notes()->create($data);
        return redirect()->back();
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->back();
    }
}
