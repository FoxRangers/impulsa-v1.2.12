/**
 * Impulsa: bloques de sección para el editor.
 *
 * Un único script genérico: lee el esquema de cada sección (window.impulsaBlocks, generado en
 * inc/blocks.php) y construye el panel lateral con sus campos. La vista previa del lienzo es la
 * sección real renderizada por PHP, así se ve exactamente como en la web.
 */
( function ( wp ) {
	'use strict';

	var config = window.impulsaBlocks;
	if ( ! wp || ! config || ! wp.blocks ) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;

	/* ------------------------------------------------------------------ */
	/* Utilidades                                                          */
	/* ------------------------------------------------------------------ */

	function emptyValue( field ) {
		switch ( field.type ) {
			case 'toggle':
				return false;
			case 'number':
				return field.min || 1;
			case 'repeater':
				return [];
			case 'select':
				return Object.keys( field.options || {} )[ 0 ] || '';
		}
		return '';
	}

	function blankItem( field ) {
		var item = {};
		Object.keys( field.fields ).forEach( function ( key ) {
			item[ key ] = emptyValue( field.fields[ key ] );
		} );
		return item;
	}

	function isVisible( field, attributes ) {
		if ( field.hidden ) {
			return false;
		}
		if ( ! field.show_if ) {
			return true;
		}
		return Object.keys( field.show_if ).every( function ( key ) {
			return attributes[ key ] === field.show_if[ key ];
		} );
	}

	function openSidebar() {
		try {
			var editor = wp.data.dispatch( 'core/editor' );
			if ( editor && editor.openGeneralSidebar ) {
				editor.openGeneralSidebar( 'edit-post/block' );
				return;
			}
		} catch ( e ) {}
		try {
			wp.data.dispatch( 'core/edit-post' ).openGeneralSidebar( 'edit-post/block' );
		} catch ( e ) {}
	}

	/* ------------------------------------------------------------------ */
	/* Campos                                                              */
	/* ------------------------------------------------------------------ */

	function ImageField( props ) {
		var value = props.value || '';
		var picker = el(
			be.MediaUploadCheck,
			{
				fallback: el( c.TextControl, {
					label: props.field.label,
					value: value,
					type: 'url',
					placeholder: 'https://…',
					onChange: props.onChange,
					__nextHasNoMarginBottom: true,
				} ),
			},
			el( be.MediaUpload, {
				allowedTypes: [ 'image' ],
				onSelect: function ( media ) {
					props.onChange( media && media.url ? media.url : '' );
				},
				render: function ( o ) {
					return el(
						'div',
						{ className: 'impulsa-image' },
						value ? el( 'img', { src: value, alt: '', onClick: o.open } ) : null,
						el(
							'div',
							{ className: 'impulsa-image__actions' },
							el( c.Button, { variant: 'secondary', onClick: o.open }, value ? __( 'Cambiar imagen', 'impulsa' ) : __( 'Elegir imagen', 'impulsa' ) ),
							value ? el( c.Button, { variant: 'link', isDestructive: true, onClick: function () { props.onChange( '' ); } }, __( 'Quitar', 'impulsa' ) ) : null
						)
					);
				},
			} )
		);
		return el( c.BaseControl, { label: props.field.label, help: props.field.help, __nextHasNoMarginBottom: true }, picker );
	}

	function Field( props ) {
		var f = props.field;
		var v = props.value;
		var set = props.onChange;
		var common = { label: f.label, help: f.help, __nextHasNoMarginBottom: true };

		switch ( f.type ) {
			case 'textarea':
				return el( c.TextareaControl, Object.assign( {}, common, { value: v || '', rows: 3, onChange: set } ) );
			case 'lines':
				return el( c.TextareaControl, Object.assign( {}, common, { value: v || '', rows: 6, onChange: set, help: f.help || __( 'Un elemento por línea.', 'impulsa' ) } ) );
			case 'toggle':
				return el( c.ToggleControl, Object.assign( {}, common, { checked: !! v, onChange: set } ) );
			case 'number':
				return el( c.RangeControl, Object.assign( {}, common, { value: Number( v ) || f.min || 1, min: f.min || 1, max: f.max || 12, onChange: function ( n ) { set( Number( n ) || f.min || 1 ); } } ) );
			case 'select':
				return el( c.SelectControl, Object.assign( {}, common, {
					value: v,
					options: Object.keys( f.options ).map( function ( key ) {
						return { value: key, label: f.options[ key ] };
					} ),
					onChange: set,
					__next40pxDefaultSize: true,
				} ) );
			case 'image':
				return el( ImageField, props );
			case 'repeater':
				return el( Repeater, props );
			case 'url':
				return el( c.TextControl, Object.assign( {}, common, { value: v || '', type: 'text', placeholder: __( 'https://… o #seccion', 'impulsa' ), onChange: set, __next40pxDefaultSize: true } ) );
		}
		return el( c.TextControl, Object.assign( {}, common, { value: v || '', onChange: set, __next40pxDefaultSize: true } ) );
	}

	/* Lista de elementos: añadir, abrir, ordenar, duplicar y quitar. */
	function Repeater( props ) {
		var f = props.field;
		var items = Array.isArray( props.value ) ? props.value : [];
		var state = useState( -1 );
		var open = state[ 0 ];
		var setOpen = state[ 1 ];

		function commit( next ) {
			props.onChange( next );
		}
		function update( i, key, value ) {
			var next = items.slice();
			next[ i ] = Object.assign( {}, next[ i ] );
			next[ i ][ key ] = value;
			commit( next );
		}
		function move( i, dir ) {
			var j = i + dir;
			if ( j < 0 || j >= items.length ) {
				return;
			}
			var next = items.slice();
			var tmp = next[ i ];
			next[ i ] = next[ j ];
			next[ j ] = tmp;
			commit( next );
			if ( open === i ) {
				setOpen( j );
			} else if ( open === j ) {
				setOpen( i );
			}
		}
		function duplicate( i ) {
			var next = items.slice();
			next.splice( i + 1, 0, Object.assign( {}, items[ i ] ) );
			commit( next );
			setOpen( i + 1 );
		}
		function remove( i ) {
			// eslint-disable-next-line no-alert
			if ( ! window.confirm( __( '¿Quitar este elemento?', 'impulsa' ) ) ) {
				return;
			}
			var next = items.slice();
			next.splice( i, 1 );
			commit( next );
			setOpen( -1 );
		}
		function add() {
			commit( items.concat( [ blankItem( f ) ] ) );
			setOpen( items.length );
		}
		function label( item, i ) {
			var text = f.item_label && item[ f.item_label ] ? String( item[ f.item_label ] ) : '';
			return text || __( 'Elemento', 'impulsa' ) + ' ' + ( i + 1 );
		}

		return el(
			'div',
			{ className: 'impulsa-repeater' },
			el( 'p', { className: 'impulsa-repeater__title' }, f.label, el( 'span', null, items.length ) ),
			items.length ? null : el( 'p', { className: 'impulsa-repeater__empty' }, __( 'Todavía no hay elementos.', 'impulsa' ) ),
			items.map( function ( item, i ) {
				var isOpen = open === i;
				return el(
					'div',
					{ key: i, className: 'impulsa-repeater__item' + ( isOpen ? ' is-open' : '' ) },
					el(
						'div',
						{ className: 'impulsa-repeater__head' },
						el(
							'button',
							{
								type: 'button',
								className: 'impulsa-repeater__toggle',
								'aria-expanded': isOpen,
								onClick: function () {
									setOpen( isOpen ? -1 : i );
								},
							},
							el( 'span', { className: 'impulsa-repeater__num' }, i + 1 ),
							el( 'span', { className: 'impulsa-repeater__label' }, label( item, i ) )
						),
						el( c.Button, { icon: 'arrow-up-alt2', label: __( 'Subir', 'impulsa' ), size: 'small', disabled: 0 === i, onClick: function () { move( i, -1 ); } } ),
						el( c.Button, { icon: 'arrow-down-alt2', label: __( 'Bajar', 'impulsa' ), size: 'small', disabled: i === items.length - 1, onClick: function () { move( i, 1 ); } } ),
						el( c.Button, { icon: 'admin-page', label: __( 'Duplicar', 'impulsa' ), size: 'small', onClick: function () { duplicate( i ); } } ),
						el( c.Button, { icon: 'trash', label: __( 'Quitar', 'impulsa' ), size: 'small', isDestructive: true, onClick: function () { remove( i ); } } )
					),
					isOpen
						? el(
							'div',
							{ className: 'impulsa-repeater__body' },
							Object.keys( f.fields ).map( function ( key ) {
								return el( Field, {
									key: key,
									field: f.fields[ key ],
									value: item[ key ],
									onChange: function ( value ) {
										update( i, key, value );
									},
								} );
							} )
						)
						: null
				);
			} ),
			el( c.Button, { variant: 'secondary', icon: 'plus', className: 'impulsa-repeater__add', onClick: add }, f.add || __( 'Añadir', 'impulsa' ) )
		);
	}

	/* Paneles del lateral, agrupando campos por "panel". */
	function Panels( props ) {
		var fields = props.fields;
		var attributes = props.attributes;
		var groups = [];
		var index = {};
		Object.keys( fields ).forEach( function ( key ) {
			var field = fields[ key ];
			var panel = field.panel || __( 'Contenido', 'impulsa' );
			if ( ! ( panel in index ) ) {
				index[ panel ] = groups.length;
				groups.push( { title: panel, keys: [] } );
			}
			groups[ index[ panel ] ].keys.push( key );
		} );

		return groups.map( function ( group, g ) {
			var visible = group.keys.filter( function ( key ) {
				return isVisible( fields[ key ], attributes );
			} );
			if ( ! visible.length ) {
				return null;
			}
			return el(
				c.PanelBody,
				{ key: group.title, title: group.title, initialOpen: g < 2 },
				props.extra && 0 === g ? props.extra : null,
				visible.map( function ( key ) {
					return el(
						'div',
						{ key: key, className: 'impulsa-field' },
						el( Field, {
							field: fields[ key ],
							value: attributes[ key ],
							onChange: function ( value ) {
								var patch = {};
								patch[ key ] = value;
								props.setAttributes( patch );
							},
						} )
					);
				} )
			);
		} );
	}

	/* Aviso para Proyectos/Testimonios en modo automático. */
	function sourceNote( name, attributes ) {
		if ( 'auto' !== attributes.source ) {
			return null;
		}
		var url = 'proyectos' === name ? config.proyectosUrl : config.testimoniosUrl;
		var what = 'proyectos' === name ? __( 'Proyectos', 'impulsa' ) : __( 'Testimonios', 'impulsa' );
		return el(
			c.Notice,
			{ status: 'info', isDismissible: false, className: 'impulsa-note' },
			__( 'Se muestran los publicados en el menú', 'impulsa' ) + ' “' + what + '”. ',
			el( 'a', { href: url, target: '_blank', rel: 'noopener' }, __( 'Añadir, editar o quitar allí', 'impulsa' ) ),
			'. ' + __( 'Si prefieres escribirlos aquí, cambia “Origen del contenido”.', 'impulsa' )
		);
	}

	/* ------------------------------------------------------------------ */
	/* Registro de bloques                                                 */
	/* ------------------------------------------------------------------ */

	var bgClass = { paper: '', mist: 'section--mist', primary: 'section--primary', ink: 'section--ink' };

	Object.keys( config.blocks ).forEach( function ( key ) {
		var def = config.blocks[ key ];
		var name = 'impulsa/' + key;

		function Inspector( props ) {
			var extra = 'testimonios' === key ? sourceNote( key, props.attributes ) : null;
			if ( 'proyectos' === key ) {
				extra = el(
					c.Notice,
					{ status: 'info', isDismissible: false, className: 'impulsa-note' },
					__( 'Las tarjetas salen del bloque Clúster que hay dentro de esta sección: haz clic en las tarjetas para elegir la fuente (todos los proyectos, algunos proyectos, páginas hijas…). Cada proyecto es una página con su imagen destacada; ', 'impulsa' ),
					el( 'a', { href: config.proyectosUrl, target: '_blank', rel: 'noopener' }, __( 'créalos o edítalos en el menú Proyectos', 'impulsa' ) ),
					'.'
				);
			}
			return el(
				Fragment,
				null,
				el(
					be.BlockControls,
					{ group: 'other' },
					el( c.ToolbarButton, { icon: 'edit', label: __( 'Editar contenido de la sección', 'impulsa' ), onClick: openSidebar }, __( 'Editar contenido', 'impulsa' ) )
				),
				el( be.InspectorControls, null, el( Panels, { fields: def.fields, attributes: props.attributes, setAttributes: props.setAttributes, extra: extra } ) )
			);
		}

		function Hint( props ) {
			if ( ! props.isSelected ) {
				return null;
			}
			return el(
				'button',
				{ type: 'button', className: 'impulsa-hint', onClick: openSidebar },
				__( 'Los textos y elementos de esta sección se editan en el panel derecho → Bloque', 'impulsa' )
			);
		}

		var edit;
		var save;

		if ( def.inner ) {
			var inner = def.inner;
			var innerOptions = inner.template
				? { template: inner.template, templateLock: inner.templateLock || false, allowedBlocks: inner.allowedBlocks }
				: { template: [ [ 'core/paragraph', { placeholder: __( 'Escribe aquí o pulsa “/” para añadir bloques: imagen, columnas, video, botones…', 'impulsa' ) } ] ] };
			edit = function ( props ) {
				var a = props.attributes;
				var blockProps = be.useBlockProps( {
					className: [ 'section', 'seccion' === key ? 'section--free' : '', 'impulsa-block', bgClass[ a.bg ] || '' ].join( ' ' ),
				} );
				var innerProps = be.useInnerBlocksProps( { className: inner.class || 'free-content' }, innerOptions );
				return el(
					Fragment,
					null,
					el( Inspector, props ),
					el(
						'section',
						blockProps,
						el(
							'div',
							{ className: 'wrap' },
							a.title || a.text
								? el(
									'div',
									{ className: 'section-head' },
									a.title ? el( 'h2', null, a.title ) : el( 'span' ),
									a.text ? el( 'p', { className: 'lead' }, a.text ) : null
								)
								: null,
							el( 'div', innerProps ),
							a.btn_text ? el( 'p', { className: 'cases-more' }, el( 'span', { className: 'btn btn--primary' }, a.btn_text ) ) : null
						)
					)
				);
			};
			save = function () {
				return el( be.InnerBlocks.Content );
			};
		} else {
			edit = function ( props ) {
				var blockProps = be.useBlockProps( { className: 'impulsa-block-preview' } );
				return el(
					Fragment,
					null,
					el( Inspector, props ),
					el(
						'div',
						blockProps,
						el( Hint, props ),
						el(
							c.Disabled,
							null,
							el( ServerSideRender, {
								block: name,
								attributes: props.attributes,
								httpMethod: 'POST',
								EmptyResponsePlaceholder: function () {
									return el( c.Placeholder, {
										icon: def.icon,
										label: def.title,
										instructions: __( 'Esta sección está vacía. Complétala en el panel derecho → Bloque.', 'impulsa' ),
									} );
								},
							} )
						)
					)
				);
			};
			save = function () {
				return null;
			};
		}

		wp.blocks.registerBlockType( name, {
			apiVersion: 3,
			title: def.title,
			description: def.description,
			icon: def.icon,
			category: 'impulsa',
			attributes: def.attributes,
			supports: { align: [ 'full' ], html: false, customClassName: false, className: false },
			example: { attributes: {} },
			edit: edit,
			save: save,
		} );
	} );

	/* Bienvenida tras crear la portada editable. */
	if ( window.location.search.indexOf( 'impulsa-welcome=1' ) !== -1 && wp.data ) {
		wp.domReady( function () {
			wp.data.dispatch( 'core/notices' ).createNotice(
				'info',
				__( 'Tu portada ya está hecha con secciones. Haz clic en una para editar sus textos y elementos en el panel derecho. Usa “+” › Secciones Impulsa para añadir más; las flechas de la barra para moverlas; ⋮ › Eliminar para quitarlas.', 'impulsa' ),
				{ isDismissible: true }
			);
		} );
	}
}( window.wp ) );
