<?php
/**
 * Lead Form Popup and Thank You screen matching Figma modals.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$program_types = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);

if ( is_wp_error( $program_types ) ) {
	$program_types = array();
}

$programs_list = get_posts(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

$privacy_url = get_privacy_policy_url();
if ( ! $privacy_url ) {
	$privacy_page = get_page_by_path( 'privacy' );
	$privacy_url  = $privacy_page ? get_permalink( $privacy_page ) : home_url( '/privacy/' );
}
?>
<div
	id="up-lead-modal"
	class="up-modal"
	role="dialog"
	aria-modal="true"
	aria-labelledby="up-lead-modal-title"
	hidden
>
	<div class="up-modal__backdrop" data-modal-close></div>
	<div class="up-modal__dialog">
		<div class="up-modal__header">
			<h2 id="up-lead-modal-title" class="up-modal__title">
				<?php esc_html_e( 'Register your interest', 'university-programs' ); ?>
			</h2>
			<button
				type="button"
				class="up-modal__close"
				data-modal-close
				aria-label="<?php esc_attr_e( 'Close modal', 'university-programs' ); ?>"
				<?php echo program_track_attr( 'button', 'close-enquiry-modal', 'lead-form-modal', 'componentButton' ); ?>
			>
				<span aria-hidden="true">&times;</span>
			</button>
		</div>

		<div class="up-modal__body">
			<form id="up-lead-form" class="up-lead-form" novalidate>
				<div class="up-lead-form__row up-lead-form__row--full">
					<label class="up-lead-form__label" for="lead-enquiring-as">
						<?php esc_html_e( 'I am enquiring as', 'university-programs' ); ?> <span aria-hidden="true">*</span>
					</label>
					<select id="lead-enquiring-as" name="enquiring_as" required>
						<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
						<option value="prospective-student"><?php esc_html_e( 'Prospective Student', 'university-programs' ); ?></option>
						<option value="parent-guardian"><?php esc_html_e( 'Parent / Guardian', 'university-programs' ); ?></option>
						<option value="counsellor"><?php esc_html_e( 'School Counsellor / Advisor', 'university-programs' ); ?></option>
					</select>
				</div>

				<div class="up-lead-form__grid">
					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-level">
							<?php esc_html_e( 'Level of interest', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<select id="lead-level" name="level" required>
							<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
							<?php foreach ( $program_types as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>">
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-programme">
							<?php esc_html_e( 'Programme of interest', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<select id="lead-programme" name="programme" required>
							<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
							<?php foreach ( $programs_list as $prog ) : ?>
								<?php
								$prog_terms = get_the_terms( $prog->ID, 'program-type' );
								$term_slugs = ! empty( $prog_terms ) && ! is_wp_error( $prog_terms )
									? implode( ',', wp_list_pluck( $prog_terms, 'slug' ) )
									: '';
								?>
								<option
									value="<?php echo esc_attr( (string) $prog->ID ); ?>"
									data-levels="<?php echo esc_attr( $term_slugs ); ?>"
								>
									<?php echo esc_html( $prog->post_title ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-first-name">
							<?php esc_html_e( 'First name', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input id="lead-first-name" name="first_name" type="text" required autocomplete="given-name" />
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-last-name">
							<?php esc_html_e( 'Last name', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input id="lead-last-name" name="last_name" type="text" required autocomplete="family-name" />
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-country">
							<?php esc_html_e( 'Country', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<select id="lead-country" name="country" required>
							<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
							<option value="India"><?php esc_html_e( 'India', 'university-programs' ); ?></option>
							<option value="United Kingdom"><?php esc_html_e( 'United Kingdom', 'university-programs' ); ?></option>
							<option value="United Arab Emirates"><?php esc_html_e( 'United Arab Emirates', 'university-programs' ); ?></option>
							<option value="Singapore"><?php esc_html_e( 'Singapore', 'university-programs' ); ?></option>
							<option value="Other"><?php esc_html_e( 'Other', 'university-programs' ); ?></option>
						</select>
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-city">
							<?php esc_html_e( 'City', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<select id="lead-city" name="city" required>
							<option value=""><?php esc_html_e( 'Select an option', 'university-programs' ); ?></option>
							<option value="Mumbai"><?php esc_html_e( 'Mumbai', 'university-programs' ); ?></option>
							<option value="Delhi"><?php esc_html_e( 'Delhi', 'university-programs' ); ?></option>
							<option value="Bengaluru"><?php esc_html_e( 'Bengaluru', 'university-programs' ); ?></option>
							<option value="Pune"><?php esc_html_e( 'Pune', 'university-programs' ); ?></option>
							<option value="Hyderabad"><?php esc_html_e( 'Hyderabad', 'university-programs' ); ?></option>
							<option value="Other"><?php esc_html_e( 'Other', 'university-programs' ); ?></option>
						</select>
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-phone">
							<?php esc_html_e( 'Phone number', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input id="lead-phone" name="phone" type="tel" value="+91 " required autocomplete="tel" />
					</div>

					<div class="up-lead-form__field">
						<label class="up-lead-form__label" for="lead-email">
							<?php esc_html_e( 'Email', 'university-programs' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input id="lead-email" name="email" type="email" required autocomplete="email" />
					</div>
				</div>

				<p class="up-lead-form__consent">
					<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'university-programs' ); ?>
					<a
						href="<?php echo esc_url( $privacy_url ); ?>"
						<?php echo program_track_attr( 'link', 'lead-form-privacy-policy', 'lead-form-modal', 'componentLink' ); ?>
					>
						<?php esc_html_e( 'Privacy Policy', 'university-programs' ); ?>
					</a>
				</p>

				<p id="up-lead-form-error" class="up-lead-form__error" role="alert" hidden></p>

				<div class="up-lead-form__submit-wrap">
					<button
						type="submit"
						class="up-btn up-btn--gold"
						<?php echo program_track_attr( 'button', 'submit-lead-form', 'lead-form-modal', 'componentButton' ); ?>
					>
						<?php esc_html_e( 'Submit', 'university-programs' ); ?>
					</button>
				</div>
			</form>

			<div id="up-lead-thankyou" class="up-thankyou" hidden>
				<div class="up-thankyou__banner" role="status">
					<svg class="up-thankyou__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<circle cx="12" cy="12" r="10"/>
						<path d="M8.5 12.5l2.5 2.5 4.5-5"/>
					</svg>
					<div>
						<p class="up-thankyou__title">
							<?php esc_html_e( 'Thank you for registering your interest', 'university-programs' ); ?>
						</p>
						<p class="up-thankyou__text">
							<?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'university-programs' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
