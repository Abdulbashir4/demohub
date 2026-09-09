<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(){Schema::create('orders',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('project_id')->constrained()->cascadeOnDelete();$t->string('order_no')->unique();$t->decimal('amount',12,2);$t->string('status')->default('pending');$t->timestamps();});} public function down(){Schema::dropIfExists('orders');} };
