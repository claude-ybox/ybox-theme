<?php
/**
 * yBox theme – reproduces the current yBox design without Avada.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YBOX_VERSION', '2.6.0' );

/* ----------------------------------------------------------
 * 1. Setup
 * -------------------------------------------------------- */
function ybox_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array(
		'main_navigation' => __( 'Main Navigation', 'ybox' ),
	) );
}
add_action( 'after_setup_theme', 'ybox_setup' );

function ybox_assets() {
	wp_enqueue_style( 'ybox-fonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap', array(), null );
	wp_enqueue_style( 'ybox-style', get_stylesheet_uri(), array( 'ybox-fonts' ), YBOX_VERSION );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ybox_assets' );

function ybox_preconnect( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ybox_preconnect', 10, 2 );

/* ----------------------------------------------------------
 * 2. Settings: Appearance > Customise > yBox settings
 * -------------------------------------------------------- */
function ybox_defaults() {
	return array(
		'facebook'     => '',
		'x'            => '',
		'instagram'    => '',
		'pinterest'    => '',
		'takealot_url' => 'https://www.takealot.com/ybox-self-folding-pop-up-storage-box-xl/PLID93172501?size=10+Pack',
		'amazon_url'   => 'https://www.amazon.co.za/s?k=yBox&ref=bl_dp_s_web_0',
		'video_id'     => 'iMNMwVXQ0Wc',
		'form_email'   => '',
		'email'        => 'contact@ybox.co.za',
		'phone'        => '',
		'address'      => 'Rynfield, Benoni, Gauteng',
		'about'        => 'Self-folding pop-up archive and filing storage boxes that assemble in one second. Proudly made in South Africa.',
		'copyright'    => 'yBox',
	);
}

function ybox_opt( $key ) {
	$d = ybox_defaults();
	return get_theme_mod( 'ybox_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function ybox_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'ybox_options', array(
		'title'    => __( 'yBox settings', 'ybox' ),
		'priority' => 30,
	) );
	$fields = array(
		'facebook'     => array( 'Facebook link (leave empty to hide the icon)', 'url' ),
		'x'            => array( 'X (Twitter) link', 'url' ),
		'instagram'    => array( 'Instagram link', 'url' ),
		'pinterest'    => array( 'Pinterest link', 'url' ),
		'takealot_url' => array( 'Takealot link', 'url' ),
		'amazon_url'   => array( 'Amazon link', 'url' ),
		'video_id'     => array( 'Home page YouTube video ID (the part after watch?v=)', 'text' ),
		'form_email'   => array( 'Send contact form messages to (empty = the site admin email)', 'email' ),
		'email'        => array( 'Public email address shown on the site (leave empty to hide)', 'email' ),
		'phone'        => array( 'Public phone number shown on the site (leave empty to hide)', 'text' ),
		'address'      => array( 'Public address shown on the site (leave empty to hide)', 'text' ),
		'about'        => array( 'Short description in the footer', 'textarea' ),
		'copyright'    => array( 'Footer copyright name', 'text' ),
	);
	$d = ybox_defaults();
	foreach ( $fields as $key => $f ) {
		$san = 'url' === $f[1] ? 'esc_url_raw' : ( 'email' === $f[1] ? 'sanitize_email' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_setting( 'ybox_' . $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $san ) );
		$wp_customize->add_control( 'ybox_' . $key, array( 'label' => $f[0], 'section' => 'ybox_options', 'type' => $f[1] ) );
	}
}
add_action( 'customize_register', 'ybox_customize_register' );

/* ----------------------------------------------------------
 * 3. Template helpers
 * -------------------------------------------------------- */
function ybox_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id && ( $src = wp_get_attachment_image_url( $id, 'full' ) ) ) {
		return $src;
	}
	return content_url( 'uploads/2024/08/YBox-Logo-Small.png' );
}

function ybox_upload( $path ) {
	return content_url( 'uploads/' . ltrim( $path, '/' ) );
}

function ybox_icon( $name ) {
	$icons = array(
		'facebook'  => '<path d="M14 8.5V6.6c0-.9.6-1.1 1-1.1h2.6V1.5L14 1.5C10.1 1.5 9.2 4.4 9.2 6.3v2.2H6.9v4h2.3V22.5h4.8V12.5h3.3l.4-4z"/>',
		'x'         => '<path d="M17.8 2.5h3.2l-7 8 8.2 11h-6.4l-5-6.6-5.8 6.6H1.8l7.5-8.6L1.4 2.5H8l4.5 6 5.3-6zm-1.1 17.1h1.8L7.1 4.3H5.2l11.5 15.3z"/>',
		'instagram' => '<path d="M12 7.3A4.7 4.7 0 1 0 12 16.7 4.7 4.7 0 0 0 12 7.3zm0 7.8a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zM17 6a1.1 1.1 0 1 1-2.2 0A1.1 1.1 0 0 1 17 6zm3.1 1.1c-.1-1.5-.4-2.8-1.5-3.8S16.3 1.9 14.8 1.8C13.3 1.7 10.7 1.7 9.2 1.8 7.7 1.9 6.4 2.2 5.4 3.3S4 5.7 3.9 7.2c-.1 1.5-.1 6.1 0 7.6.1 1.5.4 2.8 1.5 3.8s2.3 1.4 3.8 1.5c1.5.1 6.1.1 7.6 0 1.5-.1 2.8-.4 3.8-1.5s1.4-2.3 1.5-3.8c.1-1.5.1-6.1 0-7.6zM18.3 17.9a3.1 3.1 0 0 1-1.8 1.8c-1.2.5-4.1.4-5.4.4s-4.2.1-5.4-.4a3.1 3.1 0 0 1-1.8-1.8c-.5-1.2-.4-4.1-.4-5.4s-.1-4.2.4-5.4A3.1 3.1 0 0 1 5.7 5.3c1.2-.5 4.1-.4 5.4-.4s4.2-.1 5.4.4a3.1 3.1 0 0 1 1.8 1.8c.5 1.2.4 4.1.4 5.4s.1 4.2-.4 5.4z"/>',
		'pinterest' => '<path d="M12.3 1.5C6.6 1.5 3.7 5.6 3.7 9c0 2.1.8 3.9 2.4 4.6.3.1.5 0 .6-.3l.2-.9c.1-.3 0-.4-.2-.7-.5-.6-.8-1.3-.8-2.4 0-3 2.3-5.8 5.9-5.8 3.2 0 5 2 5 4.6 0 3.4-1.5 6.3-3.8 6.3-1.2 0-2.2-1-1.9-2.3.4-1.5 1.1-3.2 1.1-4.3 0-1-.5-1.8-1.6-1.8-1.3 0-2.3 1.3-2.3 3.1 0 1.1.4 1.9.4 1.9l-1.5 6.5c-.4 1.9-.1 4.3 0 4.5 0 .1.2.2.3.1.1-.1 1.4-1.8 1.9-3.4l.7-2.9c.4.7 1.4 1.3 2.6 1.3 3.4 0 5.7-3.1 5.7-7.3 0-3.2-2.7-6.1-6.7-6.1z"/>',
		'search'    => '<path d="M10 2a8 8 0 0 1 6.3 12.9l5.4 5.4-1.4 1.4-5.4-5.4A8 8 0 1 1 10 2zm0 2a6 6 0 1 0 0 12 6 6 0 0 0 0-12z"/>',
		'bars'      => '<path d="M3 5h18v2.5H3zM3 10.75h18v2.5H3zM3 16.5h18V19H3z"/>',
		'up'        => '<path d="M12 6l9 9-2 2-7-7-7 7-2-2z"/>',
		'play'      => '<path d="M8 5v14l11-7z"/>',
	);
	return isset( $icons[ $name ] ) ? '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>' : '';
}

function ybox_social_links() {
	$labels = array( 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'pinterest' => 'Pinterest' );
	$out    = '';
	foreach ( $labels as $key => $label ) {
		$url = ybox_opt( $key );
		if ( $url ) {
			$out .= sprintf( '<li><a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a></li>', esc_url( $url ), esc_attr( $label ), ybox_icon( $key ) );
		}
	}
	if ( $out ) {
		echo '<ul class="social">' . $out . '</ul>'; // phpcs:ignore -- escaped above.
	}
}

function ybox_menu_fallback() {
	echo '<ul class="menu">';
	wp_list_pages( array( 'title_li' => '', 'depth' => 2 ) );
	echo '</ul>';
}

function ybox_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

function ybox_breadcrumbs() {
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<div class="breadcrumbs">', '</div>' );
		return;
	}
	echo '<div class="breadcrumbs"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a> &gt; ';
	if ( is_home() ) {
		echo esc_html( single_post_title( '', false ) );
	} elseif ( is_search() ) {
		echo esc_html__( 'Search', 'ybox' );
	} else {
		echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
	}
	echo '</div>';
}

function ybox_post_meta() {
	$cats = array_filter( get_the_category(), function ( $c ) {
		return 'uncategorized' !== $c->slug;
	} );
	echo '<span class="meta-left">';
	echo esc_html__( 'By', 'ybox' ) . ' ' . esc_html( get_the_author() );
	echo '<span class="sep">|</span>' . esc_html( get_the_date( 'd/m/Y' ) );
	if ( $cats ) {
		$links = array();
		foreach ( $cats as $c ) {
			$links[] = '<a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>';
		}
		echo '<span class="sep">|</span>' . implode( ', ', $links ); // phpcs:ignore -- escaped above.
	}
	if ( comments_open() ) {
		echo '<span class="sep">|</span>';
		comments_popup_link( __( '0 Comments', 'ybox' ), __( '1 Comment', 'ybox' ), __( '% Comments', 'ybox' ) );
	}
	echo '</span>';
}

function ybox_contact_url() {
	$page = get_page_by_path( 'contact-us' );
	return $page ? get_permalink( $page ) : home_url( '/contact-us/' );
}

function ybox_has_social() {
	foreach ( array( 'facebook', 'x', 'instagram', 'pinterest' ) as $k ) {
		if ( ybox_opt( $k ) ) {
			return true;
		}
	}
	return false;
}

/* Home page questions – also sent to Google as FAQ structured data. */
function ybox_faqs() {
	return array(
		array( 'How long does a yBox take to assemble?', 'About one second. The self-folding design means you simply pop the box open, with no folding, tape or tools needed.' ),
		array( 'What size is a yBox?', 'Once popped up, a yBox measures 44 cm long, 33 cm wide and 29.5 cm high.' ),
		array( 'How many lever arch files fit in a yBox?', 'A yBox holds 5–6 lever arch files, depending on how full they are. It also takes loose A4 and foolscap files and folders.' ),
		array( 'How heavy can a packed yBox be?', 'We recommend packing each box to no more than 15 kg, in line with manual-handling health and safety guidelines, so it can be lifted and moved safely.' ),
		array( 'What is yBox made from?', 'Premium-grade corrugated cardboard, chosen so the box keeps its shape when stacked and your files stay protected.' ),
		array( 'Can the lid be sealed?', 'Yes. Holes in the lid and the box base take security seals, so you can see whether a box has been opened.' ),
		array( 'Is yBox suitable for off-site records storage?', 'Yes. yBox can be sealed, labelled and stacked, and its handles make it easy to collect and move. If you use an off-site storage provider, check their box requirements before ordering in bulk.' ),
		array( 'How long should a South African business keep its records?', 'It depends on the record. SARS requires supporting documents to be kept for five years from the date a tax return is submitted, and other laws, such as the Companies Act, set their own periods. Check with your accountant or legal adviser for your business.' ),
		array( 'Where can I buy yBox?', 'yBox is available on Takealot and Amazon.co.za. For business or bulk orders, contact us directly.' ),
		array( 'Is yBox made in South Africa?', 'Yes. yBox is proudly manufactured in South Africa under Design Registration Number F2020/01179, and is a member of Proudly South African.' ),
	);
}

function ybox_faq_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$items = array();
	foreach ( ybox_faqs() as $f ) {
		$items[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'ybox_faq_schema', 30 );

/* Blog posts written by the AI tool repeat the title as an <h1> at the top: remove that duplicate. */
function ybox_strip_duplicate_title( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
		return $content;
	}
	$title = trim( wp_strip_all_tags( get_the_title() ) );
	return preg_replace_callback( '/^\s*<h1[^>]*>(.*?)<\/h1>\s*/is', function ( $m ) use ( $title ) {
		$h = trim( html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES, 'UTF-8' ) );
		return ( 0 === strcasecmp( $h, html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ) ) ? '' : $m[0];
	}, $content, 1 );
}
add_filter( 'the_content', 'ybox_strip_duplicate_title', 20 );

/* Old addresses of removed posts → where visitors should land instead. */
function ybox_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$map  = array(
		'top-7-reasons-self-folding-archive-boxes-boost-office-efficiency-2' => '/top-7-reasons-self-folding-archive-boxes-boost-office-efficiency/',
		'the-essential-guide-to-compliance-ready-document-storage'          => '/ybox-blog/',
		'off-site-storage-what-you-should-know-before-sending-your-files-away' => '/how-to-pack-files-for-off-site-storage/',
		'5-mistakes-businesses-make-with-off-site-document-storage-and-how-to-avoid-them' => '/how-to-pack-files-for-off-site-storage/',
		'why-proper-document-storage-matters-more-than-ever'                => '/how-to-pack-files-for-off-site-storage/',
		'why-the-right-archive-box-is-a-compliance-requirement-not-a-convenience' => '/record-retention-south-africa/',
	);
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ybox_redirects', 1 );

/* ----------------------------------------------------------
 * 4. Old Avada content: hide leftover [fusion_...] codes so
 *    pages like Legal keep showing their text.
 * -------------------------------------------------------- */
function ybox_strip_fusion( $content ) {
	if ( false === strpos( $content, '[fusion_' ) && false === strpos( $content, '[/fusion_' ) ) {
		return $content;
	}
	return preg_replace( '/\[\/?fusion_[^\]]*\]/', '', $content );
}
add_filter( 'the_content', 'ybox_strip_fusion', 5 );
add_filter( 'the_excerpt', 'ybox_strip_fusion', 5 );
add_filter( 'get_the_excerpt', 'ybox_strip_fusion', 5 );

/* ----------------------------------------------------------
 * 5. Contact form (replaces Avada Forms)
 *    Messages are emailed AND saved under "Enquiries" in the
 *    WordPress admin, the same way Avada kept form entries.
 * -------------------------------------------------------- */
function ybox_register_enquiries() {
	register_post_type( 'ybox_enquiry', array(
		'labels'          => array(
			'name'          => __( 'Enquiries', 'ybox' ),
			'singular_name' => __( 'Enquiry', 'ybox' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 26,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'ybox_register_enquiries' );

function ybox_form_fields() {
	return array(
		'company' => array( 'Company Name', 'text', true ),
		'name'    => array( 'Name Surname', 'text', false ),
		'email'   => array( 'Email', 'email', true ),
		'subject' => array( 'Subject', 'text', false ),
		'message' => array( 'How can we help you?', 'textarea', false ),
	);
}

function ybox_handle_contact() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['ybox_contact'] ) ) {
		return;
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact-us/' );
	$back = remove_query_arg( 'ybox_sent', $back );

	if ( ! isset( $_POST['ybox_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ybox_nonce'] ) ), 'ybox_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'ybox_sent', 'error', $back ) . '#contact-form' );
		exit;
	}
	// Spam trap: real visitors never fill this hidden box.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'ybox_sent', 'ok', $back ) . '#contact-form' );
		exit;
	}

	$data = array();
	foreach ( ybox_form_fields() as $key => $f ) {
		$raw          = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore
		$data[ $key ] = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : ( 'email' === $f[1] ? sanitize_email( $raw ) : sanitize_text_field( $raw ) );
		if ( $f[2] && '' === $data[ $key ] ) {
			wp_safe_redirect( add_query_arg( 'ybox_sent', 'missing', $back ) . '#contact-form' );
			exit;
		}
	}
	if ( ! is_email( $data['email'] ) ) {
		wp_safe_redirect( add_query_arg( 'ybox_sent', 'email', $back ) . '#contact-form' );
		exit;
	}

	$lines = array();
	foreach ( ybox_form_fields() as $key => $f ) {
		$lines[] = $f[0] . ': ' . $data[ $key ];
	}
	$body = implode( "\n", $lines );

	wp_insert_post( array(
		'post_type'    => 'ybox_enquiry',
		'post_status'  => 'private',
		'post_title'   => $data['company'] . ' – ' . ( $data['subject'] ? $data['subject'] : $data['email'] ),
		'post_content' => $body,
	) );

	$to      = ybox_opt( 'form_email' ) ? ybox_opt( 'form_email' ) : get_option( 'admin_email' );
	$subject = 'yBox website enquiry: ' . ( $data['subject'] ? $data['subject'] : $data['company'] );
	$headers = array( 'Reply-To: ' . ( $data['name'] ? $data['name'] : $data['company'] ) . ' <' . $data['email'] . '>' );
	$sent    = wp_mail( $to, $subject, $body, $headers );

	// The message is saved in Enquiries even if the email fails, so the visitor sees success.
	wp_safe_redirect( add_query_arg( 'ybox_sent', 'ok', $back ) . '#contact-form' );
	unset( $sent );
	exit;
}
add_action( 'template_redirect', 'ybox_handle_contact' );

function ybox_contact_form() {
	$status   = isset( $_GET['ybox_sent'] ) ? sanitize_key( $_GET['ybox_sent'] ) : ''; // phpcs:ignore
	$messages = array(
		'ok'      => array( 'ok', __( 'Thank you for your message. It has been sent.', 'ybox' ) ),
		'error'   => array( 'err', __( 'There was an error trying to send your message. Please try again later.', 'ybox' ) ),
		'missing' => array( 'err', __( 'Please fill in your company name and email address.', 'ybox' ) ),
		'email'   => array( 'err', __( 'Please enter a valid email address.', 'ybox' ) ),
	);
	ob_start();
	echo '<div id="contact-form" class="ybox-form">';
	if ( isset( $messages[ $status ] ) ) {
		printf( '<div class="form-notice form-notice--%s" role="status">%s</div>', esc_attr( $messages[ $status ][0] ), esc_html( $messages[ $status ][1] ) );
	}
	echo '<form method="post" action="' . esc_url( get_permalink() ) . '">';
	wp_nonce_field( 'ybox_contact', 'ybox_nonce' );
	echo '<input type="hidden" name="ybox_contact" value="1">';
	echo '<div class="hp" aria-hidden="true"><label for="yb-website">Website</label><input type="text" id="yb-website" name="website" tabindex="-1" autocomplete="off"></div>';
	foreach ( ybox_form_fields() as $key => $f ) {
		$id  = 'yb-' . $key;
		$req = $f[2] ? ' required aria-required="true"' : '';
		$ph  = $f[0] . ( $f[2] ? ' *' : '' );
		echo '<div class="field">';
		printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $f[0] ) );
		if ( 'textarea' === $f[1] ) {
			printf( '<textarea id="%1$s" name="%2$s" placeholder="%3$s"%4$s></textarea>', esc_attr( $id ), esc_attr( $key ), esc_attr( $ph ), $req ); // phpcs:ignore
		} else {
			printf( '<input type="%1$s" id="%2$s" name="%3$s" placeholder="%4$s"%5$s>', esc_attr( $f[1] ), esc_attr( $id ), esc_attr( $key ), esc_attr( $ph ), $req ); // phpcs:ignore
		}
		echo '</div>';
	}
	echo '<button type="submit">' . esc_html__( 'Send message', 'ybox' ) . '</button>';
	echo '</form></div>';
	return ob_get_clean();
}
add_shortcode( 'ybox_contact_form', 'ybox_contact_form' );

/* ----------------------------------------------------------
 * 6. Small clean-ups
 * -------------------------------------------------------- */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

add_filter( 'excerpt_length', function () {
	return 30;
} );
add_filter( 'excerpt_more', function () {
	return ' [...]';
} );


/**
 * Undo the lazy-load placeholders that the Avada Core plugin still adds to
 * images. Its loader script only ran with the Avada theme, so without this
 * the images stay blank. Swaps the real addresses back and uses the
 * browser's own lazy loading instead.
 */
function ybox_fix_lazyload( $html ) {
	if ( false === strpos( $html, 'lazyload' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'/<img\b[^>]*\blazyload\b[^>]*>/i',
		function ( $m ) {
			$tag = $m[0];
			if ( preg_match( '/\sdata-orig-src="([^"]*)"/', $tag, $s ) ) {
				$tag = preg_replace( '/\ssrc="[^"]*"/', '', $tag );
				$tag = str_replace( $s[0], ' src="' . $s[1] . '"', $tag );
			}
			if ( preg_match( '/\sdata-srcset="([^"]*)"/', $tag, $s ) ) {
				$tag = preg_replace( '/\ssrcset="[^"]*"/', '', $tag );
				$tag = str_replace( $s[0], ' srcset="' . $s[1] . '"', $tag );
			}
			$tag = str_replace( ' data-sizes="auto"', ' sizes="(max-width: 1260px) 100vw, 1260px"', $tag );
			$tag = preg_replace( '/(class="[^"]*?)\s*\blazyload\b/', '$1', $tag );
			if ( false === strpos( $tag, ' loading=' ) && false === strpos( $tag, 'fetchpriority' ) ) {
				$tag = preg_replace( '/^<img\b/i', '<img loading="lazy"', $tag );
			}
			return $tag;
		},
		$html
	);
}
add_action(
	'template_redirect',
	function () {
		if ( ! is_admin() && ! is_feed() && ! wp_doing_ajax() ) {
			ob_start( 'ybox_fix_lazyload' );
		}
	},
	0
);


/**
 * SEO titles and descriptions for pages Yoast's REST fields can't reach.
 * A title or description typed into Yoast for the page still wins.
 */
function ybox_page_seo() {
	if ( is_front_page() ) {
		return array( 'Archive Boxes That Pop Up in 1 Second | Made in SA | yBox', 'Stop folding and taping archive boxes. yBox pops up ready in one second, stacks strong and seals shut. Made in South Africa. Buy on Takealot or Amazon.' );
	}
	if ( is_home() ) {
		return array( 'Record Keeping and Office Filing Tips | yBox Blog', 'Practical guides for South African offices on archiving files, record keeping, off-site storage and office moves, from the makers of yBox pop-up archive boxes.' );
	}
	if ( is_page( 'archive-box' ) ) {
		return array( 'Archive Box Size and Specs: 5–6 Lever Arch Files | yBox', 'yBox pop-up archive box: 44 × 33 × 29.5 cm, holds 5–6 lever arch files, pops up in one second with no tape. Made in South Africa.' );
	}
	if ( is_page( 'bulk-archive-boxes' ) ) {
		return array( 'Bulk Archive Boxes for Business | Made in South Africa | yBox', 'Order South African-made pop-up archive boxes in bulk for records centres, law firms, practices, schools and office moves. Request a quote from yBox.' );
	}
	if ( is_page( 'contact-us' ) ) {
		return array( 'Contact yBox | Bulk Archive Box Orders in South Africa', 'Need archive boxes in bulk for your office, practice or records centre? Contact yBox, the South African-made pop-up archive box, about business orders.' );
	}
	if ( is_page( 'legal' ) ) {
		return array( '', 'Legal information for ybox.co.za, the website of yBox, the South African-made pop-up archive box.' );
	}
	if ( is_page( 'privacy-policy' ) ) {
		return array( '', 'How ybox.co.za collects, uses and protects your personal information, in line with POPIA.' );
	}
	if ( is_page( 'cookie-policy-za' ) ) {
		return array( '', 'How ybox.co.za uses cookies and how you can manage your cookie preferences.' );
	}
	return array( '', '' );
}
function ybox_seo_own( $key ) {
	$id = is_front_page() ? (int) get_option( 'page_on_front' ) : ( is_home() ? (int) get_option( 'page_for_posts' ) : ( is_page() ? get_queried_object_id() : 0 ) );
	return $id ? trim( (string) get_post_meta( $id, '_yoast_wpseo_' . $key, true ) ) : '';
}
add_filter( 'wpseo_title', function ( $t ) {
	$s = ybox_page_seo();
	return ( $s[0] && '' === ybox_seo_own( 'title' ) ) || ( $s[0] && is_front_page() ) ? $s[0] : $t;
}, 20 );
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $ybox_f ) {
	add_filter( $ybox_f, function ( $d ) {
		$s = ybox_page_seo();
		return ( $s[1] && ( '' === ybox_seo_own( 'metadesc' ) || is_front_page() ) ) ? $s[1] : $d;
	}, 20 );
}
add_filter( 'wpseo_opengraph_title', function ( $t ) {
	$s = ybox_page_seo();
	return $s[0] ? $s[0] : $t;
}, 20 );

/** Product details for search engines and AI assistants (home page). */
add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_page( 'archive-box' ) ) {
		return;
	}
	$url  = home_url( '/' );
	$data = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'Product',
		'@id'             => $url . '#product',
		'name'            => 'yBox pop-up archive box',
		'url'             => home_url( '/archive-box/' ),
		'description'     => 'yBox is a South African-made archive box that pops up ready to use in one second, with no folding or tape. It is made from corrugated cardboard, measures 44 x 33 x 29.5 cm assembled, holds 5-6 lever arch files, and has built-in handles and holes for security seals.',
		'brand'           => array( '@type' => 'Brand', 'name' => 'yBox' ),
		'manufacturer'    => array( '@type' => 'Organization', 'name' => 'yBox', 'url' => $url ),
		'countryOfOrigin' => array( '@type' => 'Country', 'name' => 'South Africa' ),
		'material'        => 'Corrugated cardboard',
		'category'        => 'Archive boxes',
		'image'           => ybox_upload( '2025/10/Self-Folding-Pop-Up-Archive-Bankers-Filing-Storage-Box.png' ),
		'depth'           => array( '@type' => 'QuantitativeValue', 'value' => 44, 'unitCode' => 'CMT' ),
		'width'           => array( '@type' => 'QuantitativeValue', 'value' => 33, 'unitCode' => 'CMT' ),
		'height'          => array( '@type' => 'QuantitativeValue', 'value' => 29.5, 'unitCode' => 'CMT' ),
		'additionalProperty' => array(
			array( '@type' => 'PropertyValue', 'name' => 'Capacity', 'value' => '5–6 lever arch files, depending on how full they are' ),
			array( '@type' => 'PropertyValue', 'name' => 'Recommended packed weight', 'value' => 'Up to 15 kg, in line with manual-handling guidelines' ),
			array( '@type' => 'PropertyValue', 'name' => 'Assembly', 'value' => 'Self-folding, pops up in about one second, no tape or tools' ),
			array( '@type' => 'PropertyValue', 'name' => 'Security', 'value' => 'Holes in lid and base for security seals' ),
			array( '@type' => 'PropertyValue', 'name' => 'Handling', 'value' => 'Built-in carry handles' ),
			array( '@type' => 'PropertyValue', 'name' => 'Registered design', 'value' => 'F2020/01179 (South Africa)' ),
		),
		'isRelatedTo'     => array_values( array_filter( array(
			ybox_opt( 'takealot_url' ) ? array( '@type' => 'WebPage', 'name' => 'yBox on Takealot', 'url' => ybox_opt( 'takealot_url' ) ) : null,
			ybox_opt( 'amazon_url' ) ? array( '@type' => 'WebPage', 'name' => 'yBox on Amazon.co.za', 'url' => ybox_opt( 'amazon_url' ) ) : null,
		) ) ),
	);
	$vid = ybox_opt( 'video_id' );
	if ( $vid ) {
		$data['subjectOf'] = array(
			'@type'        => 'VideoObject',
			'name'         => 'yBox archive box popping up in one second',
			'description'  => 'A yBox self-folding archive box popping up ready to use, with no folding or tape.',
			'thumbnailUrl' => 'https://i.ytimg.com/vi/' . $vid . '/hqdefault.jpg',
			'embedUrl'     => 'https://www.youtube.com/embed/' . $vid,
			'contentUrl'   => 'https://www.youtube.com/watch?v=' . $vid,
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 30 );


/* ----------------------------------------------------------
 * Business details for Google and AI assistants (added to
 * Yoast's Organization data): email and area.
 * -------------------------------------------------------- */
add_filter( 'wpseo_schema_organization', function ( $data ) {
	if ( ybox_opt( 'email' ) ) {
		$data['email']        = ybox_opt( 'email' );
		$data['contactPoint'] = array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'sales',
			'email'             => ybox_opt( 'email' ),
			'areaServed'        => 'ZA',
			'availableLanguage' => 'en',
		);
	}
	if ( ybox_opt( 'address' ) ) {
		$data['address'] = array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Rynfield, Benoni',
			'addressRegion'   => 'Gauteng',
			'addressCountry'  => 'ZA',
		);
	}
	$data['description'] = 'yBox makes self-folding pop-up archive boxes in South Africa that are ready to use in one second, with no folding or tape.';
	$data['areaServed']  = 'ZA';
	return $data;
}, 20 );

/* ----------------------------------------------------------
 * One-off: copy the old Avada form messages into Enquiries,
 * so they are kept when the Avada plugins are removed.
 * -------------------------------------------------------- */
function ybox_migrate_avada_entries() {
	global $wpdb;
	$subs_t = $wpdb->prefix . 'fusion_form_submissions';
	$ent_t  = $wpdb->prefix . 'fusion_form_entries';
	$fld_t  = $wpdb->prefix . 'fusion_form_fields';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $subs_t ) ) !== $subs_t ) {
		return array( 'error' => 'no table' );
	}
	$labels = array();
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $fld_t ) ) === $fld_t ) {
		foreach ( $wpdb->get_results( "SELECT id, field_name, field_label FROM {$fld_t}" ) as $f ) { // phpcs:ignore
			$labels[ $f->id ] = $f->field_label ? $f->field_label : $f->field_name;
		}
	}
	$done = 0;
	$skip = 0;
	foreach ( $wpdb->get_results( "SELECT * FROM {$subs_t} ORDER BY id" ) as $sub ) { // phpcs:ignore
		$key = 'avada-' . $sub->id;
		if ( get_posts( array( 'post_type' => 'ybox_enquiry', 'post_status' => 'any', 'meta_key' => '_ybox_source', 'meta_value' => $key, 'fields' => 'ids' ) ) ) {
			$skip++;
			continue;
		}
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT field_id, value FROM {$ent_t} WHERE submission_id = %d ORDER BY id", $sub->id ) ); // phpcs:ignore
		$lines = array();
		$vals  = array();
		foreach ( $rows as $r ) {
			$label   = isset( $labels[ $r->field_id ] ) ? $labels[ $r->field_id ] : 'Field ' . $r->field_id;
			$lines[] = $label . ': ' . $r->value;
			$vals[]  = $r->value;
		}
		$lines[] = '';
		$lines[] = '(Copied from the old Avada form, submitted ' . $sub->time . ')';
		$title   = trim( implode( ' – ', array_slice( array_filter( $vals ), 0, 2 ) ) );
		$id      = wp_insert_post( array(
			'post_type'     => 'ybox_enquiry',
			'post_status'   => 'private',
			'post_title'    => $title ? wp_html_excerpt( $title, 90, '…' ) : 'Old website enquiry ' . $sub->id,
			'post_content'  => implode( "\n", $lines ),
			'post_date'     => $sub->time,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_ybox_source', $key );
			$done++;
		}
	}
	return array( 'copied' => $done, 'already' => $skip );
}
add_action( 'wp_ajax_ybox_migrate_avada', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'ybox_migrate', 'n', false ) ) {
		wp_send_json_error( 'not allowed', 403 );
	}
	wp_send_json_success( ybox_migrate_avada_entries() );
} );
add_action( 'wp_ajax_ybox_migrate_nonce', function () {
	if ( current_user_can( 'manage_options' ) ) {
		wp_send_json_success( wp_create_nonce( 'ybox_migrate' ) );
	}
	wp_send_json_error( 'not allowed', 403 );
} );


/* ----------------------------------------------------------
 * Social sharing locale: South African English (Yoast falls
 * back to en_US otherwise).
 * -------------------------------------------------------- */
add_filter( 'wpseo_og_locale', function () {
	return 'en_ZA';
}, 20 );


/* ----------------------------------------------------------
 * Cookie consent (replaces Complianz).
 * - Google Consent Mode v2: analytics and ads cookies stay off
 *   until the visitor accepts. Essential cookies always on.
 * - Choice stored for 12 months in the ybox_consent cookie.
 * - [ybox_cookie_settings] shortcode and footer link reopen it.
 * -------------------------------------------------------- */
function ybox_consent_head() {
	?>
<script id="ybox-consent-default">
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', {
	ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
	analytics_storage: 'denied', functionality_storage: 'granted', security_storage: 'granted',
	wait_for_update: 500
});
gtag('set', 'ads_data_redaction', true);
(function () {
	var m = document.cookie.match(/(?:^|; )ybox_consent=([^;]*)/);
	if (!m) { return; }
	var c = decodeURIComponent(m[1]);
	var a = c.indexOf('a1') > -1 ? 'granted' : 'denied', k = c.indexOf('m1') > -1 ? 'granted' : 'denied';
	gtag('consent', 'update', { analytics_storage: a, ad_storage: k, ad_user_data: k, ad_personalization: k });
})();
</script>
	<?php
}
add_action( 'wp_head', 'ybox_consent_head', 1 );

function ybox_consent_banner() {
	if ( is_admin() ) {
		return;
	}
	$cookie_url  = home_url( '/cookie-policy-za/' );
	$privacy_url = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );
	?>
<div id="ybox-consent" class="consent" role="dialog" aria-modal="false" aria-labelledby="ybox-consent-title" hidden>
	<div class="consent__inner">
		<p id="ybox-consent-title" class="consent__title"><?php esc_html_e( 'Cookies on ybox.co.za', 'ybox' ); ?></p>
		<p class="consent__text">
			<?php esc_html_e( 'We use essential cookies to run the site. With your permission we also use analytics cookies to see how the site is used, and marketing cookies for Google ads. You can change your choice at any time.', 'ybox' ); ?>
			<a href="<?php echo esc_url( $cookie_url ); ?>"><?php esc_html_e( 'Cookie policy', 'ybox' ); ?></a> ·
			<a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy policy', 'ybox' ); ?></a>
		</p>
		<div class="consent__prefs" hidden>
			<label><input type="checkbox" checked disabled> <strong><?php esc_html_e( 'Essential', 'ybox' ); ?></strong> – <?php esc_html_e( 'needed for the site to work, always on', 'ybox' ); ?></label>
			<label><input type="checkbox" data-c="a"> <strong><?php esc_html_e( 'Analytics', 'ybox' ); ?></strong> – <?php esc_html_e( 'Google Analytics, anonymous visit statistics', 'ybox' ); ?></label>
			<label><input type="checkbox" data-c="m"> <strong><?php esc_html_e( 'Marketing', 'ybox' ); ?></strong> – <?php esc_html_e( 'Google ads and ad measurement', 'ybox' ); ?></label>
		</div>
		<div class="consent__buttons">
			<button type="button" class="btn btn--primary" data-act="all"><?php esc_html_e( 'Accept all', 'ybox' ); ?></button>
			<button type="button" class="btn btn--outline" data-act="none"><?php esc_html_e( 'Reject non-essential', 'ybox' ); ?></button>
			<button type="button" class="btn btn--link" data-act="prefs"><?php esc_html_e( 'Choose', 'ybox' ); ?></button>
			<button type="button" class="btn btn--primary" data-act="save" hidden><?php esc_html_e( 'Save my choice', 'ybox' ); ?></button>
		</div>
	</div>
</div>
<script>
(function () {
	var box = document.getElementById('ybox-consent'); if (!box) { return; }
	var prefs = box.querySelector('.consent__prefs'), cA = box.querySelector('[data-c="a"]'), cM = box.querySelector('[data-c="m"]');
	var bSave = box.querySelector('[data-act="save"]'), bPrefs = box.querySelector('[data-act="prefs"]');
	function read() { var m = document.cookie.match(/(?:^|; )ybox_consent=([^;]*)/); return m ? decodeURIComponent(m[1]) : null; }
	function save(a, m) {
		var v = 'a' + (a ? 1 : 0) + 'm' + (m ? 1 : 0) + '.' + Date.now();
		document.cookie = 'ybox_consent=' + encodeURIComponent(v) + '; max-age=31536000; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
		var k = m ? 'granted' : 'denied';
		if (typeof gtag === 'function') { gtag('consent', 'update', { analytics_storage: a ? 'granted' : 'denied', ad_storage: k, ad_user_data: k, ad_personalization: k }); }
		box.hidden = true;
	}
	function open(showPrefs) {
		var c = read() || '';
		cA.checked = c.indexOf('a1') > -1; cM.checked = c.indexOf('m1') > -1;
		prefs.hidden = !showPrefs; bSave.hidden = !showPrefs; bPrefs.hidden = !!showPrefs;
		box.hidden = false;
	}
	box.addEventListener('click', function (e) {
		var act = e.target.getAttribute('data-act');
		if (act === 'all') { save(true, true); }
		else if (act === 'none') { save(false, false); }
		else if (act === 'prefs') { open(true); }
		else if (act === 'save') { save(cA.checked, cM.checked); }
	});
	document.addEventListener('click', function (e) {
		var l = e.target.closest && e.target.closest('.ybox-cookie-settings');
		if (l) { e.preventDefault(); open(true); }
	});
	if (!read()) { open(false); }
})();
</script>
	<?php
}
add_action( 'wp_footer', 'ybox_consent_banner', 5 );

add_shortcode( 'ybox_cookie_settings', function () {
	return '<a href="#" class="ybox-cookie-settings btn btn--outline">' . esc_html__( 'Change my cookie settings', 'ybox' ) . '</a>';
} );


/* ----------------------------------------------------------
 * Theme self-updater. Once a day, reads info.json from the
 * claude-ybox/ybox-theme GitHub repository. A newer version is
 * shown under Appearance > Themes and Dashboard > Updates, and
 * installed automatically after a SHA-256 integrity check.
 * -------------------------------------------------------- */
define( 'YBOX_THEME_INFO_URL', 'https://raw.githubusercontent.com/claude-ybox/ybox-theme/main/info.json' );
define( 'YBOX_THEME_PKG_PREFIX', 'https://raw.githubusercontent.com/claude-ybox/ybox-theme/' );

function ybox_theme_remote_info( $force = false ) {
	$info = get_site_transient( 'ybox_theme_update_info' );
	if ( $force || false === $info ) {
		$info = 'none';
		$res  = wp_remote_get( YBOX_THEME_INFO_URL, array( 'timeout' => 10 ) );
		if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
			$data = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( is_array( $data ) && ! empty( $data['version'] ) && ! empty( $data['download_url'] ) && ! empty( $data['sha256'] )
				&& 0 === strpos( $data['download_url'], YBOX_THEME_PKG_PREFIX ) ) {
				$info = $data;
			}
		}
		set_site_transient( 'ybox_theme_update_info', $info, DAY_IN_SECONDS );
	}
	return is_array( $info ) ? $info : null;
}

add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}
	$info = ybox_theme_remote_info();
	$item = array(
		'theme'        => 'ybox',
		'new_version'  => $info ? $info['version'] : YBOX_VERSION,
		'url'          => 'https://github.com/claude-ybox/ybox-theme',
		'package'      => $info ? $info['download_url'] : '',
		'requires'     => $info && isset( $info['requires'] ) ? $info['requires'] : '',
		'requires_php' => $info && isset( $info['requires_php'] ) ? $info['requires_php'] : '',
	);
	if ( $info && version_compare( $info['version'], YBOX_VERSION, '>' ) ) {
		$transient->response['ybox'] = $item;
		unset( $transient->no_update['ybox'] );
	} else {
		$transient->no_update['ybox'] = $item;
		unset( $transient->response['ybox'] );
	}
	return $transient;
} );

add_filter( 'upgrader_pre_download', function ( $reply, $package ) {
	if ( false !== $reply || ! is_string( $package ) || 0 !== strpos( $package, YBOX_THEME_PKG_PREFIX ) ) {
		return $reply;
	}
	$info = ybox_theme_remote_info( true );
	if ( ! $info || $info['download_url'] !== $package ) {
		return new WP_Error( 'ybox_theme_info', 'yBox theme: could not confirm the update details.' );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$file = download_url( $package, 60 );
	if ( is_wp_error( $file ) ) {
		return $file;
	}
	if ( ! hash_equals( strtolower( $info['sha256'] ), hash_file( 'sha256', $file ) ) ) {
		wp_delete_file( $file );
		return new WP_Error( 'ybox_theme_hash', 'yBox theme: the downloaded update failed its integrity check and was not installed.' );
	}
	return $file;
}, 10, 2 );

add_filter( 'auto_update_theme', function ( $update, $item ) {
	if ( isset( $item->theme ) && 'ybox' === $item->theme ) {
		return true;
	}
	return $update;
}, 10, 2 );
