<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model {
  // Menentukan kolom yang dapat diisi secara massal (mass assignment)
  protected $fillable = [
    'ticket_id', 'user_id', 'message'
  ];
  // Relasi: Respon ini dimiliki oleh satu user
  public function user() {
    return $this->belongsTo(User::class);
  }
}