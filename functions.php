<?php
/**
 * Wriai Estate – functions.
 *
 * Các khối động dùng "slot": một khối Nhóm có class wes-slot--<tên> đặt trong template/pattern, được thay bằng
 * HTML lúc hiển thị. Tham số thêm bằng class: wes-cat--<slug chuyên mục>, wes-n--<số bài>, wes-view--<kiểu>.
 * Kéo khối đó đi chỗ khác trong Site Editor để đổi vị trí.
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

define( 'WRIAI_ESTATE_VERSION', '0.1.1' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/slots.php';
require_once get_template_directory() . '/inc/slots-single.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/slot-block.php';

/**
 * Hỗ trợ theme.
 */
function wriai_estate_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'wriai-estate', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'wriai_estate_setup' );

/**
 * CSS + JS. Font nằm trong theme, WordPress tự in @font-face.
 */
function wriai_estate_enqueue() {
	wp_enqueue_style( 'wriai-estate', get_theme_file_uri( 'assets/css/theme.css' ), array(), WRIAI_ESTATE_VERSION . '.' . filemtime( get_theme_file_path( 'assets/css/theme.css' ) ) ); // Đổi URL mỗi lần sửa CSS để CDN không giữ bản cũ.
	wp_enqueue_script(
		'wriai-estate',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		WRIAI_ESTATE_VERSION . '.' . filemtime( get_theme_file_path( 'assets/js/theme.js' ) ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'wriai_estate_enqueue' );

/**
 * Nhóm pattern.
 */
function wriai_estate_pattern_categories() {
	register_block_pattern_category( 'wriai-estate', array( 'label' => __( 'Wriai Estate: trang', 'wriai-estate' ) ) );
	register_block_pattern_category( 'wriai-estate-data', array( 'label' => __( 'Wriai Estate: số liệu', 'wriai-estate' ) ) );
	register_block_pattern_category( 'wriai-estate-content', array( 'label' => __( 'Wriai Estate: trong bài viết', 'wriai-estate' ) ) );
}
add_action( 'init', 'wriai_estate_pattern_categories' );

/* ---------------------------------------------------------------------------
 * Slot: thay khối Nhóm có class wes-slot--<tên> bằng HTML do hàm wriai_estate_slot_<tên> trả về
 * ------------------------------------------------------------------------ */

/**
 * Thay slot lúc render.
 *
 * @param string $content Nội dung khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_estate_render_slot( $content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || ! preg_match( '/\bwes-slot--([a-z-]+)/', $block['attrs']['className'], $m ) ) {
		return $content;
	}
	$class = $block['attrs']['className'];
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
	$fn = 'wriai_estate_slot_' . str_replace( '-', '_', $m[1] );
	return function_exists( $fn ) ? (string) call_user_func( $fn, $args ) : '';
}
add_filter( 'render_block', 'wriai_estate_render_slot', 10, 2 );

/* ---------------------------------------------------------------------------
 * Trang chủ: 3 kiểu
 * Mặc định: "Bản tin" (templates/front-page.html, bám mockup). Muốn đổi: mở trang đặt làm trang chủ, chọn Template
 * "Trang chủ: Bảng dữ liệu" hoặc "Trang chủ: Tạp chí ảnh" ở cột phải trình soạn thảo.
 * ------------------------------------------------------------------------ */

/**
 * Trang chủ tĩnh có chọn template riêng thì dùng template đó thay cho front-page.html.
 *
 * @param string[] $templates Danh sách template.
 */
function wriai_estate_front_page_hierarchy( $templates ) {
	if ( 'page' === get_option( 'show_on_front' ) && get_page_template_slug( (int) get_option( 'page_on_front' ) ) ) {
		return array();
	}
	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'wriai_estate_front_page_hierarchy' );

/* ---------------------------------------------------------------------------
 * Bình luận: chữ tiếng Việt kể cả khi site để ngôn ngữ tiếng Anh
 * ------------------------------------------------------------------------ */

/**
 * Tiêu đề khung bình luận: "3 bình luận".
 *
 * @param string $content HTML khối.
 */
function wriai_estate_comments_title( $content ) {
	$n = (int) get_comments_number();
	if ( ! $n ) {
		return '';
	}
	/* translators: %s: số bình luận. */
	$text = sprintf( _n( '%s bình luận', '%s bình luận', $n, 'wriai-estate' ), number_format_i18n( $n ) );
	return (string) preg_replace( '#(<h[1-6][^>]*>).*?(</h[1-6]>)#s', '${1}' . esc_html( $text ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/comments-title', 'wriai_estate_comments_title' );

/**
 * Nút trả lời.
 *
 * @param array $args Tham số.
 */
function wriai_estate_reply_args( $args ) {
	$args['reply_text'] = __( 'Trả lời', 'wriai-estate' );
	return $args;
}
add_filter( 'comment_reply_link_args', 'wriai_estate_reply_args' );

/**
 * Form bình luận.
 *
 * @param array $d Mặc định.
 */
function wriai_estate_comment_form( $d ) {
	$req                       = ' <span class="required">*</span>';
	$d['title_reply']          = __( 'Để lại bình luận', 'wriai-estate' );
	/* translators: %s: tên người được trả lời. */
	$d['title_reply_to']       = __( 'Trả lời %s', 'wriai-estate' );
	$d['cancel_reply_link']    = __( 'Huỷ', 'wriai-estate' );
	$d['label_submit']         = __( 'Gửi bình luận', 'wriai-estate' );
	$d['comment_notes_before'] = '<p class="comment-notes">' . esc_html__( 'Email của bạn sẽ không hiển thị công khai.', 'wriai-estate' ) . '</p>';
	$d['comment_field']        = '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Bình luận', 'wriai-estate' ) . $req . '</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>';
	$d['fields']['author']     = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Tên', 'wriai-estate' ) . $req . '</label><input id="author" name="author" type="text" maxlength="245" autocomplete="name" required></p>';
	$d['fields']['email']      = '<p class="comment-form-email"><label for="email">Email' . $req . '</label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" required></p>';
	if ( is_user_logged_in() ) {
		$user = wp_get_current_user();
		$d['logged_in_as'] = '<p class="logged-in-as">' . sprintf(
			/* translators: 1: tên người dùng, 2: link đăng xuất. */
			wp_kses( __( 'Đăng nhập với tên %1$s. <a href="%2$s">Đăng xuất?</a>', 'wriai-estate' ), array( 'a' => array( 'href' => array() ) ) ),
			esc_html( $user->display_name ),
			esc_url( wp_logout_url( (string) get_permalink() ) )
		) . '</p>';
	}
	unset( $d['fields']['url'] );
	if ( isset( $d['fields']['cookies'] ) ) {
		$d['fields']['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"> <label for="wp-comment-cookies-consent">' . esc_html__( 'Lưu tên và email cho lần bình luận sau.', 'wriai-estate' ) . '</label></p>';
	}
	return $d;
}
add_filter( 'comment_form_defaults', 'wriai_estate_comment_form' );

/**
 * Form mặc định lấy trường từ comment_form_default_fields trước comment_form_defaults; giữ đồng bộ.
 *
 * @param array $fields Trường.
 */
function wriai_estate_comment_fields( $fields ) {
	unset( $fields['url'] );
	return $fields;
}
add_filter( 'comment_form_default_fields', 'wriai_estate_comment_fields' );

/**
 * Dòng ghi công ở chân trang. Bỏ bằng: add_filter( 'wriai_estate_credit', '__return_empty_string' ).
 */
function wriai_estate_credit() {
	$html = sprintf(
		/* translators: 1: theme link, 2: Wriai link. */
		__( 'Giao diện %1$s · Nội dung viết cùng %2$s', 'wriai-estate' ),
		'<a href="https://wriai.com/vi/wordpress-themes/wriai-estate">Wriai Estate</a>',
		'<a href="https://wriai.com/vi">Wriai</a>'
	);
	return (string) apply_filters( 'wriai_estate_credit', $html );
}
