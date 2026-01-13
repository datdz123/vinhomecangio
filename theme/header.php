<?php

/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package gnws
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php
	// Dynamic Meta Description for SEO
	if (is_front_page() || is_home()) {
		$meta_description = get_field('meta_description', 'option');
		if (!$meta_description) {
			$meta_description = 'Vinhomes Green Paradise Cần Giờ - Khu đô thị sinh thái biển đẳng cấp quốc tế tại TP.HCM. Thông tin chi tiết về dự án, bảng giá, tiện ích và chính sách ưu đãi mới nhất.';
		}
	} elseif (is_singular()) {
		$meta_description = get_the_excerpt();
		if (!$meta_description) {
			$meta_description = wp_trim_words(get_the_content(), 25, '...');
		}
	} else {
		$meta_description = get_bloginfo('description');
	}

	if ($meta_description) : ?>
		<meta name="description" content="<?php echo esc_attr(strip_tags($meta_description)); ?>">
	<?php endif; ?>

	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> class="home wp-singular page-template page-template-page-transparent-header-light page-template-page-transparent-header-light-php page page-id-13107 wp-theme-flatsome wp-child-theme-shop2 full-width lightbox nav-dropdown-has-arrow nav-dropdown-has-shadow nav-dropdown-has-border">

	<?php wp_body_open(); ?>


	<header id="header" class="header transparent has-transparent has-sticky sticky-jump">
		<div class="header-wrapper">
			<div id="masthead" class="header-main nav-dark">
				<div class="header-inner flex-row container logo-left" role="navigation">

					<!-- Logo -->
					<div id="logo" class="flex-col logo">
						<a href="/">
							<img
								data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/Vinhomes-Green-Paradise-Logo-2-scaled.png"
								alt="Vinhomes Green Paradise Cần Giờ - Logo"
								width="139"
								height="124"
								style="--smush-placeholder-width: 2560px; --smush-placeholder-aspect-ratio: 2560/2293; max-width: 139px"
								src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
								class="lazyload"
								loading="lazy">
						</a>

						<!--            -->
					</div>

					<!-- Mobile Left Elements -->
					<div class="flex-col show-for-medium flex-left">
						<ul class="mobile-nav nav nav-left ">
						</ul>
					</div>

					<!-- Left Elements -->
					<div class="flex-col hide-for-medium flex-left
            flex-grow">
						<ul class="header-nav header-nav-main nav nav-left  nav-divided nav-size-medium nav-spacing-medium nav-uppercase">
						</ul>
					</div>

					<!-- Right Elements -->
					<div class="flex-col hide-for-medium flex-right">
						<ul class="header-nav header-nav-main nav nav-right  nav-divided nav-size-medium nav-spacing-medium nav-uppercase">
							<li id="menu-item-13170" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-13107 current_page_item menu-item-13170 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/')); ?>" aria-current="page" class="nav-top-link">VINHOMES CẦN GIỜ</a></li>
							<li id="menu-item-13172" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13172 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#tongquan')); ?>" aria-current="page" class="nav-top-link">TỔNG QUAN</a></li>
							<li id="menu-item-13171" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13171 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#vitri')); ?>" aria-current="page" class="nav-top-link">VỊ TRÍ</a></li>
							<li id="menu-item-13173" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13173 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#tienich')); ?>" aria-current="page" class="nav-top-link">TIỆN ÍCH</a></li>
							<li id="menu-item-13174" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-has-children menu-item-13174 active menu-item-design-default has-dropdown"><a href="<?php echo esc_url(home_url('/#matbang')); ?>" aria-current="page" class="nav-top-link">MẶT BẰNG<i class="icon-angle-down"></i></a>

							</li>
							<li id="menu-item-13175" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13175 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#tiendo')); ?>" aria-current="page" class="nav-top-link">TIẾN ĐỘ</a></li>
							<li id="menu-item-13802" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13802 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#phaply')); ?>" aria-current="page" class="nav-top-link">PHÁP LÝ</a></li>
							<li id="menu-item-13506" class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-13506 menu-item-design-default"><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>" class="nav-top-link">TIN TỨC</a></li>
							<li id="menu-item-13176" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13176 active menu-item-design-default"><a href="<?php echo esc_url(home_url('/#lienhe')); ?>" aria-current="page" class="nav-top-link">LIÊN HỆ</a></li>
						</ul>
					</div>

					<!-- Mobile Right Elements -->
					<div class="flex-col show-for-medium flex-right">
						<ul class="mobile-nav nav nav-right ">
							<li class="nav-icon has-icon">
								<div class="header-button"> <a href="#" data-open="#main-menu" data-pos="right" data-bg="main-menu-overlay" data-color="" class="icon primary button round is-small" aria-label="Menu" aria-controls="main-menu" aria-expanded="false">

										<i class="icon-menu"></i>
									</a>
								</div>
							</li>
						</ul>
					</div>

				</div>

			</div>
			<div class="header-bg-container fill">
				<div class="header-bg-image fill"></div>
				<div class="header-bg-color fill"></div>
			</div>
		</div>
	</header>