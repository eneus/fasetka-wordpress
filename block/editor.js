( function ( blocks, element, blockEditor, components, data ) {
	'use strict';
	const el = element.createElement, t = data.text;

	const icon = el( 'svg', { viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: 1.5, strokeLinejoin: 'round' },
		el( 'path', { d: 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9' } ) );

	function Edit( { attributes: a, setAttributes, isSelected } ) {
		const props = blockEditor.useBlockProps( a.popup || ! a.url ? {} : { style: { position: 'relative' } } );
		// While a file uploads, the editor offers a blob: stand-in; the block waits for the real address.
		const pick = ( media ) => media && media.url && ! media.url.startsWith( 'blob:' ) && setAttributes( { url: media.url, id: media.id } );
		const byAddress = ( url ) => setAttributes( { url, id: undefined } );

		const buttons = a.controls || [ 'ar', 'info', 'reset', 'full' ];   // the viewer's own choice
		const planes = a.planes || [ 'x', 'z' ];   // the same

		if ( ! a.url ) {
			return el( 'div', props, el( blockEditor.MediaPlaceholder, {
				icon, labels: { title: t.title, instructions: t.intro },
				accept: data.accept, allowedTypes: data.types, onSelect: pick, onSelectURL: byAddress,
			} ) );
		}

		const toggle = ( name, label ) => el( components.ToggleControl, {
			__nextHasNoMarginBottom: true, label, checked: a[ name ], onChange: ( v ) => setAttributes( { [ name ]: v } ),
		} );
		const settings = el( blockEditor.InspectorControls, null,
			el( components.PanelBody, { title: t.view },
				toggle( 'popup', t.popup ),
				a.popup && el( components.TextControl, {
					__nextHasNoMarginBottom: true, __next40pxDefaultSize: true, label: t.linkText, placeholder: t.default,
					value: a.linkText, onChange: ( linkText ) => setAttributes( { linkText } ),
				} ),
				el( components.SelectControl, {
					__nextHasNoMarginBottom: true, __next40pxDefaultSize: true, label: t.theme, value: a.theme,
					options: [ { label: t.light, value: '' }, { label: t.dark, value: 'dark' }, { label: t.auto, value: 'auto' } ],
					onChange: ( theme ) => setAttributes( { theme } ),
				} ),
				! a.popup && el( components.RangeControl, {
					__nextHasNoMarginBottom: true, __next40pxDefaultSize: true, label: t.height, value: a.height, min: 0, max: 1200, step: 10,
					onChange: ( height ) => setAttributes( { height: height || 0 } ),
				} ),
				! a.popup && toggle( 'transparent', t.clear ),
				toggle( 'autorotate', t.autorotate ),
				toggle( 'grid', t.grid ),
				a.grid && el( components.Flex, { justify: 'flex-start', gap: 6, style: { marginBottom: '16px' } },
					[ 'x', 'y', 'z' ].map( ( name ) => el( components.CheckboxControl, {
						__nextHasNoMarginBottom: true, key: name, label: name.toUpperCase(), checked: planes.includes( name ),
						onChange: ( on ) => setAttributes( { planes: [ 'x', 'y', 'z' ].filter( ( n ) => ( n === name ? on : planes.includes( n ) ) ) } ),
					} ) ) ),
				! a.popup && toggle( 'loadOnClick', t.load )
			),
			el( components.PanelBody, { title: t.buttons, initialOpen: false },
				Object.keys( data.buttons ).map( ( name ) => el( components.CheckboxControl, {
					__nextHasNoMarginBottom: true, key: name, label: data.buttons[ name ], checked: buttons.includes( name ),
					onChange: ( on ) => setAttributes( { controls: Object.keys( data.buttons ).filter( ( n ) => ( n === name ? on : buttons.includes( n ) ) ) } ),
				} ) )
			),
			el( blockEditor.PanelColorSettings, {
				title: t.color,
				colorSettings: [
					{ label: t.model, value: a.color, onChange: ( color ) => setAttributes( { color } ) },
					{ label: t.background, value: a.background, onChange: ( background ) => setAttributes( { background } ) },
				],
			} )
		);
		const toolbar = el( blockEditor.BlockControls, { group: 'other' }, el( blockEditor.MediaReplaceFlow, {
			name: t.replace, mediaId: a.id, mediaURL: a.url, accept: data.accept, allowedTypes: data.types, onSelect: pick, onSelectURL: byAddress,
		} ) );

		if ( a.popup ) {
			return el( 'div', props, settings, toolbar, el( 'p', { className: 'fasetka-3d-link' },
				el( 'a', { href: a.url, onClick: ( e ) => e.preventDefault() }, a.linkText || t.default ) ) );
		}
		const viewer = { src: a.url };
		for ( const name of [ 'theme', 'color', 'background' ] ) if ( a[ name ] ) viewer[ name ] = a[ name ];
		if ( a.transparent ) viewer.background = 'transparent';
		for ( const name of [ 'autorotate', 'grid' ] ) if ( a[ name ] ) viewer[ name ] = '1';
		if ( a.grid && a.planes ) viewer.grid = a.planes.join( ' ' ) || 'false';
		if ( a.controls ) viewer.controls = a.controls.join( ' ' ) || 'false';
		if ( a.height ) viewer.style = { height: a.height + 'px', aspectRatio: 'auto' };
		return el( 'div', props, settings, toolbar,
			el( 'fasetka-viewer', viewer ),
			// The view takes the clicks for itself: until the block is selected, they go to the editor.
			! isSelected && el( 'div', { style: { position: 'absolute', inset: 0 } } ) );
	}

	blocks.registerBlockType( 'fasetka/viewer', { title: t.title, icon, edit: Edit, save: () => null } );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.fasetka3dViewer );
