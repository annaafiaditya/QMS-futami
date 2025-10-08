<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        $query = request('q');
        $productions = Production::with('departments')
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('productions.index', compact('productions', 'query'));
    }

    public function create()
    {
        return view('productions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string', 'description' => 'nullable|string']);
        Production::create($data);
        return redirect()->route('productions.index');
    }

    public function show(Production $production)
    {
        $dq = request('dq');
        $departments = $production->departments()->when($dq, function ($q) use ($dq) {
            $q->where('name', 'like', "%{$dq}%");
        })->orderBy('name')->paginate(10)->withQueryString();

        return view('productions.show', compact('production', 'departments', 'dq'));
    }

    public function edit(Production $production)
    {
        return view('productions.edit', compact('production'));
    }

    public function update(Request $request, Production $production)
    {
        $data = $request->validate(['name' => 'required|string', 'description' => 'nullable|string']);
        $production->update($data);
        return redirect()->route('productions.index');
    }

    public function destroy(Production $production)
    {
        $production->delete();
        return redirect()->route('productions.index');
    }
}
