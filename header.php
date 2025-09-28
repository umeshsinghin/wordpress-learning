<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package wp-global-theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<div class="o-container">
				<div class="wp-nav-row">
					<div class="wp-nav-col wp_nav_left wp_nav_alignleft">
						<!-- Header social share  -->
						<?php
						$social_platforms = array(
							'facebook'  => array(
								'label' => __( 'Facebook', 'wp-global-theme' ),
								'icon'  => 'fa-facebook-f',
							),
							'twitter'   => array(
								'label' => __( 'Twitter', 'wp-global-theme' ),
								'icon'  => 'fa-x-twitter',
							),
							'instagram' => array(
								'label' => __( 'Instagram', 'wp-global-theme' ),
								'icon'  => 'fa-instagram',
							),
							'youtube'   => array(
								'label' => __( 'YouTube', 'wp-global-theme' ),
								'icon'  => 'fa-youtube',
							),
						);
						?>

						<div class="header-social hide-mobile">
							<?php
							foreach ( $social_platforms as $key => $data ) :
								$url = get_theme_mod( 'header_social_' . $key );

								if ( ! empty( $url ) ) :
									?>
									<a href="<?php echo esc_url( $url ); ?>"
										aria-label="<?php echo esc_attr( $data['label'] ); ?>"
										rel="noreferrer"
										target="_blank">
										<i class="fa-brands <?php echo esc_attr( $data['icon'] ); ?>"></i>
									</a>
									<?php
								endif;
							endforeach;
							?>
						</div>


						<?php if ( wp_is_mobile() ) : ?>
							<div class="hide-desktop">
								<button class="hamburger_menu hamburger wp-hamburger">
									<i class="menuIcon hamburger_icons fa-solid fa-bars"></i>
								</button>
							</div>
						<?php endif; ?>

					</div>
					<div class="wp-nav-col wp_nav_center wp_nav_aligncenter">
						<div class="brand-logo">
							<?php the_custom_logo(); ?>
						</div>

					</div>
					<div class="wp-nav-col wp_nav_right wp_nav_alignright">
						<div class="data-time-format">
							<span data-format="l, F j, Y" class="penci-dtf-normal">
								<?php echo esc_html( date_i18n( 'l, F j, Y' ) ); ?>
							</span>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .site-branding -->

		<div class="site-navbar">
			<div class="o-container">
				<div class="wp-nav-row">
					<div class="wp-nav-col wp_nav_left wp_nav_alignleft hide-mobile">
						<button class="hamburger_menu hamburger wp-hamburger">
							<i class="menuIcon hamburger_icons fa-solid fa-bars"></i>
						</button>
					</div>
					<div class="wp-nav-col wp_nav_center wp_nav_aligncenter">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'header-menu',
								'menu_id'        => 'primary-menu',
								'menu_class'     => 'o-navigation',
								'container'      => 'nav',
								'container_id'   => 'site-navigation',
								'container_class'=> 'main-navigation',
								'fallback_cb'    => false, // No fallback to wp_page_menu
							)
						);
						?><!-- #site-navigation -->
					</div>
					<div class="wp-nav-col wp_nav_right wp_nav_alignright">
						<div class="data-time-format">
							<button type="button" aria-label="Search" id="search-icon" class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div><!-- #site-navbar -->

		<!-- Hamburger Menu -->
		<div class="hamburger_slide_nav">
			<div class="hamburger_nav_menu">
				<i class="closeIcon hamburger_icons fa fa-close"></i>
				<div class="hamburger_logo">
					<?php the_custom_logo(); ?>
				</div>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header-menu',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'o_hamburger_menu',
						'container'      => 'nav',
						'container_id'   => 'site-navigation',
						'container_class'=> 'main-navigation',
						'fallback_cb'    => false, // No fallback to wp_page_menu
					)
				);
				?>
			</div>
		</div><!-- #Hamburger Menu -->

	</header><!-- #masthead -->
