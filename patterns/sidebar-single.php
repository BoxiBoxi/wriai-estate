<?php
/**
 * Title: Cột phải bài viết
 * Slug: wriai-estate/sidebar-single
 * Categories: wriai-estate
 * Inserter: no
 *
 * @package wriai-estate
 */

echo wriai_estate_section( __( 'Cùng chuyên mục', 'wriai-estate' ), wriai_estate_slot_block( 'side-related', '', __( 'Bài liên quan (tự động)', 'wriai-estate' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo wriai_estate_section( __( 'Tính khoản vay', 'wriai-estate' ), wriai_estate_slot_block( 'loan', '', __( 'Máy tính khoản vay', 'wriai-estate' ) ), array( 'class' => 'wes-sec--loan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo '<!-- wp:group {"className":"wes-side-sticky","layout":{"type":"default"}} --><div class="wp-block-group wes-side-sticky">'
	. wriai_estate_section( __( 'Đọc nhiều nhất', 'wriai-estate' ), wriai_estate_slot_block( 'most-read', 'wes-n--5', __( 'Đọc nhiều nhất (tự động)', 'wriai-estate' ) ) )
	. wriai_estate_block_cta()
	. '</div><!-- /wp:group -->'; // phpcs:ignore WordPress.Security.EscapeOutput
