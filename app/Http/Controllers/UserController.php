<?php

namespace App\Http\Controllers;

use App\Http\Requests\RuleUpUser;
use App\Models\Bangtin;
use App\Models\Binhluan;
use App\Models\User;
use Auth;
use DB;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Lấy danh mục
        $danhmucs = DB::table('loaitin')
            ->select('danhmuc')
            ->distinct()
            ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();

        // Query tin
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
        $tinThuong = Bangtin::where('noibat', 0)->orderBy('id')->take(20)->get();
        return view('dashboard', compact('danhmucs', 'loaiTins', 'tins','tinNoibat', 'tinThuong'));
    }


    public function show($slug)
    {
        $tin = Bangtin::where('slug', $slug)->firstOrFail();

        $binhluans = Binhluan::where('tin_id', $tin->id)->get();

        $danhmucs = DB::table('loaitin')
        ->select('danhmuc')
        ->distinct()
        ->pluck('danhmuc');

        $loaiTins = DB::table('loaitin')->get();
        return view('giaodientin', compact('tin', 'binhluans', 'danhmucs', 'loaiTins'));
    }

    public function showTT($id)
    {
        // Tìm user theo ID
        $user = User::findOrFail($id);

        // Gửi user qua view
        return view('giaodienUser', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.update', compact('user'));
    }
    public function update(RuleUpUser $request, $id)
    {
        // Tìm người dùng theo ID
        $user = User::findOrFail($id);

        // Cập nhật thông tin người dùng
        $user->name = $request->name;

        // Chỉ cập nhật email nếu có thay đổi
        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        // Chỉ cập nhật mật khẩu nếu có thay đổi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Cập nhật avatar nếu có
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '.' . $avatar->getClientOriginalExtension();
            $avatar->move(public_path('uploads'), $avatarName);
            $user->avatar = $avatarName;
        }


        // Lưu người dùng
        $user->save();

        return redirect()->route('user.showtt', $user->id)->with('success', 'Cập nhật thông tin thành công!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Xóa tất cả bình luận của user này
        Binhluan::where('user_id', $user->id)->delete();

        // Nếu người đang đăng nhập là người bị xóa → đăng xuất họ
        if (Auth::id() === $user->id) {
            Auth::logout();
        }

        // Xóa tài khoản người dùng
        $user->forceDelete();

        return redirect()->route('trangchu')->with('success', 'Đã xóa tài khoản và toàn bộ bình luận của người dùng.');
    }

    public function comments($id)
    {
        $user = User::findOrFail($id);

        // Lấy tất cả bình luận gốc (không phải trả lời) của user
        $comments = Binhluan::where('user_id', $id)
                    ->whereNull('parent_id')
                    ->with(['replies.users']) // load các trả lời kèm user
                    ->latest()
                    ->get();

        return view('comUser', compact('user', 'comments'));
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
