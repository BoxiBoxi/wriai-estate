=== Wriai Estate ===
Contributors: wriai
Requires at least: 6.6
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme cho trang tin tức bất động sản: dải giá hôm nay, tin chính, tin thị trường lọc theo khu vực, dự án nổi bật, biểu đồ và bảng giá, máy tính khoản vay chạy thật. Tông đỏ trắng, font Be Vietnam Pro tự host.

== Cài đặt ==

1. Cài và bật theme Wriai Estate.
2. Cài và bật plugin Wriai Toolkit (cần cho mục "Dự án" tại /du-an/). Không bật plugin thì theme vẫn chạy, chỉ ẩn khối dự án.
3. Tạo 8 chuyên mục chuẩn (đúng slug): thi-truong (Thị trường), du-an (Dự án), chinh-sach-phap-ly (Chính sách – Pháp lý), tai-chinh (Tài chính), ha-tang (Hạ tầng), nha-dep (Nhà đẹp), phong-thuy (Phong thủy), goc-tu-van (Góc tư vấn). Menu ở đầu trang tự dựng từ các chuyên mục này.
4. Tạo 3 thẻ khu vực đúng tên: "Hà Nội", "TP.HCM", "Tỉnh". Gắn thẻ cho bài tin thị trường để tab lọc ở trang chủ hoạt động (bấm tab chỉ lọc trong 20 bài mới nhất của chuyên mục Thị trường).
5. Giao diện → Cài đặt → Đọc: chọn "Trang tĩnh" và đặt trang chủ.

Chuyên mục "du-an" và mục Dự án (/du-an/) khác nhau: chuyên mục nằm ở /category/du-an/, mục Dự án là loại nội dung riêng của plugin, cả hai cùng hoạt động.

== Chọn kiểu trang chủ ==

Mặc định (không chọn gì): kiểu "Bản tin" bám mockup: tin chính + 4 tin phụ, tin thị trường có tab khu vực, tin mới nhất, dự án nổi bật, cột phải đọc nhiều / biểu đồ / bảng giá / máy tính vay.

Đổi kiểu: Trang → mở trang đang đặt làm trang chủ → cột phải → Template, chọn:
* "Trang chủ: Bảng dữ liệu": ô chỉ số và công cụ lên đầu, không có cột phải.
* "Trang chủ: Tạp chí ảnh": ảnh bìa lớn, các chuyên mục ảnh lớn, dải dự án nền tối.

== Chọn kiểu bài viết ==

Mặc định: nội dung + cột phải (bài cùng chuyên mục, máy tính vay, đọc nhiều). Đổi cho từng bài: sửa bài → cột phải → Template:
* "Bài viết: Ảnh lớn toàn chiều rộng": tiêu đề giữa trang, ảnh 21:9.
* "Bài viết: Đọc tập trung": cột chữ hẹp, không cột phải, chữ lớn hơn.

== Sửa số liệu tĩnh ==

Dải "Giá hôm nay", biểu đồ "Chỉ số giá căn hộ", bảng "Giá theo khu vực", ô số liệu, banner "Đang cân nhắc mua nhà?" và dải đăng ký bản tin là khối thường trong pattern (số liệu minh hoạ). Sửa trong Giao diện → Trình chỉnh sửa → Mẫu hoặc Phần mẫu (Đầu trang, Cột phải trang chủ). Biểu đồ và biểu đồ nhỏ là khối "HTML tuỳ chỉnh" chứa SVG.
Có thể đổi bằng code qua filter: wriai_estate_ticker_items, wriai_estate_price_rows, wriai_estate_stat_cards.

Pattern có sẵn trong trình chèn khối: Dải giá hôm nay, Biểu đồ chỉ số giá, Bảng giá theo khu vực, Máy tính khoản vay, Ô số liệu thị trường, Hộp điểm chính, Thẻ dự án trong bài.

== Máy tính khoản vay ==

Chạy hoàn toàn trên trình duyệt (assets/js/theme.js), không gửi dữ liệu đi đâu. Nhập số tiền (triệu đồng), lãi suất năm, thời hạn; chọn cách trả:
* Gốc + lãi đều: mỗi tháng trả M = P x r / (1 - (1 + r)^-n), r = lãi suất năm / 12, n = số năm x 12.
* Gốc đều, dư nợ giảm dần: mỗi tháng trả P / n gốc cộng lãi trên dư nợ còn lại; tháng đầu cao nhất, tổng lãi = r x P x (n + 1) / 2.
Kết quả chỉ là ước tính theo lãi suất cố định, chưa gồm phí và biến động lãi suất. Cách tính cũng được ghi ngay dưới máy.

== Đọc nhiều nhất ==

Khối xếp bài theo meta wriai_estate_views (số lượt đọc). Chưa có meta thì xếp theo số bình luận rồi bài mới. Bạn có thể ghi meta này từ plugin thống kê của mình.

== Dải đăng ký bản tin ==

Form đăng ký theo quy ước của plugin Wriai Toolkit (từ bản 0.3.0): người đăng ký được lưu vào Wriai → Người đăng ký trong trang quản trị, có nút Xuất CSV, không cần dịch vụ email. Muốn gửi đi nơi khác (Zalo OA, Mailchimp, Google Sheet) hãy bắt hành động wriai_toolkit_new_subscriber. Cần plugin Wriai Toolkit đang bật thì form mới gửi được.

== Khối dữ liệu trong Site Editor ==

Các phần tự động (tin chính, tin mới nhất, đọc nhiều, dự án, máy tính vay, mục lục, bài liên quan...) là khối "Khối dữ liệu theme" (wriai-estate/slot). Trong Site Editor khối hiện xem trước thật (bài mới nhất làm mẫu); chọn loại khối ở cột phải. Muốn chọn chuyên mục hay số bài, nhập CSS class bổ sung (Nâng cao), ví dụ: wes-cat--tai-chinh wes-n--4 wes-view--row.

== Dự án ==

Khối "Dự án nổi bật", trang /du-an/ và trang từng dự án dùng meta của Wriai Toolkit: wriai_location, wriai_price, wriai_status, wriai_scale, wriai_year, wriai_client. Nhãn trạng thái đổi màu theo chữ: "Sắp mở bán", "Chuẩn bị mở bán" (cam), "Đã bán…", "Đã bàn giao" (đỏ), còn lại (đen).

== Nạp nội dung demo ==

Trong thư mục repo có tools/demo-estate.php và tools/blueprint-estate.json để dựng site demo "Nhà Đất Nay" trên WordPress Playground.

== Copyright ==

Wriai Estate WordPress Theme, (C) 2026 Wriai.
Wriai Estate is distributed under the terms of the GNU GPL v2 or later.

= Fonts =

Be Vietnam Pro, (C) 2021 The Be Vietnam Pro Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/be-vietnam-pro/OFL.txt

= Images =

Logo trong assets/images do Wriai tạo, phát hành theo GPL v2 or later.
screenshot.png dùng ảnh từ Pexels, Pixabay, Unsplash (giấy phép miễn phí của từng trang).

== Changelog ==

= 0.1.1 =
* Khối động wriai-estate/slot: các phần tự động hiện xem trước thật trong Site Editor thay vì ô trống.
* Form đăng ký bản tin nối vào Wriai Toolkit (lưu ở Wriai → Người đăng ký).
* Sửa markup template để Site Editor không báo lỗi block; tên mẫu và phần mẫu bằng tiếng Việt.

= 0.1.0 =
* Bản đầu.
