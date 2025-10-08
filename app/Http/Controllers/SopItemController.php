<?php

namespace App\Http\Controllers;

use App\Models\SopItem;
use App\Models\Sop;
use Illuminate\Http\Request;

class SopItemController extends Controller
{
    public function index(Sop $sop)
    {
        $items = $sop->items()->with(['visitLinks','notes'])->get();
        return view('sop_items.index', compact('sop','items'));
    }

    public function create(Sop $sop)
    {
        return view('sop_items.create', compact('sop'));
    }

    public function store(Request $request, Sop $sop)
    {
        $data = $request->validate(['title' => 'required|string', 'content' => 'nullable|string']);
        $sop->items()->create($data);
        return redirect()->route('sops.show', $sop);
    }

    public function show(SopItem $sopItem)
    {
        return view('sop_items.show', ['item' => $sopItem]);
    }

    public function edit(SopItem $sopItem)
    {
        return view('sop_items.edit', ['item' => $sopItem]);
    }

    public function update(Request $request, SopItem $sopItem)
    {
        $data = $request->validate(['title' => 'required|string', 'content' => 'nullable|string']);
        $sopItem->update($data);
        return redirect()->route('sops.show', $sopItem->sop);
    }

    public function destroy(SopItem $sopItem)
    {
        $sop = $sopItem->sop;
        $sopItem->delete();
        return redirect()->route('sops.show', $sop);
    }
}
