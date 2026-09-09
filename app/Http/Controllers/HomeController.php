<?php
namespace App\Http\Controllers;
use App\Models\Project;
class HomeController extends Controller { public function index(){ $projects=Project::where('is_active',true)->latest()->get(); $featured=$projects->where('is_featured',true); return view('home.index',compact('projects','featured')); } }
