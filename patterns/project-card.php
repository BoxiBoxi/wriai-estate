<?php
/**
 * Title: Thẻ dự án trong bài
 * Slug: wriai-estate/project-card
 * Categories: wriai-estate-content
 * Inserter: yes
 *
 * @package wriai-estate
 */

?>
<!-- wp:group {"className":"wes-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group wes-pcard"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"wes-pcard-status"} -->
<p class="wes-pcard-status"><?php esc_html_e( 'Đang mở bán', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"wes-pcard-name"} -->
<h3 class="wp-block-heading wes-pcard-name"><?php esc_html_e( 'Tên dự án', 'wriai-estate' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wes-pcard-loc"} -->
<p class="wes-pcard-loc"><?php esc_html_e( 'Quận/huyện, Tỉnh/thành', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wes-pcard-meta"} -->
<p class="wes-pcard-meta"><strong><?php esc_html_e( 'Từ 4,2 tỷ', 'wriai-estate' ); ?></strong> · <?php esc_html_e( '860 căn', 'wriai-estate' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
