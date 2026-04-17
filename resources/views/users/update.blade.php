<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Sửa thông tin</title>
</head>
<body>
    <h1 style="text-align: center">Cập nhật Thông Tin</h1>
    <form method="post" class="p-3 border border-primary col-6 m-auto"
        action="{{route('user.update',$user->id)}}" enctype="multipart/form-data"> @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input value="{{ old('name', $user->name) }}"
                   class="form-control"
                   name="name">
            @error('name')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3">
            <label>Avatar</label>
            <input type="file" id="avatar" class="form-control" name="avatar">
            @error('avatar')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input value="{{ old('email', $user->email) }}" class="form-control" name="email">
            @error('email')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" name="password" placeholder="Nhập mật khẩu mới">
            @error('password')
                {{$message}}
            @enderror
        </div>

        <div class="mb-3 text-center">
            <button type="submit" class="btn btn-primary w-50">Cập nhật</button>
        </div>
    </form>
</body>
</html>
