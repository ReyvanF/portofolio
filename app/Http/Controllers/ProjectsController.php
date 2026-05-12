<?php

namespace App\Http\Controllers;
use App\Models\Projects;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function index() {
        $data = Projects::all();
        $projek = $data;
        return view ('main.projects', compact('projek'));
    }
}
