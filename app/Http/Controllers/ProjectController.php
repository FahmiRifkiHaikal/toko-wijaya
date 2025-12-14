<?php

namespace App\Http\Controllers;

class ProjectController extends Controller
{
    public function overview()
    {
        return view('project.overview');
    }
    public function timeline()
    {
        return view('project.timeline');
    }
    public function risk()
    {
        return view('project.risk');
    }
    public function communication()
    {
        return view('project.communication');
    }
}
