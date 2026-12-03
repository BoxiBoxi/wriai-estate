/* Khối "Khối dữ liệu theme" (wriai-estate/slot): xem trước thật bằng ServerSideRender, chọn loại khối ở cột phải. */
( function ( wp ) {
	var el = wp.element.createElement;
	var data = window.wesSlotData || { slots: [] };
	var options = [ { value: '', label: 'Chọn loại khối…' } ].concat(
		data.slots.map( function ( s ) {
			return { value: s.value, label: s.label };
		} )
	);

	function currentPostArgs() {
		// Đang sửa một bài/dự án thì gửi id để xem trước đúng bài đó.
		try {
			var ed = wp.data.select( 'core/editor' );
			var id = ed && ed.getCurrentPostId && ed.getCurrentPostId();
			var type = ed && ed.getCurrentPostType && ed.getCurrentPostType();
			if ( id && typeof id === 'number' && ( type === 'post' || type === 'wriai_project' ) ) {
				return { post_id: id };
			}
		} catch ( e ) {}
		return {};
	}

	wp.blocks.registerBlockType( 'wriai-estate/slot', {
		edit: function ( props ) {
			var name = props.attributes.name;
			var blockProps = wp.blockEditor.useBlockProps();
			var info = data.slots.filter( function ( s ) {
				return s.value === name;
			} )[ 0 ];
			var panel = el(
				wp.blockEditor.InspectorControls,
				null,
				el(
					wp.components.PanelBody,
					{ title: 'Khối dữ liệu', initialOpen: true },
					el( wp.components.SelectControl, {
						label: 'Loại khối',
						value: name,
						options: options,
						onChange: function ( v ) {
							props.setAttributes( { name: v } );
						},
						help: info ? info.desc : 'Chọn nội dung tự động mà khối này hiển thị.',
					} ),
					el( 'p', { style: { fontSize: '12px', color: '#757575' } }, 'Tuỳ chọn thêm: nhập vào "CSS class bổ sung" (Nâng cao), ví dụ wes-cat--tai-chinh wes-n--4 wes-view--row để chọn chuyên mục, số bài, kiểu hiển thị.' )
				)
			);
			var body = name
				? el( wp.serverSideRender, {
						block: 'wriai-estate/slot',
						attributes: props.attributes,
						urlQueryArgs: currentPostArgs(),
						EmptyResponsePlaceholder: function () {
							return el( 'div', { className: 'wes-slot-ph' }, ( info ? info.label : 'Khối dữ liệu' ) + ': chưa có nội dung để hiển thị.' );
						},
				  } )
				: el( 'div', { className: 'wes-slot-ph' }, 'Chọn loại khối dữ liệu ở cột phải.' );
			return el( 'div', blockProps, panel, body );
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
