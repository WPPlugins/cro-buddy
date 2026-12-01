=== CRO Buddy for WooCommerce ===
Contributors: solstudioim
Tags: woocommerce, checkout, upsell, wishlist
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 0.12.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add product guidance, wishlists, checkout add-ons, and optional upsells to your WooCommerce store.

== Description ==

CRO Buddy helps WooCommerce merchants make products easier to evaluate
and add relevant offers throughout the shopping journey. Manage product guidance,
browser wishlists, checkout add-ons, customer reviews, and optional upsell/downsell
offers from one settings workspace under WooCommerce > CRO Buddy.

Features include:

* Storefront promotion notices, product search, and category navigation.
* Browser-local wishlists and saved-item counts.
* Product guidance, sale-price percentages, and scheduled-sale countdowns.
* Cart and checkout helpers, optional checkout add-ons, and merchant-authored helpful content.
* Optional upsell/downsell offers before checkout, within checkout, or after purchase.
* Approved WooCommerce product reviews in static lists or rotating displays.
* Optional recent-purchase proof, disabled by default.

Requires WordPress 7.1+, PHP 7.4+, and WooCommerce 11.1+.
Test storefront placement and styling with your active theme and extensions.

Feature switches let merchants configure each part of the shopping journey.
Offers and recent-purchase proof are off by default.
After-purchase offer acceptance starts a separate checkout and order; it never
silently recharges an existing order. No conversion-rate increase is guaranteed.

== Installation ==

1. Install and activate WooCommerce 11.1+ on WordPress 7.1+ and PHP 7.4+.
2. Upload the CRO Buddy ZIP under Plugins > Add New > Upload Plugin.
3. Activate the plugin, then open WooCommerce > CRO Buddy.
4. Review the compatibility checks and settings before enabling optional offers.
5. Test product, wishlist, cart, checkout, and offer journeys with your active theme.

== Frequently Asked Questions ==

= Does it automatically install a theme or another plugin? =
No. Install WooCommerce separately. CRO Buddy does not install themes,
download executable code, or include a third-party background updater.

= Do version checks prove full compatibility? =
No. They check installed minimum versions locally. Verify your actual theme,
WooCommerce extensions, and shopper journeys before deploying changes.

= How are settings saved? =
Each section has an explicit save action; checkout add-ons use their own labeled
Save checkout features action. The offer enable/disable switch saves immediately
and restores the previous state if saving fails. Settings in other sections are retained.

= What happens to my data when I deactivate or delete the plugin? =
Settings and plugin-created content are retained. Wishlist items remain in the
shopper's browser storage until that storage is cleared. Deactivation stops plugin
features; deletion does not automatically remove settings or authored content.

== Screenshots ==

1. Example storefront using Purple and CRO Buddy, with the toolkit promotion notice, category navigation, and wishlist access. Store layout and catalog images come from the theme and demo content.
2. Product page with toolkit wishlist and product guidance. Purple supplies the layout; product reviews and purchase controls use WooCommerce.
3. Optional checkout add-ons and helpful checkout content, shown with Purple. Products are only added when the shopper chooses them.

== Privacy ==

The plugin does not send telemetry to an external analytics service. Settings,
checkout content, and wishlist-page references are stored in the site's database.
Enabling the wishlist creates or reuses a shortcode page without replacing
merchant-authored pages. Wishlist selections stay in the shopper's browser storage.
WooCommerce cart sessions retain offer decisions and accepted-offer information;
accepted products and discounts may also be recorded in WooCommerce orders.

Recent-purchase proof reads processing/completed WooCommerce orders. Both this
feature and customer-name display are off by default. Merchants should review
their privacy obligations before enabling customer-name display. Review displays
use approved WooCommerce product reviews and offer an anonymous-author option.

== Development ==

The package includes readable PHP, JavaScript, and CSS source files; no JavaScript
build step is required to use the plugin.

== Copyright ==

CRO Buddy, Copyright (C) 2026 Sol J.
Distributed under the GNU General Public License, version 2 or later.

Listing screenshots use Purple product and pattern images by Automattic,
licensed CC0 1.0 Universal. Source and image credits:
https://themes.svn.wordpress.org/purple/1.1.0/readme.txt
https://creativecommons.org/publicdomain/zero/1.0/

== Changelog ==

= 0.12.5 =
* Initial directory release of CRO Buddy for WooCommerce.
