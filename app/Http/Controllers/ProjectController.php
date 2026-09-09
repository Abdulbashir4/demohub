<?php
namespace App\Http\Controllers;
use App\Models\Project; use Illuminate\Http\Response;
class ProjectController extends Controller { public function show(Project $project){abort_unless($project->is_active,404);$reviews=$project->reviews()->where('is_approved',true)->with('user')->get();return view('projects.show',compact('project','reviews'));} public function demo(Project $project){abort_unless($project->is_active&&$project->demo_url,404);return redirect()->away($project->demo_url);} }
