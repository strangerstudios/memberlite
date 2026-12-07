<?php
/**
 * Templates Page for Memberlite Theme
 *
 * @package Memberlite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page for Memberlite > Templates
 *
 * @since TBD
 */
function memberlite_templates_page() {
	$templates = memberlite_get_templates();

	// Hub filter.
	$current_hub = isset( $_GET['hub'] ) ? sanitize_key( wp_unslash( $_GET['hub'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	/**
	 * Load the Memberlite dashboard-area header
	 */
	require_once __DIR__ . '/admin_header.php'; ?>

	<hr class="wp-header-end">

	<h1><?php esc_html_e( 'Starter Templates', 'memberlite' ); ?></h1>
	<p>
		<?php esc_html_e( 'Ready-made membership sites built with Memberlite and Paid Memberships Pro. Preview a template to see it live, or try it free as your own demo site.', 'memberlite' ); ?>
		<?php
			echo '<a href="https://templates.pmpro.site/?utm_source=plugin&utm_medium=memberlite-admin-templates&utm_campaign=starter-templates" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Browse all templates on templates.pmpro.site', 'memberlite' ) . '</a>';
		?>
	</p>

	<?php
	if ( is_wp_error( $templates ) ) {
		?>
		<div class="notice notice-error inline">
			<p>
				<?php esc_html_e( 'The template library could not be loaded right now.', 'memberlite' ); ?>
				<?php echo esc_html( $templates->get_error_message() ); ?>
			</p>
			<p><?php memberlite_templates_refresh_button( __( 'Try again', 'memberlite' ) ); ?></p>
		</div>
		<?php
		require_once __DIR__ . '/admin_footer.php';
		return;
	}

	// Count templates per hub, listed by hub name.
	$hubs = array();
	foreach ( $templates as $template ) {
		if ( '' === $template['hub'] ) {
			continue;
		}
		$hubs[ $template['hub'] ] = ( $hubs[ $template['hub'] ] ?? 0 ) + 1;
	}
	uksort(
		$hubs,
		function ( $a, $b ) {
			return strnatcasecmp( memberlite_template_hub_label( $a ), memberlite_template_hub_label( $b ) );
		}
	);
	if ( ! isset( $hubs[ $current_hub ] ) ) {
		$current_hub = '';
	}

	$shown = '' === $current_hub ? $templates : array_filter(
		$templates,
		function ( $template ) use ( $current_hub ) {
			return $template['hub'] === $current_hub;
		}
	);

	$page_url = admin_url( 'admin.php?page=memberlite-templates' );
	?>

	<div class="memberlite-templates-toolbar">
		<ul class="subsubsub">
			<li>
				<a href="<?php echo esc_url( $page_url ); ?>"<?php echo '' === $current_hub ? ' class="current" aria-current="page"' : ''; ?>>
					<?php esc_html_e( 'All', 'memberlite' ); ?> <span class="count">(<?php echo esc_html( number_format_i18n( count( $templates ) ) ); ?>)</span>
				</a>
			</li>
			<?php foreach ( $hubs as $hub => $count ) { ?>
				<li>
					| <a href="<?php echo esc_url( add_query_arg( 'hub', $hub, $page_url ) ); ?>"<?php echo $hub === $current_hub ? ' class="current" aria-current="page"' : ''; ?>>
						<?php echo esc_html( memberlite_template_hub_label( $hub ) ); ?> <span class="count">(<?php echo esc_html( number_format_i18n( $count ) ); ?>)</span>
					</a>
				</li>
			<?php } ?>
		</ul>
		<?php memberlite_templates_refresh_button( __( 'Refresh list', 'memberlite' ) ); ?>
	</div>

	<ul class="memberlite-templates">
		<?php foreach ( $shown as $template ) { ?>
			<li class="memberlite-template" data-template="<?php echo esc_attr( $template['slug'] ); ?>">
				<div class="memberlite-template-shot">
					<img src="<?php echo esc_url( $template['image_url'] ); ?>" alt="" loading="lazy" decoding="async" />
				</div>
				<div class="memberlite-template-body">
					<?php if ( $template['hub'] ) { ?>
						<span class="memberlite-template-hub"><?php echo esc_html( memberlite_template_hub_label( $template['hub'] ) ); ?></span>
					<?php } ?>
					<h2 class="memberlite-template-name"><?php echo esc_html( $template['name'] ); ?></h2>
					<?php if ( $template['description'] ) { ?>
						<p class="memberlite-template-description"><?php echo esc_html( $template['description'] ); ?></p>
					<?php } ?>
				</div>
				<div class="memberlite-template-actions">
					<?php if ( $template['preview_url'] ) { ?>
						<a class="button" href="<?php echo esc_url( $template['preview_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Preview', 'memberlite' ); ?>
							<span class="screen-reader-text">
								<?php
								/* translators: %s: template name. */
								echo esc_html( sprintf( __( '%s (opens in a new tab)', 'memberlite' ), $template['name'] ) );
								?>
							</span>
						</a>
					<?php } ?>
					<a class="button" href="<?php echo esc_url( memberlite_template_demo_url( $template ) ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Try it free', 'memberlite' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'memberlite' ); ?></span>
					</a>
					<?php
					/**
					 * Add buttons to a template card, such as Paid Memberships Pro's Import button.
					 *
					 * @since TBD
					 *
					 * @param array $template {
					 *     Template from the catalog.
					 *
					 *     @type string   $slug        Template slug, also its kit slug on new.pmpro.site.
					 *     @type int      $version     Kit version.
					 *     @type string   $name        Template name.
					 *     @type string   $description Short description.
					 *     @type string   $hub         Use-case hub key.
					 *     @type string[] $features    Feature keys.
					 *     @type string[] $addons      Plugin slugs the template needs.
					 *     @type int      $order       Catalog sort position.
					 *     @type string   $preview_url Live preview on templates.pmpro.site.
					 *     @type string   $image_url   Screenshot URL.
					 * }
					 */
					do_action( 'memberlite_template_actions', $template );
					?>
				</div>
			</li>
		<?php } ?>
	</ul>

	<?php
	require_once __DIR__ . '/admin_footer.php';
}

/**
 * Output the button that clears the cached template list.
 *
 * @since TBD
 *
 * @param string $label Button text.
 */
function memberlite_templates_refresh_button( $label ) {
	?>
	<form class="memberlite-templates-refresh" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'memberlite_refresh_templates' ); ?>
		<input type="hidden" name="action" value="memberlite_refresh_templates" />
		<button type="submit" class="button-link"><?php echo esc_html( $label ); ?></button>
	</form>
	<?php
}
