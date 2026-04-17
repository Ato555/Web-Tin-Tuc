<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bangtin extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tin';
    protected $fillable = ['name','img','ngaydang', 'noidung','tomtat','slug','loaitin_id','anHien','slxem','slbinhluan','noibat'];

    public function loaitin()
    {
        return $this->belongsTo(Bangloaitin::class, 'loaitin_id');
    }

    public function binhluans()
    {
        return $this->hasMany(BinhLuan::class, 'tin_id');
    }
}
