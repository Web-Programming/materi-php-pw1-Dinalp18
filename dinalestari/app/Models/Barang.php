<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
  use HasFactory;
  protected $table = 'barangs';
     
  protected $fillable = [
  'nama_barrang',
  'jumlah',
  'status',
  'harga',
  'tgl_input'
];

protected $casts = [
  'status' => 'boolean',
  'harga' => 'decimal:2',
  'tgl_input' => 'date',
];



}
