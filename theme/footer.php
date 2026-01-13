<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the `#content` element and all content thereafter.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package gnws
 */

?>
<footer id="footer" class="footer-wrapper">

	<!-- FOOTER 2 COLUMNS -->
	<div class="footer-widgets footer footer-2 dark">
		<div class="row dark large-columns-2 mb-0" style="align-items: center;">

			<!-- COLUMN 1: Logo + Description -->
			<div id="footer-col-1" class="col pb-0 widget widget_text">
				<div class="textwidget">
					<!-- Logo -->
					<p>
						<a href="<?php echo esc_url(home_url('/')); ?>">
							<img decoding="async"
								class="aligncenter lazyload"
								data-src="https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2.png"
								alt="Vinhomes Cần Giờ Logo"
								width="1200"
								height="539"
								data-srcset="https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2.png 1200w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-300x135.png 300w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-1024x460.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-768x345.png 768w"
								data-sizes="(max-width: 1200px) 100vw, 1200px"
								src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
								style="width: 200px">
						</a>
					</p>

					<!-- Description from ACF -->
					<?php
					$description = get_field('description', 'option');
					if ($description): ?>
						<div class="custom-color" style="color: #003366 !important;">
							<?php echo $description; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- COLUMN 2: Contact Information -->
			<div id="footer-col-2" class="col pb-0 widget widget_text">
				<?php
				$contact_title = get_field('title', 'option');
				if ($contact_title): ?>
					<span style="color: #003366; font-weight: bold;" class="widget-title"><?php echo esc_html($contact_title); ?></span>
				<?php else: ?>
					<span style="color: #003366; font-weight: bold;" class="widget-title">Thông Tin Liên Hệ</span>
				<?php endif; ?>

				<div class="is-divider small"></div>
				<div class="textwidget">
					<div class="footer-contact-list">

						<?php
						// Get ACF Repeater
						$list_info = get_field('list_info', 'option');

						if ($list_info && is_array($list_info)):
							foreach ($list_info as $item):
								$icon_id = $item['icon'];
								$content = $item['content'];

								if ($icon_id || $content):
						?>
									<div class="contact-item">
										<?php if ($icon_id):
											$icon_url = wp_get_attachment_image_url($icon_id, 'full');
											$icon_alt = get_post_meta($icon_id, '_wp_attachment_image_alt', true);
										?>
											<img src="<?php echo esc_url($icon_url); ?>"
												alt="<?php echo esc_attr($icon_alt); ?>"
												width="20"
												height="20"
												style="flex-shrink: 0; margin-top: 3px;">
										<?php endif; ?>

										<?php if ($content): ?>
											<div class="contact-content">
												<span class="custom-color">
													<?php echo $content; ?>
												</span>
											</div>
										<?php endif; ?>
									</div>
							<?php
								endif;
							endforeach;
						else:
							// Fallback content if no ACF data
							?>
							<!-- Address -->
							<div class="contact-item">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="#003366" />
								</svg>
								<div class="contact-content">
									<span style="color: #003366;"><strong style="font-family: helvetica, arial, sans-serif;">Địa Chỉ:</strong> Khu Đô Thị <strong>Vinhomes Grand Park</strong>, Thành Phố Thủ Đức, TPHCM</span>
								</div>
							</div>

							<!-- Hotline -->
							<div class="contact-item">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" fill="#003366" />
								</svg>
								<div class="contact-content">
									<span style="color: #003366;"><strong style="font-family: helvetica, arial, sans-serif;">Hotline:</strong> <a href="tel:0921900000" style="color: #003366; text-decoration: none; font-weight: bold;">092.1900.000</a></span>
								</div>
							</div>

							<!-- Email -->
							<div class="contact-item">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" fill="#003366" />
								</svg>
								<div class="contact-content">
									<span style="color: #003366;"><strong style="font-family: helvetica, arial, sans-serif;">Email:</strong> <a href="mailto:admin@vinhomecangio.vn" style="font-family: helvetica, arial, sans-serif; color: #003366; text-decoration: none; font-weight: bold;">admin@vinhomecangio.vn</a></span>
								</div>
							</div>

							<!-- Website -->
							<div class="contact-item">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z" fill="#003366" />
								</svg>
								<div class="contact-content">
									<span style="color: #003366;"><strong style="font-family: helvetica, arial, sans-serif;">Website:</strong> <a href="<?php echo esc_url(home_url('/')); ?>" style="font-family: helvetica, arial, sans-serif; color: #003366; text-decoration: none; font-weight: bold;">www.vinhomecangio.vn</a></span>
								</div>
							</div>
						<?php endif; ?>

					</div>

					<style>
						.footer-contact-list {
							display: flex;
							flex-direction: column;
							gap: 15px;
						}

						.contact-item {
							display: flex;
							align-items: flex-start;
							gap: 12px;
						}

						.contact-item svg {
							width: 20px;
							height: 20px;
							margin-top: 3px;
							flex-shrink: 0;
						}

						.contact-content {
							display: flex;
							flex-direction: column;
							gap: 4px;
							flex: 1;
						}

						.contact-content strong:first-child {
							margin-bottom: 2px;
						}

						.contact-item a:hover {
							opacity: 0.8;
						}
					</style>
				</div>
			</div>

		</div>
	</div>

	<!-- Copyright Footer -->
	<div class="absolute-footer dark medium-text-center text-center">
		<div class="container clearfix">
			<div class="footer-primary pull-left">
				<div class="copyright-footer">
					<?php
					$copyright = get_field('coppy_right', 'option');
					if ($copyright):
						echo $copyright;
					else: ?>
						© Bản Quyền: <a href="<?php echo esc_url(home_url('/')); ?>">Vinhomes Cần Giờ</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Back to Top Button -->
	<a href="#top" class="back-to-top button icon invert plain fixed bottom z-1 is-outline round hide-for-medium" id="top-link" aria-label="Go to top">
		<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z" fill="currentColor" />
		</svg>
	</a>

</footer>

<?php wp_footer(); ?>

<!-- Mobile Menu -->
<div id="main-menu" class="mobile-sidebar no-scrollbar mfp-hide">
	<div class="sidebar-menu no-scrollbar">
		<ul class="nav nav-sidebar nav-vertical nav-uppercase" data-tab="1">
			<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-13107 current_page_item menu-item-13170">
				<a href="<?php echo esc_url(home_url('/')); ?>" aria-current="page">VINHOMES CẦN GIỜ</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13172">
				<a href="<?php echo esc_url(home_url('/#tongquan')); ?>" aria-current="page">TỔNG QUAN</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13171">
				<a href="<?php echo esc_url(home_url('/#vitri')); ?>" aria-current="page">VỊ TRÍ</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13173">
				<a href="<?php echo esc_url(home_url('/#tienich')); ?>" aria-current="page">TIỆN ÍCH</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-has-children menu-item-13174">
				<a href="<?php echo esc_url(home_url('/#matbang')); ?>" aria-current="page">MẶT BẰNG</a>
				<ul class="sub-menu nav-sidebar-ul children">
					<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-14443">
						<a href="<?php echo esc_url(home_url('/wp-content/uploads/2025/11/Khu-A-Vinhomes-cangio.pdf')); ?>">Khu A – The Haven Bay</a>
					</li>
					<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-14444">
						<a href="<?php echo esc_url(home_url('/Mat-bang-Khu-B-vinhomesgreenparadise.pdf')); ?>">Khu B – The Green Bay</a>
					</li>
				</ul>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13175">
				<a href="<?php echo esc_url(home_url('/#tiendo')); ?>" aria-current="page">TIẾN ĐỘ</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13802">
				<a href="<?php echo esc_url(home_url('/#phaply')); ?>" aria-current="page">PHÁP LÝ</a>
			</li>
			<li class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-13506">
				<a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">TIN TỨC</a>
			</li>
			<li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-13176">
				<a href="<?php echo esc_url(home_url('/#lienhe')); ?>" aria-current="page">LIÊN HỆ</a>
			</li>
		</ul>
	</div>
</div>

<script type="speculationrules">
	{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/*"},{"not":{"href_matches":["\/wp-*.php","\/wp-admin\/*","\/wp-content\/uploads\/*","\/wp-content\/*","\/wp-content\/plugins\/*","\/wp-content\/themes\/shop2\/*","\/wp-content\/themes\/flatsome\/*","\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
<?php
// Get ACF Options for popup and bottom contact
$phone_number = get_field('phone_number', 'option');
$messenger = get_field('messenger', 'option');
$zalo = get_field('zalo', 'option');
$img_form = get_field('img_form', 'option');
$img_form_url = $img_form ? wp_get_attachment_image_url($img_form, 'full') : '';
?>
<div id="pum-12091" role="dialog" aria-modal="false"
	class="pum pum-overlay pum-theme-11552 pum-theme-enterprise-blue popmake-overlay auto_open click_open"
	data-popmake="{"
	id":12091,"slug":"p1","theme_id":11552,"cookies":[{"event":"pum_sub_form_already_subscribed","settings":{"name":"pum-12091","key":"","session":false,"path":"1","time":"1=""
	month"}}],"triggers":[{"type":"auto_open","settings":{"cookie_name":"","delay":"15500"}},{"type":"click_open","settings":{"cookie_name":["pum-12091"],"extra_selectors":"#nhantin"}},{"type":"click_open","settings":{"cookie_name":"","extra_selectors":".banggia"}},{"type":"click_open","settings":{"cookie_name":["pum-12091"],"extra_selectors":".vh-btn"}}],"mobile_disabled":null,"tablet_disabled":null,"meta":{"display":{"stackable":false,"overlay_disabled":false,"scrollable_content":false,"disable_reposition":false,"size":"tiny","responsive_min_width":"0%","responsive_min_width_unit":false,"responsive_max_width":"100%","responsive_max_width_unit":false,"custom_width":"640px","custom_width_unit":false,"custom_height":"380px","custom_height_unit":false,"custom_height_auto":false,"location":"center=""
	top","position_from_trigger":false,"position_top":"100","position_left":"0","position_bottom":"0","position_right":"0","position_fixed":false,"animation_type":"fade","animation_speed":"350","animation_origin":"center=""
	top","overlay_zindex":false,"zindex":"1999999999"},"close":{"text":"","button_delay":"0","overlay_click":false,"esc_press":false,"f4_press":false},"click_open":[]}}"="">

	<div id="popmake-12091"
		class="pum-container popmake theme-11552 pum-responsive pum-responsive-tiny responsive size-tiny">




		<div class="pum-content popmake-content" tabindex="0">
			<p style="text-align: center;"><span style="color: #ff0000; font-size: 150%;"><strong>
						<?php echo esc_html(get_field('title_form', 'option')); ?>
					</strong></span></p>

			<?php if ($img_form_url) : ?>
				<p style="text-align: center;">
					<a href="<?php echo esc_url($img_form_url); ?>">
						<img fetchpriority="high"
							decoding="async"
							class="aligncenter size-full wp-image-12815"
							src="<?php echo esc_url($img_form_url); ?>"
							alt=""
							width="900"
							height="330">
					</a>
				</p>
			<?php endif; ?>

			<!-- Contact Form 7 Shortcode -->
			<div class="popup-form-wrapper">
				<?php echo do_shortcode('[contact-form-7 id="aaa75a2" title="Liên hệ"]'); ?>
			</div>
		</div>


		<button type="button" class="pum-close popmake-close" aria-label="Close">
			× </button>

	</div>

</div>
<style>
	.custom-color p {
		color: #003366 !important;
		margin-bottom: 4px;
	}

	.bottom-contact {
		display: none
	}

	@media (max-width: 767px) {
		.bottom-contact {
			display: block;
			position: fixed;
			bottom: 0;
			background: white;
			width: 100%;
			z-index: 99;
			box-shadow: 2px 1px 9px #dedede;
			border-top: 1px solid #eaeaea;
		}

		.bottom-contact ul li {
			width: 25%;
			float: left;
			list-style: none;
			text-align: center;
			font-size: 13.5px;
		}

		.bottom-contact ul li span {
			color: black
		}

		.bottom-contact ul li img {
			width: 35px;
			margin-top: 10px;
			margin-bottom: 0px;
		}

	}
</style>
<div class="bottom-contact">
	<ul>
		<li>
			<a id="goidien" href="tel:<?php echo esc_attr($phone_number); ?>">
				<img data-src="https://charm.vn/wp-content/uploads/2024/03/icon-phone2.png"
					src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
					class="lazyload">
				<br>
				<span>Gọi điện</span>
			</a>
		</li>
		<li>
			<a id="chatfb" href="<?php echo esc_url($messenger); ?>">
				<img data-src="https://charm.vn/wp-content/uploads/2024/03/icon-mesenger2.png"
					src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
					class="lazyload">
				<br>
				<span>Messenger</span>
			</a>
		</li>
		<li>
			<a id="chatzalo" href="<?php echo esc_url($zalo); ?>">
				<img data-src="https://charm.vn/wp-content/uploads/2024/03/icon-zalo2.png"
					src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
					class="lazyload">
				<br>
				<span>Chat Zalo</span>
			</a>
		</li>

		<li>
			<a id="nhantin" href="#">
				<img data-src="https://charm.vn/wp-content/uploads/2024/03/theglobalcity.png"
					src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjwvc3ZnPg=="
					class="lazyload">
				<br>
				<span>Bảng Giá</span>
			</a>
		</li>
	</ul>
</div>
<style id="global-styles-inline-css" type="text/css">
	:root {
		--wp--preset--aspect-ratio--square: 1;
		--wp--preset--aspect-ratio--4-3: 4/3;
		--wp--preset--aspect-ratio--3-4: 3/4;
		--wp--preset--aspect-ratio--3-2: 3/2;
		--wp--preset--aspect-ratio--2-3: 2/3;
		--wp--preset--aspect-ratio--16-9: 16/9;
		--wp--preset--aspect-ratio--9-16: 9/16;
		--wp--preset--color--black: #000000;
		--wp--preset--color--cyan-bluish-gray: #abb8c3;
		--wp--preset--color--white: #ffffff;
		--wp--preset--color--pale-pink: #f78da7;
		--wp--preset--color--vivid-red: #cf2e2e;
		--wp--preset--color--luminous-vivid-orange: #ff6900;
		--wp--preset--color--luminous-vivid-amber: #fcb900;
		--wp--preset--color--light-green-cyan: #7bdcb5;
		--wp--preset--color--vivid-green-cyan: #00d084;
		--wp--preset--color--pale-cyan-blue: #8ed1fc;
		--wp--preset--color--vivid-cyan-blue: #0693e3;
		--wp--preset--color--vivid-purple: #9b51e0;
		--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
		--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
		--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
		--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
		--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
		--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
		--wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
		--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
		--wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
		--wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
		--wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
		--wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
		--wp--preset--font-size--small: 13px;
		--wp--preset--font-size--medium: 20px;
		--wp--preset--font-size--large: 36px;
		--wp--preset--font-size--x-large: 42px;
		--wp--preset--spacing--20: 0.44rem;
		--wp--preset--spacing--30: 0.67rem;
		--wp--preset--spacing--40: 1rem;
		--wp--preset--spacing--50: 1.5rem;
		--wp--preset--spacing--60: 2.25rem;
		--wp--preset--spacing--70: 3.38rem;
		--wp--preset--spacing--80: 5.06rem;
		--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
		--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
		--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
		--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
		--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
	}

	:where(.is-layout-flex) {
		gap: 0.5em;
	}

	:where(.is-layout-grid) {
		gap: 0.5em;
	}

	body .is-layout-flex {
		display: flex;
	}

	.is-layout-flex {
		flex-wrap: wrap;
		align-items: center;
	}

	.is-layout-flex> :is(*, div) {
		margin: 0;
	}

	body .is-layout-grid {
		display: grid;
	}

	.is-layout-grid> :is(*, div) {
		margin: 0;
	}

	:where(.wp-block-columns.is-layout-flex) {
		gap: 2em;
	}

	:where(.wp-block-columns.is-layout-grid) {
		gap: 2em;
	}

	:where(.wp-block-post-template.is-layout-flex) {
		gap: 1.25em;
	}

	:where(.wp-block-post-template.is-layout-grid) {
		gap: 1.25em;
	}

	.has-black-color {
		color: var(--wp--preset--color--black) !important;
	}

	.has-cyan-bluish-gray-color {
		color: var(--wp--preset--color--cyan-bluish-gray) !important;
	}

	.has-white-color {
		color: var(--wp--preset--color--white) !important;
	}

	.has-pale-pink-color {
		color: var(--wp--preset--color--pale-pink) !important;
	}

	.has-vivid-red-color {
		color: var(--wp--preset--color--vivid-red) !important;
	}

	.has-luminous-vivid-orange-color {
		color: var(--wp--preset--color--luminous-vivid-orange) !important;
	}

	.has-luminous-vivid-amber-color {
		color: var(--wp--preset--color--luminous-vivid-amber) !important;
	}

	.has-light-green-cyan-color {
		color: var(--wp--preset--color--light-green-cyan) !important;
	}

	.has-vivid-green-cyan-color {
		color: var(--wp--preset--color--vivid-green-cyan) !important;
	}

	.has-pale-cyan-blue-color {
		color: var(--wp--preset--color--pale-cyan-blue) !important;
	}

	.has-vivid-cyan-blue-color {
		color: var(--wp--preset--color--vivid-cyan-blue) !important;
	}

	.has-vivid-purple-color {
		color: var(--wp--preset--color--vivid-purple) !important;
	}

	.has-black-background-color {
		background-color: var(--wp--preset--color--black) !important;
	}

	.has-cyan-bluish-gray-background-color {
		background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
	}

	.has-white-background-color {
		background-color: var(--wp--preset--color--white) !important;
	}

	.has-pale-pink-background-color {
		background-color: var(--wp--preset--color--pale-pink) !important;
	}

	.has-vivid-red-background-color {
		background-color: var(--wp--preset--color--vivid-red) !important;
	}

	.has-luminous-vivid-orange-background-color {
		background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
	}

	.has-luminous-vivid-amber-background-color {
		background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
	}

	.has-light-green-cyan-background-color {
		background-color: var(--wp--preset--color--light-green-cyan) !important;
	}

	.has-vivid-green-cyan-background-color {
		background-color: var(--wp--preset--color--vivid-green-cyan) !important;
	}

	.has-pale-cyan-blue-background-color {
		background-color: var(--wp--preset--color--pale-cyan-blue) !important;
	}

	.has-vivid-cyan-blue-background-color {
		background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
	}

	.has-vivid-purple-background-color {
		background-color: var(--wp--preset--color--vivid-purple) !important;
	}

	.has-black-border-color {
		border-color: var(--wp--preset--color--black) !important;
	}

	.has-cyan-bluish-gray-border-color {
		border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
	}

	.has-white-border-color {
		border-color: var(--wp--preset--color--white) !important;
	}

	.has-pale-pink-border-color {
		border-color: var(--wp--preset--color--pale-pink) !important;
	}

	.has-vivid-red-border-color {
		border-color: var(--wp--preset--color--vivid-red) !important;
	}

	.has-luminous-vivid-orange-border-color {
		border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
	}

	.has-luminous-vivid-amber-border-color {
		border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
	}

	.has-light-green-cyan-border-color {
		border-color: var(--wp--preset--color--light-green-cyan) !important;
	}

	.has-vivid-green-cyan-border-color {
		border-color: var(--wp--preset--color--vivid-green-cyan) !important;
	}

	.has-pale-cyan-blue-border-color {
		border-color: var(--wp--preset--color--pale-cyan-blue) !important;
	}

	.has-vivid-cyan-blue-border-color {
		border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
	}

	.has-vivid-purple-border-color {
		border-color: var(--wp--preset--color--vivid-purple) !important;
	}

	.has-vivid-cyan-blue-to-vivid-purple-gradient-background {
		background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
	}

	.has-light-green-cyan-to-vivid-green-cyan-gradient-background {
		background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
	}

	.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
		background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
	}

	.has-luminous-vivid-orange-to-vivid-red-gradient-background {
		background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
	}

	.has-very-light-gray-to-cyan-bluish-gray-gradient-background {
		background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
	}

	.has-cool-to-warm-spectrum-gradient-background {
		background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
	}

	.has-blush-light-purple-gradient-background {
		background: var(--wp--preset--gradient--blush-light-purple) !important;
	}

	.has-blush-bordeaux-gradient-background {
		background: var(--wp--preset--gradient--blush-bordeaux) !important;
	}

	.has-luminous-dusk-gradient-background {
		background: var(--wp--preset--gradient--luminous-dusk) !important;
	}

	.has-pale-ocean-gradient-background {
		background: var(--wp--preset--gradient--pale-ocean) !important;
	}

	.has-electric-grass-gradient-background {
		background: var(--wp--preset--gradient--electric-grass) !important;
	}

	.has-midnight-gradient-background {
		background: var(--wp--preset--gradient--midnight) !important;
	}

	.has-small-font-size {
		font-size: var(--wp--preset--font-size--small) !important;
	}

	.has-medium-font-size {
		font-size: var(--wp--preset--font-size--medium) !important;
	}

	.has-large-font-size {
		font-size: var(--wp--preset--font-size--large) !important;
	}

	.has-x-large-font-size {
		font-size: var(--wp--preset--font-size--x-large) !important;
	}
</style>
</body>

</html>