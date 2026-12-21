<?php
/**
 * WP Email Template Hook Filter
 *
 * Table Of Contents
 *
 * woo_email_header_marker_start()
 * woo_email_header_marker_end()
 * woo_email_footer_marker_start()
 * woo_email_footer_marker_end()
 * preview_wp_email_template()
 * set_content_type()
 * change_wp_mail()
 * a3_wp_admin()
 * admin_sidebar_menu_css()
 * plugin_extra_links()
 * settings_plugin_links()
 */

namespace A3Rev\EmailTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Hook_Filter
{

	public static function check_apply_template_for_woocommerce_emails() {
		global $wp_email_template_general;

		if ( $wp_email_template_general['apply_template_all_emails'] != 'yes' ) {
			return false;
		}

		if ( isset( $wp_email_template_general['apply_for_woo_emails'] ) && $wp_email_template_general['apply_for_woo_emails'] == 'yes' ) {
			return true;
		}

		return false;
	}

	public static function woo_email_header_marker_start( $email_heading='' ) {
		global $wp_email_template_general;

		if ( self::check_apply_template_for_woocommerce_emails() ) {
			ob_start();
			echo '<!--WOO_EMAIL_TEMPLATE_HEADER_START-->';
		}
	}

	public static function woo_email_header_marker_end( $email_heading='' ) {
		global $wp_email_template_general;

		if ( self::check_apply_template_for_woocommerce_emails() ) {
			echo '<!--WOO_EMAIL_TEMPLATE_HEADER_END-->';
			ob_get_clean();
			$header = Functions::email_header($email_heading);

			if (isset($_REQUEST['preview_woocommerce_mail']) && sanitize_text_field( $_REQUEST['preview_woocommerce_mail'] ) == 'true') {
				$template_notice = Functions::apply_email_template_notice( __('Attention! You have selected to apply your WP Email Template to all WooCommerce Emails. Go to Settings in your WordPress admin sidebar > Email Template to customize this template or to reactivate the WooCommerce Email Template.', 'wp-email-template' ) );
				$header = str_replace('<!--EMAIL_TEMPLATE_NOTICE-->', $template_notice, $header);
			}


			echo $header;
		}
	}

	public static function woo_email_footer_marker_start() {
		global $wp_email_template_general;

		if ( self::check_apply_template_for_woocommerce_emails() ) {
			ob_start();
			echo '<!--WOO_EMAIL_TEMPLATE_FOOTER_START-->';
		}
	}

	public static function woo_email_footer_marker_end() {
		global $wp_email_template_general;

		if ( self::check_apply_template_for_woocommerce_emails() ) {
			echo '<!--WOO_EMAIL_TEMPLATE_FOOTER_END-->';
			ob_get_clean();
			echo Functions::email_footer();
		}
		echo '<!--NO_USE_EMAIL_TEMPLATE-->';
	}

	public static function style_inline_h1_tag( $styles ) {

		if ( self::check_apply_template_for_woocommerce_emails() ) {

			$styles = array();
			$h1_font     = 'font:italic 26px Century Gothic, sans-serif !important; color: #000000 !important;';
			$styles['font'] = trim( $h1_font );

		}

		return $styles;
	}

	public static function style_inline_h2_tag( $styles ) {

		if ( self::check_apply_template_for_woocommerce_emails() ) {

			$styles = array();
			$h2_font     = 'font:italic 20px Century Gothic, sans-serif !important; color: #000000 !important;';
			$styles['font'] = trim( $h2_font );

		}

		return $styles;
	}

	public static function style_inline_h3_tag( $styles ) {

		if ( self::check_apply_template_for_woocommerce_emails() ) {

			$styles = array();
			$h3_font     = 'font:italic 18px Century Gothic, sans-serif !important; color: #000000 !important;';
			$styles['font'] = trim( $h3_font );

		}

		return $styles;
	}

	public static function remove_style_inline_woocommerce_tag( $styles ) {
		global $wp_email_template_general;

		if ( self::check_apply_template_for_woocommerce_emails() ) {
			$styles = array();
		}

		return $styles;
	}

	public static function add_container_gravity_table( $text, $form, $lead, $url_encode, $esc_html, $nl2br, $format ) {

		if ( 'html' === $format && stristr( $text, '{all_fields' ) !== false ) {
			$matches = array();

			preg_match_all( '/{all_fields(?::(.*?))?}/i', $text, $matches, PREG_SET_ORDER );

			foreach ( $matches as $match ) {
				$text = str_replace( $match[0], '<div class="gravity-form-table">'.$match[0].'</div>', $text );
			}
		}

		return $text;
	}

	public static function preview_wp_email_template() {
		check_ajax_referer( 'preview_wp_email_template', 'security' );
		
		// Verify user has proper capabilities.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'You do not have sufficient permissions to access this page.', 'wp-email-template' ) );
		}

		$email_heading = __('Email preview', 'wp-email-template' );

		echo self::preview_wp_email_content( $email_heading );

		die();
	}

	public static function preview_wp_email_content( $email_heading ) {

		$message = '<h2>'.__('WordPress Email sit amet', 'wp-email-template' ).'</h2>';

		$message.= wpautop(__('Ut ut est qui euismod parum. Dolor veniam tation nihil assum mazim. Possim fiant habent decima et claritatem. Erat me usus gothica laoreet consequat. Clari facer litterarum aliquam insitam dolor.

Gothica minim lectores demonstraverunt ut soluta. Sequitur quam exerci veniam aliquip litterarum. Lius videntur nisl facilisis claritatem nunc. Praesent in iusto me tincidunt iusto. Dolore lectores sed putamus exerci est. ', 'wp-email-template' ) );

		global $wp_email_original_message;
		$wp_email_original_message = $message;

		$wp_et_send_wp_emails_general           = get_option( 'wp_et_send_wp_emails_general', array() );
		$wp_et_sparkpost_provider_configuration = get_option( 'wp_et_sparkpost_provider_configuration', array() );
		$get_email_delivery_provider            = $wp_et_send_wp_emails_general['email_delivery_provider'];
		$email_sending_option                   = $wp_et_send_wp_emails_general['email_sending_option'];
		$sparkpost_template_id                  = $wp_et_sparkpost_provider_configuration['template_id'];

		if ( ( ! isset( $_GET['action'] ) || sanitize_key( $_GET['action'] ) != 'preview_wp_email_template' )
			&& $email_sending_option == 'provider'
			&& $get_email_delivery_provider == 'sparkpost'
			&& '' != trim( $sparkpost_template_id ) ) {
			return $message;
		}

		return Functions::email_content($email_heading, $message, true );

	}

	public static function set_content_type( $content_type='' ) {
		global $wp_email_template_general;

		if ( 'yes' != $wp_email_template_general['apply_template_all_emails'] ) {
			return $content_type;
		}

		if ( Functions::check_postsmtp_is_activated() ) {
			return 'text/html';
		}

		if ( false !== stristr( $content_type, 'multipart' ) || 'multipart' == $wp_email_template_general['email_content_type'] ) {
			$content_type = 'multipart/alternative';
		} else {
			$content_type = 'text/html';
		}
		return $content_type;
	}

	public static function handle_multipart( $phpmailer )  {
		global $wp_email_template_general;

		if ( 'yes' != $wp_email_template_general['apply_template_all_emails'] ) {
			return $phpmailer;
		}

		// An email that is still plain text has no HTML part
		if ( Functions::is_text_plain( $phpmailer->ContentType ) ) {
			return $phpmailer;
		}

		if ( 'multipart' == $wp_email_template_general['email_content_type'] ) {
			if ( empty( $phpmailer->AltBody ) ) {
				global $wp_email_original_message;
				if ( empty( $wp_email_original_message ) ) {
					$phpmailer->AltBody = wordwrap( $phpmailer->html2text( $phpmailer->Body ) );
				} else {
					$phpmailer->AltBody = wordwrap( $phpmailer->html2text( $wp_email_original_message ) );
				}
			}
		}

		return $phpmailer;
	}

	public static function change_wp_mail( $email_data=array() ) {
		// Don't carry over anything from the previous email of this request
		global $wp_email_original_message;
		$wp_email_original_message = '';

		// Decode subject
		if ( function_exists( 'wp_specialchars_decode' ) ) {
			$email_data['subject'] = wp_specialchars_decode( $email_data['subject'], ENT_QUOTES );
		}

		// Detect content-type of the original email
		$is_text_plain = true;
		if ( isset( $email_data['headers'] ) && ! empty( $email_data['headers'] ) ) {
			$headers = $email_data['headers'];

			if ( ! is_array( $headers ) ) {
				$tempheaders = explode( "\n", str_replace( "\r\n", "\n", $headers ) );
			} else {
				$tempheaders = $headers;
			}

			if ( ! empty( $tempheaders ) ) {
				// Iterate through the raw headers
				foreach ( (array) $tempheaders as $header ) {
					if ( strpos( $header, ':' ) === false ) {
						continue;
					}
					// Explode them out
					list( $name, $content ) = explode( ':', trim( $header ), 2 );

					// Cleanup crew
					$name    = trim( $name );
					$content = trim( $content );

					if ( 'content-type' === strtolower( $name ) ) {
						if ( strpos( $content, ';' ) !== false ) {
							list( $type, $charset_content ) = explode( ';', $content );
							$content_type                   = trim( strtolower( $type ) );

							// Avoid setting an empty $content_type.
						} elseif ( '' !== trim( $content ) ) {
							$content_type = trim( strtolower( $content ) );
						}

						break;
					}
				}
			}
		}

		// Set Content-Type and charset
		// If we don't have a content-type from the input headers
		if ( ! isset( $content_type ) ) {
			$content_type = 'text/plain';
		}

		// Our own filter from the previous email of this request must not change the original type of this one
		remove_filter( 'wp_mail_content_type', array( '\A3Rev\EmailTemplate\Hook_Filter', 'set_content_type' ), 101 );

		$content_type = apply_filters( 'wp_mail_content_type', $content_type );
		if ( ! Functions::is_text_plain( $content_type ) ) {
			$is_text_plain = false;
		}

		$email_heading = esc_html( $email_data['subject'] );
		if ( isset( $email_data['message'] ) && stristr( $email_data['message'], '<!--NO_USE_EMAIL_TEMPLATE-->' ) === false ) {
			$wp_email_original_message = $email_data['message'];
			$email_data['message'] = Functions::email_content( $email_heading, $email_data['message'], false, $is_text_plain );
		} elseif ( isset( $email_data['html'] ) && stristr( $email_data['html'], '<!--NO_USE_EMAIL_TEMPLATE-->' ) === false ) {
			$wp_email_original_message = $email_data['html'];
			$email_data['html'] = Functions::email_content( $email_heading, $email_data['html'], false, $is_text_plain );
		} elseif ( $is_text_plain && isset( $email_data['message'] ) ) {
			// Plain text would show the marker
			$email_data['message'] = str_ireplace( '<!--NO_USE_EMAIL_TEMPLATE-->', '', $email_data['message'] );
		}

		return $email_data;
	}

	public static function change_default_wp_mail_from( $from_email = '' ) {
		// Get the site domain and get rid of www.
		$sitename = wp_parse_url( network_home_url(), PHP_URL_HOST );
		if ( 'www.' === substr( $sitename, 0, 4 ) ) {
			$sitename = substr( $sitename, 4 );
		}

		$default_from_email = 'wordpress@' . $sitename;

		if ( $from_email == $default_from_email ) {
			$from_email = get_option('admin_email');
		}

		return $from_email;
	}

	public static function change_default_wp_mail_from_name( $from_name = '' ) {
		if ( 'WordPress' == $from_name ) {
			$from_name = wp_specialchars_decode( get_option('blogname'), ENT_QUOTES );
		}

		return $from_name;
	}

	public static function disable_formidable_encode_subject_title( $enable_encode = 1, $subject = '' ) {
		$enable_encode = 0;

		return $enable_encode;
	}

	public static function outlook_non_border_compatibility( $border_style_css, $option ) {
		if ( empty( $option['width'] ) || '0px' == $option['width'] ) {
			$border_style_css = '';
		}

		return $border_style_css;
	}

	public static function outlook_non_border_corner_compatibility( $border_corner_css, $option ) {
		if ( ! isset( $option['corner'] ) || 'rounded' != esc_attr( $option['corner'] ) ) {
			$border_corner_css = '';
		} else {
			if ( ( isset( $option['top_left_corner'] ) && 0 == $option['top_left_corner'] ) && ( isset( $option['top_right_corner'] ) && 0 == $option['top_right_corner'] ) && ( isset( $option['bottom_left_corner'] ) && 0 == $option['bottom_left_corner'] ) && ( isset( $option['bottom_right_corner'] ) && 0 == $option['bottom_right_corner'] ) ) {
				$border_corner_css = '';
			}
		}

		return $border_corner_css;
	}

	public static function a3_wp_admin() {
		wp_enqueue_style( 'a3rev-wp-admin-style', WP_EMAIL_TEMPLATE_CSS_URL . '/a3_wp_admin.css' );
	}

	public static function admin_sidebar_menu_css() {
		wp_enqueue_style( 'a3rev-wp-et-admin-sidebar-menu-style', WP_EMAIL_TEMPLATE_CSS_URL . '/admin_sidebar_menu.css', array(), WP_EMAIL_TEMPLATE_VERSION );
	}

	public static function plugin_extension_box( $boxes = array() ) {

		$support_box = '<a href="'.$GLOBALS[WP_EMAIL_TEMPLATE_PREFIX.'admin_init']->support_url.'" target="_blank" alt="'.__('Go to Support Forum', 'wp-email-template' ).'"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/go-to-support-forum.png" /></a>';
		$boxes[] = array(
			'content' => $support_box,
			'css' => 'border: none; padding: 0; background: none;'
		);

		$pro_box = '<a href="'.WP_EMAIL_TEMPLATE_AUTHOR_URI.'" target="_blank" alt="'.__('WP Email Template Pro', 'wp-email-template' ).'"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/pro-version.jpg" /></a>';
		$boxes[] = array(
			'content' => $pro_box,
			'css' => 'border: none; padding: 0; background: none;'
		);

		$free_wordpress_box = '<a href="https://profiles.wordpress.org/a3rev/#content-plugins" target="_blank" alt="'.__('Free WordPress Plugins', 'wp-email-template' ).'"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/free-wordpress-plugins.png" /></a>';

		$boxes[] = array(
			'content' => $free_wordpress_box,
			'css' => 'border: none; padding: 0; background: none;'
		);

        $review_box = '<div style="margin-bottom: 5px; font-size: 12px;"><strong>' . __('Is this plugin is just what you needed? If so', 'wp-email-template' ) . '</strong></div>';
        $review_box .= '<a href="https://wordpress.org/support/view/plugin-reviews/wp-email-template?filter=5#postform" target="_blank" alt="'.__('Submit Review for Plugin on WordPress', 'wp-email-template' ).'"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/a-5-star-rating-would-be-appreciated.png" /></a>';

        $boxes[] = array(
            'content' => $review_box,
            'css' => 'border: none; padding: 0; background: none;'
        );

        $connect_box = '<div style="margin-bottom: 5px;">' . __('Connect with us via','wp-email-template' ) . '</div>';
		$connect_box .= '<a href="https://www.facebook.com/a3rev" target="_blank" alt="'.__('a3rev Facebook', 'wp-email-template' ).'" style="margin-right: 5px;"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/follow-facebook.png" /></a> ';
		$connect_box .= '<a href="https://twitter.com/a3rev" target="_blank" alt="'.__('a3rev Twitter', 'wp-email-template' ).'"><img src="'.WP_EMAIL_TEMPLATE_IMAGES_URL.'/follow-twitter.png" /></a>';

		$boxes[] = array(
			'content' => $connect_box,
			'css' => 'border-color: #3a5795;'
		);

		return $boxes;
	}

	public static function plugin_extra_links($links, $plugin_name) {
		if ( $plugin_name != WP_EMAIL_TEMPLATE_NAME) {
			return $links;
		}

		$links[] = '<a href="'.$GLOBALS[WP_EMAIL_TEMPLATE_PREFIX.'admin_init']->support_url.'" target="_blank">'.__('Support', 'wp-email-template' ).'</a>';
		return $links;
	}

	public static function settings_plugin_links($actions) {
		$actions = array_merge( array( 'settings' => '<a href="admin.php?page=wp_email_template">' . __( 'Settings', 'wp-email-template' ) . '</a>' ), $actions );

		return $actions;
	}
}
