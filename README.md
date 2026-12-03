# wp-admin-branding-skill

A Claude Code skill that turns the WordPress dashboard (wp-admin) into a clean, branded client
panel that follows the site theme. Plain PHP + CSS — no React, no build step.

مهارة لـ Claude Code تحوّل لوحة تحكم ووردبريس إلى لوحة احترافية بهوية الموقع نفسه،
تعرض للزبون الأقسام التي يديرها فقط. PHP و CSS فقط، بدون React.

---

## ماذا تفعل / What it does

| | |
|---|---|
| القائمة الجانبية | الأقسام المختارة فقط وبالترتيب، أيقونات SVG، لوغو الموقع، القسم الحالي بلون الموقع |
| أسفل القائمة | صورة واسم المستخدم، روابط إضافية (مثل الإعدادات)، عرض الموقع، تسجيل الخروج |
| مفتاح للمدير فقط | "التنسيق الاحترافي" لإيقاف التنسيق والعودة للوحة ووردبريس الكاملة (لكل مستخدم على حدة) |
| إخفاء | الشريط العلوي، الفوتر، تبويبات المساعدة وخيارات الشاشة، تنبيهات التحديث، صفحة "الرئيسية" |
| الشاشات | الجداول كبطاقات، شارات الحالات، الحقول والأزرار، صناديق التحرير، الإشعارات، التصنيفات، المستخدمين، الإعدادات |
| صفحة الدخول | لوغو الموقع، نموذج كبطاقة، زر بلون الموقع |
| الموبايل | زر قائمة خاص، والقائمة لا تنطوي إلى أيقونات على الشاشات المتوسطة |

- Sidebar limited to the configured sections (order, icons, labels, logo).
- Admin bar, footer, help/screen-options tabs and update nags removed.
- List tables, edit screens, forms, notices, taxonomy/users/settings pages restyled with the theme tokens.
- Branded login screen.
- Admin-only switch back to the default dashboard (per user), with a "back" button in the admin bar.
- Fixes for the real-world bugs: admin colour schemes, auto-fold, horizontal scroll, mobile menu, sticky sidebar.

## التثبيت / Install

As a Claude Code plugin:

```
/plugin marketplace add Mohammadalmasri27/wp-admin-branding-skill
/plugin install wp-admin-branding@wp-admin-branding-skill
```

Or copy `skills/wp-admin-branding/` into `~/.claude/skills/` (all projects) or
`.claude/skills/` (one project).

## الاستخدام / Usage

اطلب من Claude مثلاً: "خصّص لوحة تحكم ووردبريس لهذا الموقع وأظهر فقط العقارات والمستخدمين"
— أو: "customize the WordPress admin to match the theme and only show Products and Orders".

The skill reads the theme tokens and logo, installs `templates/admin-ui.php` + `templates/admin-ui.css`
into the project plugin, configures `wab_config()`, then verifies with `references/checklist.md`.

## الملفات / Files

```
skills/wp-admin-branding/
├── SKILL.md                     workflow + rules
├── templates/
│   ├── admin-ui.php             config, menu whitelist, redirects, sidebar footer, switch, login
│   └── admin-ui.css             tokens, sidebar, colour-scheme neutraliser, screens, login
└── references/
    ├── pitfalls.md              symptom → cause → fix (from production)
    ├── checklist.md             hand-over checks
    └── example-config.md        real-estate example
```

## ملاحظة / Note

Hiding menu items is cosmetic — hidden screens still open by URL. Use roles/capabilities for real
access control.
