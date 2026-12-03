<?php
/**
 * Title: Biểu đồ chỉ số giá căn hộ
 * Slug: wriai-estate/price-chart
 * Categories: wriai-estate-data
 * Inserter: yes
 *
 * @package wriai-estate
 */

echo wriai_estate_section( __( "Chỉ số giá căn hộ", "wriai-estate" ), wriai_estate_block_chart() ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup đã escape từng phần.
