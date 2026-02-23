<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
  // Menentukan kolom yang bisa diisi (mass assignment)
  protected $fillable = [
    'user_id', 'title', 'description', 'photo', 'status'
  ];
  // Relasi: Satu tiket dimiliki oleh satu user
  public function user() {
    return $this->belongsTo(User::class);
  }
  // Relasi: satu tiket memiliki banyak respon
  public function responses() {
    return $this->hasMany(Response::class);
  }
}
