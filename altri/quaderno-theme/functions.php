<?php
/**
 * Quaderno — funzioni del tema.
 *
 * @package Quaderno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUADERNO_VERSION', '3.6.0' );

/**
 * Supporti del tema.
 */
function quaderno_setup() {
	load_theme_textdomain( 'quaderno', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	add_image_size( 'quaderno-card', 720, 480, true );
	add_image_size( 'quaderno-wide', 1280, 860, true );

	register_nav_menus(
		array(
			'primary'      => __( 'Menu principale', 'quaderno' ),
			'home-index'   => __( 'Home — indice in alto', 'quaderno' ),
			'home-contact' => __( 'Home — contatti in fondo', 'quaderno' ),
			'social'       => __( 'Link sociali (piè di pagina)', 'quaderno' ),
		)
	);
}
add_action( 'after_setup_theme', 'quaderno_setup' );

/**
 * Larghezza contenuto.
 */
function quaderno_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'quaderno_content_width', 0 );

/**
 * Stili e script.
 */
function quaderno_assets() {
	wp_enqueue_style(
		'quaderno-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Inter+Tight:wght@700&family=Libre+Caslon+Display&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'quaderno-style', get_stylesheet_uri(), array( 'quaderno-fonts' ), QUADERNO_VERSION . '.' . filemtime( get_stylesheet_directory() . '/style.css' ) );

	wp_enqueue_script( 'quaderno-nav', get_template_directory_uri() . '/assets/nav.js', array(), QUADERNO_VERSION . '.' . filemtime( get_template_directory() . '/assets/nav.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'quaderno_assets' );

/**
 * Preconnect ai font.
 */
function quaderno_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'quaderno_resource_hints', 10, 2 );

/**
 * Applica subito il tema chiaro/scuro scelto con la lampadina,
 * prima che la pagina compaia (niente lampo di colore sbagliato).
 */
function quaderno_theme_boot() {
	echo "<script>document.documentElement.classList.add('js');try{var t=localStorage.getItem('quaderno-tema');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}try{if(!sessionStorage.getItem('quaderno-titolo')&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){document.documentElement.classList.add('tw-hero');}}catch(e){}</script>\n";
}
add_action( 'wp_head', 'quaderno_theme_boot', 1 );

/**
 * Tempo di lettura stimato, in minuti.
 *
 * @param int|null $post_id ID del post.
 * @return int
 */
function quaderno_reading_time( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) round( $words / 220 ) );
}

/**
 * Voci di un menu, arricchite per la home (indice e contatti).
 *
 * Per ogni voce: nome, link, una riga in corsivo (la "Descrizione" della
 * voce di menu, se c'è, altrimenti l'ultimo titolo) e un conteggio
 * automatico quando la voce porta a una categoria, al blog o ai libri.
 *
 * @param string $location Posizione del menu.
 * @return array
 */
function quaderno_index_items( $location = 'primary' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$menu_items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $menu_items ) {
		return array();
	}

	$books_slug = get_theme_mod( 'quaderno_books_category', 'libri' );
	$tele_slug  = get_theme_mod( 'quaderno_newsletter_category', 'telegrammi' );
	$blog_page  = (int) get_option( 'page_for_posts' );
	$items      = array();

	foreach ( $menu_items as $mi ) {
		if ( (int) $mi->menu_item_parent ) {
			continue;
		}
		$item = array(
			'name'  => $mi->title,
			'url'   => $mi->url,
			'line'  => trim( (string) $mi->description ),
			'count' => '',
			'unit'  => '',
		);
		$latest_args = null;

		if ( 'taxonomy' === $mi->type && 'category' === $mi->object ) {
			$term = get_term( (int) $mi->object_id, 'category' );
			if ( $term && ! is_wp_error( $term ) ) {
				$item['count'] = (int) $term->count;
				$item['unit']  = ( $term->slug === $tele_slug ) ? __( 'numeri', 'quaderno' ) : __( 'scritti', 'quaderno' );
				$latest_args   = array( 'cat' => $term->term_id );
			}
		} elseif ( 'post_type' === $mi->type && 'page' === $mi->object ) {
			$page_id  = (int) $mi->object_id;
			$template = get_page_template_slug( $page_id );
			if ( $page_id === $blog_page ) {
				$item['count'] = (int) wp_count_posts( 'post' )->publish;
				$item['unit']  = __( 'scritti', 'quaderno' );
				$latest_args   = array();
			} elseif ( 'template-libri.php' === $template ) {
				$term = get_category_by_slug( $books_slug );
				if ( $term ) {
					$item['count'] = (int) $term->count;
					$item['unit']  = __( 'letti', 'quaderno' );
					$latest_args   = array( 'cat' => $term->term_id );
				}
			} elseif ( 'template-newsletter.php' === $template ) {
				$term = get_category_by_slug( $tele_slug );
				if ( $term ) {
					$item['count'] = (int) $term->count;
					$item['unit']  = __( 'numeri', 'quaderno' );
					$latest_args   = array( 'cat' => $term->term_id );
				}
			} elseif ( 'template-fotografie.php' === $template ) {
				$images        = get_attached_media( 'image', $page_id );
				$item['count'] = count( $images );
				$item['unit']  = __( 'foto', 'quaderno' );
				if ( '' === $item['line'] && $images ) {
					$first = reset( $images );
					$cap   = wp_get_attachment_caption( $first->ID );
					$item['line'] = $cap ? $cap : '';
				}
			}
		}

		if ( '' === $item['line'] && null !== $latest_args ) {
			$latest = get_posts( array_merge( array( 'numberposts' => 1, 'post_status' => 'publish' ), $latest_args ) );
			if ( $latest ) {
				$item['line'] = '«' . get_the_title( $latest[0] ) . '»';
			}
		}
		$items[] = $item;
	}
	return $items;
}

/**
 * Aree widget.
 */
function quaderno_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Piè di pagina', 'quaderno' ),
			'id'            => 'footer-1',
			'description'   => __( 'Widget mostrati nel piè di pagina.', 'quaderno' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<div class="eyebrow">',
			'after_title'   => '</div>',
		)
	);
}
add_action( 'widgets_init', 'quaderno_widgets_init' );

/**
 * Etichetta mese in italiano, es. "Luglio 2026".
 *
 * @param int|null $post_id ID del post.
 * @return string
 */
function quaderno_month_label( $post_id = null ) {
	$timestamp = get_post_time( 'U', false, $post_id );
	$label     = wp_date( 'F Y', $timestamp );
	return function_exists( 'mb_convert_case' )
		? mb_convert_case( $label, MB_CASE_TITLE, 'UTF-8' )
		: ucwords( $label );
}

/**
 * Chiave mese per raggruppare i post nel loop.
 *
 * @param int|null $post_id ID del post.
 * @return string
 */
function quaderno_month_key( $post_id = null ) {
	return get_post_time( 'Y-m', false, $post_id );
}

/**
 * Estratto più corto e senza "[...]".
 */
function quaderno_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'quaderno_excerpt_more' );

function quaderno_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'quaderno_excerpt_length' );

/**
 * Classi body utili.
 */
function quaderno_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'is-list';
	}
	if ( is_page() ) {
		$classes[] = 'pg-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'quaderno_body_classes' );

/**
 * Personalizza: home, newsletter, categorie.
 *
 * @param WP_Customize_Manager $wp_customize Gestore del Personalizza.
 */
function quaderno_customize_register( $wp_customize ) {

	// --- Sezione Home ---
	$wp_customize->add_section(
		'quaderno_home',
		array(
			'title'    => __( 'Home — Quaderno', 'quaderno' ),
			'priority' => 30,
		)
	);

	$quaderno_home_fields = array(
		'quaderno_hero_title'   => array( __( 'Titolo grande (a capo consentito)', 'quaderno' ), "Un blog\no un quaderno.", 'textarea' ),
		'quaderno_hero_text'    => array( __( 'Testo introduttivo', 'quaderno' ), 'Con parole e fotografie, tra mari e monti. Dalla punta occidentale della Sicilia, dove si toccano con gli occhi le Egadi.', 'textarea' ),
		'quaderno_hero_caption' => array( __( 'Didascalia della foto', 'quaderno' ), '', 'text' ),
	);

	foreach ( $quaderno_home_fields as $quaderno_id => $quaderno_field ) {
		$wp_customize->add_setting(
			$quaderno_id,
			array(
				'default'           => $quaderno_field[1],
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			$quaderno_id,
			array(
				'label'   => $quaderno_field[0],
				'section' => 'quaderno_home',
				'type'    => $quaderno_field[2],
			)
		);
	}

	$wp_customize->add_setting(
		'quaderno_hero_image',
		array( 'sanitize_callback' => 'esc_url_raw' )
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'quaderno_hero_image',
			array(
				'label'   => __( 'Fotografia della home', 'quaderno' ),
				'section' => 'quaderno_home',
			)
		)
	);

	// --- Sezione generale ---
	$wp_customize->add_section(
		'quaderno_general',
		array(
			'title'    => __( 'Quaderno — impostazioni', 'quaderno' ),
			'priority' => 31,
		)
	);

	$quaderno_general = array(
		'quaderno_motto'               => array( __( 'Frase nel piè di pagina', 'quaderno' ), 'Un blog o un quaderno. Con parole e fotografie, tra mari e monti.', 'text', 'sanitize_text_field' ),
		'quaderno_newsletter_url'      => array( __( 'Indirizzo pagina newsletter', 'quaderno' ), '', 'url', 'esc_url_raw' ),
		'quaderno_books_category'      => array( __( 'Slug categoria dei libri', 'quaderno' ), 'libri', 'text', 'sanitize_title' ),
		'quaderno_newsletter_category' => array( __( 'Slug categoria dei telegrammi', 'quaderno' ), 'telegrammi', 'text', 'sanitize_title' ),
		'quaderno_firma_luogo'         => array( __( 'Firma in fondo agli articoli: riga sotto il nome', 'quaderno' ), 'da un punto imprecisato della Sicilia', 'text', 'sanitize_text_field' ),
		'quaderno_firma_instagram'     => array( __( 'Firma: indirizzo Instagram', 'quaderno' ), 'https://www.instagram.com/sagiambe', 'url', 'esc_url_raw' ),
	);

	foreach ( $quaderno_general as $quaderno_id => $quaderno_field ) {
		$wp_customize->add_setting(
			$quaderno_id,
			array(
				'default'           => $quaderno_field[1],
				'sanitize_callback' => $quaderno_field[3],
			)
		);
		$wp_customize->add_control(
			$quaderno_id,
			array(
				'label'   => $quaderno_field[0],
				'section' => 'quaderno_general',
				'type'    => $quaderno_field[2],
			)
		);
	}
}
add_action( 'customize_register', 'quaderno_customize_register' );


/**
 * Elenco degli scritti raggruppati per mese: il mese a sinistra, fermo
 * mentre scorrono i suoi scritti. Usa il loop principale.
 */
function quaderno_month_loop() {
	$current = '';
	while ( have_posts() ) {
		the_post();
		$month = quaderno_month_key();
		if ( $month !== $current ) {
			if ( '' !== $current ) {
				echo '</div></section>';
			}
			$current = $month;
			$label   = quaderno_month_label();
			$parts   = explode( ' ', $label, 2 );
			echo '<section class="month reveal"><h2 class="month__label"><span>' . esc_html( $parts[0] ) . '</span> <span class="month__year">' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) . '</span></h2><div class="month__items">';
		}
		get_template_part( 'template-parts/content', 'list' );
	}
	if ( '' !== $current ) {
		echo '</div></section>';
	}
}

/**
 * Una frase dal quaderno: presa a caso da uno scritto.
 * Se nello scritto c'è una frase evidenziata (<mark>), usa quella.
 *
 * @return array|null { text, id }
 */
function quaderno_random_line() {
	$skip  = array();
	foreach ( array( get_theme_mod( 'quaderno_books_category', 'libri' ), get_theme_mod( 'quaderno_newsletter_category', 'telegrammi' ) ) as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( $term ) {
			$skip[] = $term->term_id;
		}
	}
	$posts = get_posts(
		array(
			'numberposts'      => 6,
			'orderby'          => 'rand',
			'post_status'      => 'publish',
			'category__not_in' => $skip,
			'no_found_rows'    => true,
		)
	);
	foreach ( $posts as $post ) {
		$content = (string) $post->post_content;
		if ( preg_match( '/<mark[^>]*>(.*?)<\/mark>/is', $content, $m ) ) {
			$text = trim( wp_strip_all_tags( $m[1] ) );
			if ( mb_strlen( $text ) > 20 ) {
				return array( 'text' => $text, 'id' => $post->ID );
			}
		}
		$plain     = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $content ) ) ) );
		$sentences = preg_split( '/(?<=[.!?…])\s+/u', $plain );
		$good      = array();
		foreach ( array_slice( (array) $sentences, 0, 14 ) as $sentence ) {
			$len = mb_strlen( $sentence );
			if ( $len >= 50 && $len <= 170 ) {
				$good[] = $sentence;
			}
		}
		if ( $good ) {
			return array( 'text' => $good[ array_rand( $good ) ], 'id' => $post->ID );
		}
	}
	return null;
}

/**
 * Due scritti da leggere dopo: stessa categoria, altrimenti i più recenti.
 *
 * @param int $post_id Scritto attuale.
 * @return WP_Post[]
 */
function quaderno_related( $post_id ) {
	$cats = wp_get_post_categories( $post_id );
	$args = array(
		'numberposts'  => 2,
		'post__not_in' => array( $post_id ),
		'post_status'  => 'publish',
	);
	$found = $cats ? get_posts( array_merge( $args, array( 'category__in' => $cats, 'orderby' => 'rand' ) ) ) : array();
	if ( count( $found ) < 2 ) {
		$ids   = wp_list_pluck( $found, 'ID' );
		$more  = get_posts( array_merge( $args, array( 'post__not_in' => array_merge( array( $post_id ), $ids ), 'numberposts' => 2 - count( $found ) ) ) );
		$found = array_merge( $found, $more );
	}
	return $found;
}


/**
 * Categorie come linguette, per filtrare gli scritti.
 */
function quaderno_cat_tabs() {
// Telegrammi (il formato) per primo, poi gli argomenti dal più ricco.
$quaderno_tg   = get_term_by( 'slug', 'telegramma', 'category' );
$quaderno_cats = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
		'exclude'    => $quaderno_tg ? array( (int) $quaderno_tg->term_id ) : array(),
	)
);
if ( $quaderno_tg && $quaderno_tg->count ) {
	array_unshift( $quaderno_cats, $quaderno_tg );
}
if ( ! $quaderno_cats ) {
	return;
}
$quaderno_blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
$quaderno_now  = is_category() ? get_queried_object_id() : 0;
?>
<nav class="cat-tabs" aria-label="<?php esc_attr_e( 'Categorie', 'quaderno' ); ?>">
	<a class="meta<?php echo $quaderno_now ? '' : ' is-on'; ?>" href="<?php echo esc_url( $quaderno_blog ); ?>"><?php esc_html_e( 'Tutti', 'quaderno' ); ?></a>
	<?php foreach ( $quaderno_cats as $quaderno_c ) : ?>
		<a class="meta<?php echo $quaderno_now === $quaderno_c->term_id ? ' is-on' : ''; ?>" href="<?php echo esc_url( get_category_link( $quaderno_c ) ); ?>"><?php echo esc_html( $quaderno_c->name ); ?></a>
	<?php endforeach; ?>
</nav>
	<?php
}


/**
 * Le gallerie fotografiche: le pagine figlie di «Fotografie», ognuna con
 * le immagini messe nel suo testo.
 *
 * @return array[] { title, url, ids[] }
 */
function quaderno_photo_galleries() {
	$parent = get_page_by_path( 'fotografie' );
	if ( ! $parent ) {
		return array();
	}
	$children = get_pages(
		array(
			'parent'      => $parent->ID,
			'sort_column' => 'menu_order,post_date',
			'sort_order'  => 'ASC',
		)
	);
	$out = array();
	foreach ( $children as $child ) {
		$ids = array();
		if ( preg_match_all( '/wp-image-(\d+)/', (string) $child->post_content, $m ) ) {
			$ids = array_values( array_unique( array_map( 'intval', $m[1] ) ) );
		}
		if ( ! $ids && has_post_thumbnail( $child ) ) {
			$ids = array( (int) get_post_thumbnail_id( $child ) );
		}
		if ( $ids ) {
			$out[] = array(
				'title' => get_the_title( $child ),
				'url'   => get_permalink( $child ),
				'ids'   => $ids,
			);
		}
	}
	return $out;
}

/**
 * Scrivimi: la lettera battuta a macchina arriva per posta elettronica.
 * Risponde sia al modulo normale (admin-post) sia all'invio dalla pagina (admin-ajax).
 */
function quaderno_lettera_handle() {
	$ajax = wp_doing_ajax();
	$fail = function ( $msg ) use ( $ajax ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => $msg ), 400 );
		}
		wp_safe_redirect( add_query_arg( 'lettera', 'errore', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	};

	if ( ! isset( $_POST['quaderno_lettera_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['quaderno_lettera_nonce'] ) ), 'quaderno_lettera' ) ) {
		$fail( __( 'La pagina è scaduta: ricaricala e riprova.', 'quaderno' ) );
	}
	// Campo trappola per i programmi automatici: le persone non lo vedono.
	if ( ! empty( $_POST['sito_web'] ) ) {
		if ( $ajax ) {
			wp_send_json_success();
		}
		exit;
	}

	$nome      = isset( $_POST['nome'] ) ? sanitize_text_field( wp_unslash( $_POST['nome'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$messaggio = isset( $_POST['messaggio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['messaggio'] ) ) : '';

	if ( '' === trim( $messaggio ) || mb_strlen( $messaggio ) < 5 ) {
		$fail( __( 'Il foglio è ancora bianco.', 'quaderno' ) );
	}
	if ( ! is_email( $email ) ) {
		$fail( __( 'Serve un indirizzo email a cui risponderti.', 'quaderno' ) );
	}

	// Una lettera al minuto per indirizzo IP.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'quaderno_lettera_' . md5( $ip );
	if ( get_transient( $key ) ) {
		$fail( __( 'Hai appena spedito una lettera: aspetta un minuto.', 'quaderno' ) );
	}
	set_transient( $key, 1, MINUTE_IN_SECONDS );

	$to      = get_option( 'admin_email' );
	$subject = sprintf( /* translators: %s: nome */ __( 'Una lettera dal sito, da %s', 'quaderno' ), $nome ? $nome : $email );
	$body    = __( 'Caro Salvatore,', 'quaderno' ) . "\n\n" . $messaggio . "\n\n— " . ( $nome ? $nome : '' ) . "\n" . $email . "\n";
	$headers = array( 'Reply-To: ' . ( $nome ? str_replace( array( "\r", "\n", '<', '>', ',' ), '', $nome ) . ' ' : '' ) . '<' . $email . '>' );
	$sent    = wp_mail( $to, $subject, $body, $headers );

	if ( ! $sent ) {
		$fail( __( 'La posta non è partita. Riprova tra poco, oppure scrivimi direttamente.', 'quaderno' ) );
	}
	if ( $ajax ) {
		wp_send_json_success();
	}
	wp_safe_redirect( add_query_arg( 'lettera', 'spedita', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) . '#macchina' );
	exit;
}
add_action( 'admin_post_quaderno_lettera', 'quaderno_lettera_handle' );
add_action( 'admin_post_nopriv_quaderno_lettera', 'quaderno_lettera_handle' );
add_action( 'wp_ajax_quaderno_lettera', 'quaderno_lettera_handle' );
add_action( 'wp_ajax_nopriv_quaderno_lettera', 'quaderno_lettera_handle' );

/**
 * La macchina da scrivere della pagina Scrivimi.
 */
function quaderno_typewriter() {
	$state = isset( $_GET['lettera'] ) ? sanitize_key( wp_unslash( $_GET['lettera'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$rows  = array( 10, 9, 8 );
	?>
	<section id="macchina" class="tw<?php echo 'spedita' === $state ? ' is-sent' : ''; ?>" aria-labelledby="tw-title">
		<h2 id="tw-title" class="screen-reader-text"><?php esc_html_e( 'Scrivimi una lettera', 'quaderno' ); ?></h2>
		<form class="tw__paper" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
			<input type="hidden" name="action" value="quaderno_lettera">
			<?php wp_nonce_field( 'quaderno_lettera', 'quaderno_lettera_nonce' ); ?>
			<p class="tw__hello" aria-hidden="true"><?php esc_html_e( 'Caro Salvatore,', 'quaderno' ); ?></p>
			<label class="screen-reader-text" for="tw-msg"><?php esc_html_e( 'La tua lettera', 'quaderno' ); ?></label>
			<textarea id="tw-msg" name="messaggio" rows="6" required placeholder="<?php esc_attr_e( 'scrivi qui…', 'quaderno' ); ?>"></textarea>
			<div class="tw__sign">
				<label><span><?php esc_html_e( 'Firma', 'quaderno' ); ?></span><input type="text" name="nome" autocomplete="name"></label>
				<label><span><?php esc_html_e( 'Rispondimi a', 'quaderno' ); ?></span><input type="email" name="email" autocomplete="email" required></label>
			</div>
			<div class="tw__trap" aria-hidden="true"><label><?php esc_html_e( 'Sito web', 'quaderno' ); ?><input type="text" name="sito_web" tabindex="-1" autocomplete="off"></label></div>
			<p class="tw__status" role="status" aria-live="polite"><?php echo 'errore' === $state ? esc_html__( 'Qualcosa non è andato: riprova.', 'quaderno' ) : ''; ?></p>
			<button class="tw__send" type="submit"><?php esc_html_e( 'Spedisci', 'quaderno' ); ?></button>
		</form>
		<div class="tw__sent" aria-live="polite">
			<p class="tw__sent-title"><?php esc_html_e( 'Lettera spedita.', 'quaderno' ); ?></p>
			<p><?php esc_html_e( 'Ti rispondo appena posso, di solito con calma.', 'quaderno' ); ?></p>
		</div>
		<svg class="tw__machine" viewBox="0 0 600 250" aria-hidden="true" focusable="false">
			<rect class="tw__roll" x="70" y="6" width="460" height="26" rx="13"></rect>
			<circle class="tw__knob" cx="56" cy="19" r="12"></circle><circle class="tw__knob" cx="544" cy="19" r="12"></circle>
			<path class="tw__lever" d="M556 19 h26 v-14"></path>
			<path class="tw__body" d="M40 44 h520 l34 190 a12 12 0 0 1 -12 14 H18 a12 12 0 0 1 -12 -14 Z"></path>
			<rect class="tw__plate" x="250" y="58" width="100" height="18" rx="3"></rect>
			<?php
			$y = 104;
			foreach ( $rows as $r => $count ) {
				$x0 = 300 - ( $count - 1 ) * 25;
				for ( $k = 0; $k < $count; $k++ ) {
					printf( '<circle class="tw-key" cx="%d" cy="%d" r="15"></circle>', (int) ( $x0 + $k * 50 + ( $r * 8 ) ), (int) $y );
				}
				$y += 40;
			}
			?>
			<rect class="tw-key tw-space" x="180" y="214" width="240" height="20" rx="10"></rect>
		</svg>
	</section>
	<?php
}

/**
 * La libreria di casa (pagina «libreria», prima «libri-consigliati»).
 *
 * Il contenuto si scrive nell'editor come sempre: un paragrafo d'introduzione,
 * poi titoli e liste. Il titolo della sezione decide lo scaffale:
 * «Sto leggendo» → sul comodino, «Da leggere» → la pila, ogni altro titolo → lo scaffale.
 * Ogni riga della lista: «Titolo, di Autore · 8/10 · settembre» (voto e mese facoltativi;
 * vanno bene anche le stelle ★☆, ognuna vale 2). Se la riga ha un link, il libro lo porta con sé.
 *
 * @param int $post_id Pagina.
 * @return bool True se la libreria è stata disegnata.
 */
function quaderno_libreria( $post_id ) {
	$blocks  = parse_blocks( get_post_field( 'post_content', $post_id ) );
	$intro   = '';
	$section = '';
	$label   = array();
	$books   = array( 'reading' => array(), 'tbr' => array() );
	$shelves = array();
	$months  = array( 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre' );

	foreach ( $blocks as $block ) {
		$name = $block['blockName'];
		$html = trim( render_block( $block ) );
		if ( 'core/heading' === $name ) {
			$text = trim( wp_strip_all_tags( $html ), " :\t\n" );
			$low  = mb_strtolower( $text );
			if ( false !== strpos( $low, 'leggendo' ) ) {
				$section = 'reading';
			} elseif ( false !== strpos( $low, 'da leggere' ) ) {
				$section = 'tbr';
			} else {
				$section   = 'read';
				$shelves[] = array( 'label' => $text, 'books' => array() );
			}
			$label[ $section ] = $text;
		} elseif ( 'core/list' === $name && $section ) {
			if ( ! preg_match_all( '#<li[^>]*>(.*?)</li>#s', $html, $items ) ) {
				continue;
			}
			foreach ( $items[1] as $li ) {
				$url  = preg_match( '#href="([^"]+)"#', $li, $u ) ? html_entity_decode( $u[1] ) : '';
				$text = trim( html_entity_decode( wp_strip_all_tags( $li ), ENT_QUOTES, 'UTF-8' ) );
				if ( '' === $text ) {
					continue;
				}
				$rating = 0;
				if ( preg_match( '#(\d{1,2})\s*/\s*10#', $text, $r ) ) {
					$rating = min( 10, (int) $r[1] );
				} elseif ( preg_match_all( '#[★☆]#u', $text, $s ) ) {
					$rating = count( $s[0] ) * 2;
				}
				$month = '';
				foreach ( $months as $m ) {
					if ( preg_match( '#\b' . $m . '\b#iu', $text ) ) {
						$month = $m;
					}
				}
				$main   = trim( preg_split( '#\s+[·—–|-]\s+|\s*[★☆]#u', $text )[0], " ,\t" );
				$parts  = preg_split( '#,\s+di\s+#u', $main );
				$title  = trim( $parts[0] );
				$author = isset( $parts[1] ) ? trim( $parts[1] ) : '';
				if ( 'read' === $section ) {
					$shelves[ count( $shelves ) - 1 ]['books'][] = compact( 'title', 'author', 'rating', 'month', 'url' );
				} else {
					$books[ $section ][] = compact( 'title', 'author', 'rating', 'month', 'url' );
				}
			}
		} elseif ( ! $section && 'core/paragraph' === $name && '' !== $html ) {
			$intro .= $html;
		}
	}

	if ( ! $shelves && ! $books['reading'] && ! $books['tbr'] ) {
		return false;
	}

	// Uno scaffale per anno, il più recente in alto.
	foreach ( $shelves as $k => $sh ) {
		$shelves[ $k ]['year'] = preg_match( '#(19|20)\d{2}#', $sh['label'], $y ) ? (int) $y[0] : 0;
		$shelves[ $k ]['ord']  = $k;
	}
	usort(
		$shelves,
		function ( $a, $b ) {
			return ( $b['year'] - $a['year'] ) ?: ( $a['ord'] - $b['ord'] );
		}
	);

	$palette = array(
		array( '#1F2A44', '#F3EEDF' ), array( '#E9E2D0', '#1F1F1F' ), array( '#B5523B', '#FBF3EA' ),
		array( '#7C8C6E', '#FAF8F0' ), array( '#C9A227', '#1F1F1F' ), array( '#3D3D3D', '#F1EEE6' ),
		array( '#D8CFC0', '#2A2A2A' ), array( '#5B6F86', '#F5F2EA' ), array( '#8A5A44', '#F7EFE6' ),
	);
	$tone = function ( $title ) use ( $palette ) {
		return $palette[ abs( crc32( $title ) ) % count( $palette ) ];
	};
	$data = function ( $b ) {
		return sprintf(
			' data-title="%s" data-author="%s" data-rating="%d" data-month="%s" data-url="%s"',
			esc_attr( $b['title'] ),
			esc_attr( $b['author'] ),
			(int) $b['rating'],
			esc_attr( $b['month'] ),
			esc_url( $b['url'] )
		);
	};

	?>
	<div class="libreria">
		<?php if ( $intro ) : ?>
			<div class="libreria__intro"><?php echo wp_kses_post( $intro ); ?></div>
		<?php endif; ?>

		<?php if ( $books['reading'] || $books['tbr'] ) : ?>
			<div class="comodino reveal">
				<?php if ( $books['reading'] ) : ?>
					<div class="comodino__ora">
						<p class="meta comodino__label"><?php echo esc_html( isset( $label['reading'] ) ? $label['reading'] : __( 'Sto leggendo', 'quaderno' ) ); ?></p>
						<?php foreach ( $books['reading'] as $b ) : $c = $tone( $b['title'] ); ?>
							<button type="button" class="libro libro--steso libro--ora" style="--c:<?php echo esc_attr( $c[0] ); ?>;--t:<?php echo esc_attr( $c[1] ); ?>"<?php echo $data( $b ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
								<span class="libro__titolo"><?php echo esc_html( $b['title'] ); ?></span>
								<span class="libro__autore"><?php echo esc_html( $b['author'] ); ?></span>
								<span class="libro__nastro" aria-hidden="true"></span>
							</button>
						<?php endforeach; ?>
						<span class="matita" aria-hidden="true"></span>
					</div>
				<?php endif; ?>
				<?php if ( $books['tbr'] ) : ?>
					<div class="comodino__pila">
						<p class="meta comodino__label"><?php echo esc_html( isset( $label['tbr'] ) ? $label['tbr'] : __( 'Da leggere', 'quaderno' ) ); ?> · <?php echo esc_html( count( $books['tbr'] ) ); ?></p>
						<div class="pila">
							<?php foreach ( array_reverse( $books['tbr'] ) as $i => $b ) : $c = $tone( $b['title'] ); ?>
								<button type="button" class="libro libro--steso" style="--c:<?php echo esc_attr( $c[0] ); ?>;--t:<?php echo esc_attr( $c[1] ); ?>;--w:<?php echo esc_attr( 70 + ( abs( crc32( $b['author'] ) ) % 26 ) ); ?>%;--x:<?php echo esc_attr( ( abs( crc32( $b['title'] ) ) % 9 ) - 4 ); ?>px;--r:<?php echo esc_attr( ( ( abs( crc32( $b['title'] . 'r' ) ) % 5 ) - 2 ) * 0.4 ); ?>deg"<?php echo $data( $b ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
									<span class="libro__titolo"><?php echo esc_html( $b['title'] ); ?></span>
									<span class="libro__autore"><?php echo esc_html( $b['author'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php foreach ( $shelves as $n => $shelf ) : ?>
			<?php
			$read  = $shelf['books'];
			$rated = array_filter( wp_list_pluck( $read, 'rating' ) );
			$avg   = $rated ? array_sum( $rated ) / count( $rated ) : 0;
			$top   = null;
			foreach ( $read as $b ) {
				if ( ! $top || $b['rating'] > $top['rating'] ) {
					$top = $b;
				}
			}
			?>
			<section class="scaffale-wrap" aria-labelledby="scaffale-<?php echo (int) $n; ?>">
				<div class="scaffale__testa">
					<h2 id="scaffale-<?php echo (int) $n; ?>" class="meta scaffale__label"><?php echo esc_html( $shelf['label'] ); ?></h2>
					<?php if ( $read ) : ?>
						<p class="meta scaffale__conti">
							<?php
							/* translators: %d: libri letti */
							echo esc_html( sprintf( _n( '%d libro', '%d libri', count( $read ), 'quaderno' ), count( $read ) ) );
							if ( $avg ) {
								echo ' · ' . esc_html( sprintf( 'media %s/10', number_format_i18n( $avg, 1 ) ) );
							}
							?>
						</p>
					<?php endif; ?>
				</div>
				<div class="scaffale reveal<?php echo $read ? '' : ' scaffale--vuoto'; ?>">
					<?php foreach ( $read as $i => $b ) : $c = $tone( $b['title'] ); $len = mb_strlen( $b['title'] ); ?>
						<div class="posto" style="--i:<?php echo (int) $i; ?>">
							<button type="button" class="libro libro--dorso<?php echo ( $top && $b === $top && $b['rating'] >= 9 ) ? ' libro--top' : ''; ?>" style="--c:<?php echo esc_attr( $c[0] ); ?>;--t:<?php echo esc_attr( $c[1] ); ?>;--h:<?php echo (int) ( 180 + ( $b['rating'] ? $b['rating'] : 6 ) * 10 ); ?>px;--w:<?php echo (int) min( 72, 50 + $len * 0.5 ); ?>px"<?php echo $data( $b ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
								<span class="libro__titolo"><?php echo esc_html( $b['title'] ); ?></span>
								<span class="libro__autore"><?php $quaderno_nomi = preg_split( '/\s+/u', $b['author'] ); echo esc_html( end( $quaderno_nomi ) ); ?></span>
							</button>
							<span class="posto__mese meta" aria-hidden="true"><?php echo esc_html( $b['month'] ? mb_substr( $b['month'], 0, 3 ) : '' ); ?></span>
						</div>
					<?php endforeach; ?>
					<?php if ( ! $read ) : ?>
						<p class="scaffale__vuoto"><?php esc_html_e( 'Ancora nessun libro su questa mensola.', 'quaderno' ); ?></p>
					<?php endif; ?>
					<div class="posto posto--fine" aria-hidden="true"><span class="fermalibri"></span></div>
				</div>
				<?php if ( $read && empty( $quaderno_nota ) ) : $quaderno_nota = true; ?>
					<p class="scaffale__nota"><?php esc_html_e( 'Più è alto il dorso, più mi è piaciuto. Tocca un libro per tirarlo fuori.', 'quaderno' ); ?></p>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>

		<div class="scheda" aria-live="polite" hidden>
			<button type="button" class="scheda__chiudi" aria-label="<?php esc_attr_e( 'Rimetti a posto', 'quaderno' ); ?>">×</button>
			<p class="meta scheda__quando"></p>
			<p class="scheda__titolo"></p>
			<p class="scheda__autore"></p>
			<p class="scheda__voto"><span class="scheda__tacche" aria-hidden="true"></span><span class="scheda__num"></span></p>
			<a class="scheda__link link-mono" href="#" target="_blank" rel="noopener"><?php esc_html_e( 'Dove trovarlo →', 'quaderno' ); ?></a>
		</div>
	</div>
	<?php
	return true;
}

/**
 * Le pagine tolte portano dove ha senso: /libri/ alla Libreria, /fotografie/ alla home.
 */
function quaderno_vecchie_pagine() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	// Categorie accorpate a dicembre 2026: i vecchi indirizzi portano a quelle nuove.
	$quaderno_categorie = array(
		'category/cosecheboh'         => 'note',
		'category/alcune-cose-veloci' => 'note',
		'category/internet'           => 'rete',
		'category/media'              => 'rete',
		'category/dischi-2'           => 'dischi',
		'category/uncategorized'      => '',
		'category/senza-categoria'    => '',
		'category/in-inglese'         => '',
	);
	foreach ( $quaderno_categorie as $vecchia => $nuova ) {
		if ( $path === $vecchia || 0 === strpos( $path, $vecchia . '/' ) ) {
			$dest = $nuova ? get_term_by( 'slug', $nuova, 'category' ) : false;
			$url  = $dest ? get_term_link( $dest ) : get_permalink( get_option( 'page_for_posts' ) );
			if ( $url && ! is_wp_error( $url ) ) {
				wp_safe_redirect( $url, 301 );
				exit;
			}
		}
	}
	if ( 'libri' === $path || 'libri-consigliati' === $path ) {
		// La libreria ora sta su /libreria/: i vecchi indirizzi portano lì.
		$lib = get_page_by_path( 'libreria' );
		if ( ! $lib ) {
			$lib = get_page_by_path( 'libri-consigliati' );
		}
		if ( $lib && 'publish' === $lib->post_status && $lib->post_name !== $path ) {
			wp_safe_redirect( get_permalink( $lib ), 301 );
			exit;
		}
	} elseif ( 0 === strpos( $path, 'fotografie' ) && ! is_user_logged_in() ) {
		$page = get_page_by_path( $path );
		if ( ! $page || 'publish' !== $page->post_status ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'quaderno_vecchie_pagine', 1 );


/**
 * Menu sul telefono: Blog, Libreria e Mail restano sempre in vista, le altre voci si aprono con «Menu».
 */
function quaderno_voci_in_vista( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$path = trim( (string) wp_parse_url( $item->url, PHP_URL_PATH ), '/' );
		if ( in_array( $path, array( 'blog', 'libreria', 'libri-consigliati', 'scrivimi' ), true ) ) {
			$classes[] = 'nav-vista';
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'quaderno_voci_in_vista', 10, 3 );


/**
 * Firma in fondo agli articoli: la foto della home, il nome, la riga del luogo,
 * la biografia del profilo utente e due link.
 */
function quaderno_firma() {
	$autore = (int) get_the_author_meta( 'ID' );
	$nome   = get_the_author_meta( 'display_name', $autore );
	$bio    = get_the_author_meta( 'description', $autore );
	$luogo  = get_theme_mod( 'quaderno_firma_luogo', 'da un punto imprecisato della Sicilia' );
	$insta  = get_theme_mod( 'quaderno_firma_instagram', 'https://www.instagram.com/sagiambe' );

	$foto     = '';
	$foto_url = get_theme_mod( 'quaderno_hero_image' );
	if ( $foto_url ) {
		$foto_id = attachment_url_to_postid( $foto_url );
		$foto    = $foto_id ? wp_get_attachment_image_url( $foto_id, 'medium' ) : $foto_url;
	}
	if ( ! $foto ) {
		$foto = get_avatar_url( $autore, array( 'size' => 160 ) );
	}

	$chi = get_page_by_path( 'chi-sono' );
	?>
	<div class="fine" aria-hidden="true"><span class="fine__segno"></span><span class="fine__parola"><?php esc_html_e( 'Fine', 'quaderno' ); ?></span></div>

	<section class="firma" aria-label="<?php esc_attr_e( 'Chi ha scritto', 'quaderno' ); ?>">
		<div class="firma__testa">
			<?php if ( $foto ) : ?>
				<img class="firma__foto" src="<?php echo esc_url( $foto ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async">
			<?php endif; ?>
			<div>
				<p class="firma__nome"><?php echo esc_html( $nome ); ?></p>
				<?php if ( $luogo ) : ?>
					<p class="firma__luogo"><?php echo esc_html( $luogo ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $bio ) : ?>
			<p class="firma__bio"><?php echo esc_html( $bio ); ?></p>
		<?php endif; ?>
		<?php if ( $insta || $chi ) : ?>
			<p class="firma__link">
				<?php if ( $insta ) : ?>
					<a href="<?php echo esc_url( $insta ); ?>" rel="me noopener" target="_blank">Instagram →</a>
				<?php endif; ?>
				<?php if ( $chi && 'publish' === $chi->post_status ) : ?>
					<a href="<?php echo esc_url( get_permalink( $chi ) ); ?>"><?php esc_html_e( 'Chi sono →', 'quaderno' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</section>
	<?php
}
