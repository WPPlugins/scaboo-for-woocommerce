<?php
/**
 * Admin page "WooCommerce > Scaboo": how to connect, connection status, revoke access.
 *
 * @package Scaboo_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin screen of the plugin.
 */
class Scaboo_WC_Admin {

	const PAGE = 'scaboo-for-woocommerce';

	const APP_URL = 'https://app.scaboo.com/';

	/**
	 * Connection helper.
	 *
	 * @var Scaboo_WC_Connection
	 */
	private $connection;

	/**
	 * Registers the admin hooks.
	 *
	 * @param Scaboo_WC_Connection $connection Connection helper.
	 */
	public function __construct( Scaboo_WC_Connection $connection ) {
		$this->connection = $connection;

		add_action( 'admin_menu', array( $this, 'add_menu' ), 60 );
		add_action( 'admin_post_scaboo_wc_revoke', array( $this, 'handle_revoke' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SCABOO_WC_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Adds "Scaboo" under the WooCommerce menu.
	 */
	public function add_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Scaboo', 'scaboo-for-woocommerce' ),
			__( 'Scaboo', 'scaboo-for-woocommerce' ),
			'manage_woocommerce',
			self::PAGE,
			array( $this, 'render' )
		);
	}

	/**
	 * "Settings" link in the plugin list.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'scaboo-for-woocommerce' ) . '</a>' );

		return $links;
	}

	/**
	 * Styles of the admin page, only there.
	 *
	 * @param string $hook Current admin page.
	 */
	public function enqueue( $hook ) {
		if ( false === strpos( (string) $hook, self::PAGE ) ) {
			return;
		}

		wp_enqueue_style( 'scaboo-wc-admin', plugins_url( 'assets/admin.css', SCABOO_WC_FILE ), array(), SCABOO_WC_VERSION );
	}

	/**
	 * Revokes a Scaboo API key (form on the admin page).
	 */
	public function handle_revoke() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'scaboo-for-woocommerce' ), 403 );
		}

		check_admin_referer( 'scaboo_wc_revoke' );

		$key_id  = isset( $_POST['key_id'] ) ? absint( wp_unslash( $_POST['key_id'] ) ) : 0;
		$revoked = $key_id && $this->connection->revoke( $key_id );

		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'scaboo_revoked' => $revoked ? '1' : '0' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Renders the admin page.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$keys     = $this->connection->keys();
		$problems = $this->connection->problems();
		// Read-only notice after the redirect of handle_revoke(), which checked the nonce.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$revoked = isset( $_GET['scaboo_revoked'] ) ? sanitize_key( wp_unslash( $_GET['scaboo_revoked'] ) ) : '';
		?>
		<div class="wrap scaboo-wc">
			<h1><?php esc_html_e( 'Scaboo for WooCommerce', 'scaboo-for-woocommerce' ); ?></h1>

			<?php if ( '1' === $revoked ) : ?>
				<div class="notice notice-success"><p><?php esc_html_e( 'Access revoked: Scaboo can no longer read or update your store with that key.', 'scaboo-for-woocommerce' ); ?></p></div>
			<?php elseif ( '0' === $revoked ) : ?>
				<div class="notice notice-error"><p><?php esc_html_e( 'The key could not be revoked.', 'scaboo-for-woocommerce' ); ?></p></div>
			<?php endif; ?>

			<p class="scaboo-wc-lead"><?php esc_html_e( 'Scaboo brings the products of your store to marketplaces (eBay, ePrice, Leroy Merlin, MediaWorld and more), price comparison sites (Trovaprezzi, Idealo, Google Shopping) and other stores, keeps prices and stock updated automatically and collects the orders of every channel in one list. It can also bring supplier price lists into your store.', 'scaboo-for-woocommerce' ); ?></p>

			<?php foreach ( $problems as $problem ) : ?>
				<div class="notice notice-warning inline"><p><?php echo esc_html( $problem ); ?></p></div>
			<?php endforeach; ?>

			<div class="scaboo-wc-card">
				<h2><?php esc_html_e( 'Connection status', 'scaboo-for-woocommerce' ); ?></h2>
				<?php if ( $keys ) : ?>
					<p class="scaboo-wc-status is-connected"><?php esc_html_e( 'Connected: Scaboo has its own API key for this store.', 'scaboo-for-woocommerce' ); ?></p>
					<table class="widefat striped">
						<thead><tr>
							<th><?php esc_html_e( 'Key ending in', 'scaboo-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Permissions', 'scaboo-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Last access', 'scaboo-for-woocommerce' ); ?></th>
							<th></th>
						</tr></thead>
						<tbody>
						<?php foreach ( $keys as $key ) : ?>
							<tr>
								<td><code>&hellip;<?php echo esc_html( $key['truncated_key'] ); ?></code></td>
								<td><?php echo esc_html( 'read_write' === $key['permissions'] ? __( 'Read and write', 'scaboo-for-woocommerce' ) : $key['permissions'] ); ?></td>
								<td><?php echo esc_html( $key['last_access'] ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $key['last_access'] ) ) : __( 'Never', 'scaboo-for-woocommerce' ) ); ?></td>
								<td>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<input type="hidden" name="action" value="scaboo_wc_revoke">
										<input type="hidden" name="key_id" value="<?php echo esc_attr( $key['key_id'] ); ?>">
										<?php wp_nonce_field( 'scaboo_wc_revoke' ); ?>
										<button type="submit" class="button button-link-delete"><?php esc_html_e( 'Revoke access', 'scaboo-for-woocommerce' ); ?></button>
									</form>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="scaboo-wc-status"><?php esc_html_e( 'Not connected yet.', 'scaboo-for-woocommerce' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="scaboo-wc-card">
				<h2><?php esc_html_e( 'How to connect', 'scaboo-for-woocommerce' ); ?></h2>
				<ol class="scaboo-wc-steps">
					<li>
						<?php esc_html_e( 'Create an API key for Scaboo: description "Scaboo", an administrator as user, permissions "Read/Write". Keep the page open: WooCommerce shows the consumer key and secret only once.', 'scaboo-for-woocommerce' ); ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=advanced&section=keys&create-key=1' ) ); ?>"><?php esc_html_e( 'Create the key', 'scaboo-for-woocommerce' ); ?></a>
					</li>
					<li><?php esc_html_e( 'Log in to Scaboo (or create an account) and add a WooCommerce channel: as a catalogue, to read products from this store, or as a sales channel, to send products to it.', 'scaboo-for-woocommerce' ); ?></li>
					<li>
						<?php esc_html_e( 'Enter this store address, paste the consumer key and secret and save:', 'scaboo-for-woocommerce' ); ?>
						<input type="text" class="regular-text code" readonly value="<?php echo esc_attr( home_url( '/' ) ); ?>">
					</li>
				</ol>
				<p class="description"><?php esc_html_e( 'If the key description starts with "Scaboo", you will see the key on this page and you can revoke it at any time.', 'scaboo-for-woocommerce' ); ?></p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( self::APP_URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open Scaboo', 'scaboo-for-woocommerce' ); ?></a>
					<a class="button" href="<?php echo esc_url( __( 'https://scaboo.com/en/integrations/websites/woocommerce', 'scaboo-for-woocommerce' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'What Scaboo does with WooCommerce', 'scaboo-for-woocommerce' ); ?></a>
				</p>
			</div>

			<p class="description"><?php esc_html_e( 'This plugin does not send any data anywhere by itself. Scaboo reads and updates your store only through the WooCommerce REST API, with the key you created for it.', 'scaboo-for-woocommerce' ); ?></p>
		</div>
		<?php
	}
}
