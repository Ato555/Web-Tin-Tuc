<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
    <title>Sửa Tin</title>
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
</head>
<body>
    <h1>Cập nhật Thông Tin</h1>
    <form method="post" action="{{ route('admin.news.update', $news->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Tên loại tin</label>
            <input type="text" name="name" value="{{ old('name', $news->name) }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Ảnh</label>
            <input type="file" name="img">
            @error('img')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Ngày đăng</label>
            <input type="text" name="ngaydang" value="{{ old('ngaydang', $news->ngaydang) }}">
            @error('ngaydang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nội dung</label>
            <textarea name="noidung" id="noidung">{{ old('noidung', $news->noidung) }}</textarea>
            @error('noidung')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tóm tắt</label>
            <textarea name="tomtat" id="tomtat">{{ old('tomtat', $news->tomtat) }}</textarea>
            @error('tomtat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="loaitin_id">Loại tin</label>
            <select name="loaitin_id" id="loaitin_id">
                <option value="">-- Chọn loại tin --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('loaitin_id', $news->loaitin_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('loaitin_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group text-center">
            <button type="submit" class="btn-submit">Cập nhật</button>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">

    <script>
        $(document).ready(function() {
            $('#noidung').summernote({
                height: 600,

                callbacks: {
                    onPaste: function (e) {
                        e.preventDefault();
                        var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                        document.execCommand('insertText', false, bufferText);
                    }
                }
            });
        });
        </script>
</body>
</html>
