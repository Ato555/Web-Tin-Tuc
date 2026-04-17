<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/trangchu.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Tin tức News</title>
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
                <a href="{{ route('trangchu.moinhat') }}" class="menu-link">Mới nhất</a>
                <a href="{{ route('trangchu.xemnhieu') }}" class="menu-link">Xem nhiều</a>

                <button id="searchToggle" class="search-button">
                    <i class="fas fa-search"></i>
                </button>

                <form id="formSearchHeader" class="search-form" action="{{ route('trangchu.search') }}" method="GET">
                    <input id="keywordHeader" type="text" name="keyword" placeholder="Tìm kiếm" autocomplete="off" class="search-input" value="{{ request('keyword') }}">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <a href="#" class="menu-icon"><i class="fas fa-user"></i></a>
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
                        <h3>Danh sách loại tin theo danh mục</h3>
                        <table class="danhmuc-table">
                            <thead>
                                <tr>
                                    @php
                                        $grouped = $loaiTins->groupBy('danhmuc');
                                    @endphp
                                    @foreach($grouped as $danhmuc => $loaitins)
                                        <th>{{ $danhmuc }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @foreach($grouped as $loaitins)
                                        <td>
                                            @foreach($loaitins as $loaitin)
                                                <a href="{{ route('tintheoloai', ['loaitin_id' => $loaitin->id]) }}" class="dropdown-link">
                                                    {{ $loaitin->name }}
                                                </a>
                                            @endforeach
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </nav>

        <div class="tin-container">
            <section class="tin-tuc-moi">
                @foreach($tins as $tin)
                    <a href="{{ route('trangchu.show', ['slug' => $tin->slug]) }}" class="tin-link">
                        <div class="tin-anh">
                            <img src="{{ asset('uploads/' . $tin->img) }}" width="80" alt="{{ $tin->name }}">
                        </div>
                        <div class="tin-noidung">
                            <h2 class="tin-title">{{ $tin->name }}</h2>
                            <p class="tin-tomtat">{{ $tin->tomtat }}</p>
                            <span class="tin-time" @if($chedo == 'xemnhieu') style="display: none;" @endif>
                                {{ \Carbon\Carbon::parse($tin->ngaydang)->diffForHumans() }}
                            </span>

                            <span class="tin-xem" @if($chedo == 'moinhat') style="display: none;" @endif>
                                <i class="fas fa-eye"></i> {{ $tin->slxem }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </section>
        </div>
    </header>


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
        function toggleDanhMucModal(event) {
            event.preventDefault();
            const modal = document.getElementById('danhMucModal');
            modal.style.display = modal.style.display === 'block' ? 'none' : 'block';
        }

        // Đóng modal nếu click ra ngoài phần nội dung
        window.onclick = function(event) {
            const modal = document.getElementById('danhMucModal');
            const content = document.querySelector('.danhmuc-modal-content');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>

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
</body>
</html>
