<?php
/**
 * Valores por defecto y contenido de demostración.
 *
 * Todo el texto es de ejemplo: cámbialo desde Apariencia › Personalizar › Opciones de Impulsa.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto de las opciones del tema.
 *
 * @return array
 */
function impulsa_defaults() {
	$defaults = array(
		// Colores.
		'color_primary'    => '#12314f',
		'color_accent'     => '#f47b20',

		// Cabecera.
		'header_cta_text'  => __( 'Solicita una cotización', 'impulsa' ),
		'header_cta_url'   => '#contacto',

		// Hero.
		'hero_kicker'      => __( 'Ingeniería civil y construcción', 'impulsa' ),
		'hero_title'       => __( 'Diseñamos, calculamos y construimos tu obra', 'impulsa' ),
		'hero_text'        => __( 'Edificaciones, obras viales, saneamiento y estructuras: desde el estudio de suelos y el expediente técnico hasta la entrega y liquidación de obra.', 'impulsa' ),
		'hero_btn1_text'   => __( 'Solicita una cotización', 'impulsa' ),
		'hero_btn1_url'    => '#contacto',
		'hero_btn2_text'   => __( 'Ver proyectos ejecutados', 'impulsa' ),
		'hero_btn2_url'    => '#proyectos',
		'plan_project'     => __( 'Edificio multifamiliar de 4 pisos', 'impulsa' ),
		'plan_sheet'       => 'E-01',
		'plan_scale'       => '1:100',
		'plan_height'      => '12.60',
		'plan_span'        => '6.00',
		'hero_logos_label' => __( 'Entidades y empresas que confían en nosotros', 'impulsa' ),

		// Servicios.
		'services_show'    => true,
		'services_title'   => __( 'Ingeniería y construcción en todas las etapas', 'impulsa' ),
		'services_text'    => __( 'Un solo equipo para estudiar, diseñar, ejecutar y supervisar. Menos intermediarios, plazos claros y responsabilidad técnica de principio a fin.', 'impulsa' ),

		// Proceso.
		'process_show'     => true,
		'process_title'    => __( 'Cómo trabajamos una obra', 'impulsa' ),
		'process_text'     => __( 'Cada proyecto sigue las mismas cuatro etapas, con entregables firmados por ingenieros colegiados en cada una.', 'impulsa' ),

		// Proyectos.
		'cases_show'       => true,
		'cases_title'      => __( 'Proyectos ejecutados', 'impulsa' ),
		'cases_text'       => __( 'Obras públicas y privadas entregadas en plazo, con control de calidad y seguridad en cada partida.', 'impulsa' ),
		'cases_count'      => 5,
		'cases_btn_text'   => __( 'Ver todos los proyectos', 'impulsa' ),

		// Necesidades.
		'needs_show'       => true,
		'needs_title'      => __( '¿Qué necesita tu proyecto?', 'impulsa' ),
		'needs_text'       => __( 'Elige la situación que más se parece a la tuya y te explicamos cómo la resolvemos.', 'impulsa' ),
		'needs_list'       => implode(
			"\n",
			array(
				__( 'Tengo un terreno y quiero construir mi vivienda o edificio | Diseño y construcción | #', 'impulsa' ),
				__( 'Necesito un expediente técnico para una entidad pública | Expedientes técnicos | #', 'impulsa' ),
				__( 'Debo controlar una obra que ya está en ejecución | Supervisión de obra | #', 'impulsa' ),
				__( 'Quiero conocer el terreno antes de diseñar la cimentación | Estudio de mecánica de suelos | #', 'impulsa' ),
				__( 'Necesito metrar, presupuestar o valorizar una obra | Metrados y presupuestos | #', 'impulsa' ),
				__( 'Quiero ampliar o reforzar una estructura existente | Evaluación estructural | #', 'impulsa' ),
			)
		),

		// Testimonios.
		'quotes_show'      => true,
		'quotes_title'     => __( 'Lo que dicen nuestros clientes', 'impulsa' ),

		// Clientes.
		'clients_show'     => true,
		'clients_title'    => __( 'Entidades y empresas con las que trabajamos', 'impulsa' ),
		'clients_list'     => "Inmobiliaria Andes\nAgroexport Valle\nConstructora Pacífico\nMunicipalidad Ejemplo\nMinera Ejemplo\nColegio San Ejemplo\nCooperativa Agraria\nHotel Las Dunas\nLogística Sur\nClínica Santa Ejemplo\nCentro Comercial Plaza\nJunta de Usuarios de Riego",

		// Empleo.
		'career_show'      => true,
		'career_title'     => __( 'Trabaja con nosotros', 'impulsa' ),
		'career_text'      => __( 'Buscamos ingenieros, técnicos y personal de obra que quieran crecer en proyectos exigentes.', 'impulsa' ),
		'career_perks'     => implode(
			"\n",
			array(
				__( 'Obras públicas y privadas de distintas escalas', 'impulsa' ),
				__( 'Capacitación en seguridad, metrados y software BIM', 'impulsa' ),
				__( 'Línea de carrera de asistente a residente de obra', 'impulsa' ),
			)
		),
		'career_btn_text'  => __( 'Ver convocatorias', 'impulsa' ),
		'career_btn_url'   => '#',
		'career_image'     => '',

		// Banda final.
		'cta_show'         => true,
		'cta_title'        => __( '¿Tienes un proyecto en mente? Cuéntanos.', 'impulsa' ),
		'cta_btn_text'     => __( 'Solicita una cotización', 'impulsa' ),
		'cta_btn_url'      => '#contacto',

		// Enlaces: all, content, cards, none.
		'links_new_tab'    => 'all',

		// Pie.
		'footer_address'   => __( 'Av. Ejemplo 123, oficina 4, Tu ciudad', 'impulsa' ),
		'footer_email'     => 'contacto@tuempresa.com',
		'footer_phone'     => '+00 000 000 000',
		'footer_about'     => __( 'Empresa de ingeniería civil y construcción: edificaciones, obras viales, saneamiento, estructuras y supervisión de obra.', 'impulsa' ),
		'footer_tagline'   => __( 'Ingeniería civil y construcción', 'impulsa' ),
		'social_linkedin'  => '#',
		'social_instagram' => '',
		'social_facebook'  => '#',
		'social_x'         => '',
		'social_youtube'   => '#',
		'footer_copy'      => '',
	);

	foreach ( impulsa_default_services() as $i => $service ) {
		$n                                = $i + 1;
		$defaults[ "service_{$n}_title" ] = $service['title'];
		$defaults[ "service_{$n}_url" ]   = '#';
		$defaults[ "service_{$n}_items" ] = implode( "\n", $service['items'] );
	}

	foreach ( impulsa_default_process() as $i => $step ) {
		$n                                = $i + 1;
		$defaults[ "process_{$n}_title" ] = $step['title'];
		$defaults[ "process_{$n}_text" ]  = $step['text'];
	}

	return apply_filters( 'impulsa_defaults', $defaults );
}

/**
 * Columnas de servicios por defecto.
 *
 * @return array
 */
function impulsa_default_services() {
	return array(
		array(
			'title' => __( 'Edificaciones', 'impulsa' ),
			'items' => array( __( 'Viviendas y multifamiliares', 'impulsa' ), __( 'Locales comerciales', 'impulsa' ), __( 'Naves industriales', 'impulsa' ), __( 'Colegios y centros de salud', 'impulsa' ), __( 'Ampliaciones y remodelaciones', 'impulsa' ) ),
		),
		array(
			'title' => __( 'Obras viales', 'impulsa' ),
			'items' => array( __( 'Pavimentos rígidos y flexibles', 'impulsa' ), __( 'Veredas y sardineles', 'impulsa' ), __( 'Caminos vecinales', 'impulsa' ), __( 'Obras de arte y drenaje', 'impulsa' ), __( 'Señalización vial', 'impulsa' ) ),
		),
		array(
			'title' => __( 'Saneamiento', 'impulsa' ),
			'items' => array( __( 'Redes de agua potable', 'impulsa' ), __( 'Alcantarillado', 'impulsa' ), __( 'Reservorios', 'impulsa' ), __( 'Plantas de tratamiento', 'impulsa' ), __( 'Canales de riego', 'impulsa' ) ),
		),
		array(
			'title' => __( 'Estructuras', 'impulsa' ),
			'items' => array( __( 'Diseño sismorresistente', 'impulsa' ), __( 'Concreto armado', 'impulsa' ), __( 'Estructuras metálicas', 'impulsa' ), __( 'Muros de contención', 'impulsa' ), __( 'Reforzamiento estructural', 'impulsa' ) ),
		),
		array(
			'title' => __( 'Consultoría', 'impulsa' ),
			'items' => array( __( 'Expedientes técnicos', 'impulsa' ), __( 'Supervisión de obra', 'impulsa' ), __( 'Estudios de suelos y topografía', 'impulsa' ), __( 'Metrados y presupuestos', 'impulsa' ), __( 'Valorizaciones y liquidaciones', 'impulsa' ) ),
		),
	);
}

/**
 * Etapas del proceso (son una secuencia real, por eso van numeradas).
 *
 * @return array
 */
function impulsa_default_process() {
	return array(
		array(
			'title' => __( 'Estudios previos', 'impulsa' ),
			'text'  => __( 'Levantamiento topográfico, estudio de mecánica de suelos y visita técnica al terreno.', 'impulsa' ),
		),
		array(
			'title' => __( 'Diseño y expediente', 'impulsa' ),
			'text'  => __( 'Arquitectura, cálculo estructural, instalaciones, metrados, presupuesto y cronograma.', 'impulsa' ),
		),
		array(
			'title' => __( 'Ejecución de obra', 'impulsa' ),
			'text'  => __( 'Residencia de obra, control de calidad, seguridad y valorizaciones mensuales.', 'impulsa' ),
		),
		array(
			'title' => __( 'Entrega y liquidación', 'impulsa' ),
			'text'  => __( 'Pruebas, planos de replanteo, conformidad de obra y liquidación técnica y financiera.', 'impulsa' ),
		),
	);
}

/**
 * Proyectos de demostración (se muestran si aún no has publicado ninguno).
 *
 * @return array
 */
function impulsa_demo_cases() {
	return array(
		array( 'metric' => '8.4 km', 'art' => 2, 'client' => __( 'Pavimentación urbana, obra pública', 'impulsa' ), 'title' => __( 'Pavimento rígido, veredas y drenaje pluvial en 32 cuadras', 'impulsa' ) ),
		array( 'metric' => '4 pisos', 'art' => 0, 'client' => __( 'Edificio multifamiliar, obra privada', 'impulsa' ), 'title' => __( 'Diseño estructural y construcción de 16 departamentos', 'impulsa' ) ),
		array( 'metric' => '1,200 m³', 'art' => 3, 'client' => __( 'Saneamiento, obra pública', 'impulsa' ), 'title' => __( 'Reservorio apoyado y red de agua potable para 900 familias', 'impulsa' ) ),
		array( 'metric' => '24 m', 'art' => 1, 'client' => __( 'Puente vehicular, obra pública', 'impulsa' ), 'title' => __( 'Puente de concreto armado sobre canal de riego', 'impulsa' ) ),
		array( 'metric' => '2,800 m²', 'art' => 0, 'client' => __( 'Nave industrial, obra privada', 'impulsa' ), 'title' => __( 'Almacén con estructura metálica y losa industrial', 'impulsa' ) ),
		array( 'metric' => '12 aulas', 'art' => 0, 'client' => __( 'Infraestructura educativa', 'impulsa' ), 'title' => __( 'Ampliación de colegio con módulos sismorresistentes', 'impulsa' ) ),
	);
}

/**
 * Testimonios de demostración.
 *
 * @return array
 */
function impulsa_demo_quotes() {
	return array(
		array( 'name' => 'Carlos Huamán', 'role' => __( 'Gerente, Inmobiliaria Andes', 'impulsa' ), 'quote' => __( 'Entregaron el edificio en el plazo pactado y con todos los planos de replanteo al día. Ya trabajamos con ellos el segundo proyecto.', 'impulsa' ) ),
		array( 'name' => 'Rosa Quispe', 'role' => __( 'Jefa de infraestructura, entidad pública', 'impulsa' ), 'quote' => __( 'El expediente técnico pasó la revisión sin observaciones de fondo. Metrados y presupuesto claros y bien sustentados.', 'impulsa' ) ),
		array( 'name' => 'Luis Paredes', 'role' => __( 'Propietario de vivienda', 'impulsa' ), 'quote' => __( 'Me explicaron cada etapa y cada valorización. Sabía en todo momento cuánto se había avanzado y cuánto faltaba.', 'impulsa' ) ),
		array( 'name' => 'Ana Torres', 'role' => __( 'Gerente de operaciones, Agroexport Valle', 'impulsa' ), 'quote' => __( 'La nave industrial se construyó sin detener nuestra operación. Orden, seguridad y comunicación constante.', 'impulsa' ) ),
	);
}
