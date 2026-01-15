<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectFileController extends Controller
{
     public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'file' => 'required|file|max:5120', // max 5MB
            'type' => 'nullable|string|max:50',
        ]);

        $uploadedFile = $validated['file'];
        $path = $uploadedFile->store('project-files', 'public');

        ProjectFile::create([
            'project_id'    => $project->id,
            'user_id'       => $request->user()->id,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'path'          => $path,
            'mime_type'     => $uploadedFile->getClientMimeType(),
            'size'          => $uploadedFile->getSize(),
            'type'          => $validated['type'] ?? 'asset',
        ]);

        return back()->with('status', 'File berhasil di-upload.');
    }
}
