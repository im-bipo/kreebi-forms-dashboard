=== Kreebi Forms Dashboard ===
Contributors: imbipo
Tags: forms, dashboard, admin
Requires at least: 6.4
Tested up to: 6.9
Requires PHP: 7.4
Requires Plugins: kreebi-forms
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Repository: https://github.com/im-bipo/kreebi-forms-dashboard

Kreebi Forms Dashboard extends Kreebi Forms with admin dashboard controls and drag-drop board management.

== Description ==

Provides:
- Admin dashboard screen powered by React
- REST API hooks for admin data
- Custom post type for form boards
- Shortcode scaffold for frontend injection

== Installation ==

1. Upload the plugin to `/wp-content/plugins/`.
2. Activate `Kreebi Forms Dashboard` through the Plugins screen.
3. Open `Kreebi Forms Dashboard` in wp-admin.

== Development ==

1. Clone this repository into your local WordPress plugins folder:
   - `git clone <repo-url> "wp-content/plugins/kreebi-forms-dashboard"`
2. Install Node dependencies:
   - `cd "wp-content/plugins/kreebi-forms-dashboard" && npm install`
3. Edit source code:
   - PHP files: `admin/`, `includes/`, `kreebi-forms-dashboard.php`
   - React frontend: `src/`
   - CSS: `src/css/forms-page.css`
4. Rebuild assets after edits:
   - `npm run build`
5. Activate plugin in wp-admin and reload dashboard.

== Changelog ==

= 1.0.0 =
* Initial scaffold release.
