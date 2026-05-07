<?php
/**
 * Optional ACF/SCF field registration for the landing template.
 *
 * @package CrossFitHarbourLanding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'                   => 'group_cfh_landing',
				'title'                 => 'CrossFit Harbour Landing',
				'fields'                => array(
					array(
						'key'   => 'field_cfh_tab_brand',
						'label' => 'Brand & Contact',
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_cfh_logo',
						'label'         => 'Logo',
						'name'          => 'cfh_logo',
						'type'          => 'image',
						'return_format' => 'url',
					),
					array(
						'key'           => 'field_cfh_booking_url',
						'label'         => 'Booking URL',
						'name'          => 'cfh_booking_url',
						'type'          => 'url',
						'default_value' => 'https://crossfitharbour.as.me/schedule/49265179/?appointmentTypeIds[]=49879222',
					),
					array(
						'key'           => 'field_cfh_phone',
						'label'         => 'Phone / WhatsApp',
						'name'          => 'cfh_phone',
						'type'          => 'text',
						'default_value' => '+84 879 637 132',
					),
					array(
						'key'           => 'field_cfh_whatsapp_url',
						'label'         => 'WhatsApp URL',
						'name'          => 'cfh_whatsapp_url',
						'type'          => 'url',
						'default_value' => 'https://wa.me/84879637132',
					),
					array(
						'key'           => 'field_cfh_email',
						'label'         => 'Email',
						'name'          => 'cfh_email',
						'type'          => 'email',
						'default_value' => 'info@crossfitharbour.com',
					),
					array(
						'key'           => 'field_cfh_instagram_url',
						'label'         => 'Instagram URL',
						'name'          => 'cfh_instagram_url',
						'type'          => 'url',
						'default_value' => 'https://www.instagram.com/crossfitharbour/',
					),
					array(
						'key'           => 'field_cfh_facebook_url',
						'label'         => 'Facebook URL',
						'name'          => 'cfh_facebook_url',
						'type'          => 'url',
						'default_value' => 'https://www.facebook.com/crossfitharbour',
					),
					array(
						'key'           => 'field_cfh_address',
						'label'         => 'Address',
						'name'          => 'cfh_address',
						'type'          => 'textarea',
						'rows'          => 2,
						'default_value' => '23 Tran Bach Dang, Phuoc My, Ngu Hanh Son, Da Nang 50000',
					),
					array(
						'key'           => 'field_cfh_map_url',
						'label'         => 'Map URL',
						'name'          => 'cfh_map_url',
						'type'          => 'url',
						'default_value' => 'https://maps.app.goo.gl/VNSh9wJPsATaLPGq7',
					),
					array(
						'key'   => 'field_cfh_tab_hero',
						'label' => 'Hero',
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_cfh_hero_image',
						'label'         => 'Hero Image',
						'name'          => 'cfh_hero_image',
						'type'          => 'image',
						'return_format' => 'url',
					),
					array(
						'key'           => 'field_cfh_hero_kicker',
						'label'         => 'Hero Kicker',
						'name'          => 'cfh_hero_kicker',
						'type'          => 'text',
						'default_value' => 'Da Nang · Vietnam',
					),
					array(
						'key'           => 'field_cfh_hero_title',
						'label'         => 'Hero Title',
						'name'          => 'cfh_hero_title',
						'type'          => 'text',
						'default_value' => 'The best hour of your day.',
					),
					array(
						'key'           => 'field_cfh_hero_copy',
						'label'         => 'Hero Copy',
						'name'          => 'cfh_hero_copy',
						'type'          => 'textarea',
						'rows'          => 3,
						'default_value' => 'Coach-led CrossFit, personal training, and open gym access for locals, expats, and travelers who want to train hard by the beach.',
					),
					array(
						'key'   => 'field_cfh_tab_about',
						'label' => 'About',
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_cfh_about_image',
						'label'         => 'About Image',
						'name'          => 'cfh_about_image',
						'type'          => 'image',
						'return_format' => 'url',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page_template',
							'operator' => '==',
							'value'    => 'page-crossfit-harbour-landing.php',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}
);
