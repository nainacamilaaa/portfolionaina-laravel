<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Public view
    public function index()
    {
        $projects = Project::latest()->get();
        return view('project', compact('projects'));
    }
    
    // Admin views (CRUD)
    public function adminIndex()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }
    
    public function create()
    {
        return view('admin.projects.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'tech_stack' => 'required|string|max:200',
            'link' => 'nullable|url',
        ]);
        
        Project::create($validated);
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }
    
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'tech_stack' => 'required|string|max:200',
            'link' => 'nullable|url',
        ]);
        
        $project->update($validated);
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil diupdate!');
    }
    
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus!');
    }
}