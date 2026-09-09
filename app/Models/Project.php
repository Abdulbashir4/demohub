<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model { protected $fillable=['title','slug','short_description','description','price','preview_image','project_file','database_file','demo_url','category','tech_stack','is_featured','is_active']; protected $casts=['tech_stack'=>'array','is_featured'=>'boolean','is_active'=>'boolean','price'=>'decimal:2']; public function orders(){return $this->hasMany(Order::class);} public function reviews(){return $this->hasMany(Review::class)->latest();} }
