<?php
/**
 * WP Admin Branding — a calm, branded wp-admin that follows the site theme.
 *
 * Drop this file into the project plugin (or wp-content/mu-plugins/) together
 * with admin-ui.css, then edit wab_config(). Plain PHP + CSS, no build step.
 *
 * What it does:
 *  - Sidebar shows only the sections listed in 'menu' (in that order), with
 *    stroke SVG icons, the site logo, and a footer (user, settings, site, logout).
 *  - Hides the admin bar, footer, help/screen-options tabs and core update nags.
 *  - Sends /wp-admin and logins to 'start'.
 *  - Restyles lists, edit screens, forms, notices and the login screen.
 *  - Administrators get a switch to return to the default WordPress dashboard
 *    (per user) and an admin-bar button to come back.
 *
 * Rename the `wab_` prefix (functions, meta key, actions) and the `wab-` /
 * `--wab-` CSS prefix if the project already uses something similar.
 * Hidden screens are NOT secured — they still open by URL. Use capabilities
 * for real access control.
 */

defined( 'ABSPATH' ) || exit;

/* ==========================================================================
   1. Configuration — edit this per project
   ========================================================================== */

function wab_config() {
	static $config = null;
	if ( null !== $config ) {
		return $config;
	}
	$config = apply_filters(
		'wab_config',
		array(
			// Sidebar sections in order: menu slug => [ icon, label override ('' keeps WordPress label) ].
			// Icons: see wab_icons(). Slugs: 'edit.php', 'edit.php?post_type=page', 'edit.php?post_type=X',
			// 'upload.php', 'users.php', 'profile.php', 'admin.php?page=X' (pass just 'X' for plugin pages).
			'menu'      => array(
				'edit.php?post_type=page' => array( 'file', '' ),
				'upload.php'              => array( 'image', '' ),
				'users.php'               => array( 'user', '' ),
				'profile.php'             => array( 'user', '' ), // Shown to users who cannot list users.
			),
			// Screen opened by /wp-admin and after login (relative to admin_url()).
			'start'     => 'edit.php?post_type=page',
			// Logo shown at the top of the sidebar and on the login screen.
			'logo'      => get_template_directory_uri() . '/assets/logo.png',
			// Web font used by the site theme (empty string = system font).
			'font_url'  => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap',
			// Design tokens copied from the site theme (any key of :root in admin-ui.css without "--wab-").
			'tokens'    => array(
				'font'       => '"IBM Plex Sans Arabic", system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif',
				'ink'        => '#141414',
				'brand'      => '#0b40ef',
				'brand-soft' => '#eef3ff',
				'bg'         => '#f7f7f5',
			),
			// Extra links in the sidebar footer: [ label, url, icon, capability ].
			'footer'    => array(
				array( 'الإعدادات', admin_url( 'options-general.php' ), 'settings', 'manage_options' ),
			),
			'site_link' => 'عرض الموقع',     // '' to hide.
			'logout'    => 'تسجيل الخروج',
			'toggle'    => true,             // Administrators can switch to the default dashboard.
			'toggle_text' => array(
				'title' => 'التنسيق الاحترافي',
				'hint'  => 'إيقافه يعيد لوحة ووردبريس',
				'back'  => '✦ تفعيل التنسيق الاحترافي',
			),
			'login'     => true,             // Brand the login screen.
		)
	);
	return $config;
}

/* ==========================================================================
   2. Icons (24×24 stroke, matches most theme icon sets)
   ========================================================================== */

function wab_icons() {
	return array(
		'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/>',
		'building' => '<path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"/><path d="M16 9h2a2 2 0 0 1 2 2v10"/><path d="M8 7h4M8 11h4M8 15h4M3 21h18"/>',
		'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8"/><path d="M18 14.2A6.5 6.5 0 0 1 21.5 20"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'inbox'    => '<path d="M3 13.5h5l1.5 2.5h5l1.5-2.5h5"/><path d="M5.6 5h12.8l2.6 8.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-5.5L5.6 5Z"/>',
		'file'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
		'pen'      => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
		'image'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/>',
		'tag'      => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9Z"/><circle cx="8" cy="8" r="1.5"/>',
		'cart'     => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a1 1 0 0 0 1 .8h9.7a1 1 0 0 0 1-.8L21 7H6"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'chart'    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'chat'     => '<path d="M21 12a8 8 0 0 1-11.7 7.1L4 20l1-4.4A8 8 0 1 1 21 12Z"/>',
		'layers'   => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/>',
		'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>',
		'external' => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>',
		'logout'   => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'sparkle'  => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3Z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z"/>',
	);
}

function wab_svg( $name, $size = 20 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( wab_icons()[ $name ] ?? '' ) . '</svg>';
}

function wab_icon_uri( $name ) {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ( wab_icons()[ $name ] ?? '' ) . '</svg>';
	return 'data:image/svg+xml,' . rawurlencode( $svg );
}

/* ==========================================================================
   3. On/off per user (administrators may switch to the default dashboard)
   ========================================================================== */

function wab_on() {
	static $on = null;
	if ( null === $on ) {
		$uid = get_current_user_id();
		$on  = ! ( wab_config()['toggle'] && $uid && current_user_can( 'manage_options' ) && get_user_meta( $uid, 'wab_classic_admin', true ) );
	}
	return $on;
}

function wab_toggle_url( $mode ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=wab_toggle&mode=' . $mode ), 'wab_toggle' );
}

add_action(
	'admin_post_wab_toggle',
	function () {
		check_admin_referer( 'wab_toggle' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		if ( 'classic' === ( $_GET['mode'] ?? '' ) ) {
			update_user_meta( get_current_user_id(), 'wab_classic_admin', 1 );
			$to = admin_url( 'index.php' );
		} else {
			delete_user_meta( get_current_user_id(), 'wab_classic_admin' );
			$to = admin_url( wab_config()['start'] );
		}
		wp_safe_redirect( $to );
		exit;
	}
);

add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( wab_on() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$bar->add_node(
			array(
				'id'     => 'wab-back',
				'parent' => 'top-secondary',
				'title'  => esc_html( wab_config()['toggle_text']['back'] ),
				'href'   => wab_toggle_url( 'pro' ),
			)
		);
	},
	5
);

/* ==========================================================================
   4. Sidebar: only the configured sections
   ========================================================================== */

/** Normalised menu slugs, e.g. 'my-plugin' stays as the plugin page slug. */
function wab_menu_slugs() {
	return array_keys( wab_config()['menu'] );
}

add_action(
	'admin_menu',
	function () {
		global $menu;
		if ( ! wab_on() || ! is_array( $menu ) ) {
			return;
		}
		$conf = wab_config()['menu'];
		$css  = '';
		foreach ( $menu as $i => $item ) {
			$slug = $item[2] ?? '';
			if ( ! isset( $conf[ $slug ] ) ) {
				unset( $menu[ $i ] ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				continue;
			}
			list( $icon, $label ) = $conf[ $slug ] + array( '', '' );
			if ( '' !== $label ) {
				// Keep any count bubble WordPress or a plugin appended to the label.
				$bubble        = preg_match( '/\s*<span.*$/s', $item[0], $m ) ? $m[0] : '';
				$menu[ $i ][0] = esc_html( $label ) . $bubble; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
			if ( $icon && ! empty( $item[5] ) ) {
				$css .= '#' . sanitize_html_class( $item[5] ) . '{--wab-ico:url("' . wab_icon_uri( $icon ) . '")}';
			}
		}
		$GLOBALS['wab_icon_css'] = $css;
	},
	9999
);

add_filter( 'custom_menu_order', fn( $on ) => wab_on() ? true : $on );
add_filter( 'menu_order', fn( $order ) => wab_on() ? wab_menu_slugs() : $order );

/* Start screen instead of the WordPress dashboard. */
add_action(
	'load-index.php',
	function () {
		if ( wab_on() ) {
			wp_safe_redirect( admin_url( wab_config()['start'] ) );
			exit;
		}
	}
);

add_filter(
	'login_redirect',
	function ( $to, $requested, $user ) {
		if ( $user instanceof WP_User && $user->has_cap( 'edit_posts' ) && ( ! $requested || admin_url() === $requested ) ) {
			return admin_url( wab_config()['start'] );
		}
		return $to;
	},
	20,
	3
);

/* No admin bar (front end + dashboard; CSS hides it inside wp-admin). */
add_filter( 'show_admin_bar', fn( $show ) => wab_on() ? false : $show );

/* Quieter screens. */
add_action(
	'admin_init',
	function () {
		if ( ! wab_on() ) {
			return;
		}
		remove_action( 'admin_notices', 'update_nag', 3 );
		remove_action( 'network_admin_notices', 'update_nag', 3 );
		remove_action( 'admin_notices', 'maintenance_nag', 10 );
		add_filter( 'admin_footer_text', '__return_empty_string' );
		add_filter( 'update_footer', '__return_empty_string', 11 );
	}
);

/* ==========================================================================
   5. Assets
   ========================================================================== */

function wab_css_url() {
	return plugins_url( 'admin-ui.css', __FILE__ );
}

function wab_css_ver() {
	$f = __DIR__ . '/admin-ui.css';
	return file_exists( $f ) ? (string) filemtime( $f ) : '1';
}

function wab_tokens_css() {
	$out = '';
	foreach ( (array) wab_config()['tokens'] as $k => $v ) {
		$out .= '--wab-' . sanitize_key( $k ) . ':' . wp_strip_all_tags( $v ) . ';';
	}
	return $out ? ':root{' . $out . '}' : '';
}

function wab_enqueue_base() {
	$c = wab_config();
	if ( $c['font_url'] ) {
		wp_enqueue_style( 'wab-font', $c['font_url'], array(), null );
	}
	wp_enqueue_style( 'wab-admin-ui', wab_css_url(), array(), wab_css_ver() );
	wp_add_inline_style( 'wab-admin-ui', wab_tokens_css() );
}

add_action(
	'admin_enqueue_scripts',
	function () {
		if ( ! wab_on() ) {
			return;
		}
		wab_enqueue_base();
		$css = '#adminmenuwrap::before{background-image:url("' . esc_url( wab_config()['logo'] ) . '")}';
		wp_add_inline_style( 'wab-admin-ui', $css . ( $GLOBALS['wab_icon_css'] ?? '' ) );
	},
	1
);

/* Keep the full sidebar above 782px (WordPress folds it below 960px) + mobile menu button. */
add_action(
	'in_admin_header',
	function () {
		if ( ! wab_on() ) {
			return;
		}
		?>
		<script>
		(function () {
			var b = document.body;
			function fit() { b.classList.toggle('auto-fold', window.innerWidth <= 782); b.classList.remove('folded'); }
			fit(); window.addEventListener('resize', fit);
		})();
		</script>
		<button type="button" class="wab-burger" aria-label="Menu" onclick="document.getElementById('wpwrap').classList.toggle('wp-responsive-open')"><?php echo wab_svg( 'menu', 22 ); // phpcs:ignore ?></button>
		<?php
	}
);

/* Sidebar footer: user, extra links, site, logout, then the switch for administrators. */
add_action(
	'adminmenu',
	function () {
		if ( ! wab_on() ) {
			return;
		}
		$c = wab_config();
		$u = wp_get_current_user();
		echo '<li class="wab-menu-foot">';
		echo '<div class="wab-menu-user">' . get_avatar( $u->ID, 36 ) . '<span><b>' . esc_html( $u->display_name ) . '</b><small>' . esc_html( $u->user_email ) . '</small></span></div>';
		$here = ( is_ssl() ? 'https://' : 'http://' ) . ( $_SERVER['HTTP_HOST'] ?? '' ) . ( $_SERVER['REQUEST_URI'] ?? '' ); // phpcs:ignore
		foreach ( (array) $c['footer'] as $link ) {
			list( $label, $url, $icon, $cap ) = $link + array( '', '', 'settings', 'read' );
			if ( current_user_can( $cap ) ) {
				$on = untrailingslashit( $url ) === untrailingslashit( $here );
				echo '<a href="' . esc_url( $url ) . '"' . ( $on ? ' class="is-on"' : '' ) . '>' . wab_svg( $icon, 18 ) . '<span>' . esc_html( $label ) . '</span></a>'; // phpcs:ignore
			}
		}
		if ( $c['site_link'] ) {
			echo '<a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">' . wab_svg( 'external', 18 ) . '<span>' . esc_html( $c['site_link'] ) . '</span></a>'; // phpcs:ignore
		}
		echo '<a href="' . esc_url( wp_logout_url( wp_login_url() ) ) . '" class="wab-menu-logout">' . wab_svg( 'logout', 18 ) . '<span>' . esc_html( $c['logout'] ) . '</span></a>'; // phpcs:ignore
		echo '</li>';

		if ( $c['toggle'] && current_user_can( 'manage_options' ) ) {
			$t = $c['toggle_text'];
			echo '<li class="wab-menu-classic"><a href="' . esc_url( wab_toggle_url( 'classic' ) ) . '" title="' . esc_attr( $t['hint'] ) . '">'
				. '<span class="wab-ui-ico">' . wab_svg( 'sparkle', 18 ) . '</span>'
				. '<span class="wab-ui-txt"><b>' . esc_html( $t['title'] ) . '</b><small>' . esc_html( $t['hint'] ) . '</small></span>'
				. '<span class="wab-switch is-on" aria-hidden="true"><i></i></span></a></li>'; // phpcs:ignore
		}
	}
);

/* ==========================================================================
   6. Login screen
   ========================================================================== */

add_action(
	'login_enqueue_scripts',
	function () {
		if ( ! wab_config()['login'] ) {
			return;
		}
		wab_enqueue_base();
		wp_add_inline_style( 'wab-admin-ui', '.login h1 a{background-image:url("' . esc_url( wab_config()['logo'] ) . '")!important}' );
	}
);
add_filter( 'login_headerurl', fn( $url ) => wab_config()['login'] ? home_url( '/' ) : $url );
add_filter( 'login_headertext', fn( $text ) => wab_config()['login'] ? get_bloginfo( 'name' ) : $text );
add_filter( 'login_display_language_dropdown', fn( $show ) => wab_config()['login'] ? false : $show );
