<?php
/**
 * Thème MICHELAS : réglages, styles et création automatique des contenus.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MICHELAS_VERSION', '1.2.0' );

/** Valeurs par défaut des coordonnées (modifiables dans Apparence > Personnaliser). */
function michelas_defauts() {
	return array(
		'telephone' => '04 75 33 07 68',
		'adresse'   => '610 route du Pont de la Bique, 07100 Roiffieux',
		'societe'   => 'EURL MICHELAS YVES · SIRET 792 407 850 00025',
	);
}
function michelas_mod( $cle ) {
	$d = michelas_defauts();
	return get_theme_mod( 'michelas_' . $cle, $d[ $cle ] );
}

function michelas_menu_defaut() {
	return array(
		'entreprise'   => "L'entreprise",
		'savoir-faire' => 'Savoir-faire',
		'isolation'    => 'Isolation',
		'realisations' => 'Réalisations',
		'zone'         => 'Zone',
		'contact'      => 'Contact',
	);
}

/** Liens du menu sans <ul>/<li>, pour garder la mise en page d'origine. */
class Michelas_Walker_Liens extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$url = $item->url;
		// Lien « accueil#section » : sur l'accueil, on garde seulement #section pour défiler sans recharger.
		if ( false !== strpos( $url, '#' ) ) {
			list( $base, $ancre ) = explode( '#', $url, 2 );
			$accueil = untrailingslashit( home_url( '/' ) );
			$chemin  = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
			$b       = untrailingslashit( $base );
			if ( $base === '' || $b === $accueil || $b === $accueil . '/index.php' || ( $base[0] === '/' && $b === $chemin ) ) {
				$url = michelas_lien_ancre( $ancre );
			}
		}
		$output .= '<a href="' . esc_url( $url ) . '">' . esc_html( $item->title ) . "</a>\n";
	}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/** Lien vers une section de l'accueil : « #section » sur l'accueil, « adresse-du-site/#section » ailleurs. */
function michelas_lien_ancre( $ancre ) {
	return ( is_front_page() && ! get_query_var( 'michelas' ) ) ? '#' . $ancre : home_url( '/#' . $ancre );
}

function michelas_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	if ( $p && 'publish' === $p->post_status ) {
		return get_permalink( $p );
	}
	return add_query_arg( 'michelas', $slug, home_url( '/' ) );
}

function michelas_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return get_template_directory_uri() . '/assets/images/logo-michelas-blanc.png';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'principal' => 'Menu principal (en-tête)' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'michelas-polices', 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'michelas', get_stylesheet_uri(), array(), MICHELAS_VERSION );
	wp_enqueue_script( 'michelas-carrousel', get_template_directory_uri() . '/assets/js/carrousel.js', array(), MICHELAS_VERSION, true );
	wp_enqueue_script( 'michelas-menu', get_template_directory_uri() . '/assets/js/menu.js', array(), MICHELAS_VERSION, true );
	// Les styles globaux de WordPress modifient les polices et marges du thème.
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

add_action( 'wp_head', function () {
	$img = get_template_directory_uri() . '/assets/images/';
	echo '<link rel="icon" type="image/png" href="' . esc_url( $img . 'favicon.png' ) . "\">\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'apple-touch-icon.png' ) . "\">\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	if ( is_front_page() ) {
		$tel = '+33' . substr( preg_replace( '/\D/', '', michelas_mod( 'telephone' ) ), 1 );
		$data = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'RoofingContractor',
			'name'         => 'MICHELAS Charpente Couverture Zinguerie',
			'url'          => home_url( '/' ),
			'logo'         => $img . 'logo-michelas.png',
			'legalName'    => 'EURL MICHELAS YVES',
			'foundingDate' => '1994',
			'taxID'        => '79240785000025',
			'telephone'    => $tel,
			'address'      => array( '@type' => 'PostalAddress', 'streetAddress' => '610 route du Pont de la Bique', 'postalCode' => '07100', 'addressLocality' => 'Roiffieux', 'addressCountry' => 'FR' ),
			'openingHours' => 'Mo-Fr 09:00-12:00, Mo-Fr 14:00-18:00',
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 5 );

/** Apparence > Personnaliser > Coordonnées MICHELAS */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'michelas_coord', array( 'title' => 'Coordonnées MICHELAS', 'priority' => 30 ) );
	$libelles = array( 'telephone' => 'Téléphone (en-tête)', 'adresse' => 'Adresse (pied de page)', 'societe' => 'Société et SIRET (pied de page)' );
	foreach ( michelas_defauts() as $cle => $val ) {
		$wp_customize->add_setting( 'michelas_' . $cle, array( 'default' => $val, 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'michelas_' . $cle, array( 'label' => $libelles[ $cle ], 'section' => 'michelas_coord', 'type' => 'text' ) );
	}
} );

/* ------------------------------------------------------------------
 * Installation des contenus à l'activation du thème
 * ------------------------------------------------------------------ */

/** Importe une image du thème dans la médiathèque (une seule fois) et renvoie son URL. */
function michelas_importer_image( $fichier ) {
	$deja = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'meta_key'    => '_michelas_source',
		'meta_value'  => $fichier,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	if ( $deja ) {
		return wp_get_attachment_url( $deja[0] );
	}
	$source = get_template_directory() . '/assets/images/' . $fichier;
	if ( ! file_exists( $source ) ) {
		return get_template_directory_uri() . '/assets/images/' . $fichier;
	}
	$envoi = wp_upload_bits( $fichier, null, file_get_contents( $source ) );
	if ( ! empty( $envoi['error'] ) ) {
		return get_template_directory_uri() . '/assets/images/' . $fichier;
	}
	$type = wp_check_filetype( $envoi['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => preg_replace( '/\.[^.]+$/', '', $fichier ),
		'post_status'    => 'inherit',
	), $envoi['file'] );
	if ( is_wp_error( $id ) || ! $id ) {
		return get_template_directory_uri() . '/assets/images/' . $fichier;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $envoi['file'] ) );
	update_post_meta( $id, '_michelas_source', $fichier );
	return wp_get_attachment_url( $id );
}

function michelas_preparer_contenu( $fichier, $urls ) {
	$html = file_get_contents( get_template_directory() . '/contenus/' . $fichier );
	$html = preg_replace_callback( '/\{\{IMG:([^}]+)\}\}/', function ( $m ) {
		return esc_url( michelas_importer_image( $m[1] ) );
	}, $html );
	foreach ( $urls as $cle => $url ) {
		$html = str_replace( '{{URL:' . $cle . '}}', esc_url( $url ), $html );
	}
	return $html;
}

function michelas_installer_contenus( $remplacer = false ) {
	if ( ! is_bool( $remplacer ) ) {
		$remplacer = false; // after_switch_theme passe le nom de l'ancien thème.
	}
	if ( get_option( 'michelas_contenus_installes' ) ) {
		return;
	}
	@set_time_limit( 300 );

	$pages = michelas_pages_theme();
	$ids   = array();
	foreach ( $pages as $slug => $p ) {
		$existante = get_page_by_path( $slug );
		if ( $existante && 'publish' !== $existante->post_status ) {
			wp_update_post( array( 'ID' => $existante->ID, 'post_status' => 'publish' ) );
		}
		$ids[ $slug ] = $existante ? $existante->ID : wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $p[0],
			'post_name'   => $slug,
		) );
	}
	$urls = array(
		'accueil'    => home_url( '/' ),
		'formulaire' => get_permalink( $ids['demande-de-devis'] ),
		'mentions'   => get_permalink( $ids['mentions-legales'] ),
	);

	// Le contenu contient un iframe (formulaire Google) et du SVG : on évite le filtrage HTML.
	kses_remove_filters();
	foreach ( $pages as $slug => $p ) {
		$page = get_post( $ids[ $slug ] );
		if ( $page && ( $remplacer || trim( $page->post_content ) === '' ) ) {
			wp_update_post( array( 'ID' => $ids[ $slug ], 'post_content' => wp_slash( michelas_preparer_contenu( $p[1], $urls ) ) ) );
		}
		update_post_meta( $ids[ $slug ], '_michelas_classe', $p[2] );
	}
	kses_init_filters();

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['accueil'] );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}
	if ( ! get_theme_mod( 'custom_logo' ) ) {
		// Logo de l'en-tête, remplaçable dans Apparence > Personnaliser > Identité du site.
		$logo = michelas_importer_image( 'logo-michelas-blanc.png' );
		$id   = attachment_url_to_postid( $logo );
		if ( $id ) {
			set_theme_mod( 'custom_logo', $id );
		}
	}
	update_option( 'michelas_contenus_installes', MICHELAS_VERSION );
}
add_action( 'after_switch_theme', 'michelas_installer_contenus' );

/* ------------------------------------------------------------------
 * Contenus intégrés au thème : le site s'affiche en entier même si les
 * pages n'existent pas ou sont vides dans l'administration.
 * ------------------------------------------------------------------ */
function michelas_pages_theme() {
	return array(
		'accueil'          => array( 'Accueil', 'accueil.html', '' ),
		'demande-de-devis' => array( 'Demande de devis', 'formulaire.html', 'page-form' ),
		'mentions-legales' => array( 'Mentions légales', 'mentions-legales.html', 'legal' ),
	);
}

/** Contenu d'une page tel qu'il est livré dans le thème (images du dossier du thème). */
function michelas_contenu_theme( $fichier ) {
	$html = file_get_contents( get_template_directory() . '/contenus/' . $fichier );
	$img  = get_template_directory_uri() . '/assets/images/';
	$html = preg_replace_callback( '/\{\{IMG:([^}]+)\}\}/', function ( $m ) use ( $img ) {
		return esc_url( $img . $m[1] );
	}, $html );
	$html = str_replace(
		array( '{{URL:accueil}}', '{{URL:formulaire}}', '{{URL:mentions}}' ),
		array( esc_url( home_url( '/' ) ), esc_url( michelas_page_url( 'demande-de-devis' ) ), esc_url( michelas_page_url( 'mentions-legales' ) ) ),
		$html
	);
	return preg_replace( '/<!-- \/?wp:html -->\n?/', '', $html );
}

/** Affiche une page : le contenu saisi dans WordPress s'il existe, sinon celui du thème. */
function michelas_afficher_page( $slug, $post_id = 0 ) {
	$pages   = michelas_pages_theme();
	$brut    = $post_id ? (string) get_post_field( 'post_content', $post_id ) : '';
	// Une page « vide » peut contenir des blocs sans texte : on regarde le texte et les images réels.
	$visible = trim( wp_strip_all_tags( preg_replace( '/<!--.*?-->/s', '', $brut ) ) );
	$contenu = ( $visible !== '' || preg_match( '/<(img|iframe)\b/i', $brut ) ) ? $brut : '';
	// L'accueil doit contenir les sections du menu ; sinon on affiche celles du thème.
	if ( 'accueil' === $slug && $contenu !== '' && false === strpos( $contenu, 'id="entreprise"' ) ) {
		$contenu = '';
	}
	$classe  = isset( $pages[ $slug ] ) ? $pages[ $slug ][2] : '';
	echo '<main' . ( $classe ? ' class="' . esc_attr( $classe ) . '"' : '' ) . ">\n";
	if ( $contenu !== '' ) {
		echo apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
	} elseif ( isset( $pages[ $slug ] ) ) {
		echo michelas_contenu_theme( $pages[ $slug ][1] ); // Contenu fixe livré avec le thème.
	}
	echo "\n</main>\n";
}

/** Adresse de secours ?michelas=demande-de-devis quand la page n'existe pas encore. */
add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'michelas';
	return $vars;
} );
add_filter( 'template_include', function ( $template ) {
	$slug  = get_query_var( 'michelas' );
	$pages = michelas_pages_theme();
	if ( $slug && isset( $pages[ $slug ] ) && 'accueil' !== $slug ) {
		global $wp_query;
		$wp_query->is_404 = false;
		status_header( 200 );
		set_query_var( 'michelas_page', $slug );
		return get_template_directory() . '/page-theme.php';
	}
	return $template;
}, 99 );
add_filter( 'pre_get_document_title', function ( $titre ) {
	$slug  = get_query_var( 'michelas' );
	$pages = michelas_pages_theme();
	if ( $slug && isset( $pages[ $slug ] ) ) {
		return $pages[ $slug ][0] . ' · ' . get_bloginfo( 'name' );
	}
	return $titre;
} );

/** Crée les pages aussi au premier passage dans l'administration (si l'activation n'a rien fait). */
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && ! get_option( 'michelas_contenus_installes' ) ) {
		michelas_installer_contenus();
	}
} );

/** Apparence > Contenus MICHELAS : bouton pour (re)créer les pages. */
add_action( 'admin_menu', function () {
	add_theme_page( 'Contenus MICHELAS', 'Contenus MICHELAS', 'manage_options', 'michelas-contenus', 'michelas_ecran_contenus' );
} );
function michelas_ecran_contenus() {
	if ( isset( $_POST['michelas_reinstaller'] ) && check_admin_referer( 'michelas_reinstaller' ) ) {
		$remplacer = ! empty( $_POST['michelas_remplacer'] );
		delete_option( 'michelas_contenus_installes' );
		michelas_installer_contenus( $remplacer );
		echo '<div class="notice notice-success"><p>Pages créées et remplies avec les contenus du thème.</p></div>';
	}
	echo '<div class="wrap"><h1>Contenus MICHELAS</h1>';
	echo '<p>Le site affiche toujours les textes et photos livrés avec le thème, même sans pages. Ce bouton crée (ou complète) les pages Accueil, Demande de devis et Mentions légales pour pouvoir modifier les textes dans Pages.</p><ul>';
	foreach ( michelas_pages_theme() as $slug => $p ) {
		$page = get_page_by_path( $slug );
		$etat = $page ? ( trim( $page->post_content ) === '' ? 'existe, vide' : 'existe, remplie' ) : 'absente';
		echo '<li><strong>' . esc_html( $p[0] ) . '</strong> : ' . esc_html( $etat ) . ( $page ? ' · <a href="' . esc_url( get_edit_post_link( $page->ID ) ) . '">Modifier</a>' : '' ) . '</li>';
	}
	echo '</ul><form method="post">';
	wp_nonce_field( 'michelas_reinstaller' );
	echo '<p><label><input type="checkbox" name="michelas_remplacer" value="1"> Remplacer aussi le contenu des pages déjà remplies (vos modifications seront perdues)</label></p>';
	echo '<p><button class="button button-primary" name="michelas_reinstaller" value="1">Créer les pages avec les contenus</button></p></form></div>';
}


/** Message dans l'administration après l'activation. */
add_action( 'admin_notices', function () {
	if ( get_option( 'michelas_contenus_installes' ) && ! get_option( 'michelas_notice_vue' ) && current_user_can( 'edit_pages' ) ) {
		update_option( 'michelas_notice_vue', 1 );
		echo '<div class="notice notice-success is-dismissible"><p><strong>Thème MICHELAS installé.</strong> Les pages Accueil, Demande de devis et Mentions légales ont été créées et les photos ajoutées à la médiathèque. Modifiez les textes dans Pages, et le téléphone ou l\'adresse dans Apparence &gt; Personnaliser &gt; Coordonnées MICHELAS.</p></div>';
	}
} );
