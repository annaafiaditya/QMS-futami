<?php

namespace App\Http\Controllers;

use App\Models\VisitLink;
use App\Models\SopItem;
use Illuminate\Http\Request;

class VisitLinkController extends Controller
{
    public function store(Request $request, SopItem $sopItem)
    {
        $data = $request->validate(['url' => 'required|url']);
        $sopItem->visitLinks()->create($data);
        return redirect()->back();
    }

    public function visit(VisitLink $visitLink)
    {
        // mark visited
        $visitLink->update(['visited_at' => now()]);
        return redirect()->away($visitLink->url);
    }

    public function destroy(VisitLink $visitLink)
    {
        $visitLink->delete();
        return redirect()->back();
    }
}
