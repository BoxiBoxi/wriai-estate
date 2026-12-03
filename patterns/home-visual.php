<?php
/**
 * Title: Trang chủ kiểu Tạp chí ảnh
 * Slug: wriai-estate/home-visual
 * Categories: wriai-estate
 * Inserter: yes
 *
 * Ảnh bìa lớn, các khối chuyên mục ảnh lớn xen kẽ, dải dự án nền tối, không có cột phải.
 *
 * @package wriai-estate
 */

$wes_proj_url = post_type_exists( 'wriai_project' ) ? get_post_type_archive_link( 'wriai_project' ) : home_url( '/' );
?>
<!-- wp:group {"align":"wide","className":"wes-home wes-home--visual","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide wes-home wes-home--visual">
<?php echo wriai_estate_slot_block( 'cover', '', __( 'Ảnh bìa + 3 bài (tự động)', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<?php echo wriai_estate_slot_block( 'cat-block', 'wes-cat--thi-truong wes-n--5 wes-view--row', __( 'Chuyên mục: Thị trường', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:group {"align":"full","className":"wes-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wes-band"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<?php
echo wriai_estate_section( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Dự án nổi bật', 'wriai-estate' ),
	wriai_estate_slot_block( 'projects', 'wes-n--3', __( 'Dự án nổi bật (tự động từ Wriai Toolkit)', 'wriai-estate' ) ),
	array( 'class' => 'wes-sec--dark', 'more' => array( __( 'Tất cả dự án →', 'wriai-estate' ), $wes_proj_url ) )
);
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php echo wriai_estate_slot_block( 'cat-block', 'wes-cat--nha-dep wes-n--5 wes-view--row', __( 'Chuyên mục: Nhà đẹp', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- wp:group {"className":"wes-cols2","layout":{"type":"default"}} -->
<div class="wp-block-group wes-cols2">
<?php
echo wriai_estate_slot_block( 'cat-block', 'wes-cat--goc-tu-van wes-n--4', __( 'Chuyên mục: Góc tư vấn', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_slot_block( 'cat-block', 'wes-cat--phong-thuy wes-n--4', __( 'Chuyên mục: Phong thủy', 'wriai-estate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->

<?php echo wriai_estate_block_newsletter(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
