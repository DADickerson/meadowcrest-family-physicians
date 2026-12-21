<?php
/**
 * Request form (appointment, careers, insurance, contact). Posts to inc/forms.php.
 *
 * Args: type, select_label, choices (array), message_label.
 */

defined( 'ABSPATH' ) || exit;

$mc_a = wp_parse_args( $args, array(
	'type'          => 'contact',
	'select_label'  => '',
	'choices'       => array(),
	'message_label' => '',
) );

$mc_uid     = wp_unique_id( 'mc-form-' );
$mc_message = $mc_a['message_label'] ? $mc_a['message_label'] : __( 'Message', 'meadowcrest' );
$mc_error   = isset( $_GET['mc_error'] ) && sanitize_key( wp_unslash( $_GET['mc_error'] ) ) === $mc_a['type']; // phpcs:ignore WordPress.Security.NonceVerification
?>
<?php if ( $mc_error ) : ?>
	<p class="form-note" role="alert" style="color:#b42318;"><?php esc_html_e( 'Please add your first name, last name and phone number, then send the form again.', 'meadowcrest' ); ?></p>
<?php endif; ?>
<form class="form-grid" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
	<input type="hidden" name="action" value="mc_form">
	<input type="hidden" name="form_type" value="<?php echo esc_attr( $mc_a['type'] ); ?>">
	<input type="hidden" name="source" value="<?php echo esc_attr( get_the_ID() ); ?>">
	<?php wp_nonce_field( 'mc_form', 'mc_nonce', false ); ?>
	<div style="position:absolute; left:-9999px;" aria-hidden="true"><label><?php esc_html_e( 'Leave this empty', 'meadowcrest' ); ?><input type="text" name="company" tabindex="-1" autocomplete="off"></label></div>

	<div><label for="<?php echo esc_attr( $mc_uid ); ?>-first"><?php esc_html_e( 'First Name', 'meadowcrest' ); ?></label><input id="<?php echo esc_attr( $mc_uid ); ?>-first" name="first" class="field" type="text" placeholder="<?php esc_attr_e( 'First Name', 'meadowcrest' ); ?>" autocomplete="given-name" required></div>
	<div><label for="<?php echo esc_attr( $mc_uid ); ?>-last"><?php esc_html_e( 'Last Name', 'meadowcrest' ); ?></label><input id="<?php echo esc_attr( $mc_uid ); ?>-last" name="last" class="field" type="text" placeholder="<?php esc_attr_e( 'Last Name', 'meadowcrest' ); ?>" autocomplete="family-name" required></div>
	<div><label for="<?php echo esc_attr( $mc_uid ); ?>-phone"><?php esc_html_e( 'Phone Number', 'meadowcrest' ); ?></label><input id="<?php echo esc_attr( $mc_uid ); ?>-phone" name="phone" class="field" type="tel" placeholder="<?php esc_attr_e( 'Phone Number', 'meadowcrest' ); ?>" autocomplete="tel" required></div>
	<div><label for="<?php echo esc_attr( $mc_uid ); ?>-email"><?php esc_html_e( 'Email Address', 'meadowcrest' ); ?></label><input id="<?php echo esc_attr( $mc_uid ); ?>-email" name="email" class="field" type="email" placeholder="<?php esc_attr_e( 'Email Address', 'meadowcrest' ); ?>" autocomplete="email"></div>

	<?php if ( $mc_a['choices'] ) : ?>
		<?php $mc_label = $mc_a['select_label'] ? $mc_a['select_label'] : __( 'Topic', 'meadowcrest' ); ?>
		<div class="full">
			<label for="<?php echo esc_attr( $mc_uid ); ?>-sel"><?php echo esc_html( $mc_label ); ?></label>
			<select id="<?php echo esc_attr( $mc_uid ); ?>-sel" name="topic" class="field">
				<option value="" selected disabled><?php echo esc_html( $mc_label ); ?></option>
				<?php foreach ( $mc_a['choices'] as $mc_choice ) : ?>
					<option><?php echo esc_html( $mc_choice ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<input type="hidden" name="topic_label" value="<?php echo esc_attr( $mc_label ); ?>">
	<?php endif; ?>

	<div class="full"><label for="<?php echo esc_attr( $mc_uid ); ?>-msg"><?php echo esc_html( $mc_message ); ?></label><textarea id="<?php echo esc_attr( $mc_uid ); ?>-msg" name="message" class="field" placeholder="<?php echo esc_attr( $mc_message ); ?>"></textarea></div>
	<input type="hidden" name="message_label" value="<?php echo esc_attr( $mc_message ); ?>">

	<div class="full">
		<button type="submit" class="btn"><?php esc_html_e( 'Submit Request', 'meadowcrest' ); ?></button>
		<p class="form-note"><?php esc_html_e( 'Please don’t include sensitive medical details. For emergencies, call 911.', 'meadowcrest' ); ?></p>
	</div>
</form>
