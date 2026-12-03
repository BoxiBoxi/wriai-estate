<?php
/**
 * Title: Bảng giá theo khu vực
 * Slug: wriai-estate/price-table
 * Categories: wriai-estate-data
 * Inserter: yes
 *
 * @package wriai-estate
 */

echo wriai_estate_section( __( "Giá theo khu vực", "wriai-estate" ), wriai_estate_block_price_table() ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup đã escape từng phần.
