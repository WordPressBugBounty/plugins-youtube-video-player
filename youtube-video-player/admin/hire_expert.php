<?php
/**
 * "Hire an Expert" page.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists the WpDevArt services.
 */
class Wpdevart_Youtube_Hire_Expert {

	const HIRE_URL = 'https://wpdevart.com/hire-wordpress-developer-dedicated-experts-are-ready-to-help/';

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
		$images   = $this->plugin_url . 'admin/styles/images/hire_expert/';
		$services = array(
			array(
				'image_url'   => $images . '1.png',
				'title'       => 'Custom WordPress Development',
				'description' => 'Hire a WordPress developer and he will do any custom development you need for you WordPress website.',
			),
			array(
				'image_url'   => $images . '2.png',
				'title'       => 'WordPress Plugin Development',
				'description' => 'Our developers can create any WordPress plugin. They can also customize any plugin and add any functionality you need.',
			),
			array(
				'image_url'   => $images . '3.png',
				'title'       => 'WordPress Theme Development',
				'description' => 'If you need a unique theme or any customization for a ready-made theme, our developers are ready to do it.',
			),
			array(
				'image_url'   => $images . '4.png',
				'title'       => 'WordPress Theme Installation and Customization',
				'description' => 'If you need to install and customize a theme, just let us know, our specialists will customize it.',
			),
			array(
				'image_url'   => $images . '5.png',
				'title'       => 'General WordPress Support',
				'description' => 'Our developers can provide general support. If you have any problems with your site, then our experts are ready to help.',
			),
			array(
				'image_url'   => $images . '6.png',
				'title'       => 'WordPress Speed Optimization',
				'description' => 'Hire an expert from WpDevArt and let him take care of your website speed optimization.',
			),
			array(
				'image_url'   => $images . '7.png',
				'title'       => 'WordPress Migration Services',
				'description' => 'Our specialists can migrate websites from any platform to WordPress.',
			),
			array(
				'image_url'   => $images . '8.png',
				'title'       => 'WordPress SEO',
				'description' => 'Hire SEO specialists and they will take care of the search engine optimization of your site.',
			),
		);
		?>
		<h1 class="wpdev_hire_exp_h1"> Hire an Expert from WpDevArt </h1>
		<div class="hire_expert_main">
			<?php foreach ( $services as $service ) : ?>
			<div class="wpdevart_hire_main"><a target="_blank" class="wpdev_hire_buklet" href="<?php echo esc_url( self::HIRE_URL ); ?>">
				<div class="wpdevart_hire_image"><img src="<?php echo esc_url( $service['image_url'] ); ?>" alt=""></div>
				<div class="wpdevart_hire_information">
					<div class="wpdevart_hire_title"><?php echo esc_html( $service['title'] ); ?></div>
					<p class="wpdevart_hire_description"><?php echo esc_html( $service['description'] ); ?></p>
				</div>
			</a></div>
			<?php endforeach; ?>
			<div><a target="_blank" class="wpdev_hire_button" href="<?php echo esc_url( self::HIRE_URL ); ?>">Hire an Expert</a></div>
		</div>
		<?php
	}
}
