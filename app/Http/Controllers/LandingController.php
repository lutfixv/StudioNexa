<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class LandingController extends Controller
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
    public function home()
    {
        $packages = Package::orderBy('price_monthly')->get();

        return view('landing.home', compact('packages'));
    }

    public function pricing()
    {
        $packages = Package::orderBy('price_monthly')->get();

        return view('landing.pricing', compact('packages'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'package_id' => 'nullable|exists:packages,id',
            'brief'      => 'nullable|string',
            'deadline'   => 'nullable|date',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);

        $project = Project::create($data);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Project berhasil dibuat. Kami siap bantu eksekusi ide kamu 🙌');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load(['package', 'files' => function ($q) {
            $q->latest();
        }]);

        // Demo Collection: group files by type
        $filesByType = $project->files->groupBy('type');

        return view('portal.projects.show', compact('project', 'filesByType'));
    }
}
