/**
 * Impulsa – Bloque Clúster (basado en el clúster de Orbital/Inforcivil v3)
 *
 * Añade como fuentes: Proyectos (elegidos), Todos los proyectos y Páginas hijas.
 *
 * Reescrito para el editor de bloques moderno (WordPress 6.6+):
 *  - apiVersion 3 (funciona dentro del editor en iframe).
 *  - Usa wp.blockEditor / wp.components actuales (sin APIs obsoletas).
 *  - Vista previa idéntica al frontal gracias al endpoint REST impulsa/v1/cluster-items.
 *  - Mantiene los mismos atributos que las versiones anteriores, así que los
 *    clústeres ya creados siguen funcionando y se pueden editar.
 */
( function ( wp ) {
	'use strict';

	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment, useState, useEffect, useMemo, useRef, RawHTML } = wp.element;
	const { __, sprintf } = wp.i18n;
	const {
		useBlockProps,
		InspectorControls,
		BlockControls,
		RichText,
		MediaUpload,
		MediaUploadCheck,
		URLInput,
	} = wp.blockEditor;
	const {
		Button,
		CheckboxControl,
		Dropdown,
		Icon,
		PanelBody,
		Placeholder,
		RangeControl,
		SearchControl,
		SelectControl,
		Spinner,
		TextControl,
		ToggleControl,
		ToolbarButton,
		ToolbarGroup,
		Notice,
	} = wp.components;
	const apiFetch = wp.apiFetch;
	const { addQueryArgs } = wp.url;
	const decode = ( wp.htmlEntities && wp.htmlEntities.decodeEntities ) || ( ( s ) => s );

	const TEXT_DOMAIN = 'impulsa';

	/* ------------------------------------------------------------------ *
	 * Configuración de tipos de clúster
	 * ------------------------------------------------------------------ */

	const DISPLAY_TYPES = [
		{ value: 'proyecto', icon: 'building', title: __( 'Proyectos', TEXT_DOMAIN ), description: __( 'Elige uno o varios proyectos', TEXT_DOMAIN ) },
		{ value: 'proyecto-all', icon: 'grid-view', title: __( 'Todos los proyectos', TEXT_DOMAIN ), description: __( 'Los últimos proyectos publicados, automáticamente', TEXT_DOMAIN ) },
		{ value: 'children', icon: 'networking', title: __( 'Páginas hijas', TEXT_DOMAIN ), description: __( 'Las subpáginas de una página (p. ej. de «Proyectos»)', TEXT_DOMAIN ) },
		{ value: 'page', icon: 'admin-page', title: __( 'Páginas', TEXT_DOMAIN ), description: __( 'Selecciona una o varias páginas', TEXT_DOMAIN ) },
		{ value: 'post', icon: 'admin-post', title: __( 'Entradas', TEXT_DOMAIN ), description: __( 'Selecciona una o varias entradas', TEXT_DOMAIN ) },
		{ value: 'category', icon: 'category', title: __( 'Categorías', TEXT_DOMAIN ), description: __( 'Entradas de una o varias categorías', TEXT_DOMAIN ) },
		{ value: 'tag', icon: 'tag', title: __( 'Etiquetas', TEXT_DOMAIN ), description: __( 'Entradas de una o varias etiquetas', TEXT_DOMAIN ) },
		{ value: 'custom-links', icon: 'admin-links', title: __( 'Enlaces personalizados', TEXT_DOMAIN ), description: __( 'Elementos con enlace, imagen y título a medida', TEXT_DOMAIN ) },
	];

	const NEEDS_SELECTION = [ 'proyecto', 'post', 'page', 'category', 'tag' ];
	const IS_LIST = [ 'proyecto', 'post', 'page' ];

	const ORDER_OPTIONS = [
		{ label: __( 'Orden de selección (manual)', TEXT_DOMAIN ), value: 'post__in' },
		{ label: __( 'Nuevos primero', TEXT_DOMAIN ), value: 'date_desc' },
		{ label: __( 'Antiguos primero', TEXT_DOMAIN ), value: 'date_asc' },
		{ label: __( 'Modificados recientemente', TEXT_DOMAIN ), value: 'modified_desc' },
		{ label: __( 'Modificados hace más tiempo', TEXT_DOMAIN ), value: 'modified_asc' },
		{ label: __( 'Título (A → Z)', TEXT_DOMAIN ), value: 'title_asc' },
		{ label: __( 'Título (Z → A)', TEXT_DOMAIN ), value: 'title_desc' },
		{ label: __( 'Slug (A → Z)', TEXT_DOMAIN ), value: 'name_asc' },
		{ label: __( 'Slug (Z → A)', TEXT_DOMAIN ), value: 'name_desc' },
		{ label: __( 'ID descendente', TEXT_DOMAIN ), value: 'ID_desc' },
		{ label: __( 'ID ascendente', TEXT_DOMAIN ), value: 'ID_asc' },
		{ label: __( 'Orden de menú ascendente', TEXT_DOMAIN ), value: 'menu_order_asc' },
		{ label: __( 'Orden de menú descendente', TEXT_DOMAIN ), value: 'menu_order_desc' },
		{ label: __( 'Más comentados', TEXT_DOMAIN ), value: 'comment_count_desc' },
		{ label: __( 'Menos comentados', TEXT_DOMAIN ), value: 'comment_count_asc' },
		{ label: __( 'Aleatorio', TEXT_DOMAIN ), value: 'rand' },
		{ label: __( 'Fecha (por defecto)', TEXT_DOMAIN ), value: 'date' },
	];

	const HEADING_TAGS = [ 'h2', 'h3', 'h4', 'h5', 'h6', 'p' ];

	function getType( value ) {
		return DISPLAY_TYPES.find( ( t ) => t.value === value );
	}

	/* ------------------------------------------------------------------ *
	 * Utilidades
	 * ------------------------------------------------------------------ */

	function parseSettings( settings ) {
		try {
			const parsed = JSON.parse( settings || '{}' );
			return parsed && typeof parsed === 'object' && ! Array.isArray( parsed ) ? parsed : {};
		} catch ( e ) {
			return {};
		}
	}

	function useDebounced( value, delay ) {
		const [ debounced, setDebounced ] = useState( value );
		useEffect( () => {
			const t = setTimeout( () => setDebounced( value ), delay );
			return () => clearTimeout( t );
		}, [ value, delay ] );
		return debounced;
	}

	/**
	 * Hook para peticiones REST con cancelación de respuestas obsoletas.
	 */
	function useApi( path ) {
		const [ state, setState ] = useState( { data: null, loading: !! path, error: null } );
		useEffect( () => {
			if ( ! path ) {
				setState( { data: null, loading: false, error: null } );
				return;
			}
			let alive = true;
			setState( ( s ) => ( { data: s.data, loading: true, error: null } ) );
			apiFetch( { path } )
				.then( ( data ) => alive && setState( { data, loading: false, error: null } ) )
				.catch( ( error ) => alive && setState( { data: null, loading: false, error } ) );
			return () => {
				alive = false;
			};
		}, [ path ] );
		return state;
	}

	function getCurrentPostId() {
		try {
			const editor = wp.data.select( 'core/editor' );
			return editor && editor.getCurrentPostId ? editor.getCurrentPostId() || 0 : 0;
		} catch ( e ) {
			return 0;
		}
	}

	function itemsPath( attributes, extra ) {
		const { display, display_setting, orderby, rows, thumbnailSize, parent } = attributes;
		return addQueryArgs( '/impulsa/v1/cluster-items', Object.assign( {
			display,
			ids: ( display_setting || [] ).join( ',' ),
			orderby,
			rows,
			size: thumbnailSize,
			exclude: getCurrentPostId(),
			parent: parent || getCurrentPostId(),
		}, extra || {} ) );
	}

	/* ------------------------------------------------------------------ *
	 * Selector de tipo de clúster
	 * ------------------------------------------------------------------ */

	function TypeSelector( { current, onSelect } ) {
		return el(
			'div',
			{ className: 'orbital-cluster-types', role: 'list' },
			DISPLAY_TYPES.map( ( type ) =>
				el(
					'button',
					{
						key: type.value,
						type: 'button',
						role: 'listitem',
						className: 'orbital-cluster-type' + ( current === type.value ? ' is-selected' : '' ),
						'aria-pressed': current === type.value,
						onClick: () => onSelect( type.value ),
					},
					el( Icon, { icon: type.icon, size: 24, className: 'orbital-cluster-type__icon' } ),
					el(
						'span',
						{ className: 'orbital-cluster-type__text' },
						el( 'strong', null, type.title ),
						el( 'span', null, type.description )
					),
					current === type.value && el( Icon, { icon: 'yes-alt', size: 20, className: 'orbital-cluster-type__check' } )
				)
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Selector de entradas / páginas
	 * ------------------------------------------------------------------ */

	function PostPicker( { postType, selected, onChange } ) {
		const [ search, setSearch ] = useState( '' );
		const term = useDebounced( search.trim(), 300 );
		const restBase = postType === 'page' ? 'pages' : ( postType === 'proyecto' ? 'proyecto' : 'posts' );

		const searchPath = term
			? addQueryArgs( '/wp/v2/search', { search: term, type: 'post', subtype: postType, per_page: 20, _fields: 'id,title' } )
			: addQueryArgs( '/wp/v2/' + restBase, { per_page: 20, orderby: 'date', order: 'desc', _fields: 'id,title' } );

		const results = useApi( searchPath );

		// Datos (título + imagen) de los elementos ya seleccionados.
		const selectedKey = selected.slice().sort( ( a, b ) => a - b ).join( ',' );
		const selectedData = useApi(
			selectedKey ? addQueryArgs( '/impulsa/v1/cluster-items', { display: postType, ids: selectedKey, orderby: 'post__in', size: 'thumbnail' } ) : null
		);
		const byId = useMemo( () => {
			const map = {};
			( selectedData.data || [] ).forEach( ( item ) => ( map[ item.id ] = item ) );
			return map;
		}, [ selectedData.data ] );

		const toggle = ( id ) => {
			onChange( selected.includes( id ) ? selected.filter( ( x ) => x !== id ) : selected.concat( [ id ] ) );
		};
		const move = ( index, delta ) => {
			const next = selected.slice();
			const target = index + delta;
			if ( target < 0 || target >= next.length ) {
				return;
			}
			[ next[ index ], next[ target ] ] = [ next[ target ], next[ index ] ];
			onChange( next );
		};

		const list = ( results.data || [] ).map( ( r ) => ( {
			id: r.id,
			title: decode( typeof r.title === 'string' ? r.title : ( r.title && r.title.rendered ) || '' ) || __( '(sin título)', TEXT_DOMAIN ),
		} ) );

		return el(
			'div',
			{ className: 'orbital-cluster-picker' },
			el(
				'div',
				{ className: 'orbital-cluster-picker__column' },
				el( SearchControl, {
					__nextHasNoMarginBottom: true,
					value: search,
					onChange: setSearch,
					placeholder: postType === 'page' ? __( 'Buscar páginas…', TEXT_DOMAIN ) : ( postType === 'proyecto' ? __( 'Buscar proyectos…', TEXT_DOMAIN ) : __( 'Buscar entradas…', TEXT_DOMAIN ) ),
				} ),
				el(
					'p',
					{ className: 'orbital-cluster-picker__hint' },
					term ? sprintf( __( 'Resultados para «%s»', TEXT_DOMAIN ), term ) : __( 'Publicadas recientemente', TEXT_DOMAIN )
				),
				results.loading && el( Spinner ),
				! results.loading && list.length === 0 && el( 'p', { className: 'orbital-cluster-picker__empty' }, __( 'No se encontraron resultados.', TEXT_DOMAIN ) ),
				el(
					'ul',
					{ className: 'orbital-cluster-picker__results' },
					list.map( ( item ) => {
						const isSel = selected.includes( item.id );
						return el(
							'li',
							{ key: item.id },
							el(
								'button',
								{
									type: 'button',
									className: 'orbital-cluster-picker__result' + ( isSel ? ' is-selected' : '' ),
									'aria-pressed': isSel,
									onClick: () => toggle( item.id ),
								},
								el( Icon, { icon: isSel ? 'yes-alt' : 'plus-alt2', size: 18 } ),
								el( 'span', null, item.title )
							)
						);
					} )
				)
			),
			el(
				'div',
				{ className: 'orbital-cluster-picker__column orbital-cluster-picker__selected' },
				el( 'h4', null, sprintf( __( 'Seleccionados (%d)', TEXT_DOMAIN ), selected.length ) ),
				selected.length === 0 && el( 'p', { className: 'orbital-cluster-picker__empty' }, __( 'Aún no has elegido ningún elemento.', TEXT_DOMAIN ) ),
				selectedData.loading && selected.length > 0 && ! selectedData.data && el( Spinner ),
				el(
					'ol',
					null,
					selected.map( ( id, index ) => {
						const data = byId[ id ];
						return el(
							'li',
							{ key: id, className: 'orbital-cluster-picker__chosen' },
							data && data.image ? el( 'img', { src: data.image, alt: '' } ) : el( 'span', { className: 'orbital-cluster-picker__noimg' } ),
							el( 'span', { className: 'orbital-cluster-picker__title' }, data ? decode( data.title ) : '#' + id ),
							el( Button, { icon: 'arrow-up-alt2', label: __( 'Subir', TEXT_DOMAIN ), size: 'small', disabled: index === 0, onClick: () => move( index, -1 ) } ),
							el( Button, { icon: 'arrow-down-alt2', label: __( 'Bajar', TEXT_DOMAIN ), size: 'small', disabled: index === selected.length - 1, onClick: () => move( index, 1 ) } ),
							el( Button, { icon: 'no-alt', label: __( 'Quitar', TEXT_DOMAIN ), size: 'small', isDestructive: true, onClick: () => toggle( id ) } )
						);
					} )
				)
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Selector de categorías / etiquetas
	 * ------------------------------------------------------------------ */

	function TermPicker( { taxonomy, selected, onChange } ) {
		const [ search, setSearch ] = useState( '' );
		const term = useDebounced( search.trim(), 300 );
		const restBase = taxonomy === 'tag' ? 'tags' : 'categories';

		const results = useApi(
			addQueryArgs( '/wp/v2/' + restBase, { per_page: 100, orderby: 'count', order: 'desc', hide_empty: false, search: term || undefined, _fields: 'id,name,count' } )
		);
		const selectedKey = selected.slice().sort( ( a, b ) => a - b ).join( ',' );
		const selectedTerms = useApi( selectedKey ? addQueryArgs( '/wp/v2/' + restBase, { include: selectedKey, per_page: 100, _fields: 'id,name' } ) : null );

		const toggle = ( id, checked ) => {
			onChange( checked ? selected.concat( [ id ] ) : selected.filter( ( x ) => x !== id ) );
		};

		const names = {};
		( selectedTerms.data || [] ).forEach( ( t ) => ( names[ t.id ] = decode( t.name ) ) );

		return el(
			'div',
			{ className: 'orbital-cluster-picker' },
			el(
				'div',
				{ className: 'orbital-cluster-picker__column' },
				el( SearchControl, {
					__nextHasNoMarginBottom: true,
					value: search,
					onChange: setSearch,
					placeholder: taxonomy === 'tag' ? __( 'Buscar etiquetas…', TEXT_DOMAIN ) : __( 'Buscar categorías…', TEXT_DOMAIN ),
				} ),
				results.loading && el( Spinner ),
				! results.loading && ( results.data || [] ).length === 0 && el( 'p', { className: 'orbital-cluster-picker__empty' }, __( 'No se encontraron resultados.', TEXT_DOMAIN ) ),
				el(
					'div',
					{ className: 'orbital-cluster-picker__terms' },
					( results.data || [] ).map( ( t ) =>
						el( CheckboxControl, {
							key: t.id,
							__nextHasNoMarginBottom: true,
							label: decode( t.name ) + ' (' + t.count + ')',
							checked: selected.includes( t.id ),
							onChange: ( checked ) => toggle( t.id, checked ),
						} )
					)
				)
			),
			el(
				'div',
				{ className: 'orbital-cluster-picker__column orbital-cluster-picker__selected' },
				el( 'h4', null, sprintf( __( 'Seleccionadas (%d)', TEXT_DOMAIN ), selected.length ) ),
				selected.length === 0 && el( 'p', { className: 'orbital-cluster-picker__empty' }, __( 'Marca al menos una.', TEXT_DOMAIN ) ),
				el(
					'div',
					{ className: 'orbital-cluster-picker__chips' },
					selected.map( ( id ) =>
						el(
							'span',
							{ key: id, className: 'orbital-cluster-picker__chip' },
							names[ id ] || '#' + id,
							el( Button, { icon: 'no-alt', size: 'small', label: __( 'Quitar', TEXT_DOMAIN ), onClick: () => toggle( id, false ) } )
						)
					)
				)
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Página madre para «Páginas hijas»
	 * ------------------------------------------------------------------ */

	function ParentPicker( { value, onChange } ) {
		const pages = useApi( addQueryArgs( '/wp/v2/pages', { per_page: 100, orderby: 'title', order: 'asc', status: 'publish', _fields: 'id,title,parent' } ) );
		const options = [ { label: __( 'La página que estoy editando', TEXT_DOMAIN ), value: 0 } ].concat(
			( pages.data || [] ).map( ( p ) => ( { label: decode( ( p.title && p.title.rendered ) || '' ) || '#' + p.id, value: p.id } ) )
		);
		return el(
			'div',
			{ className: 'orbital-cluster-setup__inline' },
			pages.loading && el( Spinner ),
			el( SelectControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				label: __( 'Mostrar las subpáginas de', TEXT_DOMAIN ),
				value: value || 0,
				options,
				onChange: ( v ) => onChange( Number( v ) || 0 ),
			} ),
			el( 'p', { className: 'orbital-cluster-picker__hint' }, __( 'Ejemplo: crea una página «Proyectos» y, dentro de ella (Atributos de página › Superior), una página por obra con su imagen destacada. Aparecerán aquí automáticamente.', TEXT_DOMAIN ) )
		);
	}

	/* ------------------------------------------------------------------ *
	 * Panel de configuración (modo edición)
	 * ------------------------------------------------------------------ */

	function SetupPanel( { attributes, setAttributes } ) {
		const { display, display_setting } = attributes;
		const selection = Array.isArray( display_setting ) ? display_setting.map( Number ).filter( Boolean ) : [];
		const canFinish = !! display && ( ! NEEDS_SELECTION.includes( display ) || selection.length > 0 );

		const selectType = ( value ) => {
			if ( value === display ) {
				return;
			}
			setAttributes( {
				display: value,
				display_setting: [],
				// En entradas/páginas el orden manual es el más intuitivo.
				orderby: IS_LIST.includes( value ) ? 'post__in' : ( [ 'proyecto-all', 'children' ].includes( value ) ? 'menu_order_asc' : ( attributes.orderby === 'post__in' ? 'date_desc' : attributes.orderby ) ),
			} );
		};

		let picker = null;
		if ( IS_LIST.includes( display ) ) {
			picker = el( PostPicker, { key: display, postType: display, selected: selection, onChange: ( ids ) => setAttributes( { display_setting: ids } ) } );
		} else if ( display === 'category' || display === 'tag' ) {
			picker = el( TermPicker, { key: display, taxonomy: display, selected: selection, onChange: ( ids ) => setAttributes( { display_setting: ids } ) } );
		} else if ( display === 'proyecto-all' ) {
			picker = el(
				'div',
				{ className: 'orbital-cluster-setup__inline' },
				el( RangeControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Cuántos proyectos mostrar', TEXT_DOMAIN ),
					value: attributes.rows,
					min: 1,
					max: 48,
					onChange: ( v ) => setAttributes( { rows: v || 1 } ),
				} ),
				el( 'p', { className: 'orbital-cluster-picker__hint' }, __( 'Se muestran los proyectos publicados en el menú «Proyectos», en el orden de su campo «Orden». Al publicar uno nuevo aparece aquí solo.', TEXT_DOMAIN ) )
			);
		} else if ( display === 'children' ) {
			picker = el( ParentPicker, { value: attributes.parent || 0, onChange: ( v ) => setAttributes( { parent: v } ) } );
		} else if ( display === 'custom-links' ) {
			picker = el(
				'div',
				{ className: 'orbital-cluster-setup__inline' },
				el( RangeControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Número de enlaces', TEXT_DOMAIN ),
					value: attributes.rows,
					min: 1,
					max: 48,
					onChange: ( v ) => setAttributes( { rows: v || 1 } ),
				} ),
				el( 'p', { className: 'orbital-cluster-picker__hint' }, __( 'Al pulsar «Hecho» podrás editar la imagen, el título y el enlace de cada elemento directamente en la cuadrícula.', TEXT_DOMAIN ) )
			);
		}

		return el(
			Placeholder,
			{
				icon: 'grid-view',
				label: __( 'Clúster', TEXT_DOMAIN ),
				instructions: display ? null : __( 'Elige qué tipo de clúster quieres crear.', TEXT_DOMAIN ),
				className: 'orbital-cluster-setup',
				isColumnLayout: true,
			},
			el( TypeSelector, { current: display, onSelect: selectType } ),
			picker && el( 'div', { className: 'orbital-cluster-setup__picker' }, picker ),
			el(
				'div',
				{ className: 'orbital-cluster-setup__footer' },
				el(
					Button,
					{
						variant: 'primary',
						disabled: ! canFinish,
						accessibleWhenDisabled: true,
						onClick: () => setAttributes( { edit_mode: false } ),
					},
					__( 'Hecho', TEXT_DOMAIN )
				),
				! canFinish &&
					el(
						'span',
						{ className: 'orbital-cluster-setup__help' },
						display ? __( 'Selecciona al menos un elemento para continuar.', TEXT_DOMAIN ) : __( 'Elige un tipo de clúster.', TEXT_DOMAIN )
					)
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Tarjeta editable de la vista previa
	 * ------------------------------------------------------------------ */

	function ItemCard( { itemKey, item, isFeatured, isCustom, attributes, settings, updateItem } ) {
		const s = settings[ itemKey ] || {};
		const tag = HEADING_TAGS.includes( attributes.headings ) ? attributes.headings : 'h3';
		// Imágenes personalizadas guardadas solo con su ID (versiones antiguas): pedimos la URL.
		const media = wp.data.useSelect(
			( select ) => ( s.idThumbnail && ! s.urlThumbnail ? select( 'core' ).getEntityRecord( 'postType', 'attachment', s.idThumbnail, { context: 'view' } ) : null ),
			[ s.idThumbnail, s.urlThumbnail ]
		);
		const mediaUrl = media ? ( media.media_details && media.media_details.sizes && media.media_details.sizes.medium && media.media_details.sizes.medium.source_url ) || media.source_url : '';
		const image = s.urlThumbnail || mediaUrl || ( item && item.image ) || '';
		const defaultTitle = isCustom ? '' : decode( ( item && item.title ) || '' );
		const title = typeof s.heading === 'string' && s.heading !== '' ? s.heading : defaultTitle;
		const kicker = item && item.kicker ? decode( item.kicker ) : '';

		const nofollow = typeof s.nofollow === 'boolean' ? s.nofollow : attributes.links === 'nofollow';
		const blank = typeof s.target === 'boolean' ? s.target : attributes.target === '_blank';
		const enableButton = typeof s.enableButton === 'boolean' ? s.enableButton : true;

		const linkSettings = el( Dropdown, {
			className: 'orbital-cluster-card__link',
			popoverProps: { placement: 'bottom-end' },
			renderToggle: ( { isOpen, onToggle } ) =>
				el( Button, {
					icon: 'admin-links',
					label: __( 'Ajustes del enlace', TEXT_DOMAIN ),
					onClick: onToggle,
					'aria-expanded': isOpen,
					className: 'orbital-cluster-card__tool' + ( s.link ? ' has-value' : '' ),
				} ),
			renderContent: () =>
				el(
					'div',
					{ className: 'orbital-cluster-link-popover', style: { padding: '16px', width: '360px', maxWidth: '90vw', boxSizing: 'border-box', display: 'grid', gap: '12px' } },
					el(
						'div',
						null,
						el( 'p', { style: { margin: '0 0 6px', fontWeight: 600 } }, isCustom ? __( 'URL del enlace', TEXT_DOMAIN ) : __( 'URL (opcional, sustituye al enlace original)', TEXT_DOMAIN ) ),
						el( URLInput, {
							value: s.link || '',
							onChange: ( url ) => updateItem( itemKey, { link: url } ),
							__nextHasNoMarginBottom: true,
						} ),
						! isCustom && item && item.link && el( 'p', { style: { margin: '6px 0 0', fontSize: '12px', opacity: 0.7, wordBreak: 'break-all' } }, __( 'Original: ', TEXT_DOMAIN ) + item.link )
					),
					el( ToggleControl, { __nextHasNoMarginBottom: true, label: 'nofollow', checked: nofollow, onChange: ( v ) => updateItem( itemKey, { nofollow: v } ) } ),
					el( ToggleControl, { __nextHasNoMarginBottom: true, label: __( 'Abrir en una pestaña nueva', TEXT_DOMAIN ), checked: blank, onChange: ( v ) => updateItem( itemKey, { target: v } ) } ),
					isCustom && el( ToggleControl, { __nextHasNoMarginBottom: true, label: __( 'Mostrar botón', TEXT_DOMAIN ), checked: enableButton, onChange: ( v ) => updateItem( itemKey, { enableButton: v } ) } ),
					isCustom && enableButton && el( TextControl, {
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						label: __( 'Texto del botón', TEXT_DOMAIN ),
						placeholder: attributes.button || __( 'Texto global del bloque', TEXT_DOMAIN ),
						value: s.button || '',
						onChange: ( v ) => updateItem( itemKey, { button: v } ),
					} ),
					! isCustom && ( s.heading || s.idThumbnail || s.link ) && el(
						Button,
						{
							variant: 'secondary',
							isDestructive: true,
							onClick: () => updateItem( itemKey, null ),
						},
						__( 'Restablecer este elemento', TEXT_DOMAIN )
					)
				),
		} );

		return el(
			'div',
			{ className: 'orbital-cluster-card' + ( isFeatured ? ' is-featured' : '' ) },
			el(
				'div',
				{ className: 'orbital-cluster-card__media' },
				image ? el( 'img', { src: image, alt: '' } ) : el( 'div', { className: 'orbital-cluster-card__noimg' }, el( Icon, { icon: 'format-image', size: 32 } ) ),
				el(
					'div',
					{ className: 'orbital-cluster-card__tools' },
					el(
						MediaUploadCheck,
						null,
						el( MediaUpload, {
							allowedTypes: [ 'image' ],
							value: s.idThumbnail || ( item && item.image_id ) || undefined,
							onSelect: ( media ) => updateItem( itemKey, { idThumbnail: media.id, urlThumbnail: ( media.sizes && media.sizes.medium && media.sizes.medium.url ) || media.url } ),
							render: ( { open } ) =>
								el( Button, { icon: 'format-image', label: __( 'Cambiar imagen', TEXT_DOMAIN ), onClick: open, className: 'orbital-cluster-card__tool' } ),
						} )
					),
					s.idThumbnail &&
						el( Button, {
							icon: 'image-rotate',
							label: isCustom ? __( 'Quitar imagen', TEXT_DOMAIN ) : __( 'Volver a la imagen destacada', TEXT_DOMAIN ),
							className: 'orbital-cluster-card__tool',
							onClick: () => updateItem( itemKey, { idThumbnail: undefined, urlThumbnail: undefined } ),
						} ),
					linkSettings
				),
				isFeatured && el( 'span', { className: 'orbital-cluster-card__badge' }, __( 'Destacado', TEXT_DOMAIN ) ),
				item && item.metric && el( 'span', { className: 'orbital-cluster-card__metric' }, item.metric )
			),
			el(
				'div',
				{ className: 'orbital-cluster-card__body' },
				kicker && el( 'span', { className: 'orbital-cluster-card__kicker' }, kicker ),
				el( RichText, {
					tagName: tag,
					className: 'orbital-cluster-card__title',
					value: title,
					placeholder: isCustom ? __( 'Escribe el título…', TEXT_DOMAIN ) : defaultTitle,
					allowedFormats: [ 'core/bold', 'core/italic' ],
					withoutInteractiveFormatting: true,
					disableLineBreaks: true,
					onChange: ( v ) => updateItem( itemKey, { heading: v === defaultTitle ? undefined : v } ),
				} ),
				isCustom && enableButton && ! isFeatured && el( 'span', { className: 'orbital-cluster-card__button' }, s.button || attributes.button || __( 'Botón', TEXT_DOMAIN ) )
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Vista previa (cuadrícula editable)
	 * ------------------------------------------------------------------ */

	function Preview( { attributes, setAttributes } ) {
		const { display, rows, featured, columns } = attributes;
		const isCustom = display === 'custom-links';
		const settings = parseSettings( attributes.settings );

		// Guardamos la última versión para no perder cambios entre actualizaciones rápidas.
		const settingsRef = useRef( settings );
		settingsRef.current = settings;

		const updateItem = ( key, patch ) => {
			const next = Object.assign( {}, settingsRef.current );
			if ( patch === null ) {
				delete next[ key ];
			} else {
				const merged = Object.assign( {}, next[ key ] || {}, patch );
				Object.keys( merged ).forEach( ( k ) => merged[ k ] === undefined && delete merged[ k ] );
				if ( Object.keys( merged ).length ) {
					next[ key ] = merged;
				} else {
					delete next[ key ];
				}
			}
			settingsRef.current = next;
			setAttributes( { settings: JSON.stringify( next ) } );
		};

		const remote = useApi( isCustom ? null : itemsPath( attributes ) );
		const cols = Math.max( 1, Math.min( 7, columns || 3 ) );

		if ( ! isCustom && remote.loading && ! remote.data ) {
			return el( Placeholder, { icon: 'grid-view', label: __( 'Cargando clúster…', TEXT_DOMAIN ) }, el( Spinner ) );
		}
		if ( ! isCustom && remote.error ) {
			return el( Notice, { status: 'error', isDismissible: false }, __( 'No se pudo cargar la vista previa: ', TEXT_DOMAIN ) + ( remote.error.message || '' ) );
		}

		let cards = [];
		if ( isCustom ) {
			for ( let i = 1; i <= ( rows || 1 ); i++ ) {
				cards.push( el( ItemCard, { key: 'c' + i, itemKey: String( i ), item: null, isCustom: true, isFeatured: i <= ( featured || 0 ), attributes, settings, updateItem } ) );
			}
		} else {
			cards = ( remote.data || [] ).map( ( item, index ) =>
				el( ItemCard, { key: item.id, itemKey: String( item.id ), item, isCustom: false, isFeatured: index < ( featured || 0 ), attributes, settings, updateItem } )
			);
		}

		if ( ! cards.length ) {
			return el(
				Placeholder,
				{ icon: 'grid-view', label: __( 'Clúster', TEXT_DOMAIN ), instructions: __( 'No hay contenido publicado que coincida con esta selección.', TEXT_DOMAIN ) },
				el( Button, { variant: 'secondary', onClick: () => setAttributes( { edit_mode: true } ) }, __( 'Cambiar fuente', TEXT_DOMAIN ) )
			);
		}

		return el(
			'div',
			{ className: 'orbital-cluster-preview', style: { '--orbital-cluster-cols': cols }, 'aria-busy': remote.loading },
			cards
		);
	}

	/* ------------------------------------------------------------------ *
	 * Barra lateral
	 * ------------------------------------------------------------------ */

	function Inspector( { attributes, setAttributes } ) {
		const { display, columns, rows, featured, orderby, excerpt, headings, links, target, thumbnailSize, button } = attributes;
		const type = getType( display );
		const isCustom = display === 'custom-links';
		const isList = IS_LIST.includes( display );
		const sizes = ( window.orbitalCluster && window.orbitalCluster.imageSizes ) || [];

		return el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Fuente del clúster', TEXT_DOMAIN ), initialOpen: true },
				el( 'p', null, type ? el( Fragment, null, __( 'Mostrando: ', TEXT_DOMAIN ), el( 'strong', null, type.title ) ) : __( 'Sin configurar', TEXT_DOMAIN ) ),
				NEEDS_SELECTION.includes( display ) && el( 'p', null, sprintf( __( '%d elemento(s) seleccionado(s).', TEXT_DOMAIN ), ( attributes.display_setting || [] ).length ) ),
				el( Button, { variant: 'secondary', icon: 'edit', onClick: () => setAttributes( { edit_mode: true } ) }, __( 'Cambiar fuente', TEXT_DOMAIN ) )
			),
			el(
				PanelBody,
				{ title: __( 'Diseño', TEXT_DOMAIN ) },
				el( RangeControl, { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true, label: __( 'Columnas', TEXT_DOMAIN ), value: columns || 3, min: 1, max: 7, onChange: ( v ) => setAttributes( { columns: v || 3 } ) } ),
				! isList &&
					el( RangeControl, {
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						label: isCustom ? __( 'Número de enlaces', TEXT_DOMAIN ) : __( 'Número de entradas', TEXT_DOMAIN ),
						value: rows,
						min: 1,
						max: 99,
						onChange: ( v ) => setAttributes( { rows: v || 1 } ),
					} ),
				el( RangeControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Elementos destacados', TEXT_DOMAIN ),
					help: __( 'Los primeros N elementos se muestran con el estilo «destacado» (imagen grande con el título encima).', TEXT_DOMAIN ),
					value: featured || 0,
					min: 0,
					max: 49,
					onChange: ( v ) => setAttributes( { featured: v || 0 } ),
				} )
			),
			! isCustom &&
				el(
					PanelBody,
					{ title: __( 'Orden y contenido', TEXT_DOMAIN ), initialOpen: false },
					el( SelectControl, {
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						label: __( 'Ordenar por', TEXT_DOMAIN ),
						value: orderby,
						options: isList ? ORDER_OPTIONS : ORDER_OPTIONS.filter( ( o ) => o.value !== 'post__in' ),
						onChange: ( v ) => setAttributes( { orderby: v } ),
					} ),
					el( SelectControl, {
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						label: __( 'Descripción', TEXT_DOMAIN ),
						value: excerpt,
						options: [
							{ label: __( 'Extracto (por defecto)', TEXT_DOMAIN ), value: 'default' },
							{ label: __( 'Meta descripción de Yoast SEO', TEXT_DOMAIN ), value: 'yoast' },
							{ label: __( 'Ninguna', TEXT_DOMAIN ), value: 'none' },
						],
						onChange: ( v ) => setAttributes( { excerpt: v } ),
					} )
				),
			el(
				PanelBody,
				{ title: __( 'Títulos e imágenes', TEXT_DOMAIN ), initialOpen: false },
				el( SelectControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Etiqueta de los títulos', TEXT_DOMAIN ),
					value: headings,
					options: HEADING_TAGS.map( ( t ) => ( { label: t.toUpperCase(), value: t } ) ),
					onChange: ( v ) => setAttributes( { headings: v } ),
				} ),
				el( SelectControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Tamaño de imagen', TEXT_DOMAIN ),
					value: thumbnailSize,
					options: sizes.length
						? sizes
						: [
							{ label: __( 'Miniatura centrada (por defecto)', TEXT_DOMAIN ), value: 'thumbnail-center' },
							{ label: 'Thumbnail', value: 'thumbnail' },
							{ label: 'Medium', value: 'medium' },
							{ label: 'Medium Large', value: 'medium_large' },
							{ label: 'Large', value: 'large' },
							{ label: 'Full', value: 'full' },
						],
					onChange: ( v ) => setAttributes( { thumbnailSize: v } ),
				} )
			),
			el(
				PanelBody,
				{ title: __( 'Enlaces', TEXT_DOMAIN ), initialOpen: false },
				el( SelectControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Atributo rel', TEXT_DOMAIN ),
					value: links,
					options: [
						{ label: 'Follow', value: 'follow' },
						{ label: 'NoFollow', value: 'nofollow' },
					],
					onChange: ( v ) => setAttributes( { links: v } ),
				} ),
				el( SelectControl, {
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					label: __( 'Abrir enlaces en', TEXT_DOMAIN ),
					value: target,
					options: [
						{ label: __( 'La misma pestaña', TEXT_DOMAIN ), value: '_self' },
						{ label: __( 'Una pestaña nueva', TEXT_DOMAIN ), value: '_blank' },
					],
					onChange: ( v ) => setAttributes( { target: v } ),
				} ),
				isCustom &&
					el( TextControl, {
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						label: __( 'Texto del botón (global)', TEXT_DOMAIN ),
						value: button,
						onChange: ( v ) => setAttributes( { button: v } ),
					} ),
				el( 'p', { className: 'components-base-control__help' }, __( 'Cada elemento puede sobrescribir estos valores desde el icono de enlace de su tarjeta.', TEXT_DOMAIN ) )
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Edit
	 * ------------------------------------------------------------------ */

	function Edit( props ) {
		const { attributes, setAttributes } = props;
		const { display, display_setting, edit_mode } = attributes;
		const blockProps = useBlockProps( { className: 'orbital-cluster-editor' } );
		const hasSelection = Array.isArray( display_setting ) && display_setting.length > 0;
		const canFinish = !! display && ( ! NEEDS_SELECTION.includes( display ) || hasSelection );
		const showSetup = edit_mode || ! canFinish;

		return el(
			Fragment,
			null,
			el(
				BlockControls,
				{ group: 'block' },
				el(
					ToolbarGroup,
					null,
					el( ToolbarButton, {
						icon: showSetup ? 'visibility' : 'edit',
						label: showSetup ? __( 'Ver vista previa', TEXT_DOMAIN ) : __( 'Cambiar fuente del clúster', TEXT_DOMAIN ),
						isPressed: showSetup,
						disabled: showSetup && ! canFinish,
						onClick: () => setAttributes( { edit_mode: ! showSetup } ),
					} )
				)
			),
			display && el( Inspector, { attributes, setAttributes } ),
			el(
				'div',
				blockProps,
				showSetup ? el( SetupPanel, { attributes, setAttributes } ) : el( Preview, { attributes, setAttributes } )
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Versiones antiguas
	 *
	 * Algunas versiones de Orbital guardaban un shortcode [orbital_cluster …]
	 * dentro del bloque. Como el bloque es dinámico, ese contenido no se usa:
	 * lo capturamos tal cual para que el editor lo dé por válido y lo
	 * migramos a la versión actual (sin contenido guardado).
	 * ------------------------------------------------------------------ */

	const CURRENT_ATTRIBUTES = {
		parent: { type: 'number', default: 0 },
		columns: { type: 'number', default: 3 },
		rows: { type: 'number', default: 9 },
		display: { type: 'string', default: '' },
		display_setting: { type: 'array', default: [] },
		orderby: { type: 'string', default: 'date' },
		excerpt: { type: 'string', default: 'default' },
		headings: { type: 'string', default: 'h3' },
		links: { type: 'string', default: 'follow' },
		target: { type: 'string', default: '_self' },
		thumbnailSize: { type: 'string', default: 'thumbnail-center' },
		button: { type: 'string', default: '' },
		featured: { type: 'number', default: 0 },
		settings: { type: 'string', default: '{}' },
		edit_mode: { type: 'boolean', default: true },
	};

	const legacyDeprecation = {
		// Sin esto WordPress trataría la versión antigua como apiVersion 1 y
		// envolvería el contenido en un <div>, invalidando la comparación.
		apiVersion: 3,
		attributes: Object.assign( {}, CURRENT_ATTRIBUTES, {
			legacyContent: { type: 'string', source: 'html' },
		} ),
		supports: { html: false },
		isEligible: ( attributes, innerBlocks, data ) => !! ( data && data.block && data.block.originalContent && data.block.originalContent.trim() ),
		save: ( { attributes } ) => el( RawHTML, null, attributes.legacyContent || '' ),
		migrate: ( attributes ) => {
			const next = Object.assign( {}, attributes );
			delete next.legacyContent;
			next.edit_mode = false;
			return next;
		},
	};

	/* ------------------------------------------------------------------ *
	 * Registro
	 * ------------------------------------------------------------------ */

	registerBlockType( 'orbital/cluster', {
		edit: Edit,
		save: () => null,
		deprecated: [ legacyDeprecation ],
	} );
} )( window.wp );
