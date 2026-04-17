<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Ý kiến</title>
    <link rel="stylesheet" href="{{ asset('css/Users.css') }}">
</head>
<body>

<div class="container">
    @php
        function stringToColor($string) {
            $hash = crc32($string);
            $r = ($hash & 0xFF0000) >> 16;
            $g = ($hash & 0x00FF00) >> 8;
            $b = $hash & 0x0000FF;
            return "rgb($r, $g, $b)";
        }
        $color = stringToColor($user->name);
    @endphp
    <div class="sidebar">
        <div class="user-info">
            <div class="user-details">
                <h3>{{ $user->name }}</h3>
                <p>Tham gia từ {{ \Carbon\Carbon::parse($user->created_at)->format('m/Y') }}</p>
            </div>
        </div>
        <ul class="menu">
            <a href="{{route('user.showtt', $user->id)}}" >Thông tin chung</a>
            <a href="{{route('user.comments', $user->id)}}" class="active" >Ý kiến của bạn</a>
            <a href="{{route('index')}}">Thoát</a>
        </ul>
        <div class="support">
            <p>Cần hỗ trợ, vui lòng liên hệ:</p>
            <a href="mailto:TinTucNews@gmail.com">TinTucNews@gmail.com</a>
        </div>

        <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa tài khoản này?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete">Xóa tài khoản</button>
        </form>
    </div>

    <div class="main-content">
        <h2>Ý kiến của bạn</h2>
        @foreach ($comments as $comment)
            <div class="comment-block">
                <div class="comment-main">
                    <small>{{ $comment->created_at->diffForHumans() }}</small>
                    <p>{{ $comment->noidung }}</p>
                </div>

                {{-- Phản hồi --}}
                @foreach ($comment->replies as $reply)
                    @if ($reply->user_id == Auth::id())
                        <div class="comment-reply">
                            <small>{{ $reply->created_at->format('H:i d/m/Y') }}</small>
                            <p><strong>↳ Trả lời bởi bạn</strong></p>
                            <p>{{ $reply->noidung }}</p>
                        </div>
                    @endif
                @endforeach

                <hr>
            </div>
        @endforeach

        <div class="connect-account">
            <h3>Kết nối tài khoản</h3>
            <p>Kết nối tài khoản của bạn với Google hoặc Facebook để đăng nhập.</p>
            <div class="social-links">
                <div>
                    <img src="{{ asset('img/logoG.png') }}" alt="Google" class="social-logo">
                    <span class="social-name">Google</span>
                    @if ($user->google_id)
                        <a href="#">Ngắt kết nối</a>
                    @else
                        <a href="#">Kết nối</a>
                    @endif
                </div>
                <div>
                    <img src="{{ asset('img/logoF.png') }}" alt="Google" class="social-logo">
                    <span class="social-name">Facebook</span>
                    @if ($user->facebook_id)
                        <a href="#">Ngắt kết nối</a>
                    @else
                        <a href="#">Kết nối</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
