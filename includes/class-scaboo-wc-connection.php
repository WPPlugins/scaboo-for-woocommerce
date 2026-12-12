<?php
/**
 * Connection status with Scaboo: the WooCommerce REST API keys created for Scaboo (description
 * starting with "Scaboo"), and their revocation.
 *
 * @package Scaboo_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads and revokes the API keys created for Scaboo.
 */
class Scaboo_WC_Connection {

	/**
	 * Start of the description of the keys created for Scaboo (the page asks to describe them "Scaboo").
	 */
	const APP_NAME = 'Scaboo';

	/**
	 * API keys created for Scaboo, newest first.
	 *
	 * @return array[] Each key: key_id, permissions, truncated_key, last_access, user_id.
	 */
	public function keys() {
		global $wpdb;

		// WooCommerce has no read API for this table: direct, prepared query.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT key_id, user_id, permissions, truncated_key, last_access FROM {$wpdb->prefix}woocommerce_api_keys WHERE description LIKE %s ORDER BY key_id DESC",
				$wpdb->esc_like( self::APP_NAME ) . '%'
			),
			ARRAY_A
		);

		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * Revokes a Scaboo key (only keys with the Scaboo description).
	 *
	 * @param int $key_id Key to revoke.
	 * @return bool True if it was deleted.
	 */
	public function revoke( $key_id ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$deleted = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->prefix}woocommerce_api_keys WHERE key_id = %d AND description LIKE %s",
				absint( $key_id ),
				$wpdb->esc_like( self::APP_NAME ) . '%'
			)
		);

		return (bool) $deleted;
	}

	/**
	 * Checks needed for Scaboo to reach the store through the WooCommerce REST API.
	 *
	 * @return string[] Problems found (empty = all good).
	 */
	public function problems() {
		$problems = array();

		if ( ! class_exists( 'WooCommerce' ) ) {
			$problems[] = __( 'WooCommerce is not active.', 'scaboo-for-woocommerce' );
		}

		if ( 0 !== strpos( home_url(), 'https://' ) ) {
			$problems[] = __( 'Your store does not use https: Scaboo can only connect to stores with an SSL certificate.', 'scaboo-for-woocommerce' );
		}

		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			$problems[] = __( 'Permalinks are set to "Plain": choose any other option in Settings > Permalinks, otherwise Scaboo cannot reach the WooCommerce REST API.', 'scaboo-for-woocommerce' );
		}

		return $problems;
	}
}
