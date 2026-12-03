<?php
/**
 * Title: Đầu trang
 * Slug: wriai-estate/header
 * Categories: wriai-estate
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Gồm: thanh trên cùng (ngày, link phụ), đầu trang (logo, tìm kiếm, nút), menu chuyên mục (dính khi cuộn), dải "Giá hôm nay".
 * Menu tự dựng từ 8 chuyên mục chuẩn (thi-truong, du-an, ...) nếu có; "Trang chủ" có menu con các kiểu trang chủ.
 *
 * @package wriai-estate
 */

$wes_nav = static function ( $block, $attrs, $inner = '' ) {
	$json = wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return '' === $inner ? "<!-- wp:$block $json /-->\n" : "<!-- wp:$block $json -->\n$inner<!-- /wp:$block -->\n";
};

// Thứ trong tuần bằng tiếng Việt (không phụ thuộc ngôn ngữ site).
$wes_days = array( 'Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy' );
$wes_date = $wes_days[ (int) wp_date( 'w' ) ] . ', ' . wp_date( 'd/m/Y' );

// Menu: "Trang chủ" (có menu con khi có trang dùng template trang chủ khác).
$wes_home_pages = get_posts(
	array(
		'post_type'   => 'page',
		'numberposts' => 4,
		'orderby'     => 'menu_order title',
		'order'       => 'ASC',
		'meta_query'  => array( array( 'key' => '_wp_page_template', 'value' => array( 'home-data', 'home-visual' ), 'compare' => 'IN' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		'exclude'     => array( (int) get_option( 'page_on_front' ) ),
	)
);
usort(
	$wes_home_pages,
	static function ( $a, $b ) {
		return strcmp( get_page_template_slug( $a ), get_page_template_slug( $b ) );
	}
);
$wes_home = array( 'label' => __( 'Trang chủ', 'wriai-estate' ), 'url' => home_url( '/' ), 'kind' => 'custom' );
if ( $wes_home_pages ) {
	$wes_sub = $wes_nav( 'navigation-link', array( 'label' => __( 'Kiểu Bản tin', 'wriai-estate' ), 'url' => home_url( '/' ), 'kind' => 'custom' ) );
	foreach ( $wes_home_pages as $wes_p ) {
		$wes_sub .= $wes_nav( 'navigation-link', array( 'label' => preg_replace( '/^Trang chủ:\s*/u', 'Kiểu ', get_the_title( $wes_p ) ), 'url' => get_permalink( $wes_p ), 'kind' => 'post-type', 'type' => 'page', 'id' => $wes_p->ID ) );
	}
	$wes_items = $wes_nav( 'navigation-submenu', $wes_home, $wes_sub );
} else {
	$wes_items = $wes_nav( 'navigation-link', $wes_home );
}

// Chuyên mục chuẩn của site tin tức bất động sản.
foreach ( array( 'thi-truong', 'du-an', 'chinh-sach-phap-ly', 'tai-chinh', 'ha-tang', 'nha-dep', 'phong-thuy', 'goc-tu-van' ) as $wes_slug ) {
	$wes_t = get_category_by_slug( $wes_slug );
	if ( $wes_t ) {
		$wes_items .= $wes_nav( 'navigation-link', array( 'label' => $wes_t->name, 'url' => get_category_link( $wes_t ), 'kind' => 'taxonomy', 'type' => 'category', 'id' => $wes_t->term_id ) );
	}
}
$wes_data = get_page_by_path( 'du-lieu-gia' );
if ( $wes_data && 'publish' === $wes_data->post_status ) {
	$wes_items .= $wes_nav( 'navigation-link', array( 'label' => get_the_title( $wes_data ), 'url' => get_permalink( $wes_data ), 'kind' => 'post-type', 'type' => 'page', 'id' => $wes_data->ID ) );
}

// Link phụ ở thanh trên cùng.
$wes_top = '';
foreach ( array( 'gioi-thieu' => 'Giới thiệu', 'lien-he' => 'Liên hệ quảng cáo' ) as $wes_slug => $wes_label ) {
	$wes_p = get_page_by_path( $wes_slug );
	if ( $wes_p && 'publish' === $wes_p->post_status ) {
		$wes_top .= '<a href="' . esc_url( get_permalink( $wes_p ) ) . '">' . esc_html( $wes_label ) . '</a>';
	}
}
$wes_top .= '<a href="' . esc_url( home_url( '/#ban-tin' ) ) . '">' . esc_html__( 'Nhận bản tin', 'wriai-estate' ) . '</a>';
$wes_loan = get_page_by_path( 'cong-cu-tinh-vay' );
$wes_loan_url = $wes_loan ? get_permalink( $wes_loan ) : home_url( '/#tinh-khoan-vay' );
?>
<!-- wp:group {"tagName":"div","align":"full","className":"wes-topbar","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wes-topbar"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"wes-topbar-date"} -->
<p class="wes-topbar-date"><?php echo esc_html( $wes_date ); ?> · <?php esc_html_e( 'Giá cập nhật mỗi ngày', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wes-topbar-links"} -->
<p class="wes-topbar-links"><?php echo wp_kses( $wes_top, array( 'a' => array( 'href' => array() ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"div","align":"full","className":"wes-mainbar","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wes-mainbar"><!-- wp:group {"align":"wide","className":"wes-mainbar-in","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide wes-mainbar-in"><!-- wp:group {"className":"wes-brand","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"10px"}}} -->
<div class="wp-block-group wes-brand"><!-- wp:site-logo {"width":40,"shouldSyncIcon":true} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline {"className":"wes-tagline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:search {"label":"Tìm kiếm","showLabel":false,"placeholder":"Tìm tin tức, dự án, khu vực…","buttonText":"Tìm","buttonUseIcon":true,"className":"wes-search"} /-->

<!-- wp:buttons {"className":"wes-head-btns","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-buttons wes-head-btns"><!-- wp:button {"className":"is-style-outline wes-btn-ghost"} -->
<div class="wp-block-button is-style-outline wes-btn-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $wes_loan_url ); ?>"><?php esc_html_e( 'Tính khoản vay', 'wriai-estate' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#ban-tin' ) ); ?>"><?php esc_html_e( '+ Nhận bản tin', 'wriai-estate' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"div","align":"full","className":"wes-navbar","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wes-navbar"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:navigation {"overlayMenu":"mobile","className":"wes-nav","layout":{"type":"flex","justifyContent":"left"},"style":{"spacing":{"blockGap":"0"}}} -->
<?php echo $wes_items; // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, giá trị đã qua wp_json_encode. ?>
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php echo wriai_estate_block_ticker(); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup đã escape từng phần. ?>
