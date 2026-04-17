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

                <form id="formSearchHeader" class="search-form" action="{{ route('index.search') }}" method="GET">
                    <input id="keywordHeader" type="text" name="keyword" placeholder="Tìm kiếm" autocomplete="off" class="search-input" value="{{ request('keyword') }}">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <a href="{{ route('user.showtt', ['id' => Auth::id()]) }}" class="menu-icon"><i class="fas fa-user"></i></a>
                @if (Auth::check())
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
                @endif
                <a href="#" class="menu-icon"><i class="fas fa-bell"></i></a>
            </div>
        </div>

        <nav class="navbar">
            <div class="navbar-container">
                <a href="{{route('index')}}" class="navbar-item">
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

       <div class="tin-slider-tv">
            <div class="tin-slider">
                @foreach($tinNoibat as $tin)
                    <div class="tin-slide">
                        <a href="{{ route('trangchu.show', ['slug' => $tin->slug]) }}">
                            <div class="tin-image-wrapper">
                                <img src="{{ asset('uploads/' . $tin->img) }}" alt="{{ $tin->name }}">
                                <div class="tin-overlay">
                                    <h2>{{ $tin->name }}</h2>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Nút điều hướng -->
            <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
            <button class="next" onclick="moveSlide(1)">&#10095;</button>
        </div>

        <div class="separator-line"></div>

        <div class="tin-container">
            <section class="tin-tuc-moi">
                @foreach($tinThuong as $tin)
                    <a href="{{ route('trangchu.show', ['slug' => $tin->slug]) }}" class="tin-link">
                        <div class="tin-anh">
                            <img src="{{ asset('uploads/' . $tin->img) }}" width="80" alt="{{ $tin->name }}">
                        </div>
                        <div class="tin-noidung">
                            <h2 class="tin-title">{{ $tin->name }}</h2>
                            <p class="tin-tomtat">{{ $tin->tomtat }}</p>
                            <span class="tin-time">{{ \Carbon\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}</span>
                        </div>
                    </a>
                @endforeach
            </section>
        </div>
    </header>

    <script>
        let currentIndex = 0;
        let slides = document.querySelectorAll('.tin-slide');
        let slider = document.querySelector('.tin-slider');
        let totalSlides = slides.length;

        function showSlide(index) {
            if (index >= totalSlides) currentIndex = 0;
            else if (index < 0) currentIndex = totalSlides - 1;
            else currentIndex = index;

            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        }

        function moveSlide(step) {
            showSlide(currentIndex + step);
        }

        // Tự động chạy
        let autoSlide = setInterval(() => {
            moveSlide(1);
        }, 4000);

        // Dừng khi hover
        slider.parentElement.addEventListener('mouseenter', () => clearInterval(autoSlide));
        slider.parentElement.addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => moveSlide(1), 4000);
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

    {{-- xử lý nút tìm kiếm --}}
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

    {{-- xử lý nút đăng xuất --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('toggleDropdown');
            const dropdown = document.getElementById('dropdownMenu');

            if (toggleBtn && dropdown) {
                toggleBtn.addEventListener('click', function (e) {
                    e.stopPropagation(); // Ngăn không lan sự kiện lên document
                    dropdown.classList.toggle('hidden');
                });

                dropdown.addEventListener('click', function (e) {
                    e.stopPropagation(); // Khi click vào bên trong dropdown không bị đóng
                });

                document.addEventListener('click', function () {
                    dropdown.classList.add('hidden'); // Click ngoài sẽ ẩn dropdown
                });
            }
        });
    </script>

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
</body>
</html>
