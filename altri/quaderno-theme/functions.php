<?php
/**
 * Quaderno — funzioni del tema.
 *
 * @package Quaderno
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUADERNO_VERSION', '3.3.0' );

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
	echo "<script>document.documentElement.classList.add('js');try{var t=localStorage.getItem('quaderno-tema');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}</script>\n";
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
$quaderno_cats = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 7,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	)
);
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
