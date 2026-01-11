<?php

/**
 * Testimonial Block template.
 *
 * @param array $block The block settings and attributes.
 */
$component_name = basename(__FILE__, '.php');
$bg_banner_id = get_field('bg_banner');
$bg_banner_mb_id = get_field('bg_banner_mb');
$title = get_field('title');

$bg_banner_url = $bg_banner_id ? wp_get_attachment_image_url($bg_banner_id, 'full') : '';
$bg_banner_mb_url = $bg_banner_mb_id ? wp_get_attachment_image_url($bg_banner_mb_id, 'full') : '';


if (!empty($block['data']['preview_image_help']) && !empty($is_preview)): ?>
    <img src="<?php echo esc_url($block['data']['preview_image_help']); ?>" style="width:100%;height:auto;" />
    <?php return; ?>
<?php endif; ?>

<section class="section" id="section_337801460" data-component="banner-homepage">
					<div class="bg section-bg fill bg-fill  bg-loaded"></div>
					<div class="section-content relative">


						<div class="banner has-hover is-full-height show-for-small" id="banner-1507432367">
							<div class="banner-inner fill">
								<div class="banner-bg fill">
									<div class="bg fill bg-fill "></div>

								</div>

								<div class="banner-layers container">
									<div class="fill banner-link"></div>
									<div id="text-box-1772681167"
										class="text-box banner-layer x50 md-x50 lg-x0 y90 md-y100 lg-y75 res-text">
										<div data-animate="bounceIn">
											<div class="text-box-content text dark">

												<div class="text-inner text-center">

													<h1 class="uppercase" style="text-align: center;"><span
															style="color: #f7ddb2; font-size: 130%;">
                                                            <strong><?php echo $title; ?></strong>
                                                        </span></h1>
												</div>
											</div>
										</div>
										<style>
											#text-box-1772681167 {
												width: 100%;
											}

											#text-box-1772681167 .text-box-content {
												font-size: 100%;
											}

											@media (min-width:550px) {
												#text-box-1772681167 {
													width: 96%;
												}
											}

											@media (min-width:850px) {
												#text-box-1772681167 {
													width: 69%;
												}
											}
										</style>
									</div>

								</div>
							</div>


							<style>
								#banner-1507432367 {
									padding-top: 100%;
								}

								 #banner-1507432367 .bg.bg-loaded {
                    background-image: url('<?php echo $bg_banner_mb_url; ?>');
                }

								#banner-1507432367 .ux-shape-divider--top svg {
									height: 150px;
									--divider-top-width: 100%;
								}

								#banner-1507432367 .ux-shape-divider--bottom svg {
									height: 150px;
									--divider-width: 100%;
								}

								@media (min-width:550px) {
									#banner-1507432367 {
										padding-top: 75%;
									}
								}

								@media (min-width:850px) {
									#banner-1507432367 {
										padding-top: 100%;
									}
								}
							</style>
						</div>



						<div class="banner has-hover is-full-height hide-for-small" id="banner-966786081">
							<div class="banner-inner fill">
								<div class="banner-bg fill">
									<div class="bg fill bg-fill "></div>

								</div>

								<div class="banner-layers container">
									<div class="fill banner-link"></div>
									<div id="text-box-974167326"
										class="text-box banner-layer x50 md-x50 lg-x50 y95 md-y100 lg-y95 res-text">
										<div data-animate="bounceIn">
											<div class="text-box-content text dark">

												<div class="text-inner text-center">

													<h1 class="uppercase" style="text-align: center;"><span
															style="color: #f7ddb2; font-size: 100%;"><strong>Vinhomes
																Green Paradise Cần Giờ</strong></span></h1>
												</div>
											</div>
										</div>
										<style>
											#text-box-974167326 {
												width: 100%;
											}

											#text-box-974167326 .text-box-content {
												font-size: 100%;
											}

											@media (min-width:550px) {
												#text-box-974167326 {
													width: 96%;
												}
											}

											@media (min-width:850px) {
												#text-box-974167326 {
													width: 65%;
												}
											}
										</style>
									</div>

								</div>
							</div>


							<style>
								#banner-966786081 {
									padding-top: 75%;
								}

								 #banner-966786081 .bg.bg-loaded {
                    background-image: url('<?php echo $bg_banner_url; ?>');
                }

								#banner-966786081 .ux-shape-divider--top svg {
									height: 150px;
									--divider-top-width: 100%;
								}

								#banner-966786081 .ux-shape-divider--bottom svg {
									height: 150px;
									--divider-width: 100%;
								}

								@media (min-width:850px) {
									#banner-966786081 {
										padding-top: 100%;
									}
								}
							</style>
						</div>


					</div>


					<style>
						#section_337801460 {
							padding-top: 0px;
							padding-bottom: 0px;
						}

						#section_337801460 .ux-shape-divider--top svg {
							height: 150px;
							--divider-top-width: 100%;
						}

						#section_337801460 .ux-shape-divider--bottom svg {
							height: 150px;
							--divider-width: 100%;
						}
					</style>
				</section>


                 <script type="text/javascript" id="flatsome-js-js-extra">
        /* <![CDATA[ */
        var flatsomeVars = {
            "theme": {
                "version": "3.15.6"
            },
            "ajaxurl": "https:\/\/vinhomecangio.vn\/wp-admin\/admin-ajax.php",
            "rtl": "",
            "sticky_height": "59",
            "assets_url": "https:\/\/vinhomecangio.vn\/wp-content\/themes\/flatsome\/assets\/js\/",
            "lightbox": {
                "close_markup": "<button title=\"%title%\" type=\"button\" class=\"mfp-close\"><svg xmlns=\"http:\/\/www.w3.org\/2000\/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"feather feather-x\"><line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"><\/line><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"><\/line><\/svg><\/button>",
                "close_btn_inside": false
            },
            "user": {
                "can_edit_pages": false
            },
            "i18n": {
                "mainMenu": "Main Menu",
                "toggleButton": "Toggle"
            },
            "options": {
                "cookie_notice_version": "1",
                "swatches_layout": false,
                "swatches_box_select_event": false,
                "swatches_box_behavior_selected": false,
                "swatches_box_update_urls": "1",
                "swatches_box_reset": false,
                "swatches_box_reset_extent": false,
                "swatches_box_reset_time": 300,
                "search_result_latency": "0"
            }
        };
        /* ]]> */
    </script>