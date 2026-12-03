<?php
/**
 * Khối động wriai-estate/slot: hiện nội dung tự động của theme cả ngoài trang lẫn trong Site Editor.
 * Thay cho nhóm rỗng có class wes-slot--<tên> (kiểu cũ vẫn chạy nhờ filter trong functions.php).
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

/**
 * Danh sách slot: tên => [nhãn, mô tả, loại bài cần để xem trước ('' | post | project | archive)].
 */
function wriai_estate_slot_catalog() {
	return array(
		'hero'            => array( 'Tin chính + 4 tin phụ', 'Bài nổi bật (ghim) hoặc mới nhất làm tin lớn, kèm 4 tin phụ. Thêm class wes-view--stack để xếp dọc.', '' ),
		'cover'           => array( 'Ảnh bìa + 3 bài', 'Ảnh bìa lớn phủ chữ và 3 bài bên dưới (trang chủ Tạp chí ảnh).', '' ),
		'market-tabs'     => array( 'Tab lọc khu vực', 'Các tab Tất cả, Hà Nội, TP.HCM, Tỉnh điều khiển khối Tin thị trường.', '' ),
		'market'          => array( 'Lưới tin thị trường', 'Lưới bài có lọc theo thẻ khu vực (Hà Nội, TP.HCM, Tỉnh). Class: wes-cat--<chuyên mục> wes-n--<số bài hiện>.', '' ),
		'latest'          => array( 'Tin mới nhất', 'Danh sách bài mới có ảnh, nhãn chuyên mục, mô tả. Class: wes-cat--<chuyên mục> wes-n--<số bài>.', '' ),
		'projects'        => array( 'Dự án nổi bật', 'Lưới dự án từ Wriai Toolkit. Class: wes-n--3 hoặc wes-n--4.', '' ),
		'project-archive' => array( 'Danh sách dự án (trang lưu trữ)', 'Lưới dự án của trang /du-an/ kèm phân trang.', 'archive' ),
		'most-read'       => array( 'Đọc nhiều nhất', 'Bài xếp theo lượt đọc (meta wriai_estate_views), thiếu thì theo bình luận. Class: wes-n--5.', '' ),
		'hot-tags'        => array( 'Chủ đề nóng', 'Các thẻ dùng nhiều nhất. Class: wes-n--8.', '' ),
		'cat-block'       => array( 'Khối một chuyên mục', 'Bài đầu lớn và danh sách tiêu đề. Class: wes-cat--<slug> wes-n--4 wes-view--row.', '' ),
		'feed'            => array( 'Bản tin nhanh', 'Danh sách tiêu đề kèm giờ đăng. Class: wes-n--7.', '' ),
		'loan'            => array( 'Máy tính khoản vay', 'Tính khoản trả hàng tháng (gốc + lãi đều hoặc dư nợ giảm dần). Trong editor chỉ xem trước tĩnh.', '' ),
		'breadcrumb'      => array( 'Đường dẫn', 'Trang chủ › chuyên mục của bài.', 'post' ),
		'byline'          => array( 'Tác giả, ngày, thời gian đọc', 'Dòng thông tin dưới tiêu đề bài.', 'post' ),
		'toc'             => array( 'Mục lục bài', 'Mục lục tự dựng từ các tiêu đề H2 (từ 3 tiêu đề trở lên).', 'post' ),
		'share'           => array( 'Chia sẻ', 'Nút chia sẻ Zalo, Facebook, X, chép link.', 'post' ),
		'author'          => array( 'Hộp tác giả', 'Ảnh, tên và giới thiệu người viết.', 'post' ),
		'related'         => array( 'Bài liên quan (cuối bài)', 'Ba bài cùng chuyên mục. Class wes-view--list để hiện dạng danh sách chữ.', 'post' ),
		'side-related'    => array( 'Bài cùng chuyên mục (cột phải)', 'Bốn bài cùng chuyên mục kèm ảnh nhỏ.', 'post' ),
		'project-facts'   => array( 'Thông tin dự án', 'Trạng thái, giá, vị trí, quy mô... lấy từ trường của Wriai Toolkit.', 'project' ),
	);
}

/**
 * Đang trả lời yêu cầu REST (xem trước trong editor).
 */
function wriai_estate_is_rest() {
	return ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST );
}

/**
 * Dựng bối cảnh xem trước: giả lập đang xem một bài / dự án mẫu (bài đang sửa, không có thì bài mới nhất).
 *
 * @param string $need post, project hoặc archive.
 * @return callable|null Hàm khôi phục.
 */
function wriai_estate_preview_context( $need ) {
	global $wp_query, $wp_the_query, $post;
	$saved = array( $wp_query, $wp_the_query, $post );
	$type  = 'project' === $need || 'archive' === $need ? 'wriai_project' : 'post';
	if ( ! post_type_exists( $type ) ) {
		return null;
	}
	if ( 'archive' === $need ) {
		$q = new WP_Query( array( 'post_type' => $type, 'posts_per_page' => 6, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) );
	} else {
		$id = ( $post instanceof WP_Post && $post->post_type === $type ) ? $post->ID : 0;
		if ( ! $id ) {
			$latest = get_posts( array( 'post_type' => $type, 'numberposts' => 1, 'post_status' => 'publish', 'fields' => 'ids' ) );
			$id     = $latest ? (int) $latest[0] : 0;
		}
		if ( ! $id ) {
			return null;
		}
		$q = new WP_Query( array( 'p' => $id, 'post_type' => $type ) );
		if ( $q->have_posts() ) {
			$q->the_post();
		}
	}
	$wp_query     = $q; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	$wp_the_query = $q; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	return static function () use ( $saved ) {
		global $wp_query, $wp_the_query, $post;
		list( $wp_query, $wp_the_query, $post ) = $saved; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $post instanceof WP_Post ) {
			setup_postdata( $post );
		} else {
			wp_reset_postdata();
		}
	};
}

/**
 * Hiển thị khối slot.
 *
 * @param array $attributes Thuộc tính khối.
 */
function wriai_estate_render_slot_block( $attributes ) {
	$name = isset( $attributes['name'] ) ? (string) $attributes['name'] : '';
	$cat  = wriai_estate_slot_catalog();
	$rest = wriai_estate_is_rest();
	if ( '' === $name || ! isset( $cat[ $name ] ) || ! function_exists( 'wriai_estate_slot_' . str_replace( '-', '_', $name ) ) ) {
		return $rest ? '<div class="wes-slot-ph">' . esc_html__( 'Chọn loại khối dữ liệu ở cột phải.', 'wriai-estate' ) . '</div>' : '';
	}
	$class = isset( $attributes['className'] ) ? (string) $attributes['className'] : '';
	$args  = array( 'cat' => '', 'n' => 0, 'view' => '' );
	if ( preg_match( '/\bwes-cat--([a-z0-9-]+)/', $class, $a ) ) {
		$args['cat'] = $a[1];
	}
	if ( preg_match( '/\bwes-n--(\d+)/', $class, $a ) ) {
		$args['n'] = (int) $a[1];
	}
	if ( preg_match( '/\bwes-view--([a-z0-9-]+)/', $class, $a ) ) {
		$args['view'] = $a[1];
	}
	$restore = ( $rest && $cat[ $name ][2] ) ? wriai_estate_preview_context( $cat[ $name ][2] ) : null;
	$html    = (string) call_user_func( 'wriai_estate_slot_' . str_replace( '-', '_', $name ), $args );
	if ( $restore ) {
		$restore();
	}
	if ( '' === trim( $html ) ) {
		if ( ! $rest ) {
			return '';
		}
		$html = '<div class="wes-slot-ph">' . esc_html( $cat[ $name ][0] . ': ' . __( 'chưa có dữ liệu để xem trước (hãy thêm bài viết hoặc dự án).', 'wriai-estate' ) ) . '</div>';
	}
	return '<div ' . get_block_wrapper_attributes( array( 'class' => 'wes-slot wes-slot--' . $name ) ) . '>' . $html . '</div>';
}

/**
 * Đăng ký khối + dữ liệu tên slot cho editor.
 */
function wriai_estate_register_slot_block() {
	register_block_type( get_template_directory() . '/blocks/slot', array( 'render_callback' => 'wriai_estate_render_slot_block' ) );
	$slots = array();
	foreach ( wriai_estate_slot_catalog() as $value => $info ) {
		$slots[] = array( 'value' => $value, 'label' => $info[0], 'desc' => $info[1] );
	}
	wp_add_inline_script( 'wriai-estate-slot-editor-script', 'window.wesSlotData = ' . wp_json_encode( array( 'slots' => $slots ), JSON_UNESCAPED_UNICODE ) . ';', 'before' );
}
add_action( 'init', 'wriai_estate_register_slot_block' );


/**
 * Tên và mô tả mẫu bằng tiếng Việt trong Site Editor (site để ngôn ngữ nào cũng đọc được).
 *
 * @param array $types Kiểu mẫu.
 */
function wriai_estate_template_titles( $types ) {
	$vi = array(
		'index'      => array( 'Trang chủ mặc định (danh sách bài)', 'Danh sách bài mới, dùng khi không có mẫu nào khác phù hợp.' ),
		'home'       => array( 'Trang tin tức (danh sách bài)', 'Trang liệt kê tất cả bài viết (trang đặt ở Cài đặt → Đọc → Trang bài viết).' ),
		'front-page' => array( 'Trang chủ: Bản tin', 'Trang chủ kiểu Bản tin: tin chính, tin thị trường có tab khu vực, dự án, cột phải số liệu.' ),
		'single'     => array( 'Bài viết (có cột phải)', 'Bài viết mặc định: nội dung và cột phải (bài cùng chuyên mục, máy tính vay, đọc nhiều).' ),
		'page'       => array( 'Trang', 'Trang thông thường.' ),
		'archive'    => array( 'Chuyên mục, thẻ, tác giả', 'Danh sách bài của một chuyên mục, thẻ hoặc tác giả, kèm cột phải.' ),
		'search'     => array( 'Kết quả tìm kiếm', 'Kết quả tìm kiếm trên site.' ),
		'404'        => array( 'Không tìm thấy trang (404)', 'Trang báo lỗi 404 kèm ô tìm kiếm và tin mới nhất.' ),
	);
	foreach ( $vi as $slug => $info ) {
		if ( isset( $types[ $slug ] ) ) {
			$types[ $slug ]['title']       = $info[0];
			$types[ $slug ]['description'] = $info[1];
		}
	}
	return $types;
}
add_filter( 'default_template_types', 'wriai_estate_template_titles' );

/**
 * Mẫu cho loại nội dung Dự án (của plugin) chưa có tên tiếng Việt: đặt tên cho dễ tìm.
 *
 * @param WP_Block_Template[] $templates Danh sách mẫu.
 */
function wriai_estate_project_template_titles( $templates ) {
	$names = array(
		'single-wriai_project'  => array( 'Dự án (một dự án)', 'Trang một dự án: ảnh, nội dung, bảng thông tin, máy tính vay, dự án khác.' ),
		'archive-wriai_project' => array( 'Dự án (danh sách /du-an/)', 'Trang danh sách các dự án nổi bật, có phân trang.' ),
	);
	foreach ( (array) $templates as $t ) {
		if ( is_object( $t ) && isset( $names[ $t->slug ] ) ) {
			$t->title       = $names[ $t->slug ][0];
			$t->description = $names[ $t->slug ][1];
		}
	}
	return $templates;
}
add_filter( 'get_block_templates', 'wriai_estate_project_template_titles' );
