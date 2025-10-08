<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use App\Models\Department;
use Illuminate\Http\Request;

class SopController extends Controller
{
    public function index(Department $department)
    {
        $sops = $department->sops()->with('items')->get();
        return view('sops.index', compact('department','sops'));
    }

    public function create(Department $department)
    {
        return view('sops.create', compact('department'));
    }

    public function store(Request $request, Department $department)
    {
        $data = $request->validate(['title' => 'required|string', 'description' => 'nullable|string']);
        $department->sops()->create($data);
        return redirect()->route('departments.show', $department);
    }

    public function show(Sop $sop)
    {
        $iq = request('iq');
        $items = $sop->items()->when($iq, function ($q) use ($iq) {
            $q->where('title', 'like', "%{$iq}%");
        })->orderBy('title')->paginate(10)->withQueryString();

        return view('sops.show', compact('sop','items','iq'));
    }

    public function edit(Sop $sop)
    {
        return view('sops.edit', compact('sop'));
    }

    public function update(Request $request, Sop $sop)
    {
        $data = $request->validate(['title' => 'required|string', 'description' => 'nullable|string']);
        $sop->update($data);
        return redirect()->route('departments.show', $sop->department);
    }

    public function destroy(Sop $sop)
    {
        $department = $sop->department;
        $sop->delete();
        return redirect()->route('departments.show', $department);
    }
}
