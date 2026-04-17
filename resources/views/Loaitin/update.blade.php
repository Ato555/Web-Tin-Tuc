<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Sửa Loại tin</title>
</head>
<body>
    <h1 style="text-align: center">Cập nhật Thông Tin</h1>
    <form method="POST" class="p-3 border border-primary col-6 m-auto"
        action="{{ route('admin.categories.update', $category->id) }}">
        @csrf
        @method('PUT') <!-- Quan trọng: dùng PUT cho update -->

        <div class="mb-3">
            <label class="form-label">Tên loại tin</label>
            <input value="{{ old('name', $category->name) }}"
                   class="form-control"
                   name="name">
            @error('name')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3">
            <label>Danh mục</label>
            <select name="danhmuc" class="form-control">
                <option value="">-- Chọn danh mục --</option>
                @php
                    $danhmucs = ['Thời sự', 'Công nghệ', 'Khoa học', 'Thể thao', 'Giải trí', 'Pháp luật', 'Giáo dục', 'Đời sống'];
                    $selectedDanhmuc = old('danhmuc') ?? $category->danhmuc;
                @endphp
                @foreach ($danhmucs as $dm)
                    <option value="{{ $dm }}" {{ $selectedDanhmuc == $dm ? 'selected' : '' }}>
                        {{ $dm }}
                    </option>
                @endforeach
            </select>
            @error('danhmuc')
            {{$message}}
            @enderror
        </div>

        <div class="mb-3 text-center">
            <button type="submit" class="btn btn-primary w-50">Cập nhật</button>
        </div>
    </form>
</body>
</html>
