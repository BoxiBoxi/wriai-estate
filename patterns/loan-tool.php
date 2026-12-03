<?php
/**
 * Title: Máy tính khoản vay
 * Slug: wriai-estate/loan-tool
 * Categories: wriai-estate-data
 * Inserter: yes
 *
 * Máy tính chạy bằng JS của theme: số tiền vay, lãi suất, thời hạn, hai cách trả nợ.
 *
 * @package wriai-estate
 */

echo wriai_estate_section( __( 'Tính khoản vay', 'wriai-estate' ), wriai_estate_slot_block( 'loan', '', __( 'Máy tính khoản vay', 'wriai-estate' ) ), array( 'class' => 'wes-sec--loan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup đã escape từng phần.
