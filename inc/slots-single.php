<?php
/**
 * Slot trang bài viết, trang dự án và trang chuyên mục.
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

/**
 * Id cho tiêu đề (dùng chung cho mục lục và nội dung bài).
 *
 * @param string $text Chữ tiêu đề.
 * @param array  $used Id đã dùng (tham chiếu).
 */
function wriai_estate_heading_id( $text, &$used ) {
	$id   = sanitize_title( remove_accents( wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) ) );
	$id   = $id ? $id : 'muc';
	$base = $id;
	$n    = 2;
	while ( isset( $used[ $id ] ) ) {
		$id = $base . '-' . $n++;
	}
	$used[ $id ] = true;
	return $id;
}

/**
 * Gắn id cho H2/H3 trong bài để mục lục nhảy tới được.
 *
 * @param string $content Nội dung bài.
 */
function wriai_estate_heading_anchors( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
		return $content;
	}
	$used = array();
	return preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		static function ( $m ) use ( &$used ) {
			if ( false !== stripos( $m[2], ' id=' ) ) {
				return $m[0];
			}
			return '<h' . $m[1] . $m[2] . ' id="' . esc_attr( wriai_estate_heading_id( $m[3], $used ) ) . '">' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'wriai_estate_heading_anchors', 30 );

/**
 * Slot: mục lục (từ 3 tiêu đề H2 trở lên).
 */
function wriai_estate_slot_toc() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$html = (string) get_post_field( 'post_content', get_the_ID() );
	if ( ! preg_match_all( '#<h2([^>]*)>(.*?)</h2>#is', $html, $m, PREG_SET_ORDER ) ) {
		return '';
	}
	// Id phải khớp với bộ gắn id trong bài (tính cả H3 để đánh số trùng giống nhau).
	preg_match_all( '#<h([23])([^>]*)>(.*?)</h\1>#is', $html, $all, PREG_SET_ORDER );
	$used  = array();
	$items = '';
	$count = 0;
	foreach ( $all as $h ) {
		$id = wriai_estate_heading_id( $h[3], $used );
		if ( '2' === $h[1] ) {
			++$count;
			$items .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( trim( wp_strip_all_tags( $h[3] ) ) ) . '</a></li>';
		}
	}
	if ( $count < 3 ) {
		return '';
	}
	return '<details class="wes-toc" open><summary>' . esc_html__( 'Nội dung chính', 'wriai-estate' ) . '</summary><ol>' . $items . '</ol></details>';
}

/**
 * Slot: đường dẫn (Trang chủ > Chuyên mục > Bài).
 */
function wriai_estate_slot_breadcrumb() {
	$parts = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'wriai-estate' ) . '</a>' );
	if ( is_singular( 'wriai_project' ) ) {
		$parts[] = '<a href="' . esc_url( get_post_type_archive_link( 'wriai_project' ) ) . '">' . esc_html__( 'Dự án', 'wriai-estate' ) . '</a>';
	} elseif ( is_post_type_archive( 'wriai_project' ) ) {
		$parts[] = '<span aria-current="page">' . esc_html__( 'Dự án', 'wriai-estate' ) . '</span>';
	} elseif ( is_singular( 'post' ) ) {
		$cat = wriai_estate_main_cat( get_the_ID() );
		if ( $cat ) {
			$parts[] = '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
	} elseif ( is_category() ) {
		$t = get_queried_object();
		foreach ( array_reverse( get_ancestors( $t->term_id, 'category' ) ) as $aid ) {
			$parts[] = '<a href="' . esc_url( get_category_link( $aid ) ) . '">' . esc_html( get_cat_name( $aid ) ) . '</a>';
		}
	}
	return '<nav class="wes-crumbs" aria-label="' . esc_attr__( 'Đường dẫn', 'wriai-estate' ) . '">' . implode( '<span aria-hidden="true">›</span>', $parts ) . '</nav>';
}

/**
 * Slot: dòng tác giả, ngày đăng, thời gian đọc.
 */
function wriai_estate_slot_byline() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$id  = get_the_ID();
	$uid = (int) get_post_field( 'post_author', $id );
	$mod = get_the_modified_date( 'd/m/Y', $id );
	$new = get_the_date( 'd/m/Y', $id );
	return '<div class="wes-byline">' . get_avatar( $uid, 32, '', '' )
		. '<span class="wes-byline-name"><a href="' . esc_url( get_author_posts_url( $uid ) ) . '">' . esc_html( get_the_author_meta( 'display_name', $uid ) ) . '</a></span>'
		. '<span>' . esc_html( get_the_date( 'H:i, d/m/Y', $id ) ) . '</span>'
		. '<span>' . esc_html( wriai_estate_reading_label( $id ) ) . '</span>'
		. ( $mod !== $new ? '<span>' . esc_html( sprintf( /* translators: %s: ngày cập nhật. */ __( 'Cập nhật %s', 'wriai-estate' ), $mod ) ) . '</span>' : '' )
		. '</div>';
}

/**
 * Slot: chia sẻ (Zalo dùng bảng chia sẻ của điện thoại; máy tính chép link rồi mở Zalo Web).
 */
function wriai_estate_slot_share() {
	if ( ! is_singular() ) {
		return '';
	}
	$url   = get_permalink();
	$title = wp_strip_all_tags( get_the_title() );
	$u     = rawurlencode( $url );
	ob_start();
	?>
	<div class="wes-share" data-url="<?php echo esc_url( $url ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-copied="<?php esc_attr_e( 'Đã chép link bài viết', 'wriai-estate' ); ?>" data-zalo="<?php esc_attr_e( 'Đã chép link, dán vào Zalo để gửi', 'wriai-estate' ); ?>">
		<span class="wes-share-label"><?php esc_html_e( 'Chia sẻ', 'wriai-estate' ); ?></span>
		<a class="wes-share-btn is-zalo" href="https://chat.zalo.me/" data-wes-share="zalo" target="_blank" rel="noopener">Zalo</a>
		<a class="wes-share-btn is-facebook" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $u ); ?>" target="_blank" rel="noopener">Facebook</a>
		<a class="wes-share-btn" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $u . '&text=' . rawurlencode( $title ) ); ?>" target="_blank" rel="noopener">X</a>
		<button type="button" class="wes-share-btn" data-wes-share="copy"><?php esc_html_e( 'Chép link', 'wriai-estate' ); ?></button>
		<span class="wes-share-msg" role="status" aria-live="polite"></span>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Slot: hộp tác giả.
 */
function wriai_estate_slot_author() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$uid  = (int) get_post_field( 'post_author', get_the_ID() );
	$bio  = get_the_author_meta( 'description', $uid );
	$name = get_the_author_meta( 'display_name', $uid );
	ob_start();
	?>
	<div class="wes-author">
		<?php echo get_avatar( $uid, 64, '', $name ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div>
			<p class="wes-author-kicker"><?php esc_html_e( 'Người viết', 'wriai-estate' ); ?></p>
			<p class="wes-author-name"><a href="<?php echo esc_url( get_author_posts_url( $uid ) ); ?>"><?php echo esc_html( $name ); ?></a></p>
			<p class="wes-author-bio"><?php echo esc_html( $bio ? $bio : __( 'Biên tập viên mảng thị trường bất động sản.', 'wriai-estate' ) ); ?></p>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Bài liên quan: cùng chuyên mục trước, thiếu thì bài mới nhất.
 *
 * @param int $id Bài đang xem.
 * @param int $n  Số bài.
 * @return WP_Post[]
 */
function wriai_estate_related_posts( $id, $n = 7 ) {
	static $cache = array();
	$key = $id . ':' . $n;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$posts = get_posts( array( 'numberposts' => $n, 'post__not_in' => array( $id ), 'category__in' => wp_get_post_categories( $id ), 'ignore_sticky_posts' => true ) );
	if ( count( $posts ) < $n ) {
		$posts = array_merge( $posts, get_posts( array( 'numberposts' => $n - count( $posts ), 'ignore_sticky_posts' => true, 'post__not_in' => array_merge( array( $id ), wp_list_pluck( $posts, 'ID' ) ) ) ) );
	}
	$cache[ $key ] = $posts;
	return $posts;
}

/**
 * Slot: bài liên quan cuối bài (lưới thẻ, hoặc view=list: danh sách chữ).
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_related( $args ) {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$all   = wriai_estate_related_posts( get_the_ID() );
	$posts = array_slice( $all, 4, 3 );
	if ( count( $posts ) < 3 ) {
		$posts = array_slice( $all, 0, 3 );
	}
	if ( ! $posts ) {
		return '';
	}
	$html = '';
	if ( 'list' === $args['view'] ) {
		foreach ( $posts as $p ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a><span>' . esc_html( wriai_estate_time_ago( $p ) ) . '</span></li>';
		}
		return '<section class="wes-related is-list"><h2 class="wes-related-title">' . esc_html__( 'Đọc tiếp', 'wriai-estate' ) . '</h2><ul class="wes-heads">' . $html . '</ul></section>';
	}
	foreach ( $posts as $p ) {
		$html .= wriai_estate_card( $p, array( 'excerpt' => false ) );
	}
	return '<section class="wes-related"><h2 class="wes-related-title">' . esc_html__( 'Có thể bạn quan tâm', 'wriai-estate' ) . '</h2><div class="wes-grid wes-grid--3">' . $html . '</div></section>';
}

/**
 * Slot: bài cùng chuyên mục (cột phải bài viết).
 */
function wriai_estate_slot_side_related() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$posts = array_slice( wriai_estate_related_posts( get_the_ID() ), 0, 4 );
	if ( ! $posts ) {
		return '';
	}
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . wriai_estate_thumb( $p, 'thumbnail' ) . '<span>' . esc_html( get_the_title( $p ) ) . '</span></a></li>';
	}
	return '<ul class="wes-mini">' . $html . '</ul>';
}

/**
 * Slot: thông tin dự án (trang một dự án).
 */
function wriai_estate_slot_project_facts() {
	if ( ! is_singular( 'wriai_project' ) ) {
		return '';
	}
	$id     = get_the_ID();
	$fields = array(
		'wriai_status'   => __( 'Trạng thái', 'wriai-estate' ),
		'wriai_price'    => __( 'Giá', 'wriai-estate' ),
		'wriai_location' => __( 'Vị trí', 'wriai-estate' ),
		'wriai_scale'    => __( 'Quy mô', 'wriai-estate' ),
		'wriai_year'     => __( 'Bàn giao dự kiến', 'wriai-estate' ),
		'wriai_client'   => __( 'Chủ đầu tư', 'wriai-estate' ),
	);
	$html = '';
	foreach ( $fields as $key => $label ) {
		$v = (string) get_post_meta( $id, $key, true );
		if ( '' === $v ) {
			continue;
		}
		$cls   = 'wriai_status' === $key ? ' class="wes-tag-inline ' . esc_attr( wriai_estate_status_class( $v ) ) . '"' : ( 'wriai_price' === $key ? ' class="wes-price"' : '' );
		$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd><span' . $cls . '>' . esc_html( $v ) . '</span></dd></div>';
	}
	return $html ? '<dl class="wes-facts">' . $html . '</dl>' : '';
}
