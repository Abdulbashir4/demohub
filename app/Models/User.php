<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable { protected $fillable=['name','email','password']; protected $hidden=['password']; public function orders(){return $this->hasMany(Order::class);} public function reviews(){return $this->hasMany(Review::class);} }
