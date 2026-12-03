<?php
/**
 * Title: Trang chủ kiểu Bảng dữ liệu
 * Slug: wriai-estate/home-data
 * Categories: wriai-estate
 * Inserter: yes
 *
 * Số liệu lên đầu: ô chỉ số, bản tin nhanh, tin chính, công cụ (biểu đồ, bảng giá, máy tính vay), dự án, tin theo chuyên mục.
 *
 * @package wriai-estate
 */

$wes_data     = get_page_by_path( 'du-lieu-gia' );
$wes_proj_url = post_type_exists( 'wriai_project' ) ? get_post_type_archive_link( 'wriai_project' ) : home_url( '/' );
?>
<!-- wp:group {"align":"wide","className":"wes-home wes-home--data","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide wes-home wes-home--data">
<?php echo wriai_estate_block_stats(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:group {"className":"wes-data-top","layout":{"type":"default"}} -->
<div class="wp-block-group wes-data-top">
<?php
echo wriai_estate_section( __( 'Bản tin nhanh', 'wriai-estate' ), wriai_estate_slot_block( 'feed', 'wes-n--7', __( 'Bản tin nhanh (tự động)', 'wriai-estate' ) ), array( 'class' => 'wes-sec--feed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_slot_block( 'hero', 'wes-view--stack', __( 'Tin chính (tự động)', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"wes-tools","layout":{"type":"default"}} -->
<div class="wp-block-group wes-tools">
<?php
echo wriai_estate_section( __( 'Chỉ số giá căn hộ', 'wriai-estate' ), wriai_estate_block_chart() ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_section( __( 'Giá theo khu vực', 'wriai-estate' ), wriai_estate_block_price_table(), array( 'more' => $wes_data ? array( __( 'Chi tiết', 'wriai-estate' ), get_permalink( $wes_data ) ) : null ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_section( __( 'Tính khoản vay', 'wriai-estate' ), wriai_estate_slot_block( 'loan', '', __( 'Máy tính khoản vay', 'wriai-estate' ) ), array( 'class' => 'wes-sec--loan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->

<?php
echo wriai_estate_section( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Dự án nổi bật', 'wriai-estate' ),
	wriai_estate_slot_block( 'projects', 'wes-n--4', __( 'Dự án nổi bật (tự động từ Wriai Toolkit)', 'wriai-estate' ) ),
	array( 'more' => array( __( 'Tất cả dự án →', 'wriai-estate' ), $wes_proj_url ) )
);
?>

<!-- wp:group {"className":"wes-cols3","layout":{"type":"default"}} -->
<div class="wp-block-group wes-cols3">
<?php
echo wriai_estate_slot_block( 'cat-block', 'wes-cat--thi-truong wes-n--4', __( 'Chuyên mục: Thị trường', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_slot_block( 'cat-block', 'wes-cat--tai-chinh wes-n--4', __( 'Chuyên mục: Tài chính', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_slot_block( 'cat-block', 'wes-cat--ha-tang wes-n--4', __( 'Chuyên mục: Hạ tầng', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->

<?php echo wriai_estate_block_newsletter(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
