<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Thêm Loại tin</title>
</head>
<body>
    <h1 style="text-align: center">Thêm Thông Tin</h1>
    <form method="post" class="p-3 border border-primary col-6 m-auto"
        action="{{route('admin.categories.store')}}"> @csrf
        <div class="mb-3">
            <label>Tên</label><input value="{{old('name')}}" class="form-control" name="name">
            @error('name')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3">
            <label>Danh mục</label>
            <select name="danhmuc" class="form-control">
                <option value="">-- Chọn danh mục --</option>
                <option value="Thời sự" {{ old('danhmuc') == 'Thời sự' ? 'selected' : '' }}>Thời sự</option>
                <option value="Công nghệ" {{ old('danhmuc') == 'Công nghệ' ? 'selected' : '' }}>Công nghệ</option>
                <option value="Khoa học" {{ old('danhmuc') == 'Khoa học' ? 'selected' : '' }}>Khoa học</option>
                <option value="Thể thao" {{ old('danhmuc') == 'Thể thao' ? 'selected' : '' }}>Thể thao</option>
                <option value="Giải trí" {{ old('danhmuc') == 'Giải trí' ? 'selected' : '' }}>Giải trí</option>
                <option value="Pháp luật" {{ old('danhmuc') == 'Pháp luật' ? 'selected' : '' }}>Pháp luật</option>
                <option value="Giáo dục" {{ old('danhmuc') == 'Giáo dục' ? 'selected' : '' }}>Giáo dục</option>
                <option value="Đời sống" {{ old('danhmuc') == 'Đời sống' ? 'selected' : '' }}>Đời sống</option>
            </select>
            @error('danhmuc')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3 text-center">
            <button type="submit" class="btn btn-primary w-50">Xác Nhận</button>
        </div>

    </form>

</body>
</html>
