<?php

namespace App\Http\Controllers;

use App\Models\Binhluan;
use Auth;
use Illuminate\Http\Request;

class BinhluanController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập để bình luận.');
        }

        $binhluan = new Binhluan();
        $binhluan->tin_id = $request->tin_id;
        $binhluan->user_id = Auth::id();
        $binhluan->avatar = Auth::user()->avatar ?? 'default.png';
        $binhluan->noidung = $request->noidung;
        $binhluan->ngaydang = now();
        $binhluan->save();

        return redirect()->back()->with('success', 'Đã gửi bình luận thành công!');
    }

    public function like($id)
    {
        $binhluan = BinhLuan::findOrFail($id);
        $binhluan->like = $binhluan->like + 1;
        $binhluan->save();

        return redirect()->back();
    }

    public function storeReply(Request $request, $id)
    {
        $request->validate([
            'noidung' => 'required|string|max:1000',
            'tin_id' => 'required|exists:tin,id',
        ]);

        // Tìm bình luận gốc
        $binhluan = Binhluan::findOrFail($id);

        // Tạo trả lời mới
        $reply = new Binhluan();
        $reply->tin_id = $request->tin_id;
        $reply->user_id = Auth::id(); // ID người dùng hiện tại
        $reply->avatar = Auth::user()->avatar ?? 'default.png'; // Avatar người dùng
        $reply->noidung = $request->noidung; // Nội dung trả lời
        $reply->ngaydang = now(); // Thời gian đăng
        $reply->parent_id = $id; // Liên kết trả lời với bình luận gốc
        $reply->save();

        return redirect()->back()->with('success', 'Trả lời đã được gửi thành công!');
    }

}
