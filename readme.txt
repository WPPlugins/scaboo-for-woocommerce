=== Scaboo for WooCommerce ===
Contributors: scaboo
Tags: marketplace, ebay, google shopping, price comparison, dropshipping
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sell your WooCommerce products on marketplaces and price comparison sites with Scaboo, or bring supplier catalogues into your store.

== Description ==

[Scaboo](https://scaboo.com) is Italian multichannel e-commerce software. Connected to your WooCommerce store, it can:

* publish your products on marketplaces such as eBay, ePrice, Leroy Merlin and MediaWorld, and on price comparison sites such as Trovaprezzi, Idealo and Google Shopping;
* keep prices and stock aligned on every channel automatically;
* collect the orders of every channel in one list, with shipping and invoicing integrations;
* bring supplier price lists into your store and keep them updated.

This plugin is the companion of the connection:

* a page under **WooCommerce > Scaboo** explains how to connect, step by step, with a button that opens the WooCommerce page where you create the API key, and shows the address to use;
* it checks the things the connection needs (https, permalinks);
* it shows whether Scaboo has an API key for your store and when it last used it;
* it lets you revoke Scaboo's access with one click.

The connection uses a WooCommerce REST API key that you create for Scaboo (WooCommerce > Settings > Advanced > REST API) and paste into Scaboo. Describe it "Scaboo": the plugin then shows it and lets you revoke it.

A Scaboo account is required. Plans and prices are on [scaboo.com](https://scaboo.com).

== External services ==

This plugin does not connect to any external service by itself and sends no data.

It links to the Scaboo web app (https://app.scaboo.com) and to the Scaboo website (https://scaboo.com). With the API key you create and paste into Scaboo, Scaboo reads and updates products and orders of your store through the WooCommerce REST API.

Scaboo is a service of Scaboo S.r.l.: [terms of service](https://scaboo.com/condizioni), [privacy policy](https://scaboo.com/privacy).

== Installation ==

1. Install and activate the plugin (WooCommerce must be active).
2. Open **WooCommerce > Scaboo** and follow the three steps.

== Frequently Asked Questions ==

= Do I need a Scaboo account? =

Yes. The plugin only helps you connect the store and manage the access.

= How do I disconnect Scaboo? =

Open **WooCommerce > Scaboo** and press "Revoke access". You can also delete the key in WooCommerce > Settings > Advanced > REST API.

= Does the plugin slow down my store? =

No. It only adds an admin page and runs nothing on the storefront.

== Screenshots ==

1. The page under WooCommerce > Scaboo: connection status, the keys Scaboo uses and how to connect.

== Changelog ==

= 1.1.0 =
* The connection now uses a REST API key you create for Scaboo: new steps and a "Create the key" button.
* The page recognises every key whose description starts with "Scaboo".

= 1.0.0 =
* First release: connection guide, status of the Scaboo API key, revoke access.

== Upgrade Notice ==

= 1.1.0 =
New connection steps with a REST API key created for Scaboo.
