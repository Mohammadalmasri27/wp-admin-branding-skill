# Hand-over checklist

Check each item logged in as an administrator AND as a non-admin role the client uses.

## Sidebar
- [ ] Only the configured sections, in order, with the right icons and labels.
- [ ] Logo at the top, not cropped, on the correct side (RTL/LTR).
- [ ] Hover on a non-current section: soft background, dark text — no scheme colour.
- [ ] Current section: ink background, white text; its submenu listed under it, current subpage highlighted.
- [ ] Count bubbles readable on both normal and current items.
- [ ] Footer: avatar, name, e-mail, extra links (only for allowed capabilities), view site, log out.
- [ ] Admin switch pinned at the bottom (admins only); clicking it opens the default dashboard and
      the admin bar shows the "back" button; clicking that restores the branded panel.
- [ ] A long sidebar scrolls on its own; the page scroll does not move it.

## Widths
- [ ] 1440px, 1280px, 1024px, 900px (no folding to icons), 782px and 390px (burger opens/closes the menu).
- [ ] No horizontal scrollbar on any screen.

## Screens
- [ ] `/wp-admin/` and login land on the start screen.
- [ ] List table of each section: title button(s), status chips, search, bulk actions, pagination,
      row hover, row actions, empty state.
- [ ] Add/edit screen: title field, meta boxes as cards, editor, publish box, taxonomy boxes,
      media picker modal.
- [ ] Taxonomy screens (categories/tags): form card + table.
- [ ] Users list, add user, profile.
- [ ] Plugin settings page reached from the footer link.
- [ ] Notices: success after saving, error states.

## Login
- [ ] Logo links to the home page; card form; ink button; no language dropdown.
- [ ] Lost-password screen styled too.

## Safety
- [ ] `php -l` on every changed PHP file.
- [ ] Front end unaffected (admin bar hidden for logged-in users is intended).
- [ ] Hidden screens are not treated as secured.
