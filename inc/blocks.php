<?php
/**
 * Block markup tĩnh dùng trong pattern: dải giá, biểu đồ, bảng giá, banner, bản tin, ô số liệu.
 * Số liệu là minh hoạ; sửa trực tiếp trong Site Editor (các pattern này là khối thường) hoặc đổi mảng dữ liệu dưới đây.
 *
 * @package wriai-estate
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chuỗi tăng/giảm: [văn bản, hướng] thành <span>.
 *
 * @param string $text Văn bản.
 * @param string $dir  up hoặc down.
 */
function wriai_estate_delta( $text, $dir ) {
	$arrow = 'up' === $dir ? '▲ ' : '▼ ';
	return '<span class="wes-' . ( 'up' === $dir ? 'up' : 'down' ) . '">' . $arrow . esc_html( $text ) . '</span>';
}

/**
 * Dải "Giá hôm nay".
 */
function wriai_estate_block_ticker() {
	$items = apply_filters(
		'wriai_estate_ticker_items',
		array(
			array( 'Căn hộ Hà Nội', '68,4 tr/m²', '1,2%', 'up' ),
			array( 'Căn hộ TP.HCM', '72,1 tr/m²', '0,8%', 'up' ),
			array( 'Đất nền Đồng Nai', '21,5 tr/m²', '0,4%', 'down' ),
			array( 'Nhà phố Đà Nẵng', '95,0 tr/m²', '0,3%', 'up' ),
			array( 'Lãi vay mua nhà', '8,9%/năm', '0,1', 'down' ),
			array( 'Chỉ số thanh khoản', '112 điểm', '4', 'up' ),
		)
	);
	$p = '';
	foreach ( $items as $it ) {
		$p .= '<!-- wp:paragraph {"className":"wes-tick"} --><p class="wes-tick"><strong>' . esc_html( $it[0] ) . '</strong> ' . esc_html( $it[1] ) . ' ' . wriai_estate_delta( $it[2], $it[3] ) . '</p><!-- /wp:paragraph -->';
	}
	return '<!-- wp:group {"align":"full","className":"wes-ticker","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull wes-ticker">'
		. '<!-- wp:group {"align":"wide","className":"wes-ticker-wrap","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group alignwide wes-ticker-wrap">'
		. '<!-- wp:paragraph {"className":"wes-ticker-label"} --><p class="wes-ticker-label">' . esc_html__( 'GIÁ HÔM NAY', 'wriai-estate' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:group {"className":"wes-ticker-items","layout":{"type":"default"}} --><div class="wp-block-group wes-ticker-items"><!-- wp:group {"className":"wes-ticker-track","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group wes-ticker-track">' . $p . '</div><!-- /wp:group --></div><!-- /wp:group -->'
		. '</div><!-- /wp:group --></div><!-- /wp:group -->';
}

/**
 * Biểu đồ đường "Chỉ số giá căn hộ" (SVG tĩnh, số liệu minh hoạ).
 */
function wriai_estate_block_chart() {
	$svg = '<svg class="wes-chart" viewBox="0 0 300 150" role="img" aria-label="' . esc_attr__( 'Biểu đồ giá căn hộ 12 tháng: Hà Nội từ 54 lên 68 triệu đồng/m², TP.HCM từ 62 lên 72 triệu đồng/m² (số liệu minh hoạ)', 'wriai-estate' ) . '">'
		. '<g stroke="#ebebeb" stroke-width="1"><line x1="28" y1="20" x2="295" y2="20"/><line x1="28" y1="60" x2="295" y2="60"/><line x1="28" y1="100" x2="295" y2="100"/></g>'
		. '<g font-size="9" fill="#6b6b6b"><text x="0" y="23">80</text><text x="0" y="63">65</text><text x="0" y="103">50</text><text x="28" y="132">T1</text><text x="100" y="132">T4</text><text x="172" y="132">T7</text><text x="250" y="132">T10</text></g>'
		. '<polyline fill="none" stroke="#d93429" stroke-width="2.5" stroke-linejoin="round" points="30,92 54,88 78,86 102,80 126,78 150,74 174,70 198,66 222,62 246,58 270,54 292,48"/>'
		. '<polyline fill="none" stroke="#2c2c2c" stroke-width="2.5" stroke-linejoin="round" points="30,72 54,72 78,70 102,68 126,66 150,64 174,60 198,58 222,56 246,52 270,48 292,44"/>'
		. '<circle cx="292" cy="48" r="3.5" fill="#d93429"/><circle cx="292" cy="44" r="3.5" fill="#2c2c2c"/></svg>'
		. '<div class="wes-legend"><span><i style="background:#d93429"></i>' . esc_html__( 'Hà Nội', 'wriai-estate' ) . '</span><span><i style="background:#2c2c2c"></i>' . esc_html__( 'TP.HCM', 'wriai-estate' ) . '</span><span>' . esc_html__( '(triệu đồng/m², số liệu minh hoạ)', 'wriai-estate' ) . '</span></div>';
	return '<!-- wp:html -->' . $svg . '<!-- /wp:html -->';
}

/**
 * Bảng "Giá theo khu vực".
 */
function wriai_estate_block_price_table() {
	$rows = apply_filters(
		'wriai_estate_price_rows',
		array(
			array( 'Cầu Giấy', '82,5', '+2,1%', 'up' ),
			array( 'Nam Từ Liêm', '71,3', '+1,6%', 'up' ),
			array( 'Hoàng Mai', '58,9', '+0,9%', 'up' ),
			array( 'Quận 7', '76,0', '-0,5%', 'down' ),
			array( 'Bình Thạnh', '84,2', '+1,3%', 'up' ),
			array( 'TP. Thủ Đức', '69,8', '+0,7%', 'up' ),
		)
	);
	$body = '';
	foreach ( $rows as $r ) {
		$body .= '<tr><td>' . esc_html( $r[0] ) . '</td><td class="has-text-align-right" data-align="right">' . esc_html( $r[1] ) . '</td><td class="has-text-align-right" data-align="right"><span class="wes-' . ( 'up' === $r[3] ? 'up' : 'down' ) . '">' . esc_html( $r[2] ) . '</span></td></tr>';
	}
	return '<!-- wp:table {"className":"wes-price-table"} --><figure class="wp-block-table wes-price-table"><table class="has-fixed-layout"><thead><tr><th>' . esc_html__( 'Quận/Huyện', 'wriai-estate' ) . '</th><th class="has-text-align-right" data-align="right">' . esc_html__( 'Giá TB (tr/m²)', 'wriai-estate' ) . '</th><th class="has-text-align-right" data-align="right">' . esc_html__( 'Biến động', 'wriai-estate' ) . '</th></tr></thead><tbody>' . $body . '</tbody></table><figcaption class="wp-element-caption">' . esc_html__( 'Giá chào bán căn hộ trung bình, số liệu minh hoạ.', 'wriai-estate' ) . '</figcaption></figure><!-- /wp:table -->';
}

/**
 * Banner kêu gọi hành động (sửa chữ, nút, link tuỳ ý).
 */
function wriai_estate_block_cta() {
	$contact = get_page_by_path( 'lien-he' );
	$url     = $contact ? get_permalink( $contact ) : home_url( '/' );
	return '<!-- wp:group {"className":"wes-cta","layout":{"type":"default"}} --><div class="wp-block-group wes-cta">'
		. '<!-- wp:heading {"level":3,"className":"wes-cta-title"} --><h3 class="wp-block-heading wes-cta-title">' . esc_html__( 'Đang cân nhắc mua nhà?', 'wriai-estate' ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"className":"wes-cta-text"} --><p class="wes-cta-text">' . esc_html__( 'Gửi câu hỏi cho chuyên gia ở Góc tư vấn, chúng tôi trả lời trong vòng 48 giờ.', 'wriai-estate' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button {"className":"wes-btn-white"} --><div class="wp-block-button wes-btn-white"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html__( 'Đặt câu hỏi', 'wriai-estate' ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
		. '</div><!-- /wp:group -->';
}

/**
 * Dải đăng ký bản tin. Form theo quy ước của Wriai Toolkit: lưu vào Wriai → Người đăng ký (xuất CSV được).
 */
function wriai_estate_block_newsletter() {
	$form = '<form class="wes-nl-form" data-wriai-subscribe method="post"><input type="hidden" name="wriai_subscribe" value="1"><input type="hidden" name="source" value="' . esc_attr__( 'Bản tin thị trường mỗi sáng', 'wriai-estate' ) . '"><label class="screen-reader-text" for="wes-nl-email">' . esc_html__( 'Email của bạn', 'wriai-estate' ) . '</label><input id="wes-nl-email" type="email" name="contact" placeholder="' . esc_attr__( 'Email của bạn', 'wriai-estate' ) . '" required><input name="website" class="wriai-hp" tabindex="-1" autocomplete="off" aria-hidden="true"><button type="submit">' . esc_html__( 'Đăng ký', 'wriai-estate' ) . '</button><p class="wes-nl-msg" data-wriai-subscribe-msg role="status"></p></form>';
	return '<!-- wp:group {"align":"wide","anchor":"ban-tin","className":"wes-newsletter","layout":{"type":"default"}} --><div id="ban-tin" class="wp-block-group alignwide wes-newsletter">'
		. '<!-- wp:group {"layout":{"type":"default"}} --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Nhận bản tin thị trường mỗi sáng', 'wriai-estate' ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Tổng hợp tin nóng, dữ liệu giá và phân tích chuyên sâu, miễn phí.', 'wriai-estate' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		. '<!-- wp:html -->' . $form . '<!-- /wp:html --></div><!-- /wp:group -->';
}

/**
 * Hàng ô số liệu (trang chủ kiểu Bảng dữ liệu).
 */
function wriai_estate_block_stats() {
	$cards = apply_filters(
		'wriai_estate_stat_cards',
		array(
			array( 'Căn hộ Hà Nội', '68,4', 'tr/m²', '1,2%', 'up', '2,34 30,30 56,26 82,24 108,18 134,12' ),
			array( 'Căn hộ TP.HCM', '72,1', 'tr/m²', '0,8%', 'up', '2,28 30,27 56,25 82,22 108,20 134,15' ),
			array( 'Lãi vay mua nhà', '8,9', '%/năm', '0,1', 'down', '2,10 30,12 56,16 82,19 108,26 134,30' ),
			array( 'Chỉ số thanh khoản', '112', 'điểm', '4', 'up', '2,32 30,34 56,22 82,26 108,16 134,10' ),
		)
	);
	$html = '';
	foreach ( $cards as $c ) {
		$color = 'up' === $c[4] ? '#0b7f59' : '#d93429';
		$html .= '<!-- wp:group {"className":"wes-stat","layout":{"type":"default"}} --><div class="wp-block-group wes-stat">'
			. '<!-- wp:paragraph {"className":"wes-stat-label"} --><p class="wes-stat-label">' . esc_html( $c[0] ) . '</p><!-- /wp:paragraph -->'
			. '<!-- wp:paragraph {"className":"wes-stat-value"} --><p class="wes-stat-value">' . esc_html( $c[1] ) . ' <small>' . esc_html( $c[2] ) . '</small></p><!-- /wp:paragraph -->'
			. '<!-- wp:paragraph {"className":"wes-stat-delta"} --><p class="wes-stat-delta">' . wriai_estate_delta( $c[3], $c[4] ) . ' <small>' . esc_html__( 'so với tháng trước', 'wriai-estate' ) . '</small></p><!-- /wp:paragraph -->'
			. '<!-- wp:html --><svg class="wes-spark" viewBox="0 0 136 40" role="img" aria-label="' . esc_attr__( 'Xu hướng 6 tháng', 'wriai-estate' ) . '"><polyline fill="none" stroke="' . $color . '" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" points="' . esc_attr( $c[5] ) . '"/></svg><!-- /wp:html -->'
			. '</div><!-- /wp:group -->';
	}
	return '<!-- wp:group {"align":"wide","className":"wes-stats","layout":{"type":"default"}} --><div class="wp-block-group alignwide wes-stats">' . $html . '</div><!-- /wp:group -->';
}

/**
 * Cột phải trang chủ.
 */
function wriai_estate_block_sidebar_home() {
	$data = get_page_by_path( 'du-lieu-gia' );
	return wriai_estate_section( __( 'Đọc nhiều nhất', 'wriai-estate' ), wriai_estate_slot_block( 'most-read', 'wes-n--5', __( 'Đọc nhiều nhất (tự động)', 'wriai-estate' ) ) )
		. wriai_estate_section( __( 'Chỉ số giá căn hộ', 'wriai-estate' ), wriai_estate_block_chart() )
		. wriai_estate_section( __( 'Giá theo khu vực', 'wriai-estate' ), wriai_estate_block_price_table(), array( 'more' => $data ? array( __( 'Chi tiết', 'wriai-estate' ), get_permalink( $data ) ) : null ) )
		. wriai_estate_section( __( 'Tính khoản vay', 'wriai-estate' ), wriai_estate_slot_block( 'loan', '', __( 'Máy tính khoản vay', 'wriai-estate' ) ), array( 'id' => 'tinh-khoan-vay', 'class' => 'wes-sec--loan' ) )
		. wriai_estate_block_cta()
		. wriai_estate_section( __( 'Chủ đề nóng', 'wriai-estate' ), wriai_estate_slot_block( 'hot-tags', 'wes-n--8', __( 'Chủ đề nóng (tự động)', 'wriai-estate' ) ) );
}
