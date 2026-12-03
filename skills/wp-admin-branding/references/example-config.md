# Example: real-estate site (Arabic, RTL)

Site sections: properties (`property` CPT with categories/sections/tags), customers
(`client_customer` CPT), ad requests from the front-end form (`client_lead` CPT), users.
Theme tokens: IBM Plex Sans Arabic, ink `#141414`, brand blue `#0b40ef`, warm soft background.

```php
add_filter(
	'wab_config',
	function ( $c ) {
		$c['menu'] = array(
			'edit.php?post_type=property'        => array( 'home', '' ),
			'edit.php?post_type=client_customer' => array( 'users', '' ),
			'edit.php?post_type=client_lead'     => array( 'inbox', '' ),
			'users.php'                          => array( 'user', 'المستخدمين' ), // core label is "أعضاء"
			'profile.php'                        => array( 'user', 'الملف الشخصي' ),
		);
		$c['start']    = 'edit.php?post_type=property';
		$c['logo']     = get_template_directory_uri() . '/assets/brand/logo-horizontal-480.webp';
		$c['font_url'] = 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap';
		$c['tokens']   = array(
			'font'       => '"IBM Plex Sans Arabic", system-ui, sans-serif',
			'ink'        => '#141414',
			'text'       => '#222222',
			'muted'      => '#6e6e6b',
			'brand'      => '#0b40ef',
			'brand-soft' => '#eef3ff',
			'bg'         => '#f7f7f5',
			'soft'       => '#f0f0ed',
			'line'       => '#ebebe8',
			'line-2'     => '#dededa',
		);
		$c['footer'] = array(
			array( 'إعدادات الموقع', admin_url( 'admin.php?page=client-settings' ), 'settings', 'manage_options' ),
		);
		return $c;
	}
);
```

Notes from that project:
- The plugin's own "dashboard" page was dropped from the sidebar because the client asked for
  exactly four sections; its settings page moved to the sidebar footer.
- A count bubble on "ad requests" (new, unopened items) is appended by the plugin to the menu
  label; the template keeps bubbles when a label is overridden.
- The client's admin used the "Modern" colour scheme — the reason the neutralising CSS block exists.
