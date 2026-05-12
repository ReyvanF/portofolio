<?php

namespace App\Http\Controllers;
use App\Models\Skills;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SkillsController extends Controller
{
    public function index() {
        $data = Skills::all();
        $skill = $data;
        return view ('main.about', compact('skill'));
    }
}
