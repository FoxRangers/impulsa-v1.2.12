<?php
/**
 * Asistente "Portada editable": crea la página de inicio hecha con secciones (bloques)
 * y convierte los proyectos y testimonios de ejemplo en contenido real que se puede
 * editar o borrar desde el escritorio.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿La portada actual ya está hecha con secciones?
 *
 * @return bool
 */
function impulsa_front_uses_sections() {
	return 'page' === get_option( 'show_on_front' ) && impulsa_has_sections( (int) get_option( 'page_on_front' ) );
}

/**
 * Página en Apariencia.
 */
function impulsa_setup_menu() {
	add_theme_page(
		__( 'Portada editable', 'impulsa' ),
		__( 'Portada editable', 'impulsa' ),
		'edit_theme_options',
		'impulsa-portada',
		'impulsa_setup_page'
	);
}
add_action( 'admin_menu', 'impulsa_setup_menu' );

/**
 * Contenido de la página del asistente.
 */
function impulsa_setup_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$front    = (int) get_option( 'page_on_front' );
	$done     = impulsa_front_uses_sections();
	$projects = (int) wp_count_posts( 'proyecto' )->publish;
	$quotes   = (int) wp_count_posts( 'testimonio' )->publish;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Portada editable', 'impulsa' ); ?></h1>

		<?php if ( isset( $_GET['impulsa-done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Listo. Tu portada ya está hecha con secciones editables.', 'impulsa' ); ?></p></div>
		<?php endif; ?>

		<?php if ( $done ) : ?>
			<p style="font-size:15px;max-width:720px"><?php esc_html_e( 'Tu portada ya usa secciones. Ábrela en el editor para cambiar textos, añadir o quitar secciones y elementos, o moverlas de lugar.', 'impulsa' ); ?></p>
			<p>
				<a class="button button-primary button-hero" href="<?php echo esc_url( get_edit_post_link( $front ) ); ?>"><?php esc_html_e( 'Editar la portada', 'impulsa' ); ?></a>
				<a class="button button-hero" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ver el sitio', 'impulsa' ); ?></a>
			</p>
		<?php else : ?>
			<p style="font-size:15px;max-width:720px"><?php esc_html_e( 'Convierte la portada en una página hecha con secciones. Después podrás editarla como cualquier página: cambiar textos, añadir o quitar secciones y elementos (servicios, etapas, proyectos, cifras…), duplicarlas y moverlas de lugar.', 'impulsa' ); ?></p>
			<p style="max-width:720px"><?php esc_html_e( 'Se copian los textos que tienes ahora en Personalizar, así que la portada se verá igual que antes. No se borra nada.', 'impulsa' ); ?></p>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:2em;max-width:720px">
			<input type="hidden" name="action" value="impulsa_setup">
			<?php wp_nonce_field( 'impulsa_setup' ); ?>
			<?php if ( ! $done ) : ?>
				<input type="hidden" name="impulsa_front" value="1">
			<?php endif; ?>
			<h2><?php esc_html_e( 'Contenido de ejemplo como contenido real', 'impulsa' ); ?></h2>
			<p><?php esc_html_e( 'Mientras no haya proyectos ni testimonios publicados, la portada muestra ejemplos que no aparecen en ningún menú. Conviértelos en entradas reales para editarlos, añadirles fotos o borrarlos.', 'impulsa' ); ?></p>
			<p>
				<label>
					<input type="checkbox" name="impulsa_projects" value="1" <?php checked( 0 === $projects ); ?> <?php disabled( $projects > 0 ); ?>>
					<?php
					if ( $projects > 0 ) {
						/* translators: %d: número de proyectos. */
						echo esc_html( sprintf( _n( 'Ya tienes %d proyecto publicado.', 'Ya tienes %d proyectos publicados.', $projects, 'impulsa' ), $projects ) );
					} else {
						esc_html_e( 'Crear los 6 proyectos de ejemplo en el menú “Proyectos” (cada uno con su página e imagen destacada)', 'impulsa' );
					}
					?>
				</label>
			</p>
			<?php $impulsa_noimg = $projects > 0 ? impulsa_projects_without_image() : 0; ?>
			<?php if ( $impulsa_noimg ) : ?>
				<p>
					<label>
						<input type="checkbox" name="impulsa_images" value="1" checked>
						<?php
						/* translators: %d: número de proyectos. */
						echo esc_html( sprintf( _n( 'Poner una imagen de ejemplo (dibujo tipo plano) al proyecto que no tiene imagen destacada', 'Poner una imagen de ejemplo (dibujo tipo plano) a los %d proyectos que no tienen imagen destacada', $impulsa_noimg, 'impulsa' ), $impulsa_noimg ) );
						?>
					</label>
				</p>
			<?php endif; ?>
			<p>
				<label>
					<input type="checkbox" name="impulsa_quotes" value="1" <?php checked( 0 === $quotes ); ?> <?php disabled( $quotes > 0 ); ?>>
					<?php
					if ( $quotes > 0 ) {
						/* translators: %d: número de testimonios. */
						echo esc_html( sprintf( _n( 'Ya tienes %d testimonio publicado.', 'Ya tienes %d testimonios publicados.', $quotes, 'impulsa' ), $quotes ) );
					} else {
						esc_html_e( 'Crear los 4 testimonios de ejemplo en el menú “Testimonios”', 'impulsa' );
					}
					?>
				</label>
			</p>
			<?php if ( ! $done || 0 === $projects || 0 === $quotes || $impulsa_noimg ) : ?>
				<?php submit_button( $done ? __( 'Crear contenido', 'impulsa' ) : __( 'Crear portada editable', 'impulsa' ), 'primary large' ); ?>
			<?php endif; ?>
		</form>

		<h2 style="margin-top:2.5em"><?php esc_html_e( 'Cómo se edita', 'impulsa' ); ?></h2>
		<ol style="max-width:720px;font-size:14px">
			<li><?php esc_html_e( 'Haz clic en una sección para seleccionarla. Sus textos y elementos aparecen en el panel derecho (pestaña “Bloque”).', 'impulsa' ); ?></li>
			<li><?php esc_html_e( 'En las listas (columnas, etapas, proyectos, cifras…) usa “Añadir”, las flechas para ordenar, el icono de copia para duplicar y la papelera para quitar.', 'impulsa' ); ?></li>
			<li><?php esc_html_e( 'Para añadir una sección pulsa el “+” y busca en “Secciones Impulsa”. “Sección libre” admite cualquier bloque (texto, imágenes, columnas, video).', 'impulsa' ); ?></li>
			<li><?php esc_html_e( 'Para quitar o mover una sección usa la barra que aparece sobre ella (flechas, o ⋮ › Eliminar).', 'impulsa' ); ?></li>
			<li><?php esc_html_e( 'Proyectos: cada obra es una página (menú “Proyectos”) con imagen destacada, ficha y contenido. En la portada se muestran con el bloque Clúster: haz clic en las tarjetas para elegir cuáles (todos, algunos, o las subpáginas de una página “Proyectos”). El Clúster también se puede usar en cualquier página.', 'impulsa' ); ?></li>
		</ol>
	</div>
	<?php
}

/**
 * Procesa el asistente.
 */
function impulsa_setup_handle() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'impulsa' ) );
	}
	check_admin_referer( 'impulsa_setup' );

	if ( ! empty( $_POST['impulsa_projects'] ) && 0 === (int) wp_count_posts( 'proyecto' )->publish ) {
		impulsa_create_demo_projects();
	}
	if ( ! empty( $_POST['impulsa_quotes'] ) && 0 === (int) wp_count_posts( 'testimonio' )->publish ) {
		impulsa_create_demo_quotes();
	}
	if ( ! empty( $_POST['impulsa_images'] ) ) {
		impulsa_fill_project_images();
	}

	$redirect = admin_url( 'themes.php?page=impulsa-portada&impulsa-done=1' );

	if ( ! empty( $_POST['impulsa_front'] ) && ! impulsa_front_uses_sections() ) {
		$content = impulsa_home_blocks_markup( true, true );
		$front   = (int) get_option( 'page_on_front' );
		$page    = $front ? get_post( $front ) : null;

		if ( $page && 'page' === get_option( 'show_on_front' ) && '' === trim( $page->post_content ) ) {
			// La página de inicio actual está vacía: se rellena con las secciones.
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_content' => wp_slash( $content ),
				)
			);
			$page_id = $page->ID;
		} else {
			// Si tenía contenido propio, se conserva: se crea una página nueva.
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => __( 'Inicio', 'impulsa' ),
					'post_content' => wp_slash( $content ),
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) && $page && 'page' === get_option( 'show_on_front' ) && '' !== trim( $page->post_content ) ) {
				// El contenido propio que tenía la portada se copia al final, para no perderlo.
				wp_update_post(
					array(
						'ID'           => $page_id,
						'post_content' => wp_slash( $content . "\n\n" . $page->post_content ),
					)
				);
			}
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
			$redirect = add_query_arg( 'impulsa-welcome', '1', get_edit_post_link( $page_id, 'raw' ) );
		}
	}

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_impulsa_setup', 'impulsa_setup_handle' );

/**
 * Crea los proyectos de ejemplo como entradas reales.
 */
function impulsa_create_demo_projects() {
	$types = array_keys( impulsa_work_types() );
	foreach ( impulsa_demo_cases() as $i => $case ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'proyecto',
				'post_status'  => 'publish',
				'post_title'   => $case['title'],
				'menu_order'   => $i,
				'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Proyecto de ejemplo. Describe aquí la obra: alcance, plazo de ejecución, monto y resultados. Añade una imagen destacada con una foto de la obra terminada.', 'impulsa' ) . '</p><!-- /wp:paragraph -->',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$type = $types[ $case['art'] % count( $types ) ];
			update_post_meta( $id, '_impulsa_type', $type );
			update_post_meta( $id, '_impulsa_client', $case['client'] );
			update_post_meta( $id, '_impulsa_metric', $case['metric'] );
			$image = impulsa_demo_image( $type );
			if ( $image ) {
				set_post_thumbnail( $id, $image );
			}
		}
	}
}

/**
 * Imagen de ejemplo (dibujo tipo plano) en la biblioteca de medios, una por tipo de obra.
 *
 * @param string $type Tipo de obra.
 * @return int ID del adjunto o 0.
 */
function impulsa_demo_image( $type ) {
	$types = impulsa_work_types();
	if ( ! isset( $types[ $type ] ) ) {
		$type = 'edificacion';
	}
	$cache = (array) get_option( 'impulsa_demo_images', array() );
	if ( ! empty( $cache[ $type ] ) && get_post( $cache[ $type ] ) ) {
		return (int) $cache[ $type ];
	}
	$file = get_template_directory() . '/assets/demo/' . $type . '.jpg';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$upload = wp_upload_bits( 'impulsa-ejemplo-' . $type . '.jpg', null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			/* translators: %s: tipo de obra. */
			'post_title'     => sprintf( __( 'Imagen de ejemplo: %s', 'impulsa' ), $types[ $type ] ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $types[ $type ] );
	$cache[ $type ] = $id;
	update_option( 'impulsa_demo_images', $cache, false );
	return (int) $id;
}

/**
 * Pone una imagen de ejemplo a los proyectos publicados que no tienen imagen destacada.
 *
 * @return int Proyectos actualizados.
 */
function impulsa_fill_project_images() {
	$ids = get_posts(
		array(
			'post_type'      => 'proyecto',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);
	foreach ( $ids as $id ) {
		$type  = get_post_meta( $id, '_impulsa_type', true );
		$image = impulsa_demo_image( $type ? $type : 'edificacion' );
		if ( $image ) {
			set_post_thumbnail( $id, $image );
		}
	}
	return count( $ids );
}

/**
 * Proyectos publicados sin imagen destacada.
 *
 * @return int
 */
function impulsa_projects_without_image() {
	return count(
		get_posts(
			array(
				'post_type'      => 'proyecto',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_thumbnail_id',
						'compare' => 'NOT EXISTS',
					),
				),
			)
		)
	);
}

/**
 * Crea los testimonios de ejemplo como entradas reales.
 */
function impulsa_create_demo_quotes() {
	foreach ( impulsa_demo_quotes() as $i => $q ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'testimonio',
				'post_status'  => 'publish',
				'post_title'   => $q['name'],
				'menu_order'   => $i,
				'post_content' => $q['quote'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_impulsa_role', $q['role'] );
		}
	}
}

/**
 * Aviso en el escritorio hasta que la portada use secciones.
 */
function impulsa_setup_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) || impulsa_front_uses_sections() ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'edit-proyecto', 'edit-page' ), true ) ) {
		return;
	}
	if ( get_user_meta( get_current_user_id(), 'impulsa_notice_dismissed', true ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a> <a class="button-link" href="%5$s">%6$s</a></p></div>',
		esc_html__( 'Impulsa:', 'impulsa' ),
		esc_html__( 'convierte la portada en secciones que puedes editar, añadir, quitar y reordenar desde el editor.', 'impulsa' ),
		esc_url( admin_url( 'themes.php?page=impulsa-portada' ) ),
		esc_html__( 'Configurar portada editable', 'impulsa' ),
		esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=impulsa_dismiss' ), 'impulsa_dismiss' ) ),
		esc_html__( 'Ahora no', 'impulsa' )
	);
}
add_action( 'admin_notices', 'impulsa_setup_notice' );

/**
 * Oculta el aviso para este usuario.
 */
function impulsa_setup_dismiss() {
	check_admin_referer( 'impulsa_dismiss' );
	update_user_meta( get_current_user_id(), 'impulsa_notice_dismissed', 1 );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
}
add_action( 'admin_post_impulsa_dismiss', 'impulsa_setup_dismiss' );

/**
 * En el Personalizador, si la portada ya usa secciones, quita los paneles de secciones
 * (se editan en la página) y deja una nota con el enlace al editor.
 *
 * @param WP_Customize_Manager $wp_customize Gestor.
 */
function impulsa_customize_sections_note( $wp_customize ) {
	if ( ! impulsa_front_uses_sections() ) {
		return;
	}
	foreach ( array( 'impulsa_hero', 'impulsa_services', 'impulsa_process', 'impulsa_cases', 'impulsa_needs', 'impulsa_quotes', 'impulsa_clients', 'impulsa_career' ) as $section ) {
		$wp_customize->remove_section( $section );
	}
	$panel              = $wp_customize->get_panel( 'impulsa_panel' );
	$panel->description = sprintf(
		/* translators: %s: enlace al editor de la portada. */
		__( 'Tu portada está hecha con secciones: sus textos, elementos y orden se editan en la propia página (%s). Aquí quedan los colores, la cabecera, la banda final y el pie.', 'impulsa' ),
		'<a href="' . esc_url( get_edit_post_link( (int) get_option( 'page_on_front' ) ) ) . '" target="_top">' . esc_html__( 'Editar la portada', 'impulsa' ) . '</a>'
	);
}
add_action( 'customize_register', 'impulsa_customize_sections_note', 20 );

/**
 * Botón "Editar portada" en la barra de administración al ver la portada.
 *
 * @param WP_Admin_Bar $bar Barra.
 */
function impulsa_admin_bar_edit_home( $bar ) {
	if ( ! is_front_page() || ! impulsa_front_uses_sections() || ! current_user_can( 'edit_page', (int) get_option( 'page_on_front' ) ) ) {
		return;
	}
	$node = $bar->get_node( 'edit' );
	if ( $node ) {
		$node->title = __( 'Editar portada (secciones)', 'impulsa' );
		$bar->add_node( (array) $node );
	}
}
add_action( 'admin_bar_menu', 'impulsa_admin_bar_edit_home', 90 );

/**
 * Migración 1.2: las secciones «Proyectos» guardadas con la versión 1.1 (sin Clúster y en modo
 * automático) pasan a contener un bloque Clúster con todos los proyectos.
 */
function impulsa_migrate_projects_to_cluster() {
	if ( version_compare( (string) get_option( 'impulsa_db_version', '1.1.0' ), '1.2.0', '>=' ) ) {
		return;
	}
	$pages = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			's'              => 'wp:impulsa/proyectos',
			'search_columns' => array( 'post_content' ),
		)
	);
	foreach ( $pages as $page ) {
		if ( false === strpos( $page->post_content, 'wp:impulsa/proyectos' ) ) {
			continue;
		}
		$changed = false;
		$blocks  = parse_blocks( $page->post_content );
		foreach ( $blocks as &$block ) {
			if ( 'impulsa/proyectos' !== $block['blockName'] || ! empty( $block['innerBlocks'] ) ) {
				continue;
			}
			$attrs = $block['attrs'];
			if ( isset( $attrs['source'] ) && 'manual' === $attrs['source'] ) {
				continue; // Lista escrita a mano: se sigue mostrando como antes.
			}
			$cluster = array(
				'display'   => 'proyecto-all',
				'rows'      => isset( $attrs['count'] ) ? max( 1, (int) $attrs['count'] ) : 6,
				'columns'   => 3,
				'orderby'   => 'menu_order_asc',
				'edit_mode' => false,
			);
			unset( $attrs['source'], $attrs['count'], $attrs['items'] );
			$block['attrs']        = $attrs;
			$block['innerBlocks']  = array(
				array(
					'blockName'    => 'orbital/cluster',
					'attrs'        => $cluster,
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				),
			);
			$block['innerHTML']    = '';
			$block['innerContent'] = array( null );
			$changed               = true;
		}
		unset( $block );
		if ( $changed ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_content' => wp_slash( serialize_blocks( $blocks ) ),
				)
			);
		}
	}
	update_option( 'impulsa_db_version', '1.2.0' );
}
add_action( 'init', 'impulsa_migrate_projects_to_cluster', 30 );
