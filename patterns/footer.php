<?php
/**
 * Title: Chân trang
 * Slug: wriai-estate/footer
 * Categories: wriai-estate
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package wriai-estate
 */

$wes_cats = array();
foreach ( array( 'thi-truong', 'du-an', 'chinh-sach-phap-ly', 'tai-chinh', 'ha-tang', 'nha-dep' ) as $wes_slug ) {
	$wes_t = get_category_by_slug( $wes_slug );
	if ( $wes_t ) {
		$wes_cats[] = array( $wes_t->name, get_category_link( $wes_t ) );
	}
}
$wes_tools = array();
$wes_map   = array( 'cong-cu-tinh-vay' => 'Tính khoản vay', 'du-lieu-gia' => 'Dữ liệu giá theo khu vực' );
foreach ( $wes_map as $wes_slug => $wes_label ) {
	$wes_p = get_page_by_path( $wes_slug );
	if ( $wes_p && 'publish' === $wes_p->post_status ) {
		$wes_tools[] = array( $wes_label, get_permalink( $wes_p ) );
	}
}
if ( post_type_exists( 'wriai_project' ) ) {
	$wes_tools[] = array( 'Dự án nổi bật', get_post_type_archive_link( 'wriai_project' ) );
}
$wes_tools[] = array( 'Nhận bản tin mỗi sáng', home_url( '/#ban-tin' ) );
$wes_pages   = array();
foreach ( array( 'gioi-thieu' => 'Giới thiệu', 'quy-che-hoat-dong' => 'Quy chế hoạt động', 'chinh-sach-bao-mat' => 'Chính sách bảo mật', 'lien-he' => 'Liên hệ quảng cáo' ) as $wes_slug => $wes_label ) {
	$wes_p = get_page_by_path( $wes_slug );
	if ( $wes_p && 'publish' === $wes_p->post_status ) {
		$wes_pages[] = array( $wes_label, get_permalink( $wes_p ) );
	}
}
$wes_credit = wriai_estate_credit();

/**
 * Cột danh sách link của chân trang.
 *
 * @param string $title Tiêu đề.
 * @param array  $links Danh sách [nhãn, url].
 */
$wes_col = static function ( $title, $links ) {
	$li = '';
	foreach ( $links as $l ) {
		$li .= '<!-- wp:list-item --><li><a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a></li><!-- /wp:list-item -->';
	}
	return '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">' . esc_html( $title ) . '</h4><!-- /wp:heading --><!-- wp:list --><ul class="wp-block-list">' . $li . '</ul><!-- /wp:list --></div><!-- /wp:column -->';
};
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"wes-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"20px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull wes-footer has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:20px"><!-- wp:columns {"align":"wide","className":"wes-footer-cols"} -->
<div class="wp-block-columns alignwide wes-footer-cols"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:site-title {"level":0} /-->

<!-- wp:paragraph {"className":"wes-footer-about"} -->
<p class="wes-footer-about"><?php esc_html_e( 'Chuyên trang tin tức, dữ liệu và phân tích thị trường bất động sản Việt Nam.', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wes-footer-about"} -->
<p class="wes-footer-about"><?php esc_html_e( 'Thư toà soạn: toasoan@example.com', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<?php echo $wes_col( __( 'Chuyên mục', 'wriai-estate' ), $wes_cats ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<?php echo $wes_col( __( 'Công cụ', 'wriai-estate' ), $wes_tools ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<?php echo $wes_col( __( 'Về chúng tôi', 'wriai-estate' ), $wes_pages ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"wes-footer-bottom","style":{"spacing":{"padding":{"top":"16px"},"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide wes-footer-bottom" style="margin-top:var(--wp--preset--spacing--40);padding-top:16px"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?>. <?php esc_html_e( 'Nội dung và số liệu trên trang demo chỉ mang tính minh hoạ.', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph -->
<?php if ( $wes_credit ) : ?>

<!-- wp:paragraph {"className":"wes-credit"} -->
<p class="wes-credit"><?php echo wp_kses( $wes_credit, array( 'a' => array( 'href' => array(), 'rel' => array() ) ) ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
