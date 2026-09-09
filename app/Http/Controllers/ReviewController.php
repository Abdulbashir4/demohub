<?php
namespace App\Http\Controllers;
use App\Models\{Order,Project,Review}; use Illuminate\Http\Request;
class ReviewController extends Controller { public function store(Request $r,Project $project){$uid=$r->session()->get('user_id');$d=$r->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'required|string|max:1000']);$o=Order::where('user_id',$uid)->where('project_id',$project->id)->where('status','completed')->whereDoesntHave('review')->latest()->firstOrFail();Review::create(['user_id'=>$uid,'project_id'=>$project->id,'order_id'=>$o->id,'rating'=>$d['rating'],'comment'=>$d['comment']]);return back()->with('success','Thank you for your review.');} }
