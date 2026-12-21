<?php
/**
 * ACF Pro field groups, registered in code so they ship with the theme and stay in version control.
 *
 * Field keys are generated from names: field_{group}_{parent}_{name}. For example the page
 * sections field is field_mc_page_sections, and its hero heading is field_mc_page_sections_hero_heading.
 * inc/seed.php relies on this.
 */

defined( 'ABSPATH' ) || exit;

/** Short field definition. */
function mc_f( $type, $name, $label, $extra = array() ) {
	return array_merge( array( 'type' => $type, 'name' => $name, 'label' => $label ), $extra );
}

function mc_f_image( $name, $label, $extra = array() ) {
	return mc_f( 'image', $name, $label, array_merge( array( 'return_format' => 'id', 'preview_size' => 'medium' ), $extra ) );
}

function mc_f_link( $name, $label, $extra = array() ) {
	return mc_f( 'link', $name, $label, array_merge( array( 'return_format' => 'array' ), $extra ) );
}

function mc_f_select( $name, $label, $choices, $default, $extra = array() ) {
	return mc_f( 'select', $name, $label, array_merge( array( 'choices' => $choices, 'default_value' => $default, 'ui' => 0 ), $extra ) );
}

function mc_f_heading( $name = 'heading', $label = 'Heading' ) {
	return mc_f( 'textarea', $name, $label, array( 'rows' => 2, 'new_lines' => 'br', 'instructions' => 'Press Enter for a line break.' ) );
}

/** Adds keys to fields, sub fields and layouts from their names. */
function mc_acf_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['key'] = 'field_' . $prefix . '_' . $field['name'];
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = mc_acf_keyify( $field['sub_fields'], $prefix . '_' . $field['name'] );
		}
		if ( ! empty( $field['layouts'] ) ) {
			$layouts = array();
			foreach ( $field['layouts'] as $name => $layout ) {
				$key             = 'layout_' . $prefix . '_' . $field['name'] . '_' . $name;
				$layout['key']   = $key;
				$layout['name']  = $name;
				$layout['display']    = isset( $layout['display'] ) ? $layout['display'] : 'block';
				$layout['sub_fields'] = mc_acf_keyify( isset( $layout['sub_fields'] ) ? $layout['sub_fields'] : array(), $prefix . '_' . $field['name'] . '_' . $name );
				$layouts[ $key ]      = $layout;
			}
			$fields[ $i ]['layouts'] = $layouts;
		}
	}
	return $fields;
}

function mc_add_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'      => 'group_' . $key,
		'title'    => $title,
		'fields'   => mc_acf_keyify( $fields, $key ),
		'location' => $location,
		'style'    => 'default',
		'position' => 'normal',
	), $extra ) );
}

/** Shared sub fields: a row of buttons. */
function mc_fields_buttons() {
	return mc_f( 'repeater', 'buttons', 'Buttons', array(
		'layout'       => 'table',
		'button_label' => 'Add Button',
		'sub_fields'   => array(
			mc_f_link( 'link', 'Link' ),
			mc_f_select( 'style', 'Color', array( 'primary' => 'Teal', 'alt' => 'Navy' ), 'primary' ),
		),
	) );
}

/** Shared sub fields: a form. */
function mc_fields_form( $default = 'none' ) {
	return array(
		mc_f_select( 'form', 'Form', array(
			'none'        => 'No form',
			'appointment' => 'Appointment request',
			'careers'     => 'Job application',
			'insurance'   => 'Insurance question',
			'contact'     => 'General message',
		), $default ),
		mc_f( 'text', 'form_heading', 'Form heading', array( 'instructions' => 'Optional heading shown above the form.' ) ),
		mc_f( 'text', 'select_label', 'Dropdown label', array( 'placeholder' => 'Preferred location' ) ),
		mc_f( 'textarea', 'select_options', 'Dropdown choices', array(
			'rows'         => 4,
			'new_lines'    => '',
			'instructions' => 'One per line. Leave empty to use the practice locations (appointment form) or the open positions (job application).',
		) ),
		mc_f( 'text', 'message_label', 'Message label', array( 'default_value' => 'Message' ) ),
	);
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$wave_dirs = array( 'left' => 'Rises to the right', 'right' => 'Rises to the left' );

	/* ------------------------------------------------------------------
	 * Page sections
	 * ------------------------------------------------------------------ */
	$layouts = array(
		'hero' => array(
			'label'      => 'Hero',
			'sub_fields' => array(
				mc_f_image( 'image', 'Background image', array( 'required' => 1 ) ),
				mc_f_select( 'size', 'Height', array( 'full' => 'Full', 'short' => 'Short' ), 'full' ),
				mc_f_select( 'tint', 'Tint', array( 'none' => 'None', 'left' => 'Darken left side', 'center' => 'Darken center' ), 'none' ),
				mc_f_select( 'align', 'Text position', array( 'left' => 'Left', 'center' => 'Center' ), 'left' ),
				mc_f_heading( 'heading', 'Heading (leave empty for an image-only hero)' ),
				mc_f( 'true_false', 'spaced', 'Wide letter spacing on heading', array( 'ui' => 1 ) ),
				mc_f( 'textarea', 'text', 'Text', array( 'rows' => 3, 'new_lines' => '' ) ),
				mc_f_select( 'wave', 'Wave', $wave_dirs, 'left' ),
			),
		),
		'intro_box' => array(
			'label'      => 'Intro Box (overlaps the hero)',
			'sub_fields' => array(
				mc_f_heading(),
				mc_f( 'textarea', 'text', 'Text', array( 'rows' => 3, 'new_lines' => '' ) ),
				mc_f_link( 'button', 'Button' ),
			),
		),
		'splits' => array(
			'label'      => 'Image + Text Rows',
			'sub_fields' => array(
				mc_f_select( 'wrapper', 'Spacing', array(
					'tight' => 'Tight (directly after a hero or intro)',
					'flush' => 'No top space (continues the section above)',
					'none'  => 'None',
				), 'tight' ),
				mc_f( 'repeater', 'rows', 'Rows', array(
					'layout'       => 'block',
					'button_label' => 'Add Row',
					'sub_fields'   => array(
						mc_f_image( 'image', 'Image' ),
						mc_f( 'text', 'heading', 'Heading' ),
						mc_f( 'textarea', 'text', 'Text', array( 'rows' => 3, 'new_lines' => '' ) ),
						mc_f_link( 'button', 'Button' ),
						mc_f( 'true_false', 'reverse', 'Image on the right', array( 'ui' => 1 ) ),
					),
				) ),
			),
		),
		'klara' => array(
			'label'      => 'Klara Messaging Band',
			'sub_fields' => array(
				mc_f( 'textarea', 'quote', 'Quote', array( 'rows' => 3, 'new_lines' => '' ) ),
				mc_f( 'text', 'card_intro', 'Card intro', array( 'default_value' => 'Hi there! We are' ) ),
				mc_f( 'text', 'card_title', 'Card title' ),
				mc_f( 'textarea', 'card_text', 'Card text', array( 'rows' => 3, 'new_lines' => '' ) ),
				mc_f_link( 'button', 'Button', array( 'instructions' => 'Link to the practice\'s Klara messaging page.' ) ),
			),
		),
		'cta_band' => array(
			'label'      => 'Call to Action Band',
			'sub_fields' => array(
				mc_f( 'message', 'cta_note', 'Defaults', array( 'message' => 'Empty fields use the call to action set in Site Settings.' ) ),
				mc_f_image( 'image', 'Background image' ),
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f( 'text', 'text', 'Text' ),
				mc_f_link( 'button', 'Button' ),
				mc_f_select( 'wave', 'Wave position', array( 'top' => 'Top', 'bottom' => 'Bottom', 'none' => 'None' ), 'top' ),
				mc_f_select( 'wave_direction', 'Wave direction', $wave_dirs, 'left' ),
				mc_f_select( 'wave_fill', 'Wave color (match the section above or below)', array( 'white' => 'White', 'navy' => 'Navy' ), 'white' ),
			),
		),
		'service_cards' => array(
			'label'      => 'Service Cards',
			'sub_fields' => array(
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f( 'textarea', 'text', 'Text', array( 'rows' => 2, 'new_lines' => '' ) ),
				mc_f( 'true_false', 'tight_top', 'Less space above', array( 'ui' => 1 ) ),
				mc_f( 'repeater', 'cards', 'Cards', array(
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array(
						mc_f_image( 'image', 'Image' ),
						mc_f( 'text', 'title', 'Title' ),
						mc_f( 'textarea', 'items', 'List items (one per line)', array( 'rows' => 4, 'new_lines' => '' ) ),
						mc_f_link( 'link', 'Button' ),
					),
				) ),
			),
		),
		'testimonials' => array(
			'label'      => 'Testimonials',
			'sub_fields' => array(
				mc_f_image( 'image', 'Background image' ),
				mc_f( 'repeater', 'quotes', 'Quotes', array(
					'layout'       => 'table',
					'button_label' => 'Add Quote',
					'sub_fields'   => array(
						mc_f( 'textarea', 'quote', 'Quote', array( 'rows' => 3, 'new_lines' => '' ) ),
						mc_f( 'text', 'name', 'Name' ),
					),
				) ),
			),
		),
		'locations' => array(
			'label'      => 'Locations',
			'sub_fields' => array(
				mc_f( 'message', 'loc_note', 'Locations', array( 'message' => 'The list of locations is edited in Site Settings.' ) ),
				mc_f( 'text', 'anchor', 'Anchor ID', array( 'default_value' => 'locations', 'instructions' => 'Lets menus link to this section, e.g. /about/#locations' ) ),
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f_image( 'map', 'Map image' ),
			),
		),
		'team' => array(
			'label'      => 'Providers',
			'sub_fields' => array(
				mc_f_select( 'style', 'Style', array(
					'grid'   => 'Grid',
					'slider' => 'Slider',
					'band'   => 'Blue band (short list)',
				), 'grid' ),
				mc_f( 'text', 'anchor', 'Anchor ID', array( 'placeholder' => 'team' ) ),
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f( 'textarea', 'text', 'Text', array( 'rows' => 2, 'new_lines' => '' ) ),
				mc_f( 'true_false', 'filter', 'Show credential filter', array( 'ui' => 1, 'default_value' => 1 ) ),
				mc_f_select( 'credential', 'Only show', array_merge( array( '' => 'All providers' ), mc_credentials() ), '' ),
				mc_f( 'number', 'limit', 'How many', array( 'instructions' => 'Leave empty to show all.', 'min' => 1 ) ),
				mc_f_link( 'button', 'Button' ),
			),
		),
		'service_slider' => array(
			'label'      => 'Service Slider',
			'sub_fields' => array(
				mc_f( 'textarea', 'intro', 'Intro', array( 'rows' => 3, 'new_lines' => '' ) ),
				mc_f( 'repeater', 'slides', 'Slides', array(
					'layout'       => 'block',
					'button_label' => 'Add Slide',
					'sub_fields'   => array(
						mc_f_image( 'image', 'Image' ),
						mc_f( 'text', 'heading', 'Heading' ),
						mc_f( 'textarea', 'text', 'Text', array( 'rows' => 3, 'new_lines' => '' ) ),
						mc_f_link( 'link', 'Learn more link' ),
						mc_f_link( 'schedule', 'Schedule link', array( 'instructions' => 'Leave empty to link to the Schedule page.' ) ),
					),
				) ),
			),
		),
		'media_text' => array(
			'label'      => 'Image + Content (service detail, insurance, schedule)',
			'sub_fields' => array_merge(
				array(
					mc_f( 'tab', 'tab_content', 'Content' ),
					mc_f_image( 'image', 'Image' ),
					mc_f( 'text', 'image_position', 'Image focus', array( 'placeholder' => 'center', 'instructions' => 'CSS object-position, e.g. "70% center".' ) ),
					mc_f( 'true_false', 'portrait', 'Portrait image', array( 'ui' => 1 ) ),
					mc_f( 'text', 'eyebrow', 'Eyebrow' ),
					mc_f( 'text', 'heading', 'Heading (page title)' ),
					mc_f( 'wysiwyg', 'content', 'Content', array( 'toolbar' => 'basic', 'media_upload' => 0 ) ),
					mc_f( 'tab', 'tab_faq', 'Questions' ),
					mc_f( 'repeater', 'faqs', 'Questions', array(
						'layout'       => 'block',
						'button_label' => 'Add Question',
						'sub_fields'   => array(
							mc_f( 'text', 'question', 'Question' ),
							mc_f( 'wysiwyg', 'answer', 'Answer', array( 'toolbar' => 'basic', 'media_upload' => 0 ) ),
							mc_f( 'gallery', 'logos', 'Logos', array( 'return_format' => 'id', 'preview_size' => 'thumbnail' ) ),
							mc_f( 'textarea', 'checklist', 'Checklist (one per line)', array( 'rows' => 4, 'new_lines' => '' ) ),
							mc_f( 'text', 'note', 'Small note' ),
							mc_f( 'true_false', 'open', 'Open by default', array( 'ui' => 1 ) ),
						),
					) ),
					mc_f( 'tab', 'tab_buttons', 'Buttons & Form' ),
					mc_fields_buttons(),
				),
				mc_fields_form( 'none' )
			),
		),
		'positions' => array(
			'label'      => 'Open Positions',
			'sub_fields' => array(
				mc_f( 'message', 'pos_note', 'Positions', array( 'message' => 'Listings come from Open Positions in the admin menu.' ) ),
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f( 'textarea', 'text', 'Text', array( 'rows' => 2, 'new_lines' => '' ) ),
				mc_f( 'text', 'apply_anchor', 'Apply section anchor', array( 'default_value' => 'apply' ) ),
			),
		),
		'form_section' => array(
			'label'      => 'Form Section',
			'sub_fields' => array_merge(
				array(
					mc_f( 'text', 'anchor', 'Anchor ID', array( 'placeholder' => 'apply' ) ),
					mc_f( 'text', 'heading', 'Heading' ),
					mc_f( 'textarea', 'text', 'Text', array( 'rows' => 2, 'new_lines' => '' ) ),
				),
				mc_fields_form( 'appointment' )
			),
		),
		'thank_you' => array(
			'label'      => 'Confirmation Message',
			'sub_fields' => array(
				mc_f( 'text', 'heading', 'Heading' ),
				mc_f( 'wysiwyg', 'text', 'Text', array( 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				mc_fields_buttons(),
			),
		),
	);

	mc_add_group( 'mc_page', 'Page Sections', array(
		mc_f( 'flexible_content', 'sections', 'Sections', array( 'button_label' => 'Add Section', 'layouts' => $layouts ) ),
	), array(
		array(
			array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
			array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'posts_page' ),
		),
	), array( 'hide_on_screen' => array( 'the_content' ), 'menu_order' => 0 ) );

	mc_add_group( 'mc_seo', 'Search Description', array(
		mc_f( 'textarea', 'meta_description', 'Meta description', array( 'rows' => 2, 'new_lines' => '', 'maxlength' => 160, 'instructions' => 'Shown in Google results. Ignored when an SEO plugin is active.' ) ),
	), array(
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
	), array( 'position' => 'side', 'menu_order' => 10 ) );

	/* ------------------------------------------------------------------
	 * News page (the page set as "Posts page")
	 * ------------------------------------------------------------------ */
	mc_add_group( 'mc_blog', 'News Page', array(
		mc_f( 'relationship', 'featured_posts', 'Slideshow stories', array(
			'post_type'     => array( 'post' ),
			'max'           => 5,
			'return_format' => 'id',
			'filters'       => array( 'search', 'taxonomy' ),
			'instructions'  => 'Shown in the hero slideshow. Leave empty to use the three newest stories.',
		) ),
	), array(
		array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'posts_page' ) ),
	) );

	/* ------------------------------------------------------------------
	 * Stories
	 * ------------------------------------------------------------------ */
	mc_add_group( 'mc_post', 'Story Details', array(
		mc_f_image( 'hero_image', 'Hero image', array( 'instructions' => 'Wide image for the top of the story and the News slideshow. Defaults to the featured image.' ) ),
		mc_f( 'text', 'byline', 'Byline', array( 'placeholder' => 'Meadowcrest Staff' ) ),
	), array(
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ),
	), array( 'position' => 'side' ) );

	/* ------------------------------------------------------------------
	 * Providers
	 * ------------------------------------------------------------------ */
	mc_add_group( 'mc_provider', 'Provider Details', array(
		mc_f_select( 'credential', 'Credential group (for filters)', mc_credentials(), 'md' ),
		mc_f( 'text', 'credential_label', 'Credential shown after the name', array( 'placeholder' => 'MD', 'required' => 1 ) ),
		mc_f( 'text', 'eyebrow', 'Eyebrow', array( 'placeholder' => 'Family Medicine' ) ),
		mc_f( 'text', 'schedule_label', 'Schedule button label', array( 'placeholder' => 'Schedule a Visit' ) ),
		mc_f( 'message', 'photo_note', 'Photo', array( 'message' => 'Use the Featured Image for the provider\'s portrait.' ) ),
	), array(
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'provider' ) ),
	), array( 'position' => 'acf_after_title' ) );

	/* ------------------------------------------------------------------
	 * Open positions
	 * ------------------------------------------------------------------ */
	mc_add_group( 'mc_position', 'Position Details', array(
		mc_f_select( 'category', 'Category', mc_position_categories(), 'clinical' ),
		mc_f( 'text', 'location', 'Location', array( 'default_value' => 'Crystal River' ) ),
		mc_f( 'textarea', 'summary', 'Summary', array( 'rows' => 3, 'new_lines' => '' ) ),
	), array(
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'position' ) ),
	), array( 'position' => 'acf_after_title' ) );

	/* ------------------------------------------------------------------
	 * Site Settings
	 * ------------------------------------------------------------------ */
	mc_add_group( 'mc_opt', 'Site Settings', array(
		mc_f( 'tab', 'tab_brand', 'Logos' ),
		mc_f_image( 'logo_light', 'Logo for dark backgrounds' ),
		mc_f_image( 'logo_dark', 'Logo for light backgrounds' ),

		mc_f( 'tab', 'tab_contact', 'Contact' ),
		mc_f( 'textarea', 'address', 'Address', array( 'rows' => 2, 'new_lines' => '' ) ),
		mc_f( 'text', 'phone', 'Phone' ),
		mc_f( 'text', 'hours', 'Hours' ),
		mc_f_image( 'map_image', 'Footer map image' ),
		mc_f( 'url', 'map_link', 'Footer map link' ),
		mc_f( 'repeater', 'locations', 'Locations', array(
			'layout'       => 'block',
			'button_label' => 'Add Location',
			'sub_fields'   => array(
				mc_f( 'text', 'name', 'Name' ),
				mc_f( 'textarea', 'address', 'Address', array( 'rows' => 2, 'new_lines' => '' ) ),
				mc_f( 'text', 'form_label', 'Label in the appointment form' ),
			),
		) ),

		mc_f( 'tab', 'tab_cta', 'Call to Action' ),
		mc_f_image( 'cta_image', 'Background image' ),
		mc_f( 'text', 'cta_heading', 'Heading' ),
		mc_f( 'text', 'cta_text', 'Text' ),
		mc_f_link( 'cta_button', 'Button' ),

		mc_f( 'tab', 'tab_forms', 'Forms' ),
		mc_f( 'email', 'form_email', 'Send form submissions to', array( 'instructions' => 'Defaults to the site admin email.' ) ),
		mc_f( 'post_object', 'thanks_page', 'Thank-you page', array( 'post_type' => array( 'page' ), 'return_format' => 'id', 'allow_null' => 1 ) ),

		mc_f( 'tab', 'tab_footer', 'Footer' ),
		mc_f( 'text', 'footer_note', 'Footer note', array( 'default_value' => 'In a medical emergency, call 911.' ) ),
	), array(
		array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'mc-settings' ) ),
	) );
} );
