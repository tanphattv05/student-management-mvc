# Student Management MVC

Ứng dụng quản lý sinh viên viết bằng PHP thuần theo mô hình MVC, kết nối MySQL hoặc MariaDB qua PDO. Bản thực hành mở rộng dự án gốc với ba chức năng quản lý chuyên ngành, lớp và tài khoản người dùng.

## Chức năng

Bản gốc hỗ trợ đăng nhập, phân quyền, xem danh sách và chi tiết sinh viên, lọc theo lớp. Quản trị viên có thể thêm, sửa và xóa sinh viên.

### Phần bổ sung của bài thực hành

| Chức năng | Quản trị viên (`admin`) | Người dùng thường (`user`) |
| --- | --- | --- |
| Quản lý chuyên ngành | Xem danh sách, tìm theo mã hoặc tên, thêm, sửa và xóa chuyên ngành chưa có lớp. | Xem danh sách và tìm kiếm. |
| Quản lý lớp | Xem danh sách, tìm kiếm, thêm lớp, cập nhật tên hoặc chuyên ngành, xóa lớp chưa có sinh viên. | Xem danh sách và tìm kiếm. |
| Quản lý tài khoản | Xem danh sách, tìm kiếm, tạo tài khoản, đổi mật khẩu, chỉnh vai trò và xóa tài khoản. Tài khoản quản trị đang đăng nhập được bảo vệ khỏi thao tác tự xóa hoặc tự hạ quyền. | Không có quyền truy cập. |

## Cài đặt và chạy trên XAMPP

1. Clone repo đã fork vào thư mục `htdocs` của XAMPP. Với cấu hình cài đặt mặc định trên Windows, thư mục dự án là `C:\xampp\htdocs\student-management-mvc`.
2. Mở XAMPP Control Panel và bật **Apache** và **MySQL**. PHP cần bật các extension `pdo_mysql` và `mbstring`.
3. Mở [phpMyAdmin](http://localhost/phpmyadmin/). Ở lần cài đặt đầu tiên, chọn **Import** và nạp tệp [database/database.sql](database/database.sql) để tạo cơ sở dữ liệu `student_db` cùng dữ liệu mẫu. Nếu đã nạp cơ sở dữ liệu này, dùng lại dữ liệu hiện có.
4. Kiểm tra cấu hình kết nối trong [config/DataBase.php](config/DataBase.php). Nếu máy bạn dùng thông tin kết nối khác với cấu hình mẫu, chỉnh lại trên máy.
5. Mở [trang đăng nhập của dự án](http://localhost/student-management-mvc/public/index.php). Sau khi đăng nhập, chọn chức năng ở menu bên trái.

### Tài khoản mẫu

Các tài khoản dưới đây đi kèm dữ liệu giả lập trong tệp SQL và chỉ dùng để chạy thử trên máy.

| Tên đăng nhập | Mật khẩu mẫu | Vai trò |
| --- | --- | --- |
| `admin` | `123456` | Quản trị viên |
| `user1` | `123456` | Người dùng thường |

## Tổ chức theo MVC

| Mục | Model | Controller | View | Action mở danh sách |
| --- | --- | --- | --- | --- |
| Chuyên ngành | `MajorModel.php` | `MajorController.php` | `app/views/majors/` | `majors` |
| Lớp | `ClassModel.php` | `ClassController.php` | `app/views/classes/` | `classes` |
| Tài khoản | `UserModel.php` | `UserController.php` | `app/views/users/` | `users` |

`public/index.php` khởi tạo phiên đăng nhập và gọi `routes/Router.php`. Router đọc tham số `action` để chuyển yêu cầu đến Controller. Controller kiểm tra quyền, xử lý dữ liệu nhập và gọi Model trong `app/models/`. Model truy vấn cơ sở dữ liệu. View trong `app/views/` hiển thị danh sách hoặc biểu mẫu.

## Kịch bản kiểm tra

1. Đăng nhập bằng `admin`. Vào **Quản lý chuyên ngành**, thêm mã `DEMO`, tìm theo mã và sửa tên chuyên ngành.
2. Vào **Quản lý lớp**, thêm lớp `DEMO01` thuộc ngành `DEMO`, tìm lớp và sửa tên lớp. Thử xóa ngành khi lớp vẫn còn để kiểm tra hệ thống chặn xóa. Sau đó xóa lớp mẫu trước rồi xóa ngành mẫu.
3. Vào **Quản lý tài khoản**, tạo một tài khoản thử với vai trò `user`, tìm tài khoản, đổi mật khẩu rồi xóa tài khoản thử.
4. Đăng nhập bằng `user1`. Kiểm tra rằng danh sách chuyên ngành và lớp vẫn xem được, các nút thêm, sửa và xóa được ẩn. Truy cập `index.php?action=users` phải bị từ chối.
5. Mở **Tất cả Sinh viên** và thử lọc theo lớp, xem chi tiết để kiểm tra lại chức năng có sẵn.

## Nguồn gốc và quyền sử dụng

Mã nguồn gốc do **ThS. Phạm Thị Trúc Mai** biên soạn phục vụ giáo trình *Phát triển ứng dụng web mã nguồn mở*. Bản quyền mã nguồn gốc thuộc về tác giả hoặc nhóm tác giả của giáo trình. Sinh viên được phép fork repo, sử dụng và bổ sung chức năng cho bài thực hành. Các thay đổi trên bản fork do người thực hiện bài thực hành chịu trách nhiệm.
