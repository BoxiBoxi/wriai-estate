<?php
/**
 * Hàm dùng chung: thời gian, ảnh, thẻ bài, dựng khối cho pattern.
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

/**
 * "2 giờ trước" bằng tiếng Việt (không phụ thuộc ngôn ngữ site).
 *
 * @param WP_Post|int $post Bài.
 */
function wriai_estate_time_ago( $post ) {
	$ts   = get_post_time( 'U', true, $post );
	$diff = max( 0, time() - (int) $ts );
	if ( $diff < HOUR_IN_SECONDS ) {
		/* translators: %d: số phút. */
		return sprintf( __( '%d phút trước', 'wriai-estate' ), max( 1, (int) floor( $diff / MINUTE_IN_SECONDS ) ) );
	}
	if ( $diff < DAY_IN_SECONDS ) {
		/* translators: %d: số giờ. */
		return sprintf( __( '%d giờ trước', 'wriai-estate' ), (int) floor( $diff / HOUR_IN_SECONDS ) );
	}
	if ( $diff < 7 * DAY_IN_SECONDS ) {
		/* translators: %d: số ngày. */
		return sprintf( __( '%d ngày trước', 'wriai-estate' ), (int) floor( $diff / DAY_IN_SECONDS ) );
	}
	return get_the_date( 'd/m/Y', $post );
}

/**
 * Số phút đọc (khoảng 220 từ/phút).
 *
 * @param WP_Post|int $post Bài.
 */
function wriai_estate_reading_minutes( $post ) {
	$text  = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post ) ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Chuỗi "8 phút đọc".
 *
 * @param WP_Post|int $post Bài.
 */
function wriai_estate_reading_label( $post ) {
	/* translators: %d: số phút đọc. */
	return sprintf( __( '%d phút đọc', 'wriai-estate' ), wriai_estate_reading_minutes( $post ) );
}

/**
 * Bộ nhớ bài đã hiện trên trang (để các khối không lặp bài).
 *
 * @param int[]|null $add Thêm id vào danh sách.
 * @return int[]
 */
function wriai_estate_used( $add = null ) {
	static $used = array();
	if ( is_array( $add ) ) {
		$used = array_unique( array_merge( $used, array_map( 'intval', $add ) ) );
	}
	return $used;
}

/**
 * Link chuyên mục theo slug (không có thì về trang chủ).
 *
 * @param string $slug Slug chuyên mục.
 */
function wriai_estate_cat_link( $slug ) {
	$t = get_category_by_slug( $slug );
	return $t ? get_category_link( $t ) : home_url( '/' );
}

/**
 * Chuyên mục chính của bài (bỏ chuyên mục mặc định).
 *
 * @param WP_Post|int $post Bài.
 * @return WP_Term|null
 */
function wriai_estate_main_cat( $post ) {
	$default = (int) get_option( 'default_category' );
	foreach ( (array) get_the_category( is_object( $post ) ? $post->ID : $post ) as $c ) {
		if ( (int) $c->term_id !== $default ) {
			return $c;
		}
	}
	$all = get_the_category( is_object( $post ) ? $post->ID : $post );
	return $all ? $all[0] : null;
}

/**
 * Slug thẻ khu vực của bài: ha-noi, tp-hcm, tinh.
 *
 * @param WP_Post|int $post Bài.
 * @return string[]
 */
function wriai_estate_regions( $post ) {
	$out = array();
	foreach ( (array) get_the_tags( is_object( $post ) ? $post->ID : $post ) as $t ) {
		if ( $t && in_array( $t->slug, array( 'ha-noi', 'tp-hcm', 'tinh' ), true ) ) {
			$out[] = $t->slug;
		}
	}
	return $out;
}

/**
 * Ảnh bài (có ảnh dự phòng khi bài chưa có ảnh đại diện).
 *
 * @param WP_Post|int $post Bài.
 * @param string      $size Kích thước.
 * @param bool        $eager Tải ngay (ảnh đầu trang).
 */
function wriai_estate_thumb( $post, $size = 'medium_large', $eager = false ) {
	$attrs = $eager ? array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'alt' => '' ) : array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' );
	$img   = get_the_post_thumbnail( $post, $size, $attrs );
	return $img ? $img : '<span class="wes-ph" aria-hidden="true"></span>';
}

/**
 * Dòng thông tin: chuyên mục, thời gian, số phút đọc.
 *
 * @param WP_Post $p    Bài.
 * @param array   $opts cat, time, read (bool).
 */
function wriai_estate_meta( $p, $opts = array() ) {
	$opts = wp_parse_args( $opts, array( 'cat' => true, 'time' => true, 'read' => false ) );
	$html = '';
	$cat  = $opts['cat'] ? wriai_estate_main_cat( $p ) : null;
	if ( $cat ) {
		$html .= '<a class="wes-cat" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( $opts['time'] ) {
		$html .= '<span>' . esc_html( wriai_estate_time_ago( $p ) ) . '</span>';
	}
	if ( $opts['read'] ) {
		$html .= '<span>' . esc_html( wriai_estate_reading_label( $p ) ) . '</span>';
	}
	return '<div class="wes-meta">' . $html . '</div>';
}

/**
 * Tóm tắt bài (tối đa $words từ).
 *
 * @param WP_Post $p     Bài.
 * @param int     $words Số từ.
 */
function wriai_estate_excerpt( $p, $words = 28 ) {
	$text = has_excerpt( $p ) ? $p->post_excerpt : wp_strip_all_tags( strip_shortcodes( $p->post_content ) );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Thẻ bài viết (ảnh, meta, tiêu đề, mô tả).
 *
 * @param WP_Post $p    Bài.
 * @param array   $opts excerpt (bool), class, region (bool), tag (HTML nhãn trên ảnh).
 */
function wriai_estate_card( $p, $opts = array() ) {
	$opts  = wp_parse_args( $opts, array( 'excerpt' => true, 'class' => '', 'region' => false, 'tag' => '', 'words' => 22, 'hidden' => false ) );
	$attrs = '';
	if ( $opts['region'] ) {
		$attrs .= ' data-region="' . esc_attr( implode( ' ', wriai_estate_regions( $p ) ) ) . '"';
	}
	if ( $opts['hidden'] ) {
		$attrs .= ' hidden';
	}
	return '<article class="wes-card ' . esc_attr( $opts['class'] ) . '"' . $attrs . '>'
		. '<a class="wes-img" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . wriai_estate_thumb( $p ) . $opts['tag'] . '</a>'
		. wriai_estate_meta( $p )
		. '<h3 class="wes-card-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. ( $opts['excerpt'] ? '<p class="wes-card-excerpt">' . esc_html( wriai_estate_excerpt( $p, $opts['words'] ) ) . '</p>' : '' )
		. '</article>';
}

/**
 * Bài nổi bật trước (sticky), rồi bài mới; bỏ bài đã dùng.
 *
 * @param int   $n       Số bài.
 * @param int[] $exclude Id loại.
 * @return WP_Post[]
 */
function wriai_estate_pick( $n, $exclude = array() ) {
	$exclude = array_merge( $exclude, wriai_estate_used() );
	$sticky  = array_diff( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ), $exclude );
	$posts   = $sticky ? get_posts( array( 'post__in' => $sticky, 'numberposts' => $n, 'ignore_sticky_posts' => true, 'orderby' => 'date' ) ) : array();
	if ( count( $posts ) < $n ) {
		$posts = array_merge(
			$posts,
			get_posts(
				array(
					'numberposts'         => $n - count( $posts ),
					'post__not_in'        => array_merge( $exclude, wp_list_pluck( $posts, 'ID' ) ),
					'ignore_sticky_posts' => true,
				)
			)
		);
	}
	return $posts;
}

/**
 * Cửa sổ bài mới theo chuyên mục (slug), bỏ bài đã dùng, thiếu thì lấy bài mới nhất.
 *
 * @param string $slug    Slug chuyên mục ('' = tất cả).
 * @param int    $n       Số bài.
 * @param int[]  $exclude Loại thêm.
 * @return WP_Post[]
 */
function wriai_estate_cat_posts( $slug, $n, $exclude = array() ) {
	$exclude_base = $exclude;
	$exclude      = array_merge( $exclude, wriai_estate_used() );
	$args    = array( 'numberposts' => $n, 'post__not_in' => $exclude, 'ignore_sticky_posts' => true );
	if ( $slug ) {
		$args['category_name'] = $slug;
	}
	$posts = get_posts( $args );
	if ( count( $posts ) < $n ) {
		// Ít bài chưa dùng thì bù bằng bài đã dùng ở khối khác (site ít bài vẫn không bị trống).
		$args['numberposts']  = $n - count( $posts );
		$args['post__not_in'] = array_merge( $exclude_base, wp_list_pluck( $posts, 'ID' ) );
		$posts                = array_merge( $posts, get_posts( $args ) );
	}
	return $posts;
}

/* ---------------------------------------------------------------------------
 * Dự án (CPT wriai_project của plugin Wriai Toolkit)
 * ------------------------------------------------------------------------ */

/**
 * Class nhãn trạng thái dự án.
 *
 * @param string $status Trạng thái.
 */
function wriai_estate_status_class( $status ) {
	$s = remove_accents( mb_strtolower( (string) $status ) );
	if ( false !== strpos( $s, 'sap' ) || false !== strpos( $s, 'chuan bi' ) ) {
		return 'is-gold';
	}
	if ( false !== strpos( $s, 'da ban' ) || false !== strpos( $s, 'ban giao' ) || false !== strpos( $s, 'hoan' ) ) {
		return 'is-hot';
	}
	return '';
}

/**
 * Thẻ dự án.
 *
 * @param WP_Post $p Dự án.
 */
function wriai_estate_project_card( $p ) {
	$loc    = (string) get_post_meta( $p->ID, 'wriai_location', true );
	$price  = (string) get_post_meta( $p->ID, 'wriai_price', true );
	$status = (string) get_post_meta( $p->ID, 'wriai_status', true );
	$scale  = (string) get_post_meta( $p->ID, 'wriai_scale', true );
	$url    = get_permalink( $p );
	return '<article class="wes-proj">'
		. '<a class="wes-img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . wriai_estate_thumb( $p ) . ( $status ? '<span class="wes-tag ' . esc_attr( wriai_estate_status_class( $status ) ) . '">' . esc_html( $status ) . '</span>' : '' ) . '</a>'
		. '<div class="wes-proj-body">'
		. '<h3 class="wes-proj-title"><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. ( $loc ? '<p class="wes-proj-loc"><svg width="12" height="14" viewBox="0 0 12 14" aria-hidden="true"><path d="M6 0a5 5 0 0 0-5 5c0 3.6 5 9 5 9s5-5.4 5-9a5 5 0 0 0-5-5zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4z" fill="currentColor"/></svg>' . esc_html( $loc ) . '</p>' : '' )
		. '<div class="wes-proj-row">' . ( $price ? '<span class="wes-price">' . esc_html( $price ) . '</span>' : '<span></span>' ) . ( $scale ? '<span class="wes-badge">' . esc_html( $scale ) . '</span>' : '' ) . '</div>'
		. '</div></article>';
}

/* ---------------------------------------------------------------------------
 * Dựng khối cho pattern (pattern PHP trả về block markup)
 * ------------------------------------------------------------------------ */

/**
 * Khối dữ liệu wriai-estate/slot (thay cho nhóm rỗng kiểu cũ).
 *
 * @param string $name  Tên slot.
 * @param string $extra Class thêm (wes-cat--..., wes-n--...).
 * @param string $label Tên hiện trong danh sách khối.
 */
function wriai_estate_slot_block( $name, $extra = '', $label = '' ) {
	$attrs = array( 'name' => $name );
	if ( $extra ) {
		$attrs['className'] = $extra;
	}
	if ( $label ) {
		$attrs['metadata'] = array( 'name' => $label );
	}
	return '<!-- wp:wriai-estate/slot ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE ) . ' /-->';
}
/**
 * Khung mục (thẻ trắng, tiêu đề có vạch đỏ, link "xem tất cả").
 *
 * @param string $title Tiêu đề.
 * @param string $inner Block markup bên trong.
 * @param array  $o     class, more (label, url), head (block markup chèn cạnh tiêu đề), id.
 */
function wriai_estate_section( $title, $inner, $o = array() ) {
	$o     = wp_parse_args( $o, array( 'class' => '', 'more' => null, 'head' => '', 'id' => '' ) );
	$cls   = trim( 'wes-sec ' . $o['class'] );
	$more  = '';
	if ( $o['more'] ) {
		$more = '<!-- wp:paragraph {"className":"wes-sec-more"} --><p class="wes-sec-more"><a href="' . esc_url( $o['more'][1] ) . '">' . esc_html( $o['more'][0] ) . '</a></p><!-- /wp:paragraph -->';
	}
	$attr  = array( 'className' => $cls, 'layout' => array( 'type' => 'default' ) );
	if ( $o['id'] ) {
		$attr['anchor'] = $o['id'];
	}
	return '<!-- wp:group ' . wp_json_encode( $attr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' --><div ' . ( $o['id'] ? 'id="' . esc_attr( $o['id'] ) . '" ' : '' ) . 'class="wp-block-group ' . esc_attr( $cls ) . '">'
		. '<!-- wp:group {"className":"wes-sec-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} --><div class="wp-block-group wes-sec-head">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">' . esc_html( $title ) . '</h2><!-- /wp:heading -->' . $more . $o['head']
		. '</div><!-- /wp:group -->' . $inner . '</div><!-- /wp:group -->';
}
