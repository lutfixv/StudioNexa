<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingProjects = Project::latest()->take(10)->get();
        $packages = Package::all();

        return view('admin.dashboard', [
            'pendingProjects' => $pendingProjects,
            'packages'        => $packages,
        ]);
    }
}
