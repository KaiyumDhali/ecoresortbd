<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];


public function types()
{
    return $this->belongsTo(RoomType::class, 'roomtype_id', 'id');
}

}
