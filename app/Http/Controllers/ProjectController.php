<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ProjectController extends Controller
{
   public function index(Request $request)
    {
        $projects = Project::with('package')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('portal.projects.index', compact('projects'));
    }

    public function create()
    {
        $packages = Package::orderBy('price_monthly')->get();

        return view('portal.projects.create', compact('packages'));
    }

    public function destroy(Project $project)
{
    $this->authorize('delete', $project);
    abort_unless($project->user_id === auth()->id(), 403);

    $project->delete();

    return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus.');
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'package_id' => 'nullable|exists:packages,id',
            'brief'      => 'nullable|string',
            'deadline'   => 'nullable|date',
            'assets_link'  => ['nullable', 'string', 'max:255'],
            'due_date'     => ['nullable', 'date'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);

        $project = Project::create($data);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Project berhasil dibuat. Tim Nexa siap bantu eksekusi ide kamu 🙌');
    }

    public function show(Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        $project->load('package');

        return view('client.projects.show', compact('project'));

        $this->authorize('view', $project);

        $project->load(['package', 'files' => function ($q) {
            $q->latest();
        }]);

        $filesByType = $project->files->groupBy('type');

        return view('portal.projects.show', compact('project', 'filesByType'));
    }
}

