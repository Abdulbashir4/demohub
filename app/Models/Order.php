<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model { protected $fillable=['user_id','project_id','order_no','amount','status']; protected $casts=['amount'=>'decimal:2']; public function user(){return $this->belongsTo(User::class);} public function project(){return $this->belongsTo(Project::class);} public function review(){return $this->hasOne(Review::class);} }
