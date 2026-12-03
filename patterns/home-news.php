<?php
/**
 * Title: Trang chủ kiểu Bản tin
 * Slug: wriai-estate/home-news
 * Categories: wriai-estate
 * Inserter: yes
 *
 * Tin chính + 4 tin phụ, tin thị trường có tab khu vực, tin mới nhất, dự án nổi bật; cột phải: đọc nhiều, biểu đồ, bảng giá, máy tính vay.
 *
 * @package wriai-estate
 */

$wes_blog     = (int) get_option( 'page_for_posts' );
$wes_blog_url = $wes_blog ? get_permalink( $wes_blog ) : home_url( '/' );
$wes_proj_url = post_type_exists( 'wriai_project' ) ? get_post_type_archive_link( 'wriai_project' ) : home_url( '/' );
?>
<!-- wp:group {"align":"wide","className":"wes-home","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide wes-home">
<?php echo wriai_estate_slot_block( 'hero', '', __( 'Tin chính + 4 tin phụ (tự động)', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:group {"className":"wes-layout","layout":{"type":"default"}} -->
<div class="wp-block-group wes-layout"><!-- wp:group {"className":"wes-main","layout":{"type":"default"}} -->
<div class="wp-block-group wes-main">
<?php
echo wriai_estate_section( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Tin thị trường', 'wriai-estate' ),
	wriai_estate_slot_block( 'market', 'wes-cat--thi-truong wes-n--3', __( 'Tin thị trường (tự động)', 'wriai-estate' ) ),
	array( 'head' => wriai_estate_slot_block( 'market-tabs', '', __( 'Tab khu vực', 'wriai-estate' ) ) )
);
echo wriai_estate_section( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Tin mới nhất', 'wriai-estate' ),
	wriai_estate_slot_block( 'latest', 'wes-n--5', __( 'Tin mới nhất (tự động)', 'wriai-estate' ) ),
	array( 'more' => array( __( 'Xem tất cả →', 'wriai-estate' ), $wes_blog_url ) )
);
echo wriai_estate_section( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Dự án nổi bật', 'wriai-estate' ),
	wriai_estate_slot_block( 'projects', 'wes-n--3', __( 'Dự án nổi bật (tự động từ Wriai Toolkit)', 'wriai-estate' ) ),
	array( 'more' => array( __( 'Tất cả dự án →', 'wriai-estate' ), $wes_proj_url ) )
);
?>
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"sidebar-home","tagName":"aside","className":"wes-aside"} /--></div>
<!-- /wp:group -->

<?php echo wriai_estate_block_newsletter(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
