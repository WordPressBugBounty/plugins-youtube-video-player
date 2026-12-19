<?php
/**
 * "Featured Plugins" page.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists other WpDevArt plugins.
 */
class Wpdevart_Youtube_Featured_Plugins {

	/**
	 * Plugin URL with a trailing slash.
	 *
	 * @var string
	 */
	private $plugin_url;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_url Plugin URL with a trailing slash.
	 */
	public function __construct( $plugin_url ) {
		$this->plugin_url = $plugin_url;
	}

	/**
	 * Page output.
	 */
	public function controller_page() {
		$images  = $this->plugin_url . 'admin/images/featured_plugins/';
		$plugins = array(
			array(
				'image_url'   => $images . 'gallery-album-icon.png',
				'site_url'    => 'https://wpdevart.com/wordpress-gallery-plugin',
				'title'       => 'WordPress Gallery plugin',
				'description' => 'The WpDevArt Gallery plugin is a useful tool that will help you to create Galleries and Albums. Try our nice Gallery views and awesome animations.',
			),
			array(
				'image_url'   => $images . 'icon-128x128.png',
				'site_url'    => 'https://wpdevart.com/wordpress-countdown-extended-version/',
				'title'       => 'WordPress Countdown Extended',
				'description' => 'Countdown extended is a fresh and extended version of the countdown timer. You can easily create and add countdown timers to your website.',
			),
			array(
				'image_url'   => $images . 'coming_soon.png',
				'site_url'    => 'https://wpdevart.com/wordpress-coming-soon-plugin/',
				'title'       => 'Coming soon and Maintenance mode',
				'description' => 'Coming soon and Maintenance mode plugin is an awesome tool to show your visitors that you are working on your website to make it better.',
			),
			array(
				'image_url'   => $images . 'contact_forms.png',
				'site_url'    => 'https://wpdevart.com/wordpress-contact-form-plugin/',
				'title'       => 'Contact Form Builder',
				'description' => 'Contact Form Builder plugin is a handy tool for creating different types of contact forms on your WordPress websites.',
			),
			array(
				'image_url'   => $images . 'Booking_calendar_featured.png',
				'site_url'    => 'https://wpdevart.com/wordpress-booking-calendar-plugin/',
				'title'       => 'WordPress Booking Calendar',
				'description' => 'WordPress Booking Calendar plugin is an awesome tool to create a booking system for your website. Create booking calendars in a few minutes.',
			),
			array(
				'image_url'   => $images . 'Pricing-table.png',
				'site_url'    => 'https://wpdevart.com/wordpress-pricing-table-plugin/',
				'title'       => 'WordPress Pricing Table',
				'description' => 'WordPress Pricing Table plugin is a nice tool for creating beautiful pricing tables. Use WpDevArt pricing table themes and create tables just in a few minutes.',
			),
			array(
				'image_url'   => $images . 'facebook-comments-icon.png',
				'site_url'    => 'https://wpdevart.com/wordpress-facebook-comments-plugin/',
				'title'       => 'Wpdevart Social comments',
				'description' => 'WordPress Facebook comments plugin will help you to display Facebook Comments on your website. You can use Facebook Comments on your pages/posts.',
			),
			array(
				'image_url'   => $images . 'countdown.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-countdown-plugin/',
				'title'       => 'WordPress Countdown plugin',
				'description' => 'WordPress Countdown plugin is a nice tool for creating countdown timers for your website posts/pages and widgets.',
			),
			array(
				'image_url'   => $images . 'lightbox.png',
				'site_url'    => 'https://wpdevart.com/wordpress-lightbox-plugin',
				'title'       => 'WordPress Lightbox plugin',
				'description' => 'WordPress Lightbox Popup is a highly customizable and responsive plugin for displaying images and videos in the popup.',
			),
			array(
				'image_url'   => $images . 'facebook.png',
				'site_url'    => 'https://wpdevart.com/wordpress-facebook-like-box-plugin',
				'title'       => 'Social Like Box',
				'description' => 'Facebook like box plugin will help you to display Facebook like box on your website, just add Facebook Like box widget to the sidebar or insert it into posts/pages and use it.',
			),
			array(
				'image_url'   => $images . 'Vertical-menu.png',
				'site_url'    => 'https://wpdevart.com/wordpress-vertical-menu-plugin/',
				'title'       => 'WordPress Vertical Menu',
				'description' => 'WordPress Vertical Menu is a handy tool for adding nice vertical menus. You can add icons for your website vertical menus using our plugin.',
			),
			array(
				'image_url'   => $images . 'chart-featured.png',
				'site_url'    => 'https://wpdevart.com/wordpress-organization-chart-plugin/',
				'title'       => 'WordPress Organization Chart',
				'description' => 'WordPress organization chart plugin is a great tool for adding organizational charts to your WordPress websites.',
			),
			array(
				'image_url'   => $images . 'featured-duplicate.png',
				'site_url'    => 'https://wpdevart.com/wordpress-duplicate-page-plugin-easily-clone-posts-and-pages/',
				'title'       => 'WordPress Duplicate page',
				'description' => 'Duplicate Page or Post is a great tool that allows duplicating pages and posts. Now you can do it with one click.',
			),
		);
		?>
		<h1 class="featured_plugins_heading">Featured Plugins</h1>
		<?php foreach ( $plugins as $plugin ) : ?>
		<div class="featured_plugin_main">
			<div class="featured_plugin_image"><a target="_blank" href="<?php echo esc_url( $plugin['site_url'] ); ?>"><img src="<?php echo esc_url( $plugin['image_url'] ); ?>" alt="<?php echo esc_attr( $plugin['title'] ); ?>"></a></div>
			<div class="featured_plugin_information">
				<div class="featured_plugin_title"><h4><a target="_blank" href="<?php echo esc_url( $plugin['site_url'] ); ?>"><?php echo esc_html( $plugin['title'] ); ?></a></h4></div>
				<p class="featured_plugin_description"><?php echo esc_html( $plugin['description'] ); ?></p>
				<a target="_blank" href="<?php echo esc_url( $plugin['site_url'] ); ?>" class="blue_button">Check The Plugin</a>
			</div>
			<div style="clear:both"></div>
		</div>
			<?php
		endforeach;
	}
}
