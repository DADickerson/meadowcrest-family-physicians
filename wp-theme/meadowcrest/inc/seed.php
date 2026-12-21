<?php
/**
 * Tools > Meadowcrest Setup: one click imports the approved static-site content into WordPress
 * (images, pages and their sections, providers, positions, stories, menus and Site Settings).
 *
 * Safe to run again: anything that already exists with the same slug or title is left untouched.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'admin_menu', function () {
	add_management_page( __( 'Meadowcrest Setup', 'meadowcrest' ), __( 'Meadowcrest Setup', 'meadowcrest' ), 'manage_options', 'mc-setup', 'mc_seed_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'mc_seeded' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_mc-setup' === $screen->id ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Meadowcrest theme is active.', 'meadowcrest' ),
		esc_url( admin_url( 'tools.php?page=mc-setup' ) ),
		esc_html__( 'Import the site content', 'meadowcrest' )
	);
} );

function mc_seed_screen() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Meadowcrest Setup', 'meadowcrest' ); ?></h1>
		<?php
		$report = get_transient( 'mc_seed_report' );
		if ( isset( $_GET['mc_seeded'] ) && $report ) : // phpcs:ignore WordPress.Security.NonceVerification
			delete_transient( 'mc_seed_report' );
			?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Import finished.', 'meadowcrest' ); ?></strong></p><ul style="list-style:disc; margin-left:20px;">
				<?php foreach ( $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'This imports the approved Meadowcrest content: images into the Media Library, every page with its sections, the 12 providers, open positions, six stories, the three menus and Site Settings. It also sets the Home page as the front page and News & Stories as the posts page.', 'meadowcrest' ); ?></p>
		<p><?php esc_html_e( 'Anything that already exists with the same name is left alone, so it is safe to run more than once. Importing the images can take a minute.', 'meadowcrest' ); ?></p>

		<?php if ( ! function_exists( 'update_field' ) || ! function_exists( 'acf_add_options_page' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Activate Advanced Custom Fields PRO first.', 'meadowcrest' ); ?></p></div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mc_seed">
				<?php wp_nonce_field( 'mc_seed' ); ?>
				<?php submit_button( get_option( 'mc_seeded' ) ? __( 'Run the import again', 'meadowcrest' ) : __( 'Import content', 'meadowcrest' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_mc_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'meadowcrest' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'mc_seed' );
	if ( ! function_exists( 'update_field' ) ) {
		wp_die( esc_html__( 'Advanced Custom Fields PRO must be active.', 'meadowcrest' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}

	$report = mc_seed();

	update_option( 'mc_seeded', time(), false );
	set_transient( 'mc_seed_report', $report, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=mc-setup&mc_seeded=1' ) );
	exit;
} );

/* ----------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

/** Alt text for imported images, taken from the static build. */
function mc_seed_alts() {
	return array(
		'meadow-hero.jpg'                 => 'Aerial view of Crystal River, Florida',
		'meadow-hero2.jpg'                => 'Provider talking with a smiling patient',
		'home-img1.jpg'                   => 'Meadowcrest provider talking with a patient',
		'home-img2.jpg'                   => 'Provider caring for a patient in an exam room',
		'home-img3.jpg'                   => 'Waterfront in Crystal River',
		'home-img4.jpg'                   => 'Meadowcrest physicians at the annex entrance sign',
		'home-section.jpg'                => 'Meadowcrest front desk staff helping patients',
		'primary-care.jpg'                => 'Meadowcrest provider caring for a patient',
		'dermatology-placeholder.jpg'     => 'Dermatology care at Meadowcrest',
		'onsite-services.jpg'             => 'Lab technician running a blood analyzer',
		'about-img1.jpg'                  => 'Technician performing an ultrasound',
		'about-img2.jpg'                  => 'Provider and nurse reviewing a chart',
		'mfp-locations.png'               => 'Map of the three Meadowcrest buildings in Crystal River',
		'services-hero.jpg'               => 'Two Meadowcrest providers reviewing a patient chart',
		'services-img1.jpg'               => 'Lab technician holding a blood sample',
		'services-img2.jpg'               => 'Physician listening to a patient’s heart',
		'chronic-disease.jpg'             => 'Chronic disease care at Meadowcrest',
		'chronic-disease-horizontal.jpg'  => 'Chronic disease care at Meadowcrest',
		'lession-removal.jpg'             => 'Skin exam at Meadowcrest',
		'lession-removal-horizontal.jpg'  => 'Skin exam at Meadowcrest',
		'imaging-services-horizontal.jpg' => 'Onsite X-ray and DEXA imaging',
		'map-placeholder.jpg'             => 'Map of Meadowcrest locations in Crystal River',
		'meadow-logo.png'                 => 'Meadowcrest Family Physicians',
		'meadow-blue-logo.png'            => 'Meadowcrest Family Physicians',
		'Florida-Blue-logo.png'           => 'Florida Blue',
		'Humana-logo.png'                 => 'Humana',
		'Medicare-Emblem-1024x576.png'    => 'Medicare',
		'US-TRICARE-Logo.svg'             => 'TRICARE',
	);
}

/** Imports assets/images/{file} into the Media Library once and returns its ID. */
function mc_seed_img( $file, $alt = null ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}

	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_mc_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $existing ) {
		return $cache[ $file ] = (int) $existing[0];
	}

	$src = MC_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return $cache[ $file ] = 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return $cache[ $file ] = 0;
	}

	// The one SVG (TRICARE logo) ships with the theme, so allow it for this import only.
	$is_svg = 'svg' === strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
	$mimes  = function ( $m ) {
		$m['svg'] = 'image/svg+xml';
		return $m;
	};
	$check  = function ( $data, $path, $filename ) {
		return array( 'ext' => 'svg', 'type' => 'image/svg+xml', 'proper_filename' => $filename );
	};
	if ( $is_svg ) {
		add_filter( 'upload_mimes', $mimes );
		add_filter( 'wp_check_filetype_and_ext', $check, 10, 3 );
	}

	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );

	if ( $is_svg ) {
		remove_filter( 'upload_mimes', $mimes );
		remove_filter( 'wp_check_filetype_and_ext', $check, 10 );
	}

	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $cache[ $file ] = 0;
	}

	$alts = mc_seed_alts();
	if ( null === $alt ) {
		$alt = isset( $alts[ $file ] ) ? $alts[ $file ] : '';
	}
	update_post_meta( $id, '_mc_seed_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );

	return $cache[ $file ] = (int) $id;
}

/** URL for a seeded page slug ("about#team"), or an absolute/tel/# link as given. */
function mc_seed_url( $target ) {
	if ( preg_match( '/^(https?:|tel:|mailto:|#)/', $target ) ) {
		return $target;
	}
	$parts = explode( '#', $target, 2 );
	$pages = isset( $GLOBALS['mc_seed_pages'] ) ? $GLOBALS['mc_seed_pages'] : array();
	$url   = ! empty( $pages[ $parts[0] ] ) ? get_permalink( $pages[ $parts[0] ] ) : mc_page_link( $parts[0] );
	return $url . ( isset( $parts[1] ) ? '#' . $parts[1] : '' );
}

function mc_seed_link( $target, $title ) {
	return array( 'url' => mc_seed_url( $target ), 'title' => $title, 'target' => '' );
}

function mc_seed_find( $post_type, $title ) {
	$found = get_posts( array(
		'post_type'   => $post_type,
		'post_status' => 'any',
		'title'       => $title,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/* ----------------------------------------------------------------------
 * The import
 * ---------------------------------------------------------------------- */

function mc_seed() {
	$report = array();

	// Pretty permalinks so /our-team/ and anchors like /about/#team work.
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}

	/* WordPress's own sample content would show up in News and the page list. Trash, not delete. */
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $found && 'trash' !== $found->post_status ) {
			wp_trash_post( $found->ID );
			$report[] = sprintf( 'Moved WordPress sample %s "%s" to the trash.', $sample[1], $found->post_title );
		}
	}

	/* Pages: create them all first so links between them resolve. */
	$pages = array(
		'home'            => 'Home',
		'about'           => 'About Us',
		'careers'         => 'Careers',
		'services'        => 'Services',
		'primary-care'    => 'Primary Care',
		'dermatology'     => 'Dermatology',
		'onsite-services' => 'Onsite Services',
		'chronic-disease' => 'Chronic Disease',
		'imaging'         => 'Imaging (X-Ray / DEXA)',
		'blood-testing'   => 'Blood Testing',
		'vascular-lab'    => 'Vascular Lab',
		'lesion-removal'  => 'Lesion Removal',
		'insurance'       => 'Insurance',
		'schedule'        => 'Schedule an Appointment',
		'thank-you'       => 'Thank You',
		'news'            => 'News & Stories',
	);
	$GLOBALS['mc_seed_pages'] = array();
	$created                  = array();
	$order                    = 0;
	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$GLOBALS['mc_seed_pages'][ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
			'menu_order'  => $order++,
		), true );
		if ( ! is_wp_error( $id ) ) {
			$GLOBALS['mc_seed_pages'][ $slug ] = $id;
			$created[]                         = $slug;
		}
	}
	$report[] = sprintf( '%d pages created, %d already existed.', count( $created ), count( $pages ) - count( $created ) );

	$ids = $GLOBALS['mc_seed_pages'];
	if ( in_array( 'home', $created, true ) || ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['news'] );
		$report[] = 'Home set as the front page, News & Stories as the posts page.';
	}

	/* Site Settings (only when empty). */
	if ( ! get_field( 'phone', 'option' ) ) {
		mc_seed_options();
		$report[] = 'Site Settings filled in.';
	}

	$report[] = mc_seed_providers();
	$report[] = mc_seed_positions();
	$report[] = mc_seed_posts();

	/* Sections for pages created in this run. */
	$sections = mc_seed_sections();
	$filled   = 0;
	foreach ( $created as $slug ) {
		if ( ! empty( $sections[ $slug ] ) ) {
			update_field( 'field_mc_page_sections', $sections[ $slug ], $ids[ $slug ] );
			$filled++;
		}
	}
	$report[] = sprintf( 'Sections added to %d pages.', $filled );

	$descriptions = array(
		'home'          => 'Meadowcrest Family Physicians brings Citrus County compassionate, full-service family medicine since 1998.',
		'schedule'      => 'Request an appointment with Meadowcrest Family Physicians in Crystal River, FL.',
		'blood-testing' => 'Our Lab Office offers convenient blood draws close to home. Keeping lab work in house means faster results for your provider and fewer trips for you.',
	);
	foreach ( $descriptions as $slug => $desc ) {
		if ( in_array( $slug, $created, true ) ) {
			update_field( 'field_mc_seo_meta_description', $desc, $ids[ $slug ] );
		}
	}

	$report[] = mc_seed_menus();

	flush_rewrite_rules();

	return array_filter( $report );
}

function mc_seed_options() {
	$o = 'option';
	update_field( 'field_mc_opt_logo_light', mc_seed_img( 'meadow-logo.png' ), $o );
	update_field( 'field_mc_opt_logo_dark', mc_seed_img( 'meadow-blue-logo.png' ), $o );
	update_field( 'field_mc_opt_address', "1250 N Vantage Point Dr\nCrystal River, FL 34429", $o );
	update_field( 'field_mc_opt_phone', '(352) 795-0644', $o );
	update_field( 'field_mc_opt_hours', 'Mon–Fri, 8am–5pm', $o );
	update_field( 'field_mc_opt_map_image', mc_seed_img( 'map-placeholder.jpg' ), $o );
	update_field( 'field_mc_opt_map_link', 'https://www.google.com/maps/search/?api=1&query=1250+N+Vantage+Point+Dr+Crystal+River+FL+34429', $o );
	update_field( 'field_mc_opt_locations', array(
		array( 'name' => 'Main Office', 'address' => "1250 N. Vantage Point Dr.\nCrystal River, FL 34429", 'form_label' => 'Main Office – 1250 N. Vantage Point Dr.' ),
		array( 'name' => 'Annex Office', 'address' => "Next to the Main Office on N. Vantage Point Dr.\nCrystal River, FL 34429", 'form_label' => 'Annex Office' ),
		array( 'name' => 'Lab Office and Acute Care', 'address' => "6199 W Gulf to Lake Hwy\nCrystal River, FL 34429", 'form_label' => 'Lab Office & Acute Care – 6199 W Gulf to Lake Hwy' ),
	), $o );
	update_field( 'field_mc_opt_cta_image', mc_seed_img( 'home-section.jpg' ), $o );
	update_field( 'field_mc_opt_cta_heading', 'Need to See a Medical Provider?', $o );
	update_field( 'field_mc_opt_cta_text', 'Let’s get you in to see one of Citrus County’s best physicians.', $o );
	update_field( 'field_mc_opt_cta_button', mc_seed_link( 'schedule', 'Schedule' ), $o );
	update_field( 'field_mc_opt_form_email', get_option( 'admin_email' ), $o );
	update_field( 'field_mc_opt_thanks_page', $GLOBALS['mc_seed_pages']['thank-you'], $o );
	update_field( 'field_mc_opt_footer_note', 'In a medical emergency, call 911.', $o );
}

function mc_seed_providers() {
	$people = array(
		array( 'Jimmy Dickert', 'md', 'DO', 'Jim_Dickert_01.jpg' ),
		array( 'Alex Dickert', 'md', 'MD', 'Alex_Dickert_01.jpg' ),
		array( 'Ryan Dickert', 'md', 'MD', 'Ryan_Dickert_01.jpg' ),
		array( 'Coty Tino', 'md', 'MD', 'Coty_Tino_01.jpg' ),
		array( 'Josef Plum', 'md', 'MD', 'Josef_Plum_02.jpg' ),
		array( 'Robbie Bradley', 'pa-c', 'PA-C', 'Robbie_Bradley_02.jpg' ),
		array( 'Jennifer Yoho', 'pa-c', 'PA-C', 'jenn-yoho.jpg' ),
		array( 'Caitlin Carroll', 'pa-c', 'PA-C', 'Caitlin_Carroll_01.jpg' ),
		array( 'Kaitlyn Dickert', 'pa-c', 'PA-C', 'Kaitlyn_Dickert_01.jpg' ),
		array( 'Meghan Trenary', 'aprn', 'APRN', 'Meghan_Trenary_01.jpg' ),
		array( 'Jami Simmens', 'aprn', 'APRN', 'Jami_Simmons.jpg' ),
		array( 'Jeri Anderson', 'aprn', 'APRN', 'Jeri_Anderson_01.jpg' ),
	);
	$made = 0;
	foreach ( $people as $i => $p ) {
		list( $name, $group, $cred, $photo ) = $p;
		if ( mc_seed_find( 'provider', $name ) ) {
			continue;
		}
		$is_founder = 0 === $i;
		$content    = $is_founder
			? "<p>Dr. Jimmy Dickert opened Meadowcrest Family Physicians in Crystal River in 1998 with a simple goal: give Citrus County families a doctor’s office that feels like family. More than 25 years later, he still leads the practice alongside the next generation of Dickerts and a growing team of physicians, physician assistants and nurse practitioners.</p>\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut.</p>"
			: '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</p>';
		$id = wp_insert_post( array(
			'post_type'    => 'provider',
			'post_status'  => 'publish',
			'post_title'   => $name,
			'post_content' => $content,
			'menu_order'   => $i,
		), true );
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$photo_id = mc_seed_img( $photo, $name . ', ' . $cred );
		if ( $photo_id ) {
			set_post_thumbnail( $id, $photo_id );
		}
		update_field( 'field_mc_provider_credential', $group, $id );
		update_field( 'field_mc_provider_credential_label', $cred, $id );
		if ( $is_founder ) {
			update_field( 'field_mc_provider_eyebrow', 'Founder · Family Medicine', $id );
			update_field( 'field_mc_provider_schedule_label', 'Schedule With Dr. Dickert', $id );
		}
		$made++;
	}
	return sprintf( '%d providers added.', $made );
}

function mc_seed_positions() {
	$jobs = array(
		array( 'Medical Assistant', 'clinical', 'Room patients, take vitals and support our providers throughout the day in a friendly, fast-paced family practice.' ),
		array( 'Registered Nurse (RN)', 'nursing', 'Coordinate patient care, educate patients on treatment plans and help manage our chronic disease program.' ),
		array( 'Licensed Practical Nurse (LPN)', 'nursing', 'Assist providers with procedures, administer medications and keep patient visits running smoothly.' ),
		array( 'Front Desk Receptionist', 'admin', 'Be the first friendly voice our patients hear—check-ins, scheduling and answering questions.' ),
		array( 'Medical Biller', 'admin', 'Handle claims, insurance follow-up and patient billing questions with accuracy and care.' ),
		array( 'Radiologic Technologist', 'clinical', 'Perform digital X-ray and DEXA imaging in our onsite imaging suite.' ),
	);
	$made = 0;
	foreach ( $jobs as $i => $job ) {
		if ( mc_seed_find( 'position', $job[0] ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'position', 'post_status' => 'publish', 'post_title' => $job[0], 'menu_order' => $i ), true );
		if ( is_wp_error( $id ) ) {
			continue;
		}
		update_field( 'field_mc_position_category', $job[1], $id );
		update_field( 'field_mc_position_location', 'Crystal River', $id );
		update_field( 'field_mc_position_summary', $job[2], $id );
		$made++;
	}
	return sprintf( '%d open positions added.', $made );
}

function mc_seed_posts() {
	$cats = array(
		'health-tips'   => 'Health Tips',
		'practice-news' => 'Practice News',
		'community'     => 'Community',
	);
	$cat_ids = array();
	foreach ( $cats as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$new  = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			$term = is_wp_error( $new ) ? null : get_term( $new['term_id'], 'category' );
		}
		$cat_ids[ $slug ] = $term ? (int) $term->term_id : 0;
	}

	$placeholder = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea.</p>';
	$figure_img  = wp_get_attachment_url( mc_seed_img( 'primary-care.jpg' ) );
	$annual      = '<p class="article__lead">A yearly check-up is one of the simplest ways to stay ahead of your health. It’s a chance to review your history, update screenings and vaccines, and talk with your provider about anything on your mind.</p>' . "\n"
		. $placeholder . "\n"
		. '<div class="article__figure"><img src="' . esc_url( $figure_img ) . '" alt="Meadowcrest provider caring for a patient" loading="lazy"><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</p></div>' . "\n"
		. $placeholder . "\n"
		. '<p>Ready to book your annual physical? <a href="' . esc_url( mc_seed_url( 'schedule' ) ) . '">Request an appointment</a> or call us at <a href="tel:+13527950644">(352) 795-0644</a>.</p>';

	// Newest first, matching the static News page order.
	$posts = array(
		array( 'Why Your Annual Physical Matters', 'health-tips', 'primary-care.jpg', 'meadow-hero2.jpg', 'A yearly visit is one of the simplest ways to stay ahead of your health.', $annual ),
		array( 'Sun Safety Tips for Florida Living', 'health-tips', 'lession-removal.jpg', '', '', $placeholder ),
		array( 'Meet the Next Generation of Meadowcrest Providers', 'practice-news', 'about-img2.jpg', 'services-hero.jpg', 'Get to know the new faces carrying on the Meadowcrest legacy.', $placeholder ),
		array( 'What to Expect at Your Lab Appointment', 'health-tips', 'services-img1.jpg', '', '', $placeholder ),
		array( 'Proud to Call Crystal River Home', 'community', 'home-img3.jpg', 'meadow-hero.jpg', 'More than 25 years of caring for Citrus County families.', $placeholder ),
		array( 'Living Well With a Chronic Condition', 'health-tips', 'chronic-disease.jpg', '', '', $placeholder ),
	);

	$made     = 0;
	$featured = array();
	foreach ( $posts as $i => $p ) {
		list( $title, $cat, $thumb, $hero, $excerpt, $content ) = $p;
		$id = mc_seed_find( 'post', $title );
		if ( ! $id ) {
			$id = wp_insert_post( array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $title,
				'post_content'  => $content,
				'post_excerpt'  => $excerpt,
				'post_category' => array_filter( array( $cat_ids[ $cat ] ) ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - ( $i + 1 ) * DAY_IN_SECONDS ), // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp
			), true );
			if ( is_wp_error( $id ) ) {
				continue;
			}
			$thumb_id = mc_seed_img( $thumb );
			if ( $thumb_id ) {
				set_post_thumbnail( $id, $thumb_id );
			}
			if ( $hero ) {
				update_field( 'field_mc_post_hero_image', mc_seed_img( $hero ), $id );
			}
			$made++;
		}
		if ( $hero ) {
			$featured[] = $id;
		}
	}

	// Slideshow order from the static page: Annual Physical, Crystal River, Next Generation.
	if ( $featured && ! empty( $GLOBALS['mc_seed_pages']['news'] ) && ! get_field( 'featured_posts', $GLOBALS['mc_seed_pages']['news'] ) ) {
		$featured = array( $featured[0], isset( $featured[2] ) ? $featured[2] : 0, isset( $featured[1] ) ? $featured[1] : 0 );
		update_field( 'field_mc_blog_featured_posts', array_values( array_filter( $featured ) ), $GLOBALS['mc_seed_pages']['news'] );
	}

	return sprintf( '%d stories added.', $made );
}

/** Flexible-content rows for each page, keyed by slug. */
function mc_seed_sections() {
	$img  = 'mc_seed_img';
	$link = 'mc_seed_link';

	$cta = function ( $button = 'Schedule', $wave = 'top', $dir = 'left', $fill = 'white' ) use ( $link ) {
		return array(
			'acf_fc_layout'  => 'cta_band',
			'button'         => $link( 'schedule', $button ),
			'wave'           => $wave,
			'wave_direction' => $dir,
			'wave_fill'      => $fill,
		);
	};

	$cards = array(
		array( 'image' => $img( 'primary-care.jpg' ), 'title' => 'Primary Care', 'items' => "Annual physicals\nChronic disease management\nHealth screenings\nSame-day sick visits", 'link' => $link( 'primary-care', 'Learn More' ) ),
		array( 'image' => $img( 'dermatology-placeholder.jpg' ), 'title' => 'Dermatology', 'items' => "Lesion removal\nCryotherapy\nElectrical cauterization\nSkin checks", 'link' => $link( 'dermatology', 'Learn More' ) ),
		array( 'image' => $img( 'onsite-services.jpg' ), 'title' => 'Onsite Services', 'items' => "Imaging (X-Ray / DEXA)\nBlood testing\nVascular lab\nLab & acute care", 'link' => $link( 'onsite-services', 'Learn More' ) ),
	);

	$slide = function ( $image, $heading, $text, $target ) use ( $img, $link ) {
		return array(
			'image'    => $img( $image ),
			'heading'  => $heading,
			'text'     => $text,
			'link'     => $link( $target, 'Learn More' ),
			'schedule' => $link( 'schedule', 'Schedule' ),
		);
	};

	$providers_band = array(
		'acf_fc_layout' => 'team',
		'style'         => 'band',
		'heading'       => 'Meet Your Providers',
		'text'          => 'Board-certified physicians and experienced clinicians who know Citrus County—and know you.',
		'filter'        => 0,
		'credential'    => 'md',
		'limit'         => 4,
		'button'        => $link( 'about#team', 'See the Whole Team' ),
	);

	$detail = function ( $image, $heading, $intro, $faqs ) use ( $img, $link, $cta ) {
		$rows = array();
		foreach ( $faqs as $q => $a ) {
			$rows[] = array( 'question' => $q, 'answer' => '<p>' . $a . '</p>' );
		}
		return array(
			array(
				'acf_fc_layout' => 'media_text',
				'image'         => $img( $image ),
				'eyebrow'       => 'Onsite Services',
				'heading'       => $heading,
				'content'       => '<p>' . $intro . '</p>',
				'faqs'          => $rows,
				'buttons'       => array(
					array( 'link' => $link( 'schedule', 'Schedule a Visit' ), 'style' => 'primary' ),
					array( 'link' => $link( 'onsite-services', 'All Onsite Services' ), 'style' => 'alt' ),
				),
				'form'          => 'none',
			),
			$cta(),
		);
	};

	return array(

		'home' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'meadow-hero.jpg' ), 'size' => 'full', 'tint' => 'none', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'intro_box', 'heading' => "Compassion Centered\nFull-Service Care", 'text' => 'Citrus County is our home. Since opening in 1998, Meadowcrest Family Physicians has been proud to bring our patients a well-rounded, complete approach to healthcare.' ),
			array( 'acf_fc_layout' => 'splits', 'wrapper' => 'tight', 'rows' => array(
				array( 'image' => $img( 'home-img1.jpg' ), 'heading' => 'Our Family is Here For Yours', 'text' => 'Helping you live a full and healthy life is at the heart of Meadowcrest.', 'reverse' => 0 ),
				array( 'image' => $img( 'home-img2.jpg' ), 'heading' => 'Care That’s Personal', 'text' => 'Founded by Citrus County residents, the Dickerts, in 1998, the Meadowcrest family has grown along with the community—with a 12-person team of providers invested in your well-being.', 'reverse' => 1 ),
			) ),
			array(
				'acf_fc_layout' => 'klara',
				'quote'         => 'Whether you’ve lived here your whole life, or are new to the area, you’ll feel like you’re one of the family—from your first call to your first appointment and every visit thereafter.',
				'card_intro'    => 'Hi there! We are',
				'card_title'    => 'Meadowcrest Family Physicians',
				'card_text'     => 'Please message us here securely through Klara with questions about appointments and more. No waiting on hold. No phone tag.',
				'button'        => $link( '#', 'Get Started' ),
			),
			$cta( 'Get Started', 'bottom', 'right' ),
			array( 'acf_fc_layout' => 'service_cards', 'heading' => 'Offering More Services to Serve You Better', 'text' => 'Our complete approach to care includes saving you time and money by providing a wide range of services under one roof, so you don’t need to go all over town to get lab work, X-rays, or to see certain specialists.', 'cards' => $cards ),
			array( 'acf_fc_layout' => 'splits', 'wrapper' => 'flush', 'rows' => array(
				array( 'image' => $img( 'home-img3.jpg' ), 'heading' => 'A 25-Year Commitment to Citrus County', 'text' => 'The Meadowcrest family of providers has been practicing medicine in Crystal River for over 25 years, since Dr. Jimmy Dickert first opened the practice. And we remain committed to caring for the community.', 'reverse' => 1 ),
				array( 'image' => $img( 'home-img4.jpg' ), 'heading' => 'A Growing Family', 'text' => 'While the Dickerts still lead the practice, that family has grown to include a host of other physicians, nurses, and support staff who carry on a legacy of outstanding, comprehensive care.', 'button' => $link( 'about', 'Get to Know Us' ), 'reverse' => 0 ),
			) ),
			array( 'acf_fc_layout' => 'testimonials', 'image' => $img( 'home-section2.jpg', '' ), 'quotes' => array(
				array( 'quote' => 'Terrific facilities, caring staff, and approachable doctors that genuinely want to help you live a healthy life!', 'name' => 'Doug' ),
				array( 'quote' => 'Lorem ipsum dolor sit amet, consectetur.', 'name' => 'Patient Name' ),
				array( 'quote' => 'Lorem ipsum dolor sit amet, consectetur.', 'name' => 'Patient Name' ),
			) ),
		),

		'about' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'meadow-hero2.jpg' ), 'size' => 'full', 'tint' => 'none', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'intro_box', 'heading' => 'Treating the Citrus County Community Like Family', 'text' => 'Every patient is different. But our approach to serving them is the same—treating them with the care and respect they deserve. Making them feel like they’re part of the family, because after all, they are.' ),
			array( 'acf_fc_layout' => 'locations', 'anchor' => 'locations', 'heading' => 'Meadowcrest Family Physicians Locations', 'map' => $img( 'mfp-locations.png' ) ),
			array( 'acf_fc_layout' => 'splits', 'wrapper' => 'tight', 'rows' => array(
				array( 'image' => $img( 'about-img1.jpg' ), 'heading' => 'Complete Care Focus', 'text' => 'Your total well-being has been our focus since we opened our doors in 1998. It’s driven us to add more services that many other primary care providers can’t offer, which saves our patients time and money.', 'reverse' => 0 ),
				array( 'image' => $img( 'about-img2.jpg' ), 'heading' => 'Exceeding Your Needs', 'text' => 'Our core principles of offering you the best care are in the hands of the next generation of doctors and staff. Their dedication is unwavering. And will continue to grow Meadowcrest to exceed your needs.', 'reverse' => 1 ),
			) ),
			array( 'acf_fc_layout' => 'team', 'style' => 'grid', 'anchor' => 'team', 'heading' => 'Meet the Team Committed to Your Health', 'text' => 'With decades of experience serving Citrus County, the highly qualified and dedicated staff at Meadowcrest always puts you first.', 'filter' => 1, 'credential' => '' ),
			array( 'acf_fc_layout' => 'splits', 'wrapper' => 'flush', 'rows' => array(
				array( 'image' => $img( 'home-img1.jpg' ), 'heading' => 'Come Join Our Team', 'text' => 'If you’re passionate about taking care of others and serving your community, then we would like to talk to you. Please see our open positions and apply.', 'button' => $link( 'careers', 'View Open Positions' ), 'reverse' => 0 ),
			) ),
			$cta(),
		),

		'careers' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'about-img2.jpg' ), 'size' => 'short', 'tint' => 'center', 'align' => 'center', 'heading' => 'Build Your Career With Us', 'spaced' => 1, 'text' => 'Join a team that treats patients—and each other—like family.', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'positions', 'heading' => 'Open Positions', 'apply_anchor' => 'apply' ),
			array( 'acf_fc_layout' => 'form_section', 'anchor' => 'apply', 'heading' => 'Apply Today', 'text' => 'Send us your information and we’ll follow up about next steps.', 'form' => 'careers', 'select_label' => 'Position', 'message_label' => 'Tell us about yourself' ),
		),

		'services' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'services-hero.jpg' ), 'size' => 'full', 'tint' => 'none', 'wave' => 'right' ),
			array( 'acf_fc_layout' => 'intro_box', 'heading' => 'Serving You Better', 'text' => 'Our complete care approach features a wide range of services focused on your health and wellness.', 'button' => $link( 'schedule', 'Get Started' ) ),
			array( 'acf_fc_layout' => 'splits', 'wrapper' => 'tight', 'rows' => array(
				array( 'image' => $img( 'services-img1.jpg' ), 'heading' => 'One Practice. Many Services.', 'text' => 'Why do we offer so many services? Because you deserve the best treatment available. By keeping things in house, we’re able to take care of you quickly and efficiently.', 'reverse' => 0 ),
				array( 'image' => $img( 'services-img2.jpg' ), 'heading' => 'Primary Care and Much More', 'text' => 'Comprehensive care comes in the form of many different ways to treat you, from primary care to dermatology to other services not every practice offers.', 'reverse' => 1 ),
			) ),
			array( 'acf_fc_layout' => 'service_cards', 'heading' => 'Explore Our Services', 'text' => 'Tap the plus on any card to see what’s included.', 'tight_top' => 1, 'cards' => $cards ),
			$cta(),
		),

		'primary-care' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'primarycare-hero.jpg', '' ), 'size' => 'short', 'tint' => 'left', 'align' => 'left', 'heading' => "Get the best care\nand service possible.", 'text' => 'We’re dedicated to delivering a full range of services so that you don’t need to travel far for optimal care.', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'service_slider', 'intro' => 'Our primary care services include preventive care, health screenings, chronic disease management, and more to ensure you stay healthy and happy.', 'slides' => array(
				$slide( 'chronic-disease-horizontal.jpg', 'Chronic Disease', 'You shouldn’t have to deal with a chronic disease alone. Our team partners with you on a long-term plan to manage conditions like diabetes, high blood pressure and heart disease.', 'chronic-disease' ),
				$slide( 'home-img2.jpg', 'Preventive Care', 'Annual physicals, wellness visits and vaccinations that help catch problems early and keep you feeling your best year after year.', 'schedule' ),
				$slide( 'services-img2.jpg', 'Health Screenings', 'Routine screenings tailored to your age, history and risk factors—many completed right here with our onsite lab and imaging.', 'onsite-services' ),
				$slide( 'about-img2.jpg', 'Same-Day & Acute Care', 'Feeling sick or injured? Our Lab Office and Acute Care location helps you get seen quickly, close to home.', 'about#locations' ),
			) ),
			$providers_band,
			$cta( 'Schedule', 'top', 'left', 'navy' ),
		),

		'dermatology' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'derm-hero.jpg', '' ), 'size' => 'short', 'tint' => 'left', 'align' => 'left', 'heading' => "Quality Care for\nSensitive Skin", 'text' => 'With over 230 days of sunshine each year, Floridians are at a higher risk for sun-related skin issues, making proper skincare and regular check-ups a number one priority. Meadowcrest is dedicated to helping you maintain healthy and radiant skin.', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'service_slider', 'intro' => 'We specialize in the treatment of many minor dermatological conditions such as minor lesion removal, cryotherapy, and electrical cauterization.', 'slides' => array(
				$slide( 'lession-removal-horizontal.jpg', 'Lesion Removal', 'Quick, in-office removal of minor skin lesions, moles and growths, with samples sent for testing when needed.', 'lesion-removal' ),
				$slide( 'dermatology-placeholder.jpg', 'Cryotherapy', 'A fast freezing treatment for common spots such as warts and certain pre-cancerous lesions—usually done in a single visit.', 'schedule' ),
				$slide( 'derm-hero.jpg', 'Electrical Cauterization', 'A precise treatment that removes small growths like skin tags while minimizing bleeding and healing time.', 'schedule' ),
				$slide( 'lession-removal.jpg', 'Skin Checks', 'Regular head-to-toe skin exams help spot changes early. Ask about adding a skin check to your next visit.', 'schedule' ),
			) ),
			$providers_band,
			$cta( 'Schedule', 'top', 'left', 'navy' ),
		),

		'onsite-services' => array(
			array( 'acf_fc_layout' => 'hero', 'image' => $img( 'onsite-services-hero.jpg', '' ), 'size' => 'short', 'tint' => 'left', 'align' => 'left', 'heading' => 'Onsite Services', 'text' => 'From imaging to lab work, our onsite services save you extra trips across town—so you can get answers and get back to your day.', 'wave' => 'left' ),
			array( 'acf_fc_layout' => 'service_slider', 'intro' => 'Our onsite services include imaging, blood testing, vascular studies and more, so most of your care can happen in one familiar place.', 'slides' => array(
				$slide( 'imaging-services-horizontal.jpg', 'Imaging Services', 'Digital X-ray and DEXA bone density scans performed onsite, with results shared directly with your provider.', 'imaging' ),
				$slide( 'services-img1.jpg', 'Blood Testing', 'Convenient lab draws at our Lab Office so your results reach your provider quickly.', 'blood-testing' ),
				$slide( 'about-img1.jpg', 'Vascular Lab', 'Ultrasound studies that check blood flow in your arteries and veins—without a referral across town.', 'vascular-lab' ),
				$slide( 'chronic-disease-horizontal.jpg', 'Chronic Disease Management', 'Coordinated, ongoing care for long-term conditions, backed by our full onsite team.', 'chronic-disease' ),
			) ),
			$cta(),
		),

		'chronic-disease' => $detail( 'chronic-disease.jpg', 'Chronic Disease', 'We work closely with our patients to prevent and manage chronic diseases. To do this effectively, we assembled a team with more than just doctors, but nurses, pharmacists, and business partners like i2i Systems. These levels of resources are typically found in major hospitals, but we believe it’s essential as your individualized, round-the-clock primary care unit.', array(
			'Which conditions do you help manage?'    => 'Common conditions include diabetes, high blood pressure, high cholesterol, heart disease, COPD and thyroid disorders. Ask your provider about your specific needs.',
			'How often will I need to come in?'       => 'It depends on your condition and how well it’s controlled. Many patients check in every three to six months; your provider will set a schedule that fits you.',
			'Can I get my lab work done at Meadowcrest?' => 'Yes. Our onsite lab means most routine blood work can be completed at our Lab Office, and results go straight to your provider.',
			'How do I ask a question between visits?' => 'Message us securely through Klara or the patient portal, or call the office at (352) 795-0644.',
		) ),

		'imaging' => $detail( 'imaging-services-horizontal.jpg', 'Imaging (X-Ray / DEXA)', 'Our onsite imaging lets you complete digital X-rays and DEXA bone density scans without traveling to a separate facility. Your images are read and shared with your Meadowcrest provider so you can talk through results and next steps together.', array(
			'What is a DEXA scan?'                => 'A DEXA scan is a quick, low-dose X-ray that measures bone density. It’s commonly used to screen for osteoporosis and track bone health over time.',
			'Do I need an order from my provider?' => 'Yes. Imaging is scheduled with an order from your Meadowcrest provider, who will let you know which study you need.',
			'How should I prepare?'               => 'Wear comfortable clothing without metal zippers or buttons. For a DEXA scan, avoid calcium supplements the day of your exam unless told otherwise.',
			'How will I get my results?'          => 'Your provider will review your results and share them through the patient portal or at your follow-up visit.',
		) ),

		'blood-testing' => $detail( 'onsite-services.jpg', 'Blood Testing', 'Our Lab Office offers convenient blood draws close to home. Keeping lab work in house means faster results for your provider and fewer trips for you.', array(
			'Where do I go for blood work?' => 'Blood draws are done at our Lab Office and Acute Care location, 6199 W Gulf to Lake Hwy, Crystal River.',
			'Do I need to fast?'            => 'Some tests, like a fasting lipid panel or glucose test, require fasting. Your provider will tell you if your tests need it.',
			'Do I need an appointment?'     => 'Please call the office at (352) 795-0644 to confirm lab hours and whether an appointment is needed for your tests.',
			'How will I get my results?'    => 'Results are sent to your provider, who will share them through the patient portal or at your next visit.',
		) ),

		'vascular-lab' => $detail( 'about-img1.jpg', 'Vascular Lab', 'Our vascular lab uses ultrasound to check the blood flow in your arteries and veins. These painless studies help your provider evaluate circulation and catch problems early.', array(
			'What does a vascular ultrasound look for?' => 'Vascular studies can look for narrowed arteries, blood clots, poor circulation and other changes in blood flow.',
			'Does it hurt?'                             => 'No. Ultrasound uses sound waves and a small handheld probe with gel on the skin. There is no radiation.',
			'How long does it take?'                    => 'Most studies take 30 to 60 minutes depending on the area being examined.',
			'How should I prepare?'                     => 'Some abdominal studies require fasting. Our team will give you any instructions when your exam is scheduled.',
		) ),

		'lesion-removal' => $detail( 'lession-removal.jpg', 'Lesion Removal', 'Meadowcrest removes many minor skin lesions right in the office—including moles, skin tags and other small growths—using techniques like excision, cryotherapy and electrical cauterization.', array(
			'Which lesions can be removed in the office?' => 'Many minor moles, skin tags, warts, cysts and other small growths can be treated in office. Your provider will examine the area first.',
			'Will the lesion be tested?'                  => 'When appropriate, a sample is sent to a lab for testing, and your provider will follow up with the results.',
			'What is recovery like?'                      => 'Most procedures take only minutes. You may have a small bandage and simple care instructions for a few days.',
			'Is lesion removal covered by insurance?'     => 'Coverage depends on your plan and whether the removal is medically necessary. Our staff can help you check before your visit.',
		) ),

		'insurance' => array(
			array(
				'acf_fc_layout'  => 'media_text',
				'image'          => $img( 'home-section.jpg' ),
				'image_position' => '30% center',
				'eyebrow'        => 'Insurance & Billing',
				'heading'        => 'Insurance We Accept',
				'content'        => '<p>We work with many major insurance plans, including Medicare, so you can focus on your health instead of paperwork. If you have questions about your coverage, send us a note and our billing team will get back to you.</p>',
				'faqs'           => array(
					array(
						'question'  => 'Accepted Insurance Providers',
						'open'      => 1,
						'logos'     => array_values( array_filter( array( $img( 'Florida-Blue-logo.png' ), $img( 'Humana-logo.png' ), $img( 'Medicare-Emblem-1024x576.png' ), $img( 'US-TRICARE-Logo.svg' ) ) ) ),
						'checklist' => "Florida Blue\nHumana\nMedicare\nTRICARE\nPlan name\nPlan name",
						'note'      => 'Plans change often—please call (352) 795-0644 to confirm your coverage before your visit.',
					),
				),
				'form'           => 'insurance',
				'form_heading'   => 'Have a coverage question?',
				'select_label'   => 'Insurance provider',
				'select_options' => "Florida Blue\nHumana\nMedicare\nTRICARE\nOther",
				'message_label'  => 'Your question',
			),
		),

		'schedule' => array(
			array(
				'acf_fc_layout'  => 'media_text',
				'image'          => $img( 'home-img2.jpg' ),
				'image_position' => '70% center',
				'eyebrow'        => 'Schedule',
				'heading'        => 'Request an Appointment',
				'content'        => '<p>Tell us a little about what you need and we’ll reach out to find a time that works for you. Prefer to talk? Call us at <a href="tel:+13527950644">(352) 795-0644</a>, Monday–Friday, 8am–5pm.</p>',
				'form'           => 'appointment',
				'select_label'   => 'Preferred location',
				'message_label'  => 'Reason for your visit',
			),
		),

		'thank-you' => array(
			array(
				'acf_fc_layout' => 'thank_you',
				'heading'       => 'Thank You!',
				'text'          => '<p>We’ve received your request and a member of our team will be in touch within one business day. If you need immediate help, please call us at <a href="tel:+13527950644">(352) 795-0644</a>.</p>',
				'buttons'       => array(
					array( 'link' => $link( 'home', 'Return Home' ), 'style' => 'primary' ),
					array( 'link' => $link( 'services', 'Explore Services' ), 'style' => 'alt' ),
				),
			),
		),
	);
}

function mc_seed_menus() {
	$made = array();

	if ( mc_seed_menu( 'Header Links', 'utility', array(
		array( 'Insurance', 'insurance' ),
		array( 'Patient Portal', '#' ),
		array( 'Bill Pay', '#' ),
		array( 'Schedule', 'schedule' ),
	) ) ) {
		$made[] = 'Header Links';
	}

	if ( mc_seed_menu( 'Slide-out Menu', 'offcanvas', array(
		array( 'Home', 'home' ),
		array( 'About Us', 'about', array(
			array( 'Our Story & Locations', 'about' ),
			array( 'Our Team', 'about#team' ),
			array( 'Careers', 'careers' ),
		) ),
		array( 'Services', 'services', array(
			array( 'Primary Care', 'primary-care' ),
			array( 'Dermatology', 'dermatology' ),
			array( 'Onsite Services', 'onsite-services' ),
			array( 'Chronic Disease', 'chronic-disease' ),
			array( 'Imaging (X-Ray / DEXA)', 'imaging' ),
			array( 'Blood Testing', 'blood-testing' ),
			array( 'Vascular Lab', 'vascular-lab' ),
			array( 'Lesion Removal', 'lesion-removal' ),
		) ),
		array( 'News & Stories', 'news' ),
		array( 'Insurance', 'insurance' ),
		array( 'Patient Portal', '#' ),
		array( 'Bill Pay', '#' ),
		array( 'Schedule', 'schedule' ),
	) ) ) {
		$made[] = 'Slide-out Menu';
	}

	if ( mc_seed_menu( 'Footer Columns', 'footer', array(
		array( 'About Us', '#', array(
			array( 'Our Story', 'about' ),
			array( 'Our Team', 'about#team' ),
			array( 'Careers', 'careers' ),
		) ),
		array( 'Services', '#', array(
			array( 'Primary Care', 'primary-care' ),
			array( 'Dermatology', 'dermatology' ),
			array( 'Onsite Services', 'onsite-services' ),
		) ),
		array( 'Schedule', '#', array(
			array( 'Request an Appointment', 'schedule' ),
			array( 'Message Us on Klara', '#' ),
			array( 'Call (352) 795-0644', 'tel:+13527950644' ),
		) ),
		array( 'Locations', '#', array(
			array( 'Main Office', 'about#locations' ),
			array( 'Annex Office', 'about#locations' ),
			array( 'Lab & Acute Care', 'about#locations' ),
		) ),
		array( 'Patient Portal', '#', array(
			array( 'Portal Login', '#' ),
			array( 'Insurance', 'insurance' ),
			array( 'News & Stories', 'news' ),
		) ),
		array( 'Bill Pay', '#', array(
			array( 'Pay Online', '#' ),
			array( 'Accepted Insurance', 'insurance' ),
			array( 'Contact Us', 'schedule' ),
		) ),
	) ) ) {
		$made[] = 'Footer Columns';
	}

	return $made ? 'Menus created: ' . implode( ', ', $made ) . '.' : '';
}

/** Creates a menu (if missing) and assigns it to a location. Returns true when created. */
function mc_seed_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$existing  = wp_get_nav_menu_object( $name );
	if ( $existing ) {
		if ( empty( $locations[ $location ] ) ) {
			$locations[ $location ] = $existing->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		return false;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return false;
	}
	foreach ( $items as $item ) {
		mc_seed_menu_item( $menu_id, $item, 0 );
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return true;
}

function mc_seed_menu_item( $menu_id, $item, $parent ) {
	$title    = $item[0];
	$target   = $item[1];
	$children = isset( $item[2] ) ? $item[2] : array();
	$pages    = $GLOBALS['mc_seed_pages'];

	$args = array(
		'menu-item-title'     => $title,
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent,
	);
	if ( isset( $pages[ $target ] ) ) {
		$args['menu-item-type']      = 'post_type';
		$args['menu-item-object']    = 'page';
		$args['menu-item-object-id'] = $pages[ $target ];
	} else {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url']  = mc_seed_url( $target );
	}

	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	if ( is_wp_error( $id ) ) {
		return;
	}
	foreach ( $children as $child ) {
		mc_seed_menu_item( $menu_id, $child, $id );
	}
}
