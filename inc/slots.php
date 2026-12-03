<?php
/**
 * Slot trang chủ và cột phải.
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slot: tin chính + 4 tin phụ (trang chủ kiểu Bản tin).
 */
function wriai_estate_slot_hero( $args = array() ) {
	$posts = wriai_estate_pick( 5 );
	if ( ! $posts ) {
		return '';
	}
	wriai_estate_used( wp_list_pluck( $posts, 'ID' ) );
	$lead = array_shift( $posts );
	$side = '';
	foreach ( $posts as $p ) {
		$side .= '<article class="wes-hs-item"><a class="wes-img" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . wriai_estate_thumb( $p, 'medium' ) . '</a>'
			. '<div>' . wriai_estate_meta( $p ) . '<h3 class="wes-card-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3></div></article>';
	}
	return '<div class="wes-hero' . ( isset( $args['view'] ) && 'stack' === $args['view'] ? ' is-stack' : '' ) . '"><article class="wes-hero-main">'
		. '<a class="wes-img wes-img--wide" href="' . esc_url( get_permalink( $lead ) ) . '" tabindex="-1" aria-hidden="true">' . wriai_estate_thumb( $lead, 'large', true ) . '<span class="wes-tag is-hot">' . esc_html__( 'Nóng', 'wriai-estate' ) . '</span></a>'
		. wriai_estate_meta( $lead, array( 'read' => true ) )
		. '<h1 class="wes-hero-title"><a href="' . esc_url( get_permalink( $lead ) ) . '">' . esc_html( get_the_title( $lead ) ) . '</a></h1>'
		. '<p class="wes-hero-excerpt">' . esc_html( wriai_estate_excerpt( $lead, 44 ) ) . '</p></article>'
		. '<div class="wes-hero-side">' . $side . '</div></div>';
}

/**
 * Slot: ảnh bìa lớn + 3 bài bên dưới (trang chủ kiểu Tạp chí ảnh).
 */
function wriai_estate_slot_cover() {
	$posts = wriai_estate_pick( 4 );
	if ( ! $posts ) {
		return '';
	}
	wriai_estate_used( wp_list_pluck( $posts, 'ID' ) );
	$lead  = array_shift( $posts );
	$img   = get_the_post_thumbnail_url( $lead, 'full' );
	$strip = '';
	foreach ( $posts as $p ) {
		$strip .= wriai_estate_card( $p, array( 'excerpt' => false, 'class' => 'is-strip' ) );
	}
	return '<div class="wes-cover"><a class="wes-cover-main" href="' . esc_url( get_permalink( $lead ) ) . '">'
		. ( $img ? '<img src="' . esc_url( $img ) . '" alt="" fetchpriority="high" decoding="async">' : '' )
		. '<span class="wes-cover-text"><span class="wes-tag is-hot">' . esc_html__( 'Nóng', 'wriai-estate' ) . '</span>'
		. '<span class="wes-cover-cat">' . esc_html( ( $c = wriai_estate_main_cat( $lead ) ) ? $c->name : '' ) . ' · ' . esc_html( wriai_estate_time_ago( $lead ) ) . '</span>'
		. '<h1 class="wes-cover-title">' . esc_html( get_the_title( $lead ) ) . '</h1>'
		. '<span class="wes-cover-excerpt">' . esc_html( wriai_estate_excerpt( $lead, 36 ) ) . '</span></span></a>'
		. '<div class="wes-cover-strip">' . $strip . '</div></div>';
}

/**
 * Slot: tab lọc khu vực (đặt cạnh tiêu đề "Tin thị trường"). Không bật JS thì là link tới thẻ khu vực.
 */
function wriai_estate_slot_market_tabs() {
	$tabs = array(
		array( '', __( 'Tất cả', 'wriai-estate' ), wriai_estate_cat_link( 'thi-truong' ) ),
		array( 'ha-noi', __( 'Hà Nội', 'wriai-estate' ), '' ),
		array( 'tp-hcm', __( 'TP.HCM', 'wriai-estate' ), '' ),
		array( 'tinh', __( 'Tỉnh', 'wriai-estate' ), '' ),
	);
	$html = '';
	foreach ( $tabs as $i => $t ) {
		$url = $t[2];
		if ( $t[0] ) {
			$term = get_term_by( 'slug', $t[0], 'post_tag' );
			$url  = $term && ! is_wp_error( $term ) ? get_term_link( $term ) : '#';
		}
		$html .= '<a href="' . esc_url( $url ) . '" data-region="' . esc_attr( $t[0] ) . '"' . ( 0 === $i ? ' class="is-on" aria-current="true"' : '' ) . '>' . esc_html( $t[1] ) . '</a>';
	}
	return '<nav class="wes-tabs" aria-label="' . esc_attr__( 'Lọc theo khu vực', 'wriai-estate' ) . '" data-wes-tabs="wes-market">' . $html . '</nav>';
}

/**
 * Slot: lưới "Tin thị trường" (tab lọc khu vực bằng JS, mỗi lần hiện tối đa 3 bài).
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_market( $args ) {
	$slug  = $args['cat'] ? $args['cat'] : 'thi-truong';
	$limit = $args['n'] ? $args['n'] : 3;
	$pool  = wriai_estate_cat_posts( $slug, 20 );
	if ( count( $pool ) < 12 ) {
		// Thiếu bài trong chuyên mục thì bù bằng bài có thẻ khu vực.
		$more = get_posts(
			array(
				'numberposts'         => 20 - count( $pool ),
				'post__not_in'        => array_merge( wriai_estate_used(), wp_list_pluck( $pool, 'ID' ) ),
				'ignore_sticky_posts' => true,
				'tax_query'           => array( array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => array( 'ha-noi', 'tp-hcm', 'tinh' ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$pool = array_merge( $pool, $more );
	}
	if ( ! $pool ) {
		return '';
	}
	wriai_estate_used( wp_list_pluck( array_slice( $pool, 0, $limit ), 'ID' ) );
	$cards = '';
	foreach ( $pool as $i => $p ) {
		$cards .= wriai_estate_card( $p, array( 'region' => true, 'hidden' => $i >= $limit ) );
	}
	return '<div class="wes-grid wes-grid--3" id="wes-market" data-limit="' . (int) $limit . '">' . $cards . '<p class="wes-empty" hidden>' . esc_html__( 'Chưa có tin cho khu vực này.', 'wriai-estate' ) . '</p></div>';
}

/**
 * Slot: tin mới nhất dạng danh sách có nhãn chuyên mục.
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_latest( $args ) {
	$posts = wriai_estate_cat_posts( $args['cat'], $args['n'] ? $args['n'] : 5 );
	if ( ! $posts ) {
		return '';
	}
	wriai_estate_used( wp_list_pluck( $posts, 'ID' ) );
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<article class="wes-li"><a class="wes-img" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . wriai_estate_thumb( $p ) . '</a>'
			. '<div>' . wriai_estate_meta( $p, array( 'read' => true ) )
			. '<h3 class="wes-li-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
			. '<p class="wes-card-excerpt">' . esc_html( wriai_estate_excerpt( $p, 30 ) ) . '</p></div></article>';
	}
	return '<div class="wes-list">' . $html . '</div>';
}

/**
 * Slot: danh sách dự án (CPT wriai_project). Đang xem một dự án thì bỏ dự án đó.
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_projects( $args ) {
	if ( ! post_type_exists( 'wriai_project' ) ) {
		return '';
	}
	$n    = $args['n'] ? $args['n'] : 3;
	$exc  = is_singular( 'wriai_project' ) ? array( get_the_ID() ) : array();
	$list = get_posts( array( 'post_type' => 'wriai_project', 'numberposts' => $n, 'post__not_in' => $exc, 'orderby' => 'menu_order date', 'order' => 'DESC' ) );
	if ( ! $list ) {
		return '';
	}
	$html = '';
	foreach ( $list as $p ) {
		$html .= wriai_estate_project_card( $p );
	}
	$cols = 4 === (int) $n || 'wide' === $args['view'] ? 4 : 3;
	return '<div class="wes-grid wes-grid--' . (int) $cols . '">' . $html . '</div>';
}

/**
 * Slot: lưới dự án của trang lưu trữ /du-an/ (dùng truy vấn chính + phân trang).
 */
function wriai_estate_slot_project_archive() {
	global $wp_query;
	if ( ! $wp_query->have_posts() ) {
		return '<p>' . esc_html__( 'Chưa có dự án nào.', 'wriai-estate' ) . '</p>';
	}
	$html = '';
	foreach ( $wp_query->posts as $p ) {
		$html .= wriai_estate_project_card( $p );
	}
	$pager = paginate_links(
		array(
			'total'     => (int) $wp_query->max_num_pages,
			'current'   => max( 1, (int) get_query_var( 'paged' ) ),
			'type'      => 'list',
			'prev_text' => esc_html__( 'Trước', 'wriai-estate' ),
			'next_text' => esc_html__( 'Sau', 'wriai-estate' ),
		)
	);
	return '<div class="wes-grid wes-grid--3">' . $html . '</div>' . ( $pager ? '<nav class="wes-pager" aria-label="' . esc_attr__( 'Phân trang', 'wriai-estate' ) . '">' . $pager . '</nav>' : '' );
}

/**
 * Slot: đọc nhiều nhất (meta wriai_estate_views do demo/plugin thống kê đặt; không có thì xếp theo bình luận, rồi bài mới).
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_most_read( $args ) {
	$n     = $args['n'] ? $args['n'] : 5;
	$exc   = is_singular() ? array( get_the_ID() ) : array();
	$posts = get_posts(
		array(
			'numberposts'         => $n,
			'post__not_in'        => $exc,
			'ignore_sticky_posts' => true,
			'meta_key'            => 'wriai_estate_views', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'             => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
		)
	);
	if ( count( $posts ) < $n ) {
		$posts = get_posts( array( 'numberposts' => $n, 'post__not_in' => $exc, 'ignore_sticky_posts' => true, 'orderby' => 'comment_count date', 'order' => 'DESC' ) );
	}
	if ( ! $posts ) {
		return '';
	}
	$html = '';
	foreach ( $posts as $p ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return '<ol class="wes-most">' . $html . '</ol>';
}

/**
 * Slot: chủ đề nóng (thẻ dùng nhiều nhất, bỏ thẻ khu vực).
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_hot_tags( $args ) {
	$tags = get_tags(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => ( $args['n'] ? $args['n'] : 8 ) + 3,
			'hide_empty' => true,
			'exclude'    => array_filter( array_map( static function ( $s ) {
				$t = get_term_by( 'slug', $s, 'post_tag' );
				return $t ? (int) $t->term_id : 0;
			}, array( 'ha-noi', 'tp-hcm', 'tinh' ) ) ),
		)
	);
	if ( ! $tags ) {
		return '';
	}
	$html = '';
	foreach ( array_slice( $tags, 0, $args['n'] ? $args['n'] : 8 ) as $t ) {
		$html .= '<a href="' . esc_url( get_tag_link( $t ) ) . '">#' . esc_html( $t->name ) . '</a>';
	}
	return '<div class="wes-tags">' . $html . '</div>';
}

/**
 * Slot: khối một chuyên mục (bài đầu lớn + các bài sau dạng danh sách). Tự có tiêu đề là tên chuyên mục.
 * view=row: bài lớn bên trái, danh sách bên phải (dùng cho trang rộng); mặc định xếp dọc cho cột hẹp.
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_cat_block( $args ) {
	$term = $args['cat'] ? get_category_by_slug( $args['cat'] ) : null;
	if ( ! $term ) {
		return '';
	}
	$n     = $args['n'] ? $args['n'] : 4;
	$posts = wriai_estate_cat_posts( $args['cat'], $n );
	if ( ! $posts ) {
		return '';
	}
	wriai_estate_used( wp_list_pluck( $posts, 'ID' ) );
	$first = array_shift( $posts );
	$rest  = '';
	foreach ( $posts as $p ) {
		$rest .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a><span>' . esc_html( wriai_estate_time_ago( $p ) ) . '</span></li>';
	}
	$view = $args['view'] ? $args['view'] : 'col';
	return '<section class="wes-sec wes-catblock is-' . esc_attr( $view ) . '"><div class="wes-sec-head"><h2><a href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></h2>'
		. '<p class="wes-sec-more"><a href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html__( 'Xem tất cả →', 'wriai-estate' ) . '</a></p></div>'
		. '<div class="wes-catblock-body">' . wriai_estate_card( $first, array( 'excerpt' => 'row' === $view, 'words' => 24 ) )
		. ( $rest ? '<ul class="wes-heads">' . $rest . '</ul>' : '' ) . '</div></section>';
}

/**
 * Slot: bản tin nhanh (danh sách tiêu đề kèm giờ).
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_feed( $args ) {
	$posts = wriai_estate_cat_posts( $args['cat'], $args['n'] ? $args['n'] : 8 );
	if ( ! $posts ) {
		return '';
	}
	$html = '';
	foreach ( $posts as $p ) {
		$c     = wriai_estate_main_cat( $p );
		$html .= '<li><time datetime="' . esc_attr( get_post_time( 'c', true, $p ) ) . '">' . esc_html( get_the_time( 'H:i', $p ) ) . '</time><div><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' . ( $c ? '<span>' . esc_html( $c->name ) . '</span>' : '' ) . '</div></li>';
	}
	return '<ul class="wes-feed">' . $html . '</ul>';
}

/**
 * Slot: máy tính khoản vay. Chạy bằng assets/js/theme.js, không gọi dịch vụ ngoài.
 * Có 2 cách tính: gốc + lãi đều hàng tháng (annuity) và gốc đều, dư nợ giảm dần.
 *
 * @param array $args Tham số slot.
 */
function wriai_estate_slot_loan( $args ) {
	$view  = $args['view'];
	$years = array( 5, 10, 15, 20, 25, 30 );
	$opts  = '';
	foreach ( $years as $y ) {
		$opts .= '<option value="' . (int) $y . '"' . selected( 20, $y, false ) . '>' . (int) $y . ' ' . esc_html__( 'năm', 'wriai-estate' ) . '</option>';
	}
	$u = 'wes-loan-' . wp_unique_id();
	ob_start();
	?>
	<form class="wes-loan <?php echo esc_attr( 'wide' === $view ? 'is-wide' : '' ); ?>" data-wes-loan onsubmit="return false" novalidate>
		<div class="wes-loan-fields">
			<p><label for="<?php echo esc_attr( $u ); ?>-amt"><?php esc_html_e( 'Số tiền vay (triệu đồng)', 'wriai-estate' ); ?></label>
			<input id="<?php echo esc_attr( $u ); ?>-amt" name="amt" type="number" inputmode="decimal" min="0" step="10" value="2000"></p>
			<p><label for="<?php echo esc_attr( $u ); ?>-rate"><?php esc_html_e( 'Lãi suất (%/năm)', 'wriai-estate' ); ?></label>
			<input id="<?php echo esc_attr( $u ); ?>-rate" name="rate" type="number" inputmode="decimal" min="0" max="40" step="0.1" value="8.9"></p>
			<p><label for="<?php echo esc_attr( $u ); ?>-yrs"><?php esc_html_e( 'Thời hạn vay', 'wriai-estate' ); ?></label>
			<select id="<?php echo esc_attr( $u ); ?>-yrs" name="years"><?php echo $opts; // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
			<fieldset class="wes-loan-method">
				<legend><?php esc_html_e( 'Cách trả nợ', 'wriai-estate' ); ?></legend>
				<label><input type="radio" name="method" value="annuity" checked> <?php esc_html_e( 'Gốc + lãi đều mỗi tháng', 'wriai-estate' ); ?></label>
				<label><input type="radio" name="method" value="declining"> <?php esc_html_e( 'Gốc đều, dư nợ giảm dần', 'wriai-estate' ); ?></label>
			</fieldset>
		</div>
		<div class="wes-loan-out" aria-live="polite">
			<div class="wes-loan-main"><span data-out-label><?php esc_html_e( 'Trả hàng tháng (ước tính)', 'wriai-estate' ); ?></span><b data-out="first">–</b></div>
			<dl class="wes-loan-rows">
				<div data-row="last"><dt><?php esc_html_e( 'Tháng cuối', 'wriai-estate' ); ?></dt><dd data-out="last">–</dd></div>
				<div><dt><?php esc_html_e( 'Tổng lãi phải trả', 'wriai-estate' ); ?></dt><dd data-out="interest">–</dd></div>
				<div><dt><?php esc_html_e( 'Tổng gốc + lãi', 'wriai-estate' ); ?></dt><dd data-out="total">–</dd></div>
			</dl>
		</div>
		<details class="wes-loan-note">
			<summary><?php esc_html_e( 'Cách tính', 'wriai-estate' ); ?></summary>
			<p><?php esc_html_e( 'Lãi suất tháng = lãi suất năm / 12; số kỳ = số năm x 12. Gốc + lãi đều: mỗi tháng trả cùng một số tiền, bằng gốc x r / (1 - (1 + r)^-n), trong đó r là lãi suất tháng, n là số kỳ. Gốc đều: mỗi tháng trả gốc bằng số tiền vay / n cộng lãi tính trên dư nợ còn lại nên khoản trả giảm dần. Chỉ là ước tính theo lãi suất cố định; chưa gồm phí bảo hiểm, phí trả nợ trước hạn hay biến động lãi suất thả nổi.', 'wriai-estate' ); ?></p>
		</details>
	</form>
	<?php
	return (string) ob_get_clean();
}
