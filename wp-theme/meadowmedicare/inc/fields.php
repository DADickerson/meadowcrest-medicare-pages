<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'background_image_2', 'Background Image 2' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Why Switch to Medicare Advantage During Open Enro…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Lower Monthly Premiums' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'Our in-office rep will explain your options and m…' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment Today!' ),
		) ),
		'countdown_strip' => array( 'label' => 'Countdown Strip', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Don’t wait. Medicare advantage Open Enrollment en…' ),
			dd_f( 'text', 'text', 'Text', 'Days' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Left to Enroll' ),
		) ),
		'body_2' => array( 'label' => 'Body 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'The benefits' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'of Humana Medicare Advantage' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '$0' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Find out how a Humana Medicare AdvantagePlan can …' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment!' ),
		) ),
		'compare_plans' => array( 'label' => 'Compare Plans', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Want to compare plans?' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Download our Medicare Advantage Comparison Guide' ),
		) ),
		'video_block' => array( 'label' => 'Video Block', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'A message from Dr. Dickert' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'How Different Plans Can Save You Money' ),
			dd_f( 'text', 'video_url', 'Video Url' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'meadow' => array( 'label' => 'Meadow', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Meadowcrest' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Makes it easy' ),
			dd_f( 'textarea', 'text', 'Text', 'Seeing what plan is right for you shouldn’t take …' ),
			dd_f( 'textarea', 'heading_3', 'Heading 3', 'Follow These Simple Steps' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'textarea', 'heading', 'Heading', '1Schedule' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment!' ),
		) ),
		'carrie' => array( 'label' => 'Carrie', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'background_image_2', 'Background Image 2' ),
			dd_f( 'textarea', 'text', 'Text', 'What our patients who switched are saying:' ),
			dd_f( 'textarea', 'heading', 'Heading', '“Switching my plan has helped give me a greater p…' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading_2', 'Heading 2', '- Carrie S.' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment Today!' ),
		) ),
		'call' => array( 'label' => 'Call', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Call Alisha Hughes' ),
			dd_f( 'link', 'link', 'Link', '352-795-0644' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Talk With Us' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'About Making the Switch Today' ),
			dd_f( 'text', 'text_2', 'Text 2', '*Required for submission' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'background_image_2', 'Background Image 2' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Avoid Expensive Prescription Costs With A Special…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Stay out of the Donut Hole' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'Our in-office rep will explain your options and m…' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment Today!' ),
		) ),
		'section_dark' => array( 'label' => 'Section Dark', 'fields' => array(
			dd_f( 'attr', 'style', 'Style', 'background-color:#515B69' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Open To Patients With Diabetes, Heart, Lung and C…' ),
		) ),
		'body_2_2' => array( 'label' => 'Body 2 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'The benefits' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'of the Special Needs Plan' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '$0' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'Find out how a Humana Special NeedsPlan can save …' ),
			dd_f( 'link', 'link', 'Link', 'Find out more' ),
		) ),
		'meadow_2' => array( 'label' => 'Meadow 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Meadowcrest' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Makes it easy' ),
			dd_f( 'textarea', 'text', 'Text', 'We have your best interest in mind. Always. Let u…' ),
			dd_f( 'textarea', 'heading_3', 'Heading 3', 'Follow These Simple Steps' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'textarea', 'heading', 'Heading', '1Schedule' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Get Started Today!' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'btn uk-button uk-button-primary' ),
		) ),
		'call_2' => array( 'label' => 'Call 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Give Our Office a Call' ),
			dd_f( 'link', 'link', 'Link', '352-795-0644' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'form_section' => array( 'label' => 'Form Section', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Talk With Us' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'About Making the Switch Today' ),
			dd_f( 'text', 'text', 'Text', '*Required for submission' ),
		) ),
		'hero_3' => array( 'label' => 'Hero 3', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'background_image_2', 'Background Image 2' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Switch to Meadowcrest and Receive the Care You De…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'item', 'Item', 'Receive better appointment times, faster.' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'Just fill out our New Patient form and we’ll show…' ),
			dd_f( 'link', 'link', 'Link', 'Patient Enrollment Form' ),
		) ),
		'body_2_3' => array( 'label' => 'Body 2 3', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Why Meadowcrest?' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Just a few reasons to choose us as your Primary C…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '5' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'To see the Meadowcrest difference, start by filli…' ),
			dd_f( 'link', 'link', 'Link', 'Patient Enrollment Form' ),
		) ),
		'call_3' => array( 'label' => 'Call 3', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'GIVE US A CALL' ),
			dd_f( 'link', 'link', 'Link', '352-677-2570' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Patient Enrollment Form' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'form_section_2' => array( 'label' => 'Form Section 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Get Started on Making the Switch Today' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Please fill out the form below' ),
			dd_f( 'text', 'text', 'Text', '*Required for submission' ),
		) ),
		'footer' => array( 'label' => 'Footer', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text', 'Text', 'Give Us a Call' ),
			dd_f( 'link', 'link', 'Link', '352-677-2570' ),
		) ),
		'site_bottom' => array( 'label' => 'Site Bottom', 'fields' => array(
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'text_2', 'Text 2', '© Copyright' ),
			dd_f( 'text', 'text_3', 'Text 3', '2023' ),
			dd_f( 'textarea', 'text_4', 'Text 4', '| Meadowcrest Family Physicians | All Rights Rese…' ),
			dd_f( 'link', 'link', 'Link', 'D-Zignz' ),
		) ),
		'header' => array( 'label' => 'Header', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Home' ),
			) ),
		) ),
		'mobile_menu' => array( 'label' => 'Mobile Menu', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Home' ),
			) ),
		) ),
		'thank_you' => array( 'label' => 'Thank You', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Thank you' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'For your submission' ),
			dd_f( 'text', 'text', 'Text', 'We will contact you soon to schedule an appointme…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
		dd_f( 'image', 'image_2', 'Image 2' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'text', 'text', 'Text', 'Call Us' ),
		dd_f( 'text', 'text_2', 'Text 2', 'Alisha Hughes' ),
		dd_f( 'link', 'link', 'Link', '352-795-0644' ),
		dd_f( 'link', 'link_2', 'Link 2', 'name@example.com' ),
		dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
		dd_f( 'text', 'text_4', 'Text 4', '© Copyright' ),
		dd_f( 'text', 'text_5', 'Text 5', '2023' ),
		dd_f( 'textarea', 'text_6', 'Text 6', '| Meadowcrest Family Physicians | All Rights Rese…' ),
		dd_f( 'link', 'link_3', 'Link 3', 'D-Zignz' ),
	);
}
