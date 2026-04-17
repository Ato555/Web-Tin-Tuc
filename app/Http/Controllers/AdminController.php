<?php

namespace App\Http\Controllers;

use App\Http\Requests\RuleLoaitin;
use App\Http\Requests\RuleTin;
use App\Models\Bangloaitin;
use App\Models\Bangtin;
use App\Models\Binhluan;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $userCount = User::count();
        $newsCount = Bangtin::count();
        $trashCount = Bangtin::onlyTrashed()->count();
        $commentCount = Binhluan::count();

        $users = User::all();
        $categories = Bangloaitin::all();
        $news = Bangtin::with('loaitin')->get();
        $comments = Binhluan::with(['tin', 'users'])->get();

        $trashedUsers = User::onlyTrashed()->get();
        $trashedNews = Bangtin::onlyTrashed()->get();
        $trashedCategories = Bangloaitin::onlyTrashed()->get();

        return view('giaodienAdmin', compact('userCount', 'newsCount', 'trashCount', 'commentCount', 'users', 'categories', 'news', 'comments','trashedUsers', 'trashedNews','trashedCategories'));
    }

    //khóa tài khoản
    public function toggleLock(Request $request,$id)
    {
        $user = User::findOrFail($id);
        $user->is_locked = !$user->is_locked;
        $user->save();

        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    //xóa tài khoản (đưa vào thùng rác )
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // Soft delete

        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    // Khôi phục người dùng
    public function restoreUser(Request $request, $id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    // Xóa hoàn toàn người dùng
    public function forceDeleteUser(Request $request, $id)
    {
        User::onlyTrashed()->findOrFail($id)->forceDelete();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }


// loại tin
    //Khôi phục
    public function restoreCategory(Request $request, $id)
    {
        Bangloaitin::onlyTrashed()->findOrFail($id)->restore();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    //Xóa hoàn toàn
    public function forceDeleteCategory(Request $request, $id)
    {
        Bangloaitin::onlyTrashed()->findOrFail($id)->forceDelete();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    public function createCategory()
    {
        return view('Loaitin.create');
    }

    public function storeCategory(RuleLoaitin $request)
{
    Bangloaitin::create($request->only('name', 'danhmuc'));

    return redirect()->route('admin')->with([
        'success' => 'Thêm loại tin thành công.',
        'tab' => 'category'
    ]);
}


    public function editCategory($id)
    {
        $category = Bangloaitin::findOrFail($id);
        return view('loaitin.update', compact('category'));
    }

    public function updateCategory(RuleLoaitin $request, $id)
    {
        $category = Bangloaitin::findOrFail($id);
        $category->update($request->only('name', 'danhmuc'));

        return redirect()->route('admin')->with([
            'success' => 'Cập nhật loại tin thành công.',
            'tab' => 'category'
        ]);
    }

    public function destroyCategory($id)
    {
        $category = Bangloaitin::findOrFail($id);
        $category->delete();

        return redirect()->route('admin')->with([
            'success' => 'Xóa loại tin thành công.',
            'tab' => 'category'
        ]);
    }


// Bảng tin
    //Khôi phục
    public function restoreNews(Request $request, $id)
    {
        Bangtin::onlyTrashed()->findOrFail($id)->restore();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    // Xóa hoàn toàn
    public function forceDeleteNews(Request $request, $id)
    {
        Bangtin::onlyTrashed()->findOrFail($id)->forceDelete();
        session()->flash('tab', $request->input('tab'));
        return redirect()->route('admin');
    }

    public function createNew()
    {
        $categories = Bangloaitin::all();
        return view('Tin.create', compact('categories'));
    }

    public function storeNew(RuleTin $request)
    {
        $article = new Bangtin();
        $article->name = $request->input('name');

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $article->img = $imageName;
        }

        $article->ngaydang = $request->input('ngaydang') ?? now();
        $article->noidung = $request->input('noidung');
        $article->tomtat = $request->input('tomtat');
        $article->slug = Str::slug($request->input('name') . '-' . time());
        $article->loaitin_id = $request->input('loaitin_id');



        $article->save();

        return redirect()->route('admin')->with([
            'success' => 'Thêm tin thành công.',
            'tab' => 'news'
        ]);
    }



    public function editNew($id)
    {
        $news = Bangtin::findOrFail($id);
        $categories = Bangloaitin::all();
        return view('Tin.update', compact('news','categories'));
    }

    public function updateNew(Ruletin $request, $id)
    {
        $news = Bangtin::findOrFail($id);
        $data = $request->only(['name', 'ngaydang', 'noidung', 'tomtat', 'loaitin_id']);
        if ($request->hasFile('img')) {
            if ($news->img) {
                Storage::disk('public')->delete($news->img);
            }
            $img = $request->file('img');
            $imgName = $img->getClientOriginalName();
            $img->move(public_path('uploads'), $imgName);
            $news->img = $imgName;
        }
        $news->update($data);

        return redirect()->route('admin')->with([
            'success' => 'Cập nhật tin thành công.',
            'tab' => 'news'
        ]);
    }

    public function destroyNew($id)
    {
        $news = Bangtin::findOrFail($id);
        $news->delete();

        return redirect()->route('admin')->with([
            'success' => 'Xóa tin thành công.',
            'tab' => 'news'
        ]);
    }

    //nút ẩn hiện
    public function toggleNewsStatus(Request $request, $id)
    {
        $news = Bangtin::findOrFail($id);
        $news->anHien = !$news->anHien;
        $news->save();

        return redirect()->route('admin')->with([
            'success' => 'Cập nhật trạng thái thành công',
            'tab' => 'news'
        ]);
    }

    public function NoibatNewsStatus(Request $request, $id)
    {
        $news = Bangtin::findOrFail($id);
        $news->noibat = !$news->noibat;
        $news->save();

        return redirect()->route('admin')->with([
            'success' => 'Cập nhật trạng thái thành công',
            'tab' => 'news'
        ]);
    }

//Bình luận
    public function toggleCommentsStatus($id)
    {
        $comment = Binhluan::findOrFail($id);
        $comment->anHien = !$comment->anHien;
        $comment->save();

        return redirect()->route('admin')->with([
            'success' => 'Cập nhật trạng thái thành công',
            'tab' => 'comments'
        ]);

    }

    public function destroyComment($id)
    {
        $comment = Binhluan::findOrFail($id);
        $comment->forceDelete();

        return redirect()->route('admin')->with([
            'success' => 'Xóa thành công.',
            'tab' => 'comments'
        ]);
    }
}
