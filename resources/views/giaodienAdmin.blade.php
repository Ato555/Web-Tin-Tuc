<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="icon" href="{{ asset('img/logoN.png') }}" type="image/png">
    <title>Trang quản lý</title>
    <style>

    </style>
</head>
<body>
    <div>
        <button id="menuButton" onclick="toggleSidebar()" class="menu-btn">☰</button>
    </div>

    <div id="sidebar" class="sidebar hidden">
        <button onclick="showSection('dashboard')">🏠 Tổng quan</button>
        <button onclick="showSection('users')">👤 Quản lý người dùng</button>
        <button onclick="showSection('category')">🗂️ Quản lý loại tin</button>
        <button onclick="showSection('news')">📰 Quản lý tin</button>
        <button onclick="showSection('comments')">💬 Quản lý bình luận</button>
        <button onclick="showSection('trash')">🗑️ Thùng rác</button>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">🚪 Đăng xuất</button>
        </form>
    </div>

    <div class="content">
        <div id="dashboard">
            <h2>📊 Thống kê tổng quan</h2>
            <div class="stats-container">
                <button type="button" class="stat-item" onclick="showSection('users')">
                    <p>👥 Người dùng</p>
                    <strong>{{ $userCount }}</strong>
                </button>
                <button type="button" class="stat-item" onclick="showSection('news')">
                    <p>📰 Tin tức</p>
                    <strong>{{ $newsCount }}</strong>
                </button>
                <button type="button" class="stat-item" onclick="showSection('trash')">
                    <p>🗑 Tin trong thùng rác</p>
                    <strong>{{ $trashCount }}</strong>
                </button>
                <button type="button" class="stat-item" onclick="showSection('comments')">
                    <p>💬 Bình luận</p>
                    <strong>{{ $commentCount }}</strong>
                </button>
            </div>
        </div>

        <div id="users" class="hidden">
            <h2>👥 Quản lý người dùng</h2>
            <table>
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Tên người dùng</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @if($user->role === 'user')
                        <tr>
                            <td><img src="{{ asset('uploads/' . $user->avatar) }}" width="80"></td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                @if($user->is_locked)
                                    🔒 Đã khóa
                                @else
                                    🔓 Đang hoạt động
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.toggleLock', $user->id) }}" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="tab" value="users">
                                    <button type="submit">
                                        {{ $user->is_locked ? 'Mở khóa' : 'Khóa' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="tab" value="users">
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="category" class="hidden">
            <h2>📰 Quản lý loại tin</h2>
            <form method="POST" action="{{ route('admin.categories.create') }}">
                @csrf
                <button type="submit">➕ Thêm loại tin </button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Tên loại tin</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->danhmuc }}</td>
                            <td>
                                <form method="GET" action="{{ route('admin.categories.edit', $category->id) }}" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                        ✏️ Sửa
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa loại tin này?')" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="news" class="hidden">
            <h2>📰 Quản lý tin</h2>
            <form method="POST" action="{{ route('admin.news.create') }}">
                @csrf
                <button type="submit">➕ Thêm tin </button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Ảnh</th>
                        <th>Ngày đăng</th>
                        <th>Nội dung</th>
                        <th>Tóm tắt</th>
                        <th>Link</th>
                        <th>Loại tin</th>
                        <th>Ẩn/Hiện</th>
                        <th>Nổi bật</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $new)
                        <tr>
                            <td>{{ $new->name }}</td>
                            <td><img src="{{ asset('uploads/' . $new->img) }}" width="80"></td>
                            <td>{{ \Carbon\Carbon::parse($new->ngaydang)->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($new->noidung, 50) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($new->tomtat, 50) }}</td>
                            <td>{{ $new->slug }}</td>
                            <td>{{ $new->loaitin->name ?? 'Không xác định' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.news.toggleStatus', $new->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded
                                        {{ $new->anHien ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $new->anHien ? 'Hiện' : 'Ẩn' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.news.NoibatStatus', $new->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded
                                        {{ $new->noibat ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $new->noibat ? 'Tắt' : 'Bật' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <button type="button" onclick="showContentModal({{ $new->id }} ,{{ json_encode($new->tomtat) }}, {{ json_encode($new->noidung) }})" class="view-button">
                                    👁️ <span>Xem</span>
                                </button>

                                <form method="GET" action="{{ route('admin.news.edit', $new->id) }}" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                        ✏️ Sửa
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.news.destroy', $new->id) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa loại tin này?')" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="comments" class="hidden">
            <h2>💬 Quản lý bình luận</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tên tin</th>
                        <th>Tên người dùng</th>
                        <th>Ngày đăng</th>
                        <th>Nội dung</th>
                        <th>Số lượt like</th>
                        <th>Ẩn/Hiện</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comments as $comment)
                        <tr>
                            <td>{{ $comment->tin->name ?? 'Không xác định' }}</td>
                            <td>{{ $comment->users->name ?? 'Không xác định' }}</td>
                            <td>{{ \Carbon\Carbon::parse($comment->ngaydang)->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($comment->noidung, 50) }}</td>
                            <td>{{ $comment->like }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.comments.toggleStatus', $comment->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded
                                        {{ $comment->anHien ? 'bg-green-500 hover:bg-green-600' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $comment->anHien ? 'Hiện' : 'Ẩn' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa loại tin này?')" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="trash" class="hidden">
            <h2>🗑Thùng rác</h2>

            <h3>Người dùng đã xóa</h3>
            <table>
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Tên người dùng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trashedUsers as $user)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/avatars/' . $user->avatar) }}" alt="Avatar" width="50" height="50" style="border-radius: 50%;">
                        </td>
                        <td>{{ $user->name }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" style="display:inline-block;">
                                @csrf
                                <input type="hidden" name="tab" value="trash">
                                <button type="submit">♻️ Khôi phục</button>
                            </form>

                            <form method="POST" action="{{ route('admin.users.forceDelete', $user->id) }}" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="tab" value="trash">
                                <button type="submit" onclick="return confirm('Xóa vĩnh viễn người dùng này?')">🗑️ Xóa hoàn toàn</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3>Loại tin đã xóa</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tên loại tin</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trashedCategories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.restore', $category->id) }}" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="tab" value="trash">
                                    <button type="submit">♻️ Khôi phục</button>
                                </form>

                                <form method="POST" action="{{ route('admin.categories.forceDelete', $category->id) }}" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="tab" value="trash">
                                    <button type="submit" onclick="return confirm('Xóa vĩnh viễn loại tin này?')">🗑️ Xóa hoàn toàn</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h3>Tin tức đã xóa</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trashedNews as $news)
                    <tr>
                        <td>{{ $news->name }}</td>
                        <td>{{ $news->noidung }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.news.restore', $news->id) }}" style="display:inline-block;">
                                @csrf
                                <input type="hidden" name="tab" value="trash">
                                <button type="submit">♻️ Khôi phục</button>
                            </form>

                            <form method="POST" action="{{ route('admin.news.forceDelete', $news->id) }}" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="tab" value="trash">
                                <button type="submit" onclick="return confirm('Xóa vĩnh viễn tin này?')">🗑️ Xóa hoàn toàn</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="contentModal" class="modal">
        <div class="modal-content">
            <!-- Nút Đóng -->
            <button onclick="closeContentModal()" class="close-btn">&times;</button>

            <!-- Nội dung động sẽ đổ vào đây -->
            <div id="modalContent" class="modal-text">
                <!-- Nội dung sẽ được thêm bằng JavaScript -->
            </div>
        </div>
    </div>


    {{-- xứ lý button của dashboard --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden');
        }

        function showSection(sectionId) {
            // Danh sách tất cả các id mục nội dung
            const allSections = ['dashboard', 'users', 'category', 'news', 'comments', 'trash'];

            // Ẩn hết tất cả các mục
            allSections.forEach(id => {
                const section = document.getElementById(id);
                if (section) {
                    section.style.display = 'none';
                }
            });

            // Hiện mục được chọn
            const activeSection = document.getElementById(sectionId);
            if (activeSection) {
                activeSection.style.display = 'block';
            }

            // Ẩn sidebar sau khi chọn
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.add('hidden');
        }
    </script>

    {{-- xứ lý button --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tab = "{{ session('tab') }}";
            if (tab) {
                document.querySelectorAll('div[id]').forEach(div => div.classList.add('hidden'));
                const target = document.getElementById(tab);
                if (target) target.classList.remove('hidden');
            }
        });
    </script>

    {{-- xứ lý xem --}}
    <script>
        function showContentModal(id, tomtat, noidung) {
            const modal = document.getElementById('contentModal');
            const modalContent = document.getElementById('modalContent');

            modalContent.innerHTML = `
                <h3 class="modal-title">📰 ${id}</h3>
                <p><strong>Tóm tắt:</strong> ${tomtat}</p>
                <p><strong>Nội dung:</strong> ${noidung}</p>
            `;

            modal.classList.add('show'); // Hiện modal
        }

        function closeContentModal() {
            const modal = document.getElementById('contentModal');
            modal.classList.remove('show'); // Ẩn modal khi đóng
        }

        // Ẩn modal khi click ngoài vùng modal
        window.onclick = function(event) {
            const modal = document.getElementById('contentModal');
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        }
    </script>

</body>
</html>
