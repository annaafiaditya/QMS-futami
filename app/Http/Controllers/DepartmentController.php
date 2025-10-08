<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Production;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Production $production)
    {
        $departments = $production->departments()->with('sops')->get();
        return view('departments.index', compact('production','departments'));
    }

    public function create(Production $production)
    {
        return view('departments.create', compact('production'));
    }

    public function store(Request $request, Production $production)
    {
        $data = $request->validate(['name' => 'required|string', 'description' => 'nullable|string']);
        $production->departments()->create($data);
        return redirect()->route('productions.show', $production);
    }

    public function show(Department $department)
    {
        $sq = request('sq');
        $sops = $department->sops()->when($sq, function ($q) use ($sq) {
            $q->where('title', 'like', "%{$sq}%");
        })->orderBy('title')->paginate(10)->withQueryString();

        return view('departments.show', compact('department','sops','sq'));
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate(['name' => 'required|string', 'description' => 'nullable|string']);
        $department->update($data);
        return redirect()->route('productions.show', $department->production);
    }

    public function destroy(Department $department)
    {
        $production = $department->production;
        $department->delete();
        return redirect()->route('productions.show', $production);
    }
}
