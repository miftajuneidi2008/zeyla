<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Projects shown in the "Our projects" section of the public site.
 * Only a signed-in admin can reach this.
 */
class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->latest()->latest('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        Project::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $request->file('image')->store('projects', 'public'),
        ]);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', '"'.$data['title'].'" was added to the website.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', ['project' => $project]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $attributes = [
            'title' => $data['title'],
            'description' => $data['description'],
        ];

        if ($request->hasFile('image')) {
            $oldImage = $project->image_path;
            $attributes['image_path'] = $request->file('image')->store('projects', 'public');
            Storage::disk('public')->delete($oldImage);
        }

        $project->update($attributes);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', '"'.$project->title.'" was updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Storage::disk('public')->delete($project->image_path);
        $project->delete();

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', '"'.$project->title.'" was deleted.');
    }
}
