<?php
/**
 * "Featured Themes" page.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists WpDevArt themes.
 */
class Wpdevart_Youtube_Featured_Themes {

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
		$images = $this->plugin_url . 'admin/images/featured_themes/';
		$themes = array(
			array(
				'image_url'   => $images . 'newspaper.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-newspaper-theme/',
				'title'       => 'Newspaper',
				'description' => 'Newspaper WDA is for publishers who want to create a professional and beautiful news website',
			),
			array(
				'image_url'   => $images . 'megastore.jpg',
				'site_url'    => 'https://wpdevart.com/megastore-best-woocommerce-theme-for-wordpress/',
				'title'       => 'MegaStore',
				'description' => 'MegaStore is one of the best WooCommerce themes available for WordPress.',
			),
			array(
				'image_url'   => $images . 'jevstore.jpg',
				'site_url'    => 'https://wpdevart.com/jewstore-best-wordpress-jewelry-store-theme/',
				'title'       => 'JewStore',
				'description' => 'JewStore is a WordPress WooCommerce theme designed for jewelry stores and blogs.',
			),
			array(
				'image_url'   => $images . 'cakeshop.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-cake-shop-theme/',
				'title'       => 'Cake Shop',
				'description' => 'WordPress Cake Shop is a multi-purpose WooCommerce-ready theme.',
			),
			array(
				'image_url'   => $images . 'fitness-and-gym.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-fitness-gym-theme/',
				'title'       => 'Fitness & Gym',
				'description' => 'Fitness & Gym is a dynamic, modern, and visually striking theme designed for fitness businesses.',
			),
			array(
				'image_url'   => $images . 'coffeeshop.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-coffee-shop-cafe-theme/',
				'title'       => 'Coffee Shop',
				'description' => 'It is a responsive and user-friendly theme designed specifically for coffee shop or cafe websites.',
			),
			array(
				'image_url'   => $images . 'weddingplanner.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-wedding-planner-theme/',
				'title'       => 'Wedding Planner',
				'description' => 'Wedding Planner is a responsive WordPress theme that is fully integrated with WooCommerce.',
			),
			array(
				'image_url'   => $images . 'tistore.jpg',
				'site_url'    => 'https://wpdevart.com/tistore-best-ecommerce-theme-for-wordpress/',
				'title'       => 'TiStore',
				'description' => 'TiStore is one of the best eCommerce WordPress themes that is fully integrated with WooCommerce.',
			),
			array(
				'image_url'   => $images . 'author-writer.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-author-writer-theme/',
				'title'       => 'Author: Writer',
				'description' => 'It offers a modern design with features designed for showcasing books, author profiles, book sales, etc.',
			),
			array(
				'image_url'   => $images . 'ecommercemodernstore.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-ecommerce-modern-store-theme/',
				'title'       => 'Ecommerce Modern Store',
				'description' => 'WordPress Ecommerce Modern Store theme is one of the best solutions if you want to create an online store.',
			),
			array(
				'image_url'   => $images . 'electrostore.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-electronics-store-electro-theme/',
				'title'       => 'ElectroStore',
				'description' => 'This is a responsive and WooCommerce-ready electronic store theme.',
			),
			array(
				'image_url'   => $images . 'jewelryshop.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-jewelry-shop-theme/',
				'title'       => 'Jewelry Shop',
				'description' => 'WordPress Jewelry Shop theme is designed specifically for jewelry websites, but of course, you can use this theme for other types of websites as well.',
			),
			array(
				'image_url'   => $images . 'fashionshop.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-fashion-shop-theme/',
				'title'       => 'Fashion Shop',
				'description' => 'The Fashion Shop is one of the best responsive WordPress WooCommerce themes for creating a fashion store website.',
			),
			array(
				'image_url'   => $images . 'barbershop.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-barbershop-theme/',
				'title'       => 'Barbershop',
				'description' => 'WordPress Barbershop is another responsive and functional theme developed by our team.',
			),
			array(
				'image_url'   => $images . 'furniturestore.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-furniture-store-theme/',
				'title'       => 'Furniture Store',
				'description' => 'This is a great option to quickly create an online store using our theme and the WooCommerce plugin. Our theme is fully integrated with WooCommerce.',
			),
			array(
				'image_url'   => $images . 'clothing.jpg',
				'site_url'    => 'https://wpdevart.com/wordpress-clothing-theme/',
				'title'       => 'Clothing',
				'description' => 'The Clothing WordPress theme is one of the best responsive eCommerce themes available for WordPress.',
			),
		);
		?>
		<div class="wpdevart_main">
			<h1 class="wpda_featured_themes_title">Featured Themes</h1>
			<div class="div-container">
			<?php foreach ( $themes as $theme ) : ?>
				<div class="theme">
					<div class="theme-img"><img src="<?php echo esc_url( $theme['image_url'] ); ?>" alt="<?php echo esc_attr( $theme['title'] ); ?>"></div>
					<div class="theme-description"><?php echo esc_html( $theme['description'] ); ?></div>
					<div class="theme-name-container">
						<h2 class="theme-name"><?php echo esc_html( $theme['title'] ); ?></h2>
						<div class="theme-actions"><a target="_blank" aria-label="Check theme" class="button button-primary" href="<?php echo esc_url( $theme['site_url'] ); ?>">Check Theme</a></div>
					</div>
				</div>
			<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
