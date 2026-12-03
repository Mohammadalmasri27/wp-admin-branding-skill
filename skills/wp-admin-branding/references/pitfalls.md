# Pitfalls (symptom → cause → fix)

Every item below happened on a live client site. The fixes are already in the templates;
keep them when editing.

## Sidebar

**Blue (or other) background covers the whole open section on hover, submenu text turns light.**
Cause: the user's admin colour scheme (e.g. "Modern" `#3858e9`) styles `li.menu-top:hover`,
`.opensub`, `.wp-submenu` and their links with higher specificity.
Fix: the "Neutralise the WordPress admin colour scheme" block — transparent backgrounds on every
`li`/`.wp-submenu` state and explicit colours with `!important` for top-level, current and submenu
links. Check the body class `admin-color-*` when debugging.

**Sidebar shrinks to icons between 783px and 960px.**
Cause: WordPress adds `auto-fold` to `<body>` and folds the menu below 960px.
Fix: inline script in `in_admin_header` toggles `auto-fold` only when `innerWidth <= 782` and
removes `folded`. Do not remove `auto-fold` on phones — WordPress's responsive menu CSS is scoped
to `.auto-fold`.

**No way to open the menu on phones.**
Cause: the hamburger lives in the admin bar, which is hidden.
Fix: own `.wab-burger` button (fixed, top start corner, ≤782px) toggling
`#wpwrap.wp-responsive-open`; widen `.wp-responsive-open #adminmenu*` to the menu width.

**Sidebar scrolls away with the page / overlaps content / long menus cut off.**
Cause: WordPress switches `#adminmenuwrap` between relative and fixed depending on height.
Fix (≥783px): `#adminmenuback` and `#adminmenuwrap` fixed, full height, `overflow-y: auto`,
`overscroll-behavior: contain`, thin scrollbar.

**Ugly fly-out submenus on hover for non-current sections.**
Fix: hide `.wp-not-current-submenu .wp-submenu`; the current section's submenu is shown inline
(`position: static`). Clicking a section opens its list; "Add new" is on the page title button.

**Dashicon still visible / icon colour wrong.**
Fix: replace `div.wp-menu-image::before` with `content: ""` + `background: currentColor` +
`mask: var(--wab-ico)`. The variable is set per menu `id` (`$menu[$i][5]`) with a
`data:image/svg+xml,` + `rawurlencode()` SVG. `color: inherit !important` so hover/current colours apply.

**Logo on the wrong side.**
`background-position` has no logical keyword: use `right center` for RTL and override for
`body:not(.rtl)`.

## Layout

**Horizontal scrollbar on every screen; tables cut on one side.**
Cause: WordPress gives `#wpbody-content` `width: 100%`; adding padding without
`box-sizing: border-box` makes it wider than the viewport (36px × 2 here).
Fix: `#wpbody-content { box-sizing: border-box; width: 100% }` and `overflow-x: clip` on
`html, #wpwrap` as a safety net.

**Empty 32px band at the top after hiding the admin bar.**
Cause: `html.wp-toolbar { padding-top: 32px }`. Fix: `padding-top: 0 !important`.
`show_admin_bar` → false only affects the front end; inside wp-admin hide `#wpadminbar` with CSS.

**Content sits under the menu or has a double margin.**
WordPress sets `#wpcontent { margin-left/right: 160px; padding-left/right: 20px }`. Override both
sides explicitly for RTL and LTR (`body:not(.rtl)`), and zero the padding.

## Components

**Rounded list tables show square corners.** Needs `border-collapse: separate; border-spacing: 0;
overflow: hidden` on the table. Hide the duplicate `tfoot` header.

**Status filter chips show " |" separators.** The separators are text nodes inside each `li`:
`font-size: 0` on `.subsubsub li`, real size on the `a`.

**Checked checkboxes keep the WordPress blue tick.** Set background/border to ink and replace
`input[type=checkbox]:checked::before` with a white-tick SVG data URI.

**Buttons turn link-blue.** Never colour links with an ID selector (`#wpbody-content a`) — it beats
`.wp-core-ui .button`. Use `body.wp-admin a` (lower specificity).

**Class names clash with the theme or another plugin** (e.g. both use `kh-card`). Use a unique
prefix for admin classes and variables.

## Behaviour

**Hidden screens still reachable.** Expected: `unset( $menu[...] )` only hides links. Use
capabilities/roles for security.

**Plugin settings page disappears with its parent menu.** The page stays registered and opens by
URL — link it from the sidebar footer (`footer` config).

**Client wants the full WordPress back temporarily (debugging another plugin).** Use the admin-only
switch; it is stored per user (`wab_classic_admin` user meta) so other users keep the branded panel.

**Changes not visible.** The CSS version is its `filemtime`; ask for Ctrl+F5 and check any page
cache/CDN for wp-admin (usually bypassed).

## Verifying without the password

- Never enter credentials. Ask the user to sign in inside the browser pane, then inspect.
- Server-side: `wp eval 'ob_start(); do_action("adminmenu"); echo ob_get_clean();' --user=<id>`
  renders the sidebar footer; call column/meta-box callbacks the same way.
- CSS-only checks: copy the CSS into a static mock of the sidebar/table markup, serve it on
  localhost and screenshot/zoom it.
