<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Binhluan extends Model
{
    use HasFactory;
    protected $table = 'binhluan';
    protected $fillable = ['tin_id','avatar','user_id','ngaydang','noidung','like','anHien'];

    public function tin()
    {
        return $this->belongsTo(Bangtin::class, 'tin_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(Binhluan::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Binhluan::class, 'parent_id');
    }

    protected static function boot()
    {
        parent::boot();

        // Khi tạo mới bình luận
        static::created(function ($binhluan) {
            DB::table('tin')
                ->where('id', $binhluan->tin_id)
                ->increment('slbinhluan');
        });

        // Khi xóa bình luận
        static::deleted(function ($binhluan) {
            DB::table('tin')
                ->where('id', $binhluan->tin_id)
                ->decrement('slbinhluan');
        });
    }

}
