<?php

namespace App\Http\Controllers;

use App\Models\Bangloaitin;
use App\Models\Bangtin;
use App\Models\Binhluan;
use DB;
use Illuminate\Http\Request;

class TrangchuController extends Controller
{
    public function index(Request $request)
    {
        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();

        $query = Bangtin::select('name', 'img', 'ngaydang', 'noidung', 'tomtat', 'slug')->where('anHien', 0);

        // Nếu có lọc theo loaitin_id
        if ($request->has('loaitin_id')) {
            $query->where('loaitin_id', $request->loaitin_id);
        }

            // Nếu có lọc theo danhmuc
        if ($request->has('danhmuc')) {
            $query->whereHas('loaitin', function($q) use ($request) {
                $q->where('danhmuc', $request->danhmuc);
            });
        }

        // Lấy tin mới nhất
        $tins = $query->orderBy('ngaydang', 'desc')->paginate(10); // paginate(10) nếu muốn phân trang
        $tinNoibat = Bangtin::where('noibat', 1)->orderBy('id')->take(5)->get();
        $tinThuong = Bangtin::where('noibat', 0)->orderByDesc('created_at')->take(20)->get();

        return view('giaodien', compact('danhmucs', 'loaiTins', 'tins', 'tinNoibat', 'tinThuong'));
    }

    public function tintheoLoai(Request $request)
    {
        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();

        $query = Bangtin::select('name', 'img', 'ngaydang', 'noidung', 'tomtat', 'slug')->where('anHien', 0);

        // Nếu có lọc theo loaitin_id
        if ($request->has('loaitin_id')) {
            $query->where('loaitin_id', $request->loaitin_id);
        }

            // Nếu có lọc theo danhmuc
        if ($request->has('danhmuc')) {
            $query->whereHas('loaitin', function($q) use ($request) {
                $q->where('danhmuc', $request->danhmuc);
            });
        }

        // Lấy tin mới nhất
        $tins = $query->orderBy('updated_at', 'desc')->paginate(10); // paginate(10) nếu muốn phân trang

        return view('xem-moi', ['tins' => $tins,'chedo' => 'moinhat','danhmucs' => $danhmucs,'loaiTins' => $loaiTins]);
    }

    public function show($slug)
    {
        $tin = Bangtin::where('slug', $slug)->firstOrFail();

        $binhluans = Binhluan::where('tin_id', $tin->id)->get();

        $tin->increment('slxem');

        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();
        return view('giaodientin', compact('tin', 'binhluans', 'danhmucs', 'loaiTins'));
    }

    public function search(Request $request)
    {
        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();
        $keyword = $request->input('keyword');
        $tins = Bangtin::where('name', 'LIKE', "%{$keyword}%")
                    ->get();

        return view('xem-moi',['tins' => $tins,'chedo' => 'moinhat','danhmucs' => $danhmucs,'loaiTins' => $loaiTins]);
    }

    public function xemNhieu()
    {
        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();
        // Lấy các tin sắp xếp theo lượt xem giảm dần
        $tins = Bangtin::where('slxem', '>', 0)
        ->orderBy('slxem', 'desc')
        ->take(10)
        ->get();

        return view('xem-moi', ['tins' => $tins,'chedo' => 'xemnhieu','danhmucs' => $danhmucs,'loaiTins' => $loaiTins]);
    }

    public function moiNhat()
    {
        $danhmucs = DB::table('loaitin')
            ->select('danhmuc')
            ->distinct()
            ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();
        // Lấy các tin mới nhất sắp xếp theo ngày tạo giảm dần
        $tins = Bangtin::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('xem-moi', ['tins' => $tins,'chedo' => 'moinhat','danhmucs' => $danhmucs,'loaiTins' => $loaiTins]);
    }
}
