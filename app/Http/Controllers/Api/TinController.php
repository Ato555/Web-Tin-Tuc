<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bangtin;
use Illuminate\Http\Request;

class TinController extends Controller
{
    public function getTinTheoLoai($loaitin_id)
    {
        $tins = Bangtin::where('loaitin_id', $loaitin_id)->get();
        return response()->json($tins);
    }

    public function getChiTietTin($id)
    {
        $tin = Bangtin::find($id);
        if (!$tin) {
            return response()->json(['message' => 'Không tìm thấy tin'], 404);
        }
        return response()->json($tin);
    }

}
