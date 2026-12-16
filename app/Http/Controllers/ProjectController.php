<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    private function rules(bool $imageRequired): array
    {
        return [
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'link'            => 'nullable|url',
            'image'           => ($imageRequired ? 'required' : 'nullable') . '|image|max:2048',
            'home_detail'     => 'nullable|string',
            'about_detail'    => 'nullable|string',
            'projects_detail' => 'nullable|string',
            'contact_detail'  => 'nullable|string',
        ];
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        $data['image'] = $request->file('image')->store('projects', 'public');

        Project::create($data);

        return redirect('/home#projects')->with('success', 'Project berhasil ditambahkan!');
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate($this->rules(false));

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($project->image);
            $data['image'] = $request->file('image')->store('projects', 'public');
        } else {
            unset($data['image']);
        }

        $project->update($data);

        return redirect()->route('projects.show', $project)->with('success', 'Project berhasil diperbarui!');
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete($project->image);
        $project->delete();

        return redirect('/home#projects')->with('success', 'Project dihapus.');
    }
}