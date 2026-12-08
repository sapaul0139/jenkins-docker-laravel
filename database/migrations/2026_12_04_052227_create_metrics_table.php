<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('metrics', function (Blueprint $table) {
       $table->id();
       $table->foreignId('server_id')->constrained()->cascadeOnDelete();
       $table->float('cpu');
       $table->float('ram');
       $table->float('disk');
       $table->float('load1');
      $table->unsignedBigInteger('uptime')->nullable();
      $table->timestamp('recorded_at')->index();
      $table->index(['server_id', 'recorded_at']);
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metrics');
    }
};
