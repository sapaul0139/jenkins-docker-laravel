<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
   protected $fillable = ['user_id', 'name', 'api_token', 'last_seen_at', 'status'];
   protected $casts = ['last_seen_at' => 'datetime'];
   public function metrics() { return $this->hasMany(Metric::class); }
   public function user() { return $this->belongsTo(User::class); }
}
