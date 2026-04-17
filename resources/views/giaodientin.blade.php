<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/tin.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>{{ $tin->name }}</title>
</head>
<body>
    <header>
        <div class="header-container">
            <!-- Logo và thông tin -->
            <div class="logo-container">
                <img src="{{ asset('img/logo.png') }}" alt="TintucNews" class="logo">
            </div>

            <!-- Menu phụ -->
            <div class="menu-container">
                <a href="#" class="menu-link">Mới nhất</a>
                <a href="#" class="menu-link">Xem nhiều</a>
                <button id="searchToggle" class="search-button">
                    <i class="fas fa-search"></i>
                </button>

                <form id="formSearchHeader" class="search-form" action="{{ Auth::check() ? route('index.search') : route('trangchu.search') }}" method="GET">
                    <input id="keywordHeader" type="text" name="keyword" placeholder="Tìm kiếm" autocomplete="off" class="search-input" value="{{ request('keyword') }}">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                @if (Auth::check())
                    <a href="{{ route('user.showtt', ['id' => Auth::id()]) }}" class="menu-icon"><i class="fas fa-user"></i></a>
                @endif
                @if (Auth::check())
                <!-- Nếu đã đăng nhập, hiển thị menu người dùng -->
                    <div class="relative">
                        <button id="toggleDropdown" class="text-gray-500 hover:text-blue-500 transition-colors duration-200">
                            {{ Auth::user()->name }}
                        </button>
                        <div id="dropdownMenu" class="absolute right-0 bg-white border border-gray-300 mt-2 rounded shadow-lg z-50 hidden">
                            <form action="{{ route('logout') }}" method="POST" class="block w-full text-left">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Nếu chưa đăng nhập, hiển thị link đăng nhập -->
                    <a href="{{ route('login') }}" class="menu-link login-link">Đăng nhập</a>
                @endif

                <a href="#" class="menu-icon"><i class="fas fa-bell"></i></a>
            </div>
        </div>

        <nav class="navbar">
            <div class="navbar-container">
                <a href="{{ Auth::check() ? route('index') : route('trangchu') }}" class="navbar-item">
                    <div class="icon">
                        <i class="fas fa-home navbar-icon"></i>
                    </div>
                </a>
                <div id="dropdownZone">
                    @foreach($danhmucs as $danhmuc)
                        <div class="menu-item">
                            <a href="{{ route('tintheoloai', ['danhmuc' => $danhmuc]) }}" class="menu-link">
                                {{ $danhmuc }}
                            </a>
                            <div class="dropdown">
                                <div class="dropdown-content">
                                    @foreach($loaiTins->where('danhmuc', $danhmuc) as $loaitin)
                                        <a href="{{ route('tintheoloai', ['loaitin_id' => $loaitin->id]) }}" class="dropdown-link">
                                            {{ $loaitin->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a class="menu-icon" onclick="toggleDanhMucModal(event)">
                    <i class="fa-solid fa-bars"></i>
                </a>
                <div id="danhMucModal" class="danhmuc-modal" style="display: none;">
                    <div class="danhmuc-modal-content">
                        <button class="close-btn" onclick="toggleDanhMucModal(event)">×</button>
                        <h3>Danh sách danh mục và loại tin</h3>
                        <table class="danhmuc-table">
                            <thead>
                                <tr>
                                    <th>Danh mục</th>
                                    <th>Loại tin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loaiTins as $loaitin)
                                    <tr>
                                        <td>{{ $loaitin->danhmuc }}</td> {{-- Hiển thị giá trị enum của danh mục --}}
                                        <td>{{ $loaitin->name }}</td> {{-- Tên loại tin --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </nav>
    </header>


    <script>
        const searchToggle = document.getElementById('searchToggle');
        const formSearch = document.getElementById('formSearchHeader');

        searchToggle.addEventListener('click', () => {
            const isHidden = formSearch.classList.contains('opacity-0');
            if (isHidden) {
                formSearch.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                formSearch.querySelector('input').focus();
            } else {
                formSearch.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            }
        });
    </script>

    <div class="container-tin">
        <div class="tin-meta">
            <span class="tin-loaitin">{{ $tin->loaitin->name ?? 'Chưa xác định' }}</span>
            <span class="tin-date"> {{ ucfirst(\Carbon\Carbon::parse($tin->ngaydang)->translatedFormat('l, d/m/Y')) }},
                                    {{ \Carbon\Carbon::parse($tin->created_at)->format('H:i') }}</span>
        </div>

        <h1 class="tin-title">{{ $tin->name }}</h1>

        {{-- <div class="tin-image">
            <img src="{{ asset('uploads/' . $tin->img) }}" alt="anh">
        </div> --}}

        <div class="tin-noidung">
            <p>{!! $tin->noidung !!}</p>
        </div>

        <div class="binhluan-section">
            <h2>Bình luận</h2>
            <div class="binhluan-input">
                @auth
                <form action="{{ route('binhluan.store', $tin->id) }}" method="POST" class="flex gap-2 items-center">
                    @csrf
                    <input
                        type="text"
                        name="noidung"
                        placeholder="Chia sẻ ý kiến của bạn"
                        required
                        class="flex-grow px-3 py-2 border rounded"
                    >
                    <input type="hidden" name="tin_id" value="{{ $tin->id }}">
                    <button type="submit" class="custom-button">Gửi</button>
                </form>
                @else
                    <input type="text" placeholder="Chia sẻ ý kiến của bạn" readonly onclick="alertDangNhap()"/>
                    <button onclick="alertDangNhap()" class="custom-button">Gửi</button>
                @endauth
            </div>

            <div id="customModal" style="display: none;">
                <div class="modal-overlay">
                    <div class="modal-content">
                        <button id = "closeModalButton" title="Close (Esc)" type="button" class=".close-button">×</button>
                        <p>Bạn phải đăng nhập để bình luận.</p>
                        <button id="loginButton">Đăng nhập</button>
                        <p>Bạn chưa có tài khoản?</p>
                        <button id="registerButton">Đăng ký</button>
                    </div>
                </div>
            </div>

            @php
                if (!function_exists('stringToColor')) {
                    function stringToColor($string) {
                        $hash = crc32($string);
                        $r = ($hash & 0xFF0000) >> 16;
                        $g = ($hash & 0x00FF00) >> 8;
                        $b = $hash & 0x0000FF;
                        return "rgb($r, $g, $b)";
                    }
                }
            @endphp

            @foreach($binhluans->where('tin_id', $tin->id)->where('parent_id', null) as $binhluan)
            <div class="binhluan-item">
                @php
                    $color = stringToColor($binhluan->users->name);
                @endphp
                <div class="binhluan-avatar">
                    @if ($binhluan->users->avatar)
                        <img src="{{ asset('uploads/' . $binhluan->users->avatar) }}" alt="avatar">
                    @else
                        <div class="avatar-placeholder" style="background-color: {{ $color }}">
                            {{ strtoupper(mb_substr($binhluan->users->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="binhluan-content">
                    <div class="binhluan-header">
                        <strong>{{ $binhluan->users->name }}</strong>
                        <span class="binhluan-text">{{ $binhluan->noidung }}</span>
                    </div>
                    <div class="binhluan-actions">
                        <form method="POST" action="{{ route('binhluan.like', $binhluan->id) }}">
                            @csrf
                            <button type="submit" class="btn-like">
                                <i class="fas fa-thumbs-up"></i>
                            </button>
                            <span class="like-count">{{ $binhluan->like }}</span>
                        </form>
                        <a class="reply-link" onclick="toggleReplyForm({{ $binhluan->id }})">Trả lời</a>
                        <span class="tin-date">{{ \Carbon\Carbon::parse($binhluan->ngaydang)->diffForHumans() }}</span>
                    </div>

                    @auth
                    <div id="reply-form-{{ $binhluan->id }}" class="reply-form-container" style="display: none; margin-top: 10px;">
                        <form method="POST" action="{{ route('binhluan.reply', $binhluan->id) }}">
                            @csrf
                            <textarea name="noidung" rows="2" placeholder="Nhập trả lời..." required></textarea>
                            <button type="submit">Gửi</button>
                        </form>
                    </div>
                    @else
                    <div id="reply-form-{{ $binhluan->id }}" class="reply-form-container" style="display: none; margin-top: 10px;">
                        <input type="text" placeholder="Bạn cần đăng nhập để trả lời" readonly onclick="alertDangNhap()" />
                        <button onclick="alertDangNhap()">Gửi</button>
                    </div>
                    @endauth

                    <!-- Nút xem câu trả lời -->
                    @if($binhluan->replies->isNotEmpty())
                    <button class="view-replies-button" onclick="toggleReplies({{ $binhluan->id }})">Xem câu trả lời</button>
                    @endif

                    <div id="replies-{{ $binhluan->id }}" class="binhluan-replies" style="display: none;">
                        @foreach($binhluan->replies as $reply)
                            <div class="binhluan-reply" style="margin-left: 20px;">
                                <div class="binhluan-avatar">
                                    @if ($reply->users->avatar)
                                        <img src="{{ asset('uploads/' . $reply->user->avatar) }}" alt="avatar">
                                    @else
                                        <div class="avatar-placeholder" style="background-color: {{ stringToColor($reply->users->name) }}">
                                            {{ strtoupper(mb_substr($reply->users->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="binhluan-content">
                                    <div class="binhluan-header">
                                        <strong>{{ $reply->users->name }}</strong>
                                        <span class="binhluan-text">{{ $reply->noidung  }}</span>
                                    </div>
                                    <div class="binhluan-actions">
                                        <form method="POST" action="{{ route('binhluan.like', $reply->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-like">
                                                <i class="fas fa-thumbs-up"></i>
                                            </button>
                                            <span class="like-count">{{ $reply->like }}</span>
                                        </form>
                                        <a class="reply-link" onclick="toggleReplyForm({{ $reply->id }})">Trả lời</a>
                                        <span class="tin-date">{{ \Carbon\Carbon::parse($reply->ngaydang)->diffForHumans() }}</span>
                                    </div>

                                    @auth
                                    <div id="reply-form-{{ $reply->id }}" class="reply-form-container" style="display: none; margin-top: 10px;">
                                        <form method="POST" action="{{ route('binhluan.reply', $reply->id) }}">
                                            @csrf
                                            <textarea name="noidung" rows="2" placeholder="Nhập trả lời..." required></textarea>
                                            <button type="submit">Gửi</button>
                                        </form>
                                    </div>
                                    @else
                                    <div id="reply-form-{{ $reply->id }}" class="reply-form-container" style="display: none; margin-top: 10px;">
                                        <input type="text" placeholder="Bạn cần đăng nhập để trả lời" readonly onclick="alertDangNhap()" />
                                        <button onclick="alertDangNhap()">Gửi</button>
                                    </div>
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="main-container">
        <div class="grid-container">
            <div class="grid-column">
                <ul class="list-style">
                    <li><a href="#" class="bold-link">Trang chủ</a></li>
                    <li><a href="#" class="bold-link">Video</a></li>
                    <li><a href="#" class="bold-link">Podcasts</a></li>
                    <li><a href="#" class="bold-link">Ảnh</a></li>
                    <li><a href="#" class="bold-link">Infographics</a></li>
                    <hr class="divider">
                    <li><a href="#" class="bold-link">Mới nhất</a></li>
                    <li><a href="#" class="bold-link">Xem nhiều</a></li>
                    <li><a href="#" class="bold-link">Tin nóng</a></li>
                    <li><a href="#" class="bold-link">Newsletter</a></li>
                </ul>
            </div>

            <div class="grid-column">
                <ul class="list-style gray-text">
                    <li><a href="#" class="normal-link">Thời sự</a></li>
                    <li><a href="#" class="normal-link">Công nghệ</a></li>
                    <li><a href="#" class="normal-link">Khoa học</a></li>
                    <li><a href="#" class="normal-link">Thể thao</a></li>
                </ul>
            </div>

            <div class="grid-column">
                <ul class="list-style gray-text">
                    <li><a href="#" class="normal-link">Giải trí</a></li>
                    <li><a href="#" class="normal-link">Pháp luật</a></li>
                    <li><a href="#" class="normal-link">Giáo dục</a></li>
                    <li><a href="#" class="normal-link">Đời sống</a></li>
                </ul>
            </div>

            <div class="grid-column">
                <h2 class="contact-title">Liên hệ</h2>
                <p>Email: <a href="#" class="email-link">TinTucNews@gmail.com</a></p>
                <p class="gray-small">Hotline Hà Nội: 083.888.0123</p>
                <p class="gray-small">Hotline TP.HCM: 082.233.3565</p>
            </div>
        </div>
    </div>

    <div class="subscribe-container">
        <div class="subscribe-grid">
            <div class="subscribe-info">
                <a href="#"><i class="fas fa-envelope yellow-icon"></i></a>
                <span class="gray-text">TintucNews</span>
                <p class="highlight-title">Đừng bỏ lỡ tin quan trọng!</p>
                <p class="gray-text">Nhận tóm tắt tin tức nổi bật, hấp dẫn nhất 24 giờ qua trên TintucNews.</p>
            </div>

            <div class="subscribe-form">
                <a href="#" class="social-button"><img src="{{ asset('img/logoG.png') }}" alt="Google" class="social-icon"></a>
                <a href="#" class="social-button"><img src="{{ asset('img/logoF.png') }}" alt="Facebook" class="social-icon"></a>
                <span class="gray-text small-text">Hoặc</span>
                <div class="email-input-group">
                    <input id="emailInput" type="text" placeholder="Địa chỉ email" autocomplete="off" class="email-input">
                    <button type="submit" class="submit-button">Đăng ký</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const toggleDropdown = document.getElementById('toggleDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');

        toggleDropdown.addEventListener('click', function(event) {
            event.stopPropagation(); // Ngăn click lan ra ngoài
            dropdownMenu.classList.toggle('hidden');
        });

        // Ẩn dropdown nếu click ra ngoài
        document.addEventListener('click', function() {
            dropdownMenu.classList.add('hidden');
        });
    </script>

    {{-- tìm kiếm --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchToggle = document.getElementById('searchToggle');
            const searchForm = document.getElementById('formSearchHeader');

            // Đảm bảo form tìm kiếm ban đầu bị ẩn
            searchForm.classList.remove('show'); // Ẩn form tìm kiếm khi trang tải

            searchToggle.addEventListener('click', function() {
                // Chuyển đổi giữa việc thêm và loại bỏ lớp 'show'
                searchForm.classList.toggle('show');
            });
        });
    </script>

    <script>
        function alertDangNhap() {
            // Hiển thị modal khi gọi hàm này
            document.getElementById("customModal").style.display = "block";
        }

        // Xử lý sự kiện khi nhấn nút Đăng nhập
        document.getElementById("loginButton").addEventListener("click", function() {
            // Lưu URL hiện tại vào URL redirect để quay lại sau khi đăng nhập
            window.location.href = "{{ route('login') }}?redirect=" + encodeURIComponent(window.location.href);
        });

        // Xử lý sự kiện khi nhấn nút Đăng ký
        document.getElementById("registerButton").addEventListener("click", function() {
            // Lưu URL hiện tại vào URL redirect để quay lại sau khi đăng ký xong
            window.location.href = "{{ route('register') }}?redirect=" + encodeURIComponent(window.location.href);
        });

        // Xử lý sự kiện khi nhấn nút đóng modal
        document.getElementById("closeModalButton").addEventListener("click", function() {
            // Đóng modal khi nhấn nút đóng
            document.getElementById("customModal").style.display = "none";
        });
    </script>

    {{-- Xử lý trả lời --}}
    <script>
        function toggleReplyForm(id) {
            const form = document.getElementById('reply-form-' + id);
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }

        function toggleReplies(id) {
            const replies = document.getElementById('replies-' + id);
            if (replies.style.display === 'none') {
                replies.style.display = 'block';
            } else {
                replies.style.display = 'none';
            }
        }
    </script>

    <script>
        function toggleDanhMucModal(event) {
            event.preventDefault();
            const modal = document.getElementById("danhMucModal");
            modal.style.display = (modal.style.display === "none" || modal.style.display === "") ? "flex" : "none";
        }
    </script>

</body>
</html>
