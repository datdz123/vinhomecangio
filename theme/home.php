<?php

/**
Template Name: Giao diện
 */

get_header();
?>
<style id="cf-frontend-style-inline-css" type="text/css">
    @font-face {
        font-family: 'SFUSigvarRegular';
        font-weight: 400;
        font-display: auto;
        src: url('https://charmresorts.com/wp-content/uploads/2020/10/SFUSigvarRegular.ttf') format('truetype');
    }

    @font-face {
        font-family: 'KaushanScript-Regular';
        font-weight: 400;
        font-display: auto;
        src: url('https://charmresorts.com/wp-content/uploads/2020/10/KaushanScript-Regular.ttf') format('truetype');
    }

    @font-face {
        font-family: 'Devonshire-Regular';
        font-weight: 400;
        font-display: auto;
        src: url('https://charmresorts.com/wp-content/uploads/2020/10/Devonshire-Regular.ttf') format('truetype');
    }

    @font-face {
        font-family: 'DancingScript';
        font-weight: 400;
        font-display: auto;
        src: url('https://charmresorts.com/wp-content/uploads/2020/10/DancingScript-VariableFont_wght.ttf') format('truetype');
    }

    @font-face {
        font-family: 'ClickerScript-Regular';
        font-weight: 400;
        font-display: auto;
        src: url('https://charmresorts.com/wp-content/uploads/2020/10/ClickerScript-Regular.ttf') format('truetype');
    }
</style>
<style id="wp-emoji-styles-inline-css" type="text/css">
    img.wp-smiley,
    img.emoji {
        display: inline !important;
        border: none !important;
        box-shadow: none !important;
        height: 1em !important;
        width: 1em !important;
        margin: 0 0.07em !important;
        vertical-align: -0.1em !important;
        background: none !important;
        padding: 0 !important;
    }
</style>
<style id="wp-block-library-inline-css" type="text/css">
    :root {
        --wp-admin-theme-color: #007cba;
        --wp-admin-theme-color--rgb: 0, 124, 186;
        --wp-admin-theme-color-darker-10: #006ba1;
        --wp-admin-theme-color-darker-10--rgb: 0, 107, 161;
        --wp-admin-theme-color-darker-20: #005a87;
        --wp-admin-theme-color-darker-20--rgb: 0, 90, 135;
        --wp-admin-border-width-focus: 2px;
        --wp-block-synced-color: #7a00df;
        --wp-block-synced-color--rgb: 122, 0, 223;
        --wp-bound-block-color: var(--wp-block-synced-color)
    }

    @media (min-resolution:192dpi) {
        :root {
            --wp-admin-border-width-focus: 1.5px
        }
    }

    .wp-element-button {
        cursor: pointer
    }

    :root {
        --wp--preset--font-size--normal: 16px;
        --wp--preset--font-size--huge: 42px
    }

    :root .has-very-light-gray-background-color {
        background-color: #eee
    }

    :root .has-very-dark-gray-background-color {
        background-color: #313131
    }

    :root .has-very-light-gray-color {
        color: #eee
    }

    :root .has-very-dark-gray-color {
        color: #313131
    }

    :root .has-vivid-green-cyan-to-vivid-cyan-blue-gradient-background {
        background: linear-gradient(135deg, #00d084, #0693e3)
    }

    :root .has-purple-crush-gradient-background {
        background: linear-gradient(135deg, #34e2e4, #4721fb 50%, #ab1dfe)
    }

    :root .has-hazy-dawn-gradient-background {
        background: linear-gradient(135deg, #faaca8, #dad0ec)
    }

    :root .has-subdued-olive-gradient-background {
        background: linear-gradient(135deg, #fafae1, #67a671)
    }

    :root .has-atomic-cream-gradient-background {
        background: linear-gradient(135deg, #fdd79a, #004a59)
    }

    :root .has-nightshade-gradient-background {
        background: linear-gradient(135deg, #330968, #31cdcf)
    }

    :root .has-midnight-gradient-background {
        background: linear-gradient(135deg, #020381, #2874fc)
    }

    .has-regular-font-size {
        font-size: 1em
    }

    .has-larger-font-size {
        font-size: 2.625em
    }

    .has-normal-font-size {
        font-size: var(--wp--preset--font-size--normal)
    }

    .has-huge-font-size {
        font-size: var(--wp--preset--font-size--huge)
    }

    .has-text-align-center {
        text-align: center
    }

    .has-text-align-left {
        text-align: left
    }

    .has-text-align-right {
        text-align: right
    }

    #end-resizable-editor-section {
        display: none
    }

    .aligncenter {
        clear: both
    }

    .items-justified-left {
        justify-content: flex-start
    }

    .items-justified-center {
        justify-content: center
    }

    .items-justified-right {
        justify-content: flex-end
    }

    .items-justified-space-between {
        justify-content: space-between
    }

    .screen-reader-text {
        border: 0;
        clip-path: inset(50%);
        height: 1px;
        margin: -1px;
        overflow: hidden;
        padding: 0;
        position: absolute;
        width: 1px;
        word-wrap: normal !important
    }

    .screen-reader-text:focus {
        background-color: #ddd;
        clip-path: none;
        color: #444;
        display: block;
        font-size: 1em;
        height: auto;
        left: 5px;
        line-height: normal;
        padding: 15px 23px 14px;
        text-decoration: none;
        top: 5px;
        width: auto;
        z-index: 100000
    }

    html :where(.has-border-color) {
        border-style: solid
    }

    html :where([style*=border-top-color]) {
        border-top-style: solid
    }

    html :where([style*=border-right-color]) {
        border-right-style: solid
    }

    html :where([style*=border-bottom-color]) {
        border-bottom-style: solid
    }

    html :where([style*=border-left-color]) {
        border-left-style: solid
    }

    html :where([style*=border-width]) {
        border-style: solid
    }

    html :where([style*=border-top-width]) {
        border-top-style: solid
    }

    html :where([style*=border-right-width]) {
        border-right-style: solid
    }

    html :where([style*=border-bottom-width]) {
        border-bottom-style: solid
    }

    html :where([style*=border-left-width]) {
        border-left-style: solid
    }

    html :where(img[class*=wp-image-]) {
        height: auto;
        max-width: 100%
    }

    :where(figure) {
        margin: 0 0 1em
    }

    html :where(.is-position-sticky) {
        --wp-admin--admin-bar--position-offset: var(--wp-admin--admin-bar--height, 0px)
    }

    @media screen and (max-width:600px) {
        html :where(.is-position-sticky) {
            --wp-admin--admin-bar--position-offset: 0px
        }
    }
</style>
<style id="classic-theme-styles-inline-css" type="text/css">
    /*! This file is auto-generated */
    .wp-block-button__link {
        color: #fff;
        background-color: #32373c;
        border-radius: 9999px;
        box-shadow: none;
        text-decoration: none;
        padding: calc(.667em + 2px) calc(1.333em + 2px);
        font-size: 1.125em
    }

    .wp-block-file__button {
        background: #32373c;
        color: #fff;
        text-decoration: none
    }
</style>
<style id="map-switcher-css-inline-css" type="text/css">
		/* === Buttons: 2x2 grid trong cột trái === */
		.map-switcher-wrap {
			display: grid;
			grid-template-columns: 300px minmax(0, 1fr);
			gap: 20px;
			align-items: start;
		}

		/* Cột trái: container chứa các .image-button -> Grid 2 cột */
		.map-switcher-wrap>.e-grid,
		.map-switcher-wrap>.e-con,
		.map-switcher-wrap>.e-grid.e-con,
		.map-switcher-wrap>.e-grid.e-con-full {
			grid-column: 1;
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			/* 2 cột */
			gap: 12px;
			align-self: start;
			position: sticky;
			top: 80px;
			/* nếu bạn muốn sticky trên desktop */
		}

		/* Nút */
		.map-switcher-wrap .image-button {
			cursor: pointer;
			transition: transform .2s ease;
		}

		.map-switcher-wrap .image-button:hover {
			transform: translateY(-2px);
		}

		.map-switcher-wrap .image-button img {
			width: 100%;
			height: auto;
			display: block;
		}

		.map-switcher-wrap .image-button.active img {
			outline: 3px solid #0aa4d6;
			outline-offset: 4px;
			border-radius: 10px;
		}

		/* Ảnh (cột phải) */
		.map-switcher-wrap .switcher-map-image {
			grid-column: 2;
			display: none;
		}

		.map-switcher-wrap .switcher-map-image.active {
			display: block;
		}

		.map-switcher-wrap .switcher-map-image img {
			width: 100%;
			height: auto;
			display: block;
			opacity: 0;
			transition: opacity .18s linear;
		}

		.map-switcher-wrap .switcher-map-image.active img {
			opacity: 1;
		}

		/* Mobile: vẫn 2 cột nút cho gọn, ảnh xuống dưới */
		@media(max-width:767px) {
			.map-switcher-wrap {
				grid-template-columns: 1fr;
				gap: 14px;
			}

			.map-switcher-wrap>.e-grid,
			.map-switcher-wrap>.e-con,
			.map-switcher-wrap>.e-grid.e-con,
			.map-switcher-wrap>.e-grid.e-con-full {
				position: static;
				grid-template-columns: repeat(4, 1fr);
				/* giữ 2 cột nút trên mobile */
				gap: 10px;
			}

			.map-switcher-wrap .switcher-map-image {
				grid-column: 1;
			}
		}

		/* (Tuỳ chọn) xoá margin thừa do <p> auto-wrap trong editor */
		#moban p {
			margin: 0;
		}
	</style>
    <style>
		.no-js img.lazyload {
			display: none;
		}

		figure.wp-block-image img.lazyloading {
			min-width: 150px;
		}

		.lazyload,
		.lazyloading {
			--smush-placeholder-width: 100px;
			--smush-placeholder-aspect-ratio: 1/1;
			width: var(--smush-image-width, var(--smush-placeholder-width)) !important;
			aspect-ratio: var(--smush-image-aspect-ratio, var(--smush-placeholder-aspect-ratio)) !important;
		}

		.lazyload,
		.lazyloading {
			opacity: 0;
		}

		.lazyloaded {
			opacity: 1;
			transition: opacity 400ms;
			transition-delay: 0ms;
		}
	</style>
	<style>
		.bg {
			opacity: 0;
			transition: opacity 1s;
			-webkit-transition: opacity 1s;
		}

		.bg-loaded {
			opacity: 1;
		}
	</style>

<style id="custom-css" type="text/css">
		:root {
			--primary-color: #dd9933;
		}

		html {
			background-color: #eff0f3 !important;
		}

		.container-width,
		.full-width .ubermenu-nav,
		.container,
		.row {
			max-width: 1170px
		}

		.row.row-collapse {
			max-width: 1140px
		}

		.row.row-small {
			max-width: 1162.5px
		}

		.row.row-large {
			max-width: 1200px
		}

		.header-main {
			height: 79px
		}

		#logo img {
			max-height: 79px
		}

		#logo {
			width: 86px;
		}

		#logo img {
			padding: 2px 0;
		}

		.header-bottom {
			min-height: 50px
		}

		.header-top {
			min-height: 40px
		}

		.transparent .header-main {
			height: 136px
		}

		.transparent #logo img {
			max-height: 136px
		}

		.has-transparent+.page-title:first-of-type,
		.has-transparent+#main>.page-title,
		.has-transparent+#main>div>.page-title,
		.has-transparent+#main .page-header-wrapper:first-of-type .page-title {
			padding-top: 136px;
		}

		.transparent .header-wrapper {
			background-color: rgba(255, 255, 255, 0) !important;
		}

		.transparent .top-divider {
			display: none;
		}

		.header.show-on-scroll,
		.stuck .header-main {
			height: 59px !important
		}

		.stuck #logo img {
			max-height: 59px !important
		}

		.search-form {
			width: 64%;
		}

		.header-bg-color {
			background-color: rgba(255, 255, 255, 0.9)
		}

		.header-bottom {
			background-color: #1aa8b2
		}

		.header-main .nav>li>a {
			line-height: 21px
		}

		.stuck .header-main .nav>li>a {
			line-height: 10px
		}

		.header-bottom-nav>li>a {
			line-height: 16px
		}

		@media (max-width: 549px) {
			.header-main {
				height: 70px
			}

			#logo img {
				max-height: 70px
			}
		}

		.main-menu-overlay {
			background-color: #42b54c
		}

		.nav-dropdown {
			border-radius: 15px
		}

		.nav-dropdown {
			font-size: 100%
		}

		.header-top {
			background-color: #ffffff !important;
		}

		/* Color */
		.accordion-title.active,
		.has-icon-bg .icon .icon-inner,
		.logo a,
		.primary.is-underline,
		.primary.is-link,
		.badge-outline .badge-inner,
		.nav-outline>li.active>a,
		.nav-outline>li.active>a,
		.cart-icon strong,
		[data-color='primary'],
		.is-outline.primary {
			color: #dd9933;
		}

		/* Color !important */
		[data-text-color="primary"] {
			color: #dd9933 !important;
		}

		/* Background Color */
		[data-text-bg="primary"] {
			background-color: #dd9933;
		}

		/* Background */
		.scroll-to-bullets a,
		.featured-title,
		.label-new.menu-item>a:after,
		.nav-pagination>li>.current,
		.nav-pagination>li>span:hover,
		.nav-pagination>li>a:hover,
		.has-hover:hover .badge-outline .badge-inner,
		button[type="submit"],
		.button.wc-forward:not(.checkout):not(.checkout-button),
		.button.submit-button,
		.button.primary:not(.is-outline),
		.featured-table .title,
		.is-outline:hover,
		.has-icon:hover .icon-label,
		.nav-dropdown-bold .nav-column li>a:hover,
		.nav-dropdown.nav-dropdown-bold>li>a:hover,
		.nav-dropdown-bold.dark .nav-column li>a:hover,
		.nav-dropdown.nav-dropdown-bold.dark>li>a:hover,
		.header-vertical-menu__opener,
		.is-outline:hover,
		.tagcloud a:hover,
		.grid-tools a,
		input[type='submit']:not(.is-form),
		.box-badge:hover .box-text,
		input.button.alt,
		.nav-box>li>a:hover,
		.nav-box>li.active>a,
		.nav-pills>li.active>a,
		.current-dropdown .cart-icon strong,
		.cart-icon:hover strong,
		.nav-line-bottom>li>a:before,
		.nav-line-grow>li>a:before,
		.nav-line>li>a:before,
		.banner,
		.header-top,
		.slider-nav-circle .flickity-prev-next-button:hover svg,
		.slider-nav-circle .flickity-prev-next-button:hover .arrow,
		.primary.is-outline:hover,
		.button.primary:not(.is-outline),
		input[type='submit'].primary,
		input[type='submit'].primary,
		input[type='reset'].button,
		input[type='button'].primary,
		.badge-inner {
			background-color: #dd9933;
		}

		/* Border */
		.nav-vertical.nav-tabs>li.active>a,
		.scroll-to-bullets a.active,
		.nav-pagination>li>.current,
		.nav-pagination>li>span:hover,
		.nav-pagination>li>a:hover,
		.has-hover:hover .badge-outline .badge-inner,
		.accordion-title.active,
		.featured-table,
		.is-outline:hover,
		.tagcloud a:hover,
		blockquote,
		.has-border,
		.cart-icon strong:after,
		.cart-icon strong,
		.blockUI:before,
		.processing:before,
		.loading-spin,
		.slider-nav-circle .flickity-prev-next-button:hover svg,
		.slider-nav-circle .flickity-prev-next-button:hover .arrow,
		.primary.is-outline:hover {
			border-color: #dd9933
		}

		.nav-tabs>li.active>a {
			border-top-color: #dd9933
		}

		.widget_shopping_cart_content .blockUI.blockOverlay:before {
			border-left-color: #dd9933
		}

		.woocommerce-checkout-review-order .blockUI.blockOverlay:before {
			border-left-color: #dd9933
		}

		/* Fill */
		.slider .flickity-prev-next-button:hover svg,
		.slider .flickity-prev-next-button:hover .arrow {
			fill: #dd9933;
		}

		/* Background Color */
		[data-icon-label]:after,
		.secondary.is-underline:hover,
		.secondary.is-outline:hover,
		.icon-label,
		.button.secondary:not(.is-outline),
		.button.alt:not(.is-outline),
		.badge-inner.on-sale,
		.button.checkout,
		.single_add_to_cart_button,
		.current .breadcrumb-step {
			background-color: #e0b548;
		}

		[data-text-bg="secondary"] {
			background-color: #e0b548;
		}

		/* Color */
		.secondary.is-underline,
		.secondary.is-link,
		.secondary.is-outline,
		.stars a.active,
		.star-rating:before,
		.woocommerce-page .star-rating:before,
		.star-rating span:before,
		.color-secondary {
			color: #e0b548
		}

		/* Color !important */
		[data-text-color="secondary"] {
			color: #e0b548 !important;
		}

		/* Border */
		.secondary.is-outline:hover {
			border-color: #e0b548
		}

		body {
			font-size: 100%;
		}

		@media screen and (max-width: 549px) {
			body {
				font-size: 100%;
			}
		}

		body {
			color: #424242
		}

		h1,
		h2,
		h3,
		h4,
		h5,
		h6,
		.heading-font {
			color: #0a0a0a;
		}

		.header:not(.transparent) .header-nav-main.nav>li>a {
			color: #14362a;
		}

		.header:not(.transparent) .header-nav-main.nav>li>a:hover,
		.header:not(.transparent) .header-nav-main.nav>li.active>a,
		.header:not(.transparent) .header-nav-main.nav>li.current>a,
		.header:not(.transparent) .header-nav-main.nav>li>a.active,
		.header:not(.transparent) .header-nav-main.nav>li>a.current {
			color: #14362a;
		}

		.header-nav-main.nav-line-bottom>li>a:before,
		.header-nav-main.nav-line-grow>li>a:before,
		.header-nav-main.nav-line>li>a:before,
		.header-nav-main.nav-box>li>a:hover,
		.header-nav-main.nav-box>li.active>a,
		.header-nav-main.nav-pills>li>a:hover,
		.header-nav-main.nav-pills>li.active>a {
			color: #FFF !important;
			background-color: #14362a;
		}

		.header:not(.transparent) .header-bottom-nav.nav>li>a {
			color: #ffffff;
		}

		.header:not(.transparent) .header-bottom-nav.nav>li>a:hover,
		.header:not(.transparent) .header-bottom-nav.nav>li.active>a,
		.header:not(.transparent) .header-bottom-nav.nav>li.current>a,
		.header:not(.transparent) .header-bottom-nav.nav>li>a.active,
		.header:not(.transparent) .header-bottom-nav.nav>li>a.current {
			color: #ffffff;
		}

		.header-bottom-nav.nav-line-bottom>li>a:before,
		.header-bottom-nav.nav-line-grow>li>a:before,
		.header-bottom-nav.nav-line>li>a:before,
		.header-bottom-nav.nav-box>li>a:hover,
		.header-bottom-nav.nav-box>li.active>a,
		.header-bottom-nav.nav-pills>li>a:hover,
		.header-bottom-nav.nav-pills>li.active>a {
			color: #FFF !important;
			background-color: #ffffff;
		}

		a {
			color: #3d3d3d;
		}

		a:hover {
			color: #ff5622;
		}

		.tagcloud a:hover {
			border-color: #ff5622;
			background-color: #ff5622;
		}

		.has-equal-box-heights .box-image {
			padding-top: 100%;
		}

		.footer-1 {
			background-color: #f5f1e6
		}

		.footer-2 {
			background-color: #f5f1e6
		}

		.absolute-footer,
		html {
			background-color: #0b223e
		}

		/* Custom CSS Tablet */
		@media (max-width: 849px) {
			.smartPopup {
				display: none !important;
			}

			#pietimerholder {
				display: none !important;
			}
		}

		/* Custom CSS Mobile */
		@media (max-width: 549px) {
			.bottom_support {
				display: none !important;
			}

			.mfp-bg.mfp-ready,
			#newsletter-signup-link {
				display: none !important;
			}

			.smartPopup {
				display: none !important;
			}

			#pietimerholder {
				display: none !important;
			}

			#smartPopupfade {
				display: none !important;
			}
		}

		.label-new.menu-item>a:after {
			content: "New";
		}

		.label-hot.menu-item>a:after {
			content: "Hot";
		}

		.label-sale.menu-item>a:after {
			content: "Sale";
		}

		.label-popular.menu-item>a:after {
			content: "Popular";
		}
	</style>

<main id="main" class="">


    <div id="content" role="main">

        <section class="section" id="section_337801460">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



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
                                                    style="color: #f7ddb2; font-size: 130%;"><strong>Vinhomes
                                                        Green Paradise Cần Giờ</strong></span></h1>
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
                            background-image: url(images/banner-vinhomes-green-paradise-2.jpg);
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
                            background-image: url(images/bo-suu-tap-kien-truc-vinhomes-green-paradise-25.jpg);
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

        <span class="scroll-to" data-label="Scroll to: #gioithieu" data-bullet="true" data-link="#gioithieu"
            data-title="Giới Thiệu"><a name="gioithieu"></a></span>
        <section class="section" id="section_584141174">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-888633072">

                    <div id="col-2038604508" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <p style="text-align: justify;"><span style="color: #095c63;"><strong><a
                                            style="color: #095c63;" href="https://vinhomecangio.vn/">Vinhomes
                                            Green Paradise Cần Giờ</a></strong> là một siêu dự án quy mô 2.870ha
                                    do Tập đoàn Vingroup – thương hiệu hàng đầu trong lĩnh vực bất động sản phát
                                    triển. Tọa lạc giữa khu dự trữ sinh quyển rừng ngập mặn Cần Giờ, TP.HCM, dự
                                    án mang trong mình lợi thế hiếm có khi hội tụ cả rừng và biển, mở ra không
                                    gian sống hài hòa giữa thiên nhiên và hiện đại. Vì vậy hôm nay chúng tôi sẽ
                                    giới thiệu sơ lược về dự án này, nhằm giúp cho quý khách hàng có một cái
                                    nhìn rõ nét hơn về Vinhomes Green Paradise Cần Giờ.</span></p>
                        </div>
                    </div>



                    <div id="col-1283603414" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_632550965">
                                <div class="img-inner dark">
                                    <img decoding="async" width="1024" height="215"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201024%20215%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-12.png"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-12.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-12-300x63.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-12-768x161.png 768w"
                                        sizes="(max-width: 1024px) 100vw, 1024px">
                                </div>

                                <style>
                                    #image_632550965 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1239008914">
                                <div class="img-inner dark">
                                    <img decoding="async" width="1024" height="637"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201024%20637%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-10.png"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-10.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-10-300x187.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-green-paradise-can-gio-10-768x478.png 768w"
                                        sizes="(max-width: 1024px) 100vw, 1024px">
                                </div>

                                <style>
                                    #image_1239008914 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-1002396273" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <p><span style="color: #095c63;">Dự án Vinhomes Green Paradise Cần Giờ chắc chắn sẽ
                                    là một lựa chọn tuyệt vời cho các nhà đầu tư, kinh doanh cũng như đáp ứng
                                    nhu cầu nghỉ dưỡng sang trọng bậc nhất cho khách du lịch.</span></p>
                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_584141174 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(225, 242, 255);
                }

                #section_584141174 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_584141174 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #tongquan" data-bullet="true" data-link="#tongquan"
            data-title="Tổng Quan"><a name="tongquan"></a></span>
        <section class="section dark" id="section_1804295625">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-2114005871">

                    <div id="col-1662023304" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="color: #ffd085; font-size: 150%;">TỔNG
                                    QUAN DỰ ÁN VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>

                        <style>
                            #col-1662023304>.col-inner {
                                padding: 45px 0px 0px 0px;
                            }
                        </style>
                    </div>



                    <div id="col-2007951664" class="col small-12 large-12">
                        <div class="col-inner">


                            <table style="border-collapse: collapse; width: 100%; height: 289px;">
                                <tbody>
                                    <tr style="height: 21px;">
                                        <td style="width: 28.6408%; height: 21px;"><strong>Tên dự án: </strong>
                                        </td>
                                        <td style="width: 71.3592%; height: 21px;"><strong><a
                                                    href="https://vinhomecangio.vn/">Vinhomes Green Paradise Cần
                                                    Giờ</a></strong></td>
                                    </tr>
                                    <tr style="height: 43px;">
                                        <td style="width: 28.6408%; height: 43px;"><strong>Vị trí: </strong>
                                        </td>
                                        <td style="width: 71.3592%; height: 43px;">Xã Long Hòa, Huyện Cần Giờ,
                                            TP HCM.</td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 28.6408%; height: 21px;"><strong>Chủ đầu tư: </strong>
                                        </td>
                                        <td style="width: 71.3592%; height: 21px;">Tập Đoàn Vingroup</td>
                                    </tr>
                                    <tr style="height: 259px;">
                                        <td style="width: 28.6408%; height: 161px;"><strong>Quy mô: </strong>
                                        </td>
                                        <td style="width: 71.3592%; height: 161px;">2.870 hecta<p></p>
                                            <ul>
                                                <li><strong>Khu</strong><strong> The Haven Bay</strong> – diện
                                                    tích <strong>~771,1ha</strong></li>
                                                <li><strong>Khu</strong> <strong>The Green Bay</strong> – diện
                                                    tích <strong>~586,9ha</strong></li>
                                                <li><strong>Khu </strong><strong>The Paradise</strong> – diện
                                                    tích <strong>~303,5ha</strong></li>
                                                <li><strong>Khu </strong><strong>The Grand Island</strong> –
                                                    diện tích  <strong>~449,8ha</strong></li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr style="height: 43px;">
                                        <td style="width: 28.6408%; height: 43px;"><strong>Loại hình sản
                                                phẩm: </strong></td>
                                        <td style="width: 71.3592%; height: 43px;">Biệt thự nghĩ dưỡng, khách
                                            sạn cao cấp, condotel.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
                <div class="row row-collapse row-full-width" id="row-33041555">

                    <div id="col-532689770" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_149504880">
                                <div data-animate="fadeInUp">
                                    <div class="img-inner dark">
                                        <img decoding="async" width="1600" height="500"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201600%20500%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843.png"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843.png 1600w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843-300x94.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843-1024x320.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843-768x240.png 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-e1756971384843-1536x480.png 1536w"
                                            sizes="(max-width: 1600px) 100vw, 1600px">
                                    </div>
                                </div>
                                <style>
                                    #image_149504880 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_1804295625 {
                    padding-top: 0px;
                    padding-bottom: 0px;
                    background-color: rgb(0, 65, 71);
                }

                #section_1804295625 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_1804295625 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <section class="section dark" id="section_557897091">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row row-full-width" id="row-2034333227">

                    <div id="col-507053343" class="col small-12 large-12">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;">Khu
                                    đô thị được chia thành 4 phân khu</span></h2>
                            <figure id="attachment_13852" aria-describedby="caption-attachment-13852"
                                style="width: 2560px" class="wp-caption aligncenter"><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-scaled.jpg"><img
                                        decoding="async" class="lazy-load size-full wp-image-13852"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201530%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-scaled.jpg"
                                        alt="" width="2560" height="1530" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-scaled.jpg 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-300x179.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-1024x612.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-768x459.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-1536x918.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-2048x1224.jpg 2048w"
                                        sizes="(max-width: 2560px) 100vw, 2560px"></a>
                                <figcaption id="caption-attachment-13852" class="wp-caption-text">mặt bằng
                                    Vinhomes Green Paradise Cần Giờ</figcaption>
                            </figure>
                        </div>
                    </div>


                </div>
                <div class="row row-full-width" id="row-951693097">

                    <div id="col-2045760998" class="col medium-6 small-12 large-12" data-animate="fadeInLeft">
                        <div class="col-inner">


                            <div id="moban" class="map-switcher-wrap">
                                <!-- KHỐI NÚT -->
                                <p></p>
                                <div class="e-grid e-con-full e-con">
                                    <div id="button-vinh-ngoc" class="image-button active"
                                        data-target="vinh-ngoc"><img class="lazy-load" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/tag-vinh-ngoc-vinhomes-green-paradise.png"
                                            alt="Vịnh Ngọc"></div>
                                    <div id="button-vinh-tien" class="image-button" data-target="vinh-tien"><img
                                            class="lazy-load" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/tag-vinh-tien-mo-ban-vinhomes-can-gio.png"
                                            alt="Vịnh Tiên"></div>
                                    <div id="button-mui-danh-vong" class="image-button"
                                        data-target="mui-danh-vong"><img class="lazy-load" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/tag-mui-danh-vong-vinhomes-green-paradise.png"
                                            alt="Mũi Danh Vọng"></div>
                                    <div id="button-dao-mat-troi" class="image-button"
                                        data-target="dao-mat-troi"><img class="lazy-load" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20100%20100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/tag-dao-mat-troi-vinhomes-green-paradise.png"
                                            alt="Đảo Mặt Trời"></div>
                                </div>
                                <p><!-- KHỐI ẢNH (id trùng data-target) --></p>
                                <div id="vinh-ngoc" class="switcher-map-image active"><img decoding="async"
                                        class="lazy-load size-full wp-image-34019"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201024%20725%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-14.png"
                                        alt="" width="1024" height="725"></div>
                                <div id="dao-mat-troi" class="switcher-map-image"><img decoding="async"
                                        class="lazy-load size-full wp-image-34020"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201024%20725%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/vinhome-can-gio-11.png"
                                        alt="" width="1024" height="725"></div>
                                <div id="mui-danh-vong" class="switcher-map-image"><img decoding="async"
                                        class="lazy-load size-full wp-image-34021"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201024%20725%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-15.png"
                                        alt="" width="1024" height="725"></div>
                                <div id="vinh-tien" class="switcher-map-image"><img decoding="async"
                                        class="lazy-load size-full wp-image-34022"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201811%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/vinhome-can-gio-12.png"
                                        alt="" width="2560" height="1811"></div>
                            </div>

                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_557897091 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(225, 242, 255);
                }

                #section_557897091 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_557897091 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>


        <div class="banner has-hover is-full-height hide-for-medium" id="banner-1914076309">
            <div class="banner-inner fill">
                <div class="banner-bg fill">
                    <div class="bg fill bg-fill "></div>

                </div>

                <div class="banner-layers container">
                    <a class="fill"
                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-8.png">
                        <div class="fill banner-link"></div>
                    </a>
                    <div id="text-box-1966030751"
                        class="text-box banner-layer x0 md-x0 lg-x0 y5 md-y5 lg-y5 res-text">
                        <div class="text-box-content text dark">

                            <div class="text-inner text-center">

                                <div class="row row-full-width" id="row-426946824">

                                    <div id="col-2080116200" class="col hide-for-medium small-12 large-12">
                                        <div class="col-inner box-shadow-3"
                                            style="background-color:rgb(255,255,255);">


                                            <p><a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-1.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13596"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-1.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-2.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13597"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-2.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-3.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13598"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-3.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-4.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13599"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-4.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-5.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13600"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-5.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-6.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13601"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-6.png"
                                                        alt="" width="804" height="56"></a> <a
                                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-7.png"><img
                                                        decoding="async"
                                                        class="lazy-load aligncenter size-full wp-image-13602"
                                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-7.png"
                                                        alt="" width="804" height="56"></a></p>
                                        </div>

                                        <style>
                                            #col-2080116200>.col-inner {
                                                padding: 20px 10px 20px 10px;
                                                border-radius: 20px;
                                            }
                                        </style>
                                    </div>


                                </div>
                            </div>
                        </div>

                        <style>
                            #text-box-1966030751 {
                                width: 34%;
                            }

                            #text-box-1966030751 .text-box-content {
                                font-size: 100%;
                            }
                        </style>
                    </div>

                </div>
            </div>


            <style>
                #banner-1914076309 {
                    padding-top: 100%;
                }

                #banner-1914076309 .bg.bg-loaded {
                    background-image: url(images/vinhome-can-gio-8.png);
                }

                #banner-1914076309 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #banner-1914076309 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </div>


        <span class="scroll-to" data-label="Scroll to: #banggia" data-bullet="true" data-link="#banggia"
            data-title="Bảng Giá"><a name="banggia"></a></span>
        <section class="section show-for-medium" id="section_407349996">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row row-full-width" id="row-1687986261">

                    <div id="col-588210738" class="col medium-4 small-12 large-3">
                        <div class="col-inner box-shadow-3" style="background-color:rgb(255,255,255);">


                            <p><a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-1.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13596"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-1.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-2.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13597"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-2.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-3.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13598"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-3.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-4.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13599"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-4.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-5.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13600"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-5.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-6.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13601"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-6.png"
                                        alt="" width="804" height="56"></a> <a
                                    href="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-7.png"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13602"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-7.png"
                                        alt="" width="804" height="56"></a></p>
                        </div>

                        <style>
                            #col-588210738>.col-inner {
                                padding: 20px 10px 10px 10px;
                                border-radius: 20px;
                            }

                            @media (min-width:850px) {
                                #col-588210738>.col-inner {
                                    padding: 20px 10px 20px 10px;
                                }
                            }
                        </style>
                    </div>



                    <div id="col-1717865740" class="col medium-8 small-12 large-9">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_2028680082">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8.png">
                                    <div class="img-inner dark">
                                        <img decoding="async" width="2560" height="1811"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201811%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8.png"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8.png 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8-300x212.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8-1024x724.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8-768x543.png 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8-1536x1087.png 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/12/vinhome-can-gio-8-2048x1449.png 2048w"
                                            sizes="(max-width: 2560px) 100vw, 2560px">
                                    </div>
                                </a>
                                <style>
                                    #image_2028680082 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_407349996 {
                    padding-top: 30px;
                    padding-bottom: 30px;
                }

                #section_407349996 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_407349996 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <section class="section" id="section_904843844">
            <div class="bg section-bg fill bg-fill  ">


                <div class="section-bg-overlay absolute fill"></div>


            </div>



            <div class="section-content relative">

                <div class="row" id="row-242901909">

                    <div id="col-1282430617" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: center;"><span
                                    style="color: #095c63; font-size: 200%;"><strong>BẢNG GIÁ THÁNG
                                        01/2026</strong></span></p>
                        </div>
                    </div>


                </div>
                <div class="row row-full-width" id="row-1493719654">

                    <div id="col-795154430" class="col medium-4 small-12 large-4" data-animate="fadeInLeft">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_928724528">
                                <div class="img-inner image-cover dark" style="padding-top:75%;">
                                    <img decoding="async" width="1920" height="1080"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9.jpg"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mau-nha-vinhomes-green-paradise-can-gio-9-1536x864.jpg 1536w"
                                        sizes="(max-width: 1920px) 100vw, 1920px">
                                </div>

                                <style>
                                    #image_928724528 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                            <div id="gap-2047042337" class="gap-element clearfix"
                                style="display:block; height:auto;">

                                <style>
                                    #gap-2047042337 {
                                        padding-top: 15px;
                                    }
                                </style>
                            </div>

                            <p style="text-align: center;"><span
                                    style="font-size: 180%; color: #095c63;"><strong>NHÀ PHỐ</strong></span></p>
                            <table style="border-collapse: collapse; width: 100%; height: 63px;">
                                <tbody>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Diện tích dự
                                                kiến:</strong></td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">60m2 – 150m2</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Bề rộng mặt tiền:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">6-7m</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Giá bán dự kiến:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">từ 9 tỷ</span></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <a class="button primary is-bevel lowercase banggia" style="border-radius:10px;">
                                <span>Nhận bảng giá chi tiết</span>
                            </a>

                        </div>
                    </div>



                    <div id="col-894693742" class="col medium-4 small-12 large-4" data-animate="fadeInLeft">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_939620054">
                                <div class="img-inner image-cover dark" style="padding-top:75%;">
                                    <img decoding="async" width="1857" height="1108"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201857%201108%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18.jpg"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18.jpg 1857w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-300x179.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-1024x611.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-768x458.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-1536x916.jpg 1536w"
                                        sizes="(max-width: 1857px) 100vw, 1857px">
                                </div>

                                <style>
                                    #image_939620054 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                            <div id="gap-316866238" class="gap-element clearfix"
                                style="display:block; height:auto;">

                                <style>
                                    #gap-316866238 {
                                        padding-top: 15px;
                                    }
                                </style>
                            </div>

                            <p style="text-align: center;"><span
                                    style="font-size: 180%; color: #095c63;"><strong>BIỆT THỰ ĐƠN
                                        LẬP</strong></span></p>
                            <table style="border-collapse: collapse; width: 100%; height: 63px;">
                                <tbody>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Diện tích dự
                                                kiến:</strong></td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">250m2 – 550m2</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Bề rộng mặt tiền:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">20-50m</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Giá bán dự kiến:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">từ 40 tỷ</span></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <a class="button primary is-bevel lowercase banggia" style="border-radius:10px;">
                                <span>Nhận bảng giá chi tiết</span>
                            </a>

                        </div>
                    </div>



                    <div id="col-893840460" class="col medium-4 small-12 large-4" data-animate="fadeInLeft">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1614981212">
                                <div class="img-inner image-cover dark" style="padding-top:75%;">
                                    <img decoding="async" width="1920" height="1170"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201170%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11.jpg"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-300x183.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-1024x624.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-768x468.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-1536x936.jpg 1536w"
                                        sizes="(max-width: 1920px) 100vw, 1920px">
                                </div>

                                <style>
                                    #image_1614981212 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                            <div id="gap-234458219" class="gap-element clearfix"
                                style="display:block; height:auto;">

                                <style>
                                    #gap-234458219 {
                                        padding-top: 15px;
                                    }
                                </style>
                            </div>

                            <p style="text-align: center;"><span
                                    style="font-size: 180%; color: #095c63;"><strong>BIỆT THỰ SONG
                                        LẬP</strong></span></p>
                            <table style="border-collapse: collapse; width: 100%; height: 63px;">
                                <tbody>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Diện tích dự
                                                kiến:</strong></td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">180m2 – 250m2</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Bề rộng mặt tiền:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">9-10m</span></strong></td>
                                    </tr>
                                    <tr style="height: 21px;">
                                        <td style="width: 50%; height: 21px;"><strong>Giá bán dự kiến:</strong>
                                        </td>
                                        <td style="width: 50%; height: 21px;"><strong><span
                                                    style="color: #095c63;">từ 20 tỷ</span></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <a class="button primary is-bevel lowercase banggia" style="border-radius:10px;">
                                <span>Nhận bảng giá chi tiết</span>
                            </a>

                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_904843844 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(238, 247, 255);
                }

                #section_904843844 .section-bg-overlay {
                    background-color: rgba(255, 255, 255, 0.5);
                }

                #section_904843844 .section-bg.bg-loaded {
                    background-image: url(images/vinhomes-green-paradise.png);
                }

                #section_904843844 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_904843844 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1705235944">
            <div class="img-inner dark">
                <img decoding="async" width="1440" height="810"
                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201440%20810%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-1.jpg"
                    class="lazy-load attachment-original size-original" alt="" srcset=""
                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-1.jpg 1440w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-1-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-1-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-1-768x432.jpg 768w"
                    sizes="(max-width: 1440px) 100vw, 1440px">
            </div>

            <style>
                #image_1705235944 {
                    width: 100%;
                }
            </style>
        </div>

        <span class="scroll-to" data-label="Scroll to: #vitri" data-bullet="true" data-link="#vitri"
            data-title="Vị Trí"><a name="vitri"></a></span>
        <section class="section dark" id="section_780210454">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-1510846381">

                    <div id="col-2068265698" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;">VỊ
                                    TRÍ VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>
                    </div>



                    <div id="col-465672131" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;"><strong><a href="https://vinhomecangio.vn/">Vinhomes
                                        Green Paradise Cần Giờ</a></strong> tọa lạc tại xã Long Hòa, Huyện Cần
                                Giờ. Đây là một huyện nằm ở phía Đông Nam thành phố HCM, và là huyện ngoại thành
                                ven biển duy nhất của thành phố. Cần Giờ mang vẻ đẹp của một hồn đảo tách biệt,
                                hoang sơ và xinh đẹp. Cần giờ cách trung tâm Sài Gòn 50km đường bộ, và chỉ cách
                                Vũng Tàu 12 km đường biển vì vậy nơi đây đã trở thành địa điểm được yêu thích
                                trong việc chọn lựa nơi nghĩ dưỡng, du lịch cho du khách vào dịp lễ hay cuối
                                tuần.</p>
                            <p><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-can-gio-2.gif"><img
                                        decoding="async" class="lazy-load aligncenter wp-image-14201"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%20743%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhomes-can-gio-2.gif"
                                        alt="" width="1200" height="743"></a></p>
                            <h3 style="text-align: left;"><span style="font-size: 130%; color: #ffd085;">Hệ
                                    thống hạ tầng nổi bật xung quanh Vinhomes Green Paradise Cần Giờ</span></h3>
                            <ul>
                                <li style="text-align: justify;"><strong>Đại lộ Rừng Sác:</strong> trục giao
                                    thông huyết mạch kết nối trực tiếp từ trung tâm TP.HCM về Cần Giờ, rút ngắn
                                    đáng kể thời gian di chuyển và tăng cường giao thương.</li>
                                <li style="text-align: justify;"><strong>Cao tốc Bến Lức – Long Thành (dự kiến
                                        2026):</strong> tuyến cao tốc khi hoàn thiện sẽ kết nối Vinhomes Green
                                    Paradise với Sân bay quốc tế Long Thành – trung tâm hàng không mới của khu
                                    vực phía Nam.</li>
                                <li style="text-align: justify;"><strong>Cầu Cần Giờ:</strong> công trình mang
                                    tính lịch sử, giúp rút ngắn thời gian từ trung tâm thành phố đến Cần Giờ chỉ
                                    còn khoảng 30 phút, thay thế hoàn toàn hình thức di chuyển phụ thuộc vào phà
                                    như trước.</li>
                                <li style="text-align: justify;"><strong>Tuyến Metro Cần Giờ – Quận 7:</strong>
                                    đang trong giai đoạn nghiên cứu, với tốc độ thiết kế lên đến 350km/h, dự
                                    kiến chỉ mất khoảng 12 phút để kết nối hai khu vực.</li>
                                <li style="text-align: justify;"><strong>Hệ thống giao thông liên vùng:</strong>
                                    cầu vượt sang Vũng Tàu cùng cảng du thuyền và cảng quốc tế Cần Giờ sẽ tạo ra
                                    mạng lưới giao thương, du lịch tầm vóc quốc tế, mở rộng cánh cửa phát triển
                                    kinh tế biển.</li>
                            </ul>
                            <p><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1.jpg"><img
                                        decoding="async" class="lazy-load aligncenter wp-image-13643 size-full"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201280%201088%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1.jpg"
                                        alt="" width="1280" height="1088" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1.jpg 1280w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1-300x255.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1-1024x870.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-1-1-768x653.jpg 768w"
                                        sizes="(max-width: 1280px) 100vw, 1280px"></a></p>
                            <h3 style="text-align: left;"><span style="font-size: 130%; color: #ffd085;">Trung
                                    tâm tam giác logistics vàng</span></h3>
                            <p style="text-align: justify;">Vinhomes Green Paradise nằm ngay trong bán kính
                                khoảng 30 km so với tam giác logistics Long Thành – Cái Mép – Cần Giờ, khu vực
                                được đánh giá là động lực chính cho chuỗi cung ứng phía Nam.</p>
                            <ul style="text-align: justify;">
                                <li><strong>Long Thành:</strong> sở hữu sân bay quốc tế hiện đại, hướng đến vai
                                    trò trung tâm trung chuyển hàng không của khu vực.</li>
                                <li><strong>Cái Mép – Thị Vải:</strong> cụm cảng nước sâu đã nằm trong nhóm cảng
                                    phát triển nhanh nhất thế giới.</li>
                                <li><strong>Cần Giờ:</strong> cửa ngõ ra biển Đông, thuận lợi cho cả vận tải
                                    biển, thương mại quốc tế lẫn phát triển du lịch.</li>
                            </ul>
                            <p><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio.jpg"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13815"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202048%201800%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio.jpg"
                                        alt="" width="2048" height="1800" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio.jpg 2048w, https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio-300x264.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio-1024x900.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio-768x675.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/Vi-tri-du-an-Vinhomes-Green-Paradise-Can-Gio-1536x1350.jpg 1536w"
                                        sizes="(max-width: 2048px) 100vw, 2048px"></a></p>
                            <h3 style="text-align: left;"><span style="font-size: 130%; color: #ffd085;">Cảng
                                    trung chuyển quốc tế Cần Giờ – Dự án 5,5 tỷ USD</span></h3>
                            <p style="text-align: justify;">Một trong những điểm nhấn lớn nhất là cảng trung
                                chuyển quốc tế Cần Giờ với quy mô công suất 16,9 triệu TEU/năm. Đây là dự án hạ
                                tầng hàng hải có vốn đầu tư khoảng 5,5 tỷ USD, hứa hẹn đưa Cần Giờ trở thành hải
                                cảng trung chuyển hàng đầu Đông Nam Á, cạnh tranh trực tiếp với Singapore và
                                Malaysia trong lĩnh vực logistics.</p>
                            <h3 style="text-align: justify;"><span style="font-size: 130%; color: #ffd085;">Lợi
                                    thế cho Vinhomes Green Paradise</span></h3>
                            <p style="text-align: justify;">Nhờ vị trí kề cận các công trình trọng điểm,
                                Vinhomes Green Paradise sẽ hưởng lợi trực tiếp từ:</p>
                            <ul>
                                <li style="text-align: justify;"><strong>Dòng vốn FDI:</strong> tập trung vào hạ
                                    tầng, công nghiệp, dịch vụ logistics và thương mại.</li>
                                <li style="text-align: justify;"><strong>Lực lượng chuyên gia và doanh nhân quốc
                                        tế:</strong> di chuyển đến sinh sống và làm việc, tạo ra cộng đồng cư
                                    dân chất lượng cao.</li>
                                <li style="text-align: justify;"><strong>Sự sôi động của thương mại toàn
                                        cầu:</strong> gia tăng nhu cầu về bất động sản đô thị, dịch vụ lưu trú,
                                    du lịch và giải trí.</li>
                            </ul>
                            <p style="text-align: justify;">Có thể thấy, vị trí chiến lược không chỉ nâng cao
                                giá trị kết nối của Vinhomes Green Paradise mà còn mở ra triển vọng trở thành
                                một trong những trung tâm đô thị – thương mại quốc tế trong tương lai.</p>
                            <p><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2.jpg"><img
                                        decoding="async" class="lazy-load aligncenter size-full wp-image-13644"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201280%201073%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2.jpg"
                                        alt="" width="1280" height="1073" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2.jpg 1280w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2-300x251.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2-1024x858.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-2-768x644.jpg 768w"
                                        sizes="(max-width: 1280px) 100vw, 1280px"></a></p>
                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_780210454 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(0, 65, 71);
                }

                #section_780210454 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_780210454 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_2083918256">
            <div class="img-inner dark">
                <img decoding="async" width="1920" height="1080"
                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22.jpg"
                    class="lazy-load attachment-original size-original" alt="" srcset=""
                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-22-1536x864.jpg 1536w"
                    sizes="(max-width: 1920px) 100vw, 1920px">
            </div>

            <style>
                #image_2083918256 {
                    width: 100%;
                }
            </style>
        </div>

        <span class="scroll-to" data-label="Scroll to: #tienich" data-bullet="true" data-link="#tienich"
            data-title="Tiện Ích"><a name="tienich"></a></span>
        <section class="section" id="section_367780767">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-572890872">

                    <div id="col-1911968858" class="col small-12 large-12">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;">TIỆN
                                    ÍCH NỘI VÀ NGOẠI KHU VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>
                    </div>



                    <div id="col-1904818359" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;"><span style="color: #095c63;"><strong>Tiện ích nội
                                        khu:</strong> Với năng lực làm việc hết sức mạnh mẽ và chỉnh chu,
                                    Vingroup đã đầu tư cho Vinhomes Green Paradise Cần Giờ một hệ thống nội khu
                                    đáng mơ ước và hoàn chỉnh. Không chỉ mang vẻ đẹp sang trọng và hiện đại mà
                                    Vinpearl vẫn giữ được hơi hướng thơ mộng, yên bình của Cần Giờ sông
                                    nước:</span></p>
                            <ul>
                                <li><span style="color: #095c63;">Tòa tháp 108 tầng</span></li>
                                <li><span style="color: #095c63;">Nhà hát Sóng Xanh – Blue Waves Theatre</span>
                                </li>
                                <li><span style="color: #095c63;">Bến du thuyền Lanmark Habour</span></li>
                                <li><span style="color: #095c63;">2 Sân golf 18 lỗ theo tiêu chuẩn quốc
                                        tế.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">5 đại công viên
                                        chủ đề, mảng cây xanh rộng.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Khu phố đi bộ,
                                        chợ đêm mang theo sự sinh động, đậm nét văn hóa của cư dân.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Quảng trường
                                        trung tâm với các tiết mục ẩm thực biển độc đáo, tươi ngon từ địa
                                        phương.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Quần thể vui chơi
                                        giải trí 122ha.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Sở thú Vinpearl
                                        Safari.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Khu vui chơi hiện
                                        đại.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Hệ thống mua sắm
                                        Vincom, chuỗi nhà hàng cao cấp đủ các phong cách từ Á đến u và cả những
                                        món đặc sản địa phương.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Hệ thống spa, gym
                                        chuyên nghiệp.</span></li>
                                <li style="text-align: justify;"><span style="color: #095c63;">Đặc biệt tại
                                        Vinhomes Green Paradise Cần Giờ còn thường xuyên tổ chức các lễ hội văn
                                        hóa, các buổi giao lưu và nghệ thuật biểu diễn đường phố rất đặc
                                        sắc.</span></li>
                            </ul>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1965020300">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise.jpg">
                                    <div class="img-inner dark">
                                        <img decoding="async" width="1920" height="1358"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201358%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise-300x212.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise-1024x724.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise-768x543.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise-1536x1086.jpg 1536w"
                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                    </div>
                                </a>
                                <style>
                                    #image_1965020300 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>


                </div>
                <div class="row row-full-width" id="row-1540722465">

                    <div id="col-235866498" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="slider-wrapper relative" id="slider-1088464546">
                                <div class="slider slider-nav-circle slider-nav-large slider-nav-dark slider-nav-outside slider-style-normal"
                                    data-flickity-options="{
            " cellalign":="" "center" ,="" "imagesloaded" :="" true,="" "lazyload" :="" 1,="" "freescroll" :=""
                                    false,="" "wraparound" :="" "autoplay" :=""
                                    6000,="" "pauseautoplayonhover"="" :="" "prevnextbuttons"
                                    :="" "contain"="" "adaptiveheight"="" "dragthreshold"=""
                                    10,="" "percentposition" :="" "pagedots" :="" "righttoleft" :="" "draggable"
                                    :="" "selectedattraction" :="" 0.1,="" "parallax"="" 0,="" "friction" :=""
                                    0.6="" }"="">

                                    <div class="row row-full-width row-dashed" id="row-1286393081">

                                        <div id="col-951875079" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_427854512">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1536" height="864"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201536%20864%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-25.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-25.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-25-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-25-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Vinhomes-Green-Paradise-ESG-25-768x432.jpg 768w"
                                                            sizes="(max-width: 1536px) 100vw, 1536px">
                                                    </div>

                                                    <style>
                                                        #image_427854512 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-486675896" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_127967754">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1366" height="1025"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201366%201025%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-2.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-2.jpg 1366w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-2-300x225.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-2-1024x768.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-2-768x576.jpg 768w"
                                                            sizes="(max-width: 1366px) 100vw, 1366px">
                                                    </div>

                                                    <style>
                                                        #image_127967754 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-999777763" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_2041484644">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1384" height="698"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201384%20698%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-1.png"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-1.png 1384w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-1-300x151.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-1-1024x516.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-1-768x387.png 768w"
                                                            sizes="(max-width: 1384px) 100vw, 1384px">
                                                    </div>

                                                    <style>
                                                        #image_2041484644 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1125783390" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1393569055">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="2560" height="1291"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201291%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17.png"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17.png 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17-300x151.png 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17-1024x516.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17-768x387.png 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17-1536x775.png 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-17-2048x1033.png 2048w"
                                                            sizes="(max-width: 2560px) 100vw, 2560px">
                                                    </div>

                                                    <style>
                                                        #image_1393569055 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="row row-full-width row-dashed" id="row-2095894699">

                                        <div id="col-1251781842" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1146753956">
                                                    <div class="img-inner dark">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-17-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1146753956 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-734035484" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_696763903">
                                                    <div class="img-inner dark">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-38-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_696763903 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1949686366" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_2029368860">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-39-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_2029368860 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1159564996" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1945250396">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-73-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1945250396 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="row row-full-width row-dashed" id="row-272520072">

                                        <div id="col-1225606565" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1444614038">
                                                    <div class="img-inner dark">
                                                        <img decoding="async" width="1600" height="899"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201600%20899%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64.jpg 1600w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64-1024x575.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-64-1536x863.jpg 1536w"
                                                            sizes="(max-width: 1600px) 100vw, 1600px">
                                                    </div>

                                                    <style>
                                                        #image_1444614038 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-970370062" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1910525579">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-27-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1910525579 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-481127101" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1315864933">
                                                    <div class="img-inner dark">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-65-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1315864933 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1387963063" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1147356178">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-74-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1147356178 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="row row-full-width row-dashed" id="row-2136668388">

                                        <div id="col-538145115" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_2091948533">
                                                    <div class="img-inner dark">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-99-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_2091948533 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-3259825" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1438080360">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-33-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1438080360 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1964538786" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_289555271">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1200" height="799"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%20799%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-3.webp"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-3.webp 1200w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-3-300x200.webp 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-3-1024x682.webp 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-3-768x511.webp 768w"
                                                            sizes="(max-width: 1200px) 100vw, 1200px">
                                                    </div>

                                                    <style>
                                                        #image_289555271 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1534079460" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1208341064">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1000" height="665"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201000%20665%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-96.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-96.jpg 1000w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-96-300x200.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-96-768x511.jpg 768w"
                                                            sizes="(max-width: 1000px) 100vw, 1000px">
                                                    </div>

                                                    <style>
                                                        #image_1208341064 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="row row-full-width row-dashed" id="row-1473295686">

                                        <div id="col-659382121" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1349693760">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1982" height="852"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201982%20852%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11.jpg 1982w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11-300x129.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11-1024x440.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11-768x330.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-11-1536x660.jpg 1536w"
                                                            sizes="(max-width: 1982px) 100vw, 1982px">
                                                    </div>

                                                    <style>
                                                        #image_1349693760 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-1560929202" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1206330889">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-4-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1206330889 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-475632565" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_1967220210">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-13-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_1967220210 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>



                                        <div id="col-221557120" class="col medium-6 small-12 large-6">
                                            <div class="col-inner">


                                                <div class="img has-hover x md-x lg-x y md-y lg-y"
                                                    id="image_237560414">
                                                    <div class="img-inner image-cover dark"
                                                        style="padding-top:56.25%;">
                                                        <img decoding="async" width="1920" height="1080"
                                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51.jpg"
                                                            class="lazy-load attachment-original size-original"
                                                            alt="" srcset=""
                                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-51-1536x864.jpg 1536w"
                                                            sizes="(max-width: 1920px) 100vw, 1920px">
                                                    </div>

                                                    <style>
                                                        #image_237560414 {
                                                            width: 100%;
                                                        }
                                                    </style>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1273511705">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="2560" height="1291"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201291%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10.jpg 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10-300x151.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10-1024x516.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10-768x387.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10-1536x775.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/vinhome-can-gio-10-2048x1033.jpg 2048w"
                                                sizes="(max-width: 2560px) 100vw, 2560px">
                                        </div>

                                        <style>
                                            #image_1273511705 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                </div>

                                <div class="loading-spin dark large centered"></div>

                            </div>


                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_367780767 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(225, 242, 255);
                }

                #section_367780767 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_367780767 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <section class="section" id="section_2121987968">
            <div class="bg section-bg fill bg-fill  ">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-824659221">

                    <div id="col-1881868385" class="col small-12 large-12">
                        <div class="col-inner text-center box-shadow-4"
                            style="background-color:rgba(255, 255, 255, 0.85);">

                            <div class="is-border"
                                style="border-color:rgb(255, 255, 255);border-radius:20px;border-width:3px 3px 3px 03px;">
                            </div>

                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_736003686">
                                <div class="img-inner dark">
                                    <img decoding="async" width="1200" height="539"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%20539%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2.png"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2.png 1200w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-300x135.png 300w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-1024x460.png 1024w, https://vinhomecangio.vn/wp-content/uploads/2024/06/logo-Vinhomes-2-768x345.png 768w"
                                        sizes="(max-width: 1200px) 100vw, 1200px">
                                </div>

                                <style>
                                    #image_736003686 {
                                        width: 45%;
                                    }

                                    @media (min-width:550px) {
                                        #image_736003686 {
                                            width: 20%;
                                        }
                                    }

                                    @media (min-width:850px) {
                                        #image_736003686 {
                                            width: 15%;
                                        }
                                    }
                                </style>
                            </div>

                            <p style="text-align: center;"><strong>Đăng ký ngay để nhận tư vấn chi tiết về thông
                                    tin dự án Vinhomes Green Paradise Cần Giờ</strong></p>

                            <div class="wpcf7 no-js" id="wpcf7-f13465-p13107-o1" lang="vi" dir="ltr"
                                data-wpcf7-id="13465">
                                <div class="screen-reader-response">
                                    <p role="status" aria-live="polite" aria-atomic="true"></p>
                                    <ul></ul>
                                </div>
                                <form action="/#wpcf7-f13465-p13107-o1" method="post" class="wpcf7-form init"
                                    aria-label="Form liên hệ" novalidate="novalidate" data-status="init">
                                    <fieldset class="hidden-fields-container"><input type="hidden" name="_wpcf7"
                                            value="13465"><input type="hidden" name="_wpcf7_version"
                                            value="6.1.1"><input type="hidden" name="_wpcf7_locale"
                                            value="vi"><input type="hidden" name="_wpcf7_unit_tag"
                                            value="wpcf7-f13465-p13107-o1"><input type="hidden"
                                            name="_wpcf7_container_post" value="13107"><input type="hidden"
                                            name="_wpcf7_posted_data_hash" value="">
                                    </fieldset>
                                    <div class="flex-row form-flat medium-flex-wrap">
                                        <div class="flex-col flex-grow">
                                            <p><span class="wpcf7-form-control-wrap" data-name="text-629"><input
                                                        size="40" maxlength="400"
                                                        class="wpcf7-form-control wpcf7-text"
                                                        aria-invalid="false" placeholder="Tên của bạn" value=""
                                                        type="text" name="text-629"></span>
                                            </p>
                                        </div>
                                        <div class="flex-col flex-grow">
                                            <p><span class="wpcf7-form-control-wrap" data-name="tel-866"><input
                                                        size="40" maxlength="400"
                                                        class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel"
                                                        aria-invalid="false" placeholder="Số điện thoại"
                                                        value="" type="tel" name="tel-866"></span>
                                            </p>
                                        </div>
                                        <div class="flex-col flex-grow">
                                            <p><span class="wpcf7-form-control-wrap"
                                                    data-name="your-email"><input size="40" maxlength="400"
                                                        class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email"
                                                        aria-required="true" aria-invalid="false"
                                                        placeholder="Email của bạn" value="" type="email"
                                                        name="your-email"></span>
                                            </p>
                                        </div>
                                        <div class="flex-col ml-half">
                                            <p><input class="wpcf7-form-control wpcf7-submit has-spinner button"
                                                    type="submit" value="ĐĂNG KÝ">
                                            </p>
                                        </div>
                                    </div><input type="hidden" class="wpcf7-pum" value="{"
                                        closepopup":false,"closedelay":0,"openpopup":false,"openpopup_id":0}"="">
                                    <div class="wpcf7-response-output" aria-hidden="true"></div>
                                </form>
                            </div>

                        </div>

                        <style>
                            #col-1881868385>.col-inner {
                                padding: 20px 20px 40px 20px;
                                border-radius: 20px;
                            }
                        </style>
                    </div>


                </div>
            </div>


            <style>
                #section_2121987968 {
                    padding-top: 30px;
                    padding-bottom: 30px;
                }

                #section_2121987968 .section-bg.bg-loaded {
                    background-image: url(images/vinhomes-green-paradise-can-gio-18.jpg);
                }

                #section_2121987968 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_2121987968 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_991074530">
            <div class="img-inner dark">
                <img decoding="async" width="1440" height="810"
                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201440%20810%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-4.jpg"
                    class="lazy-load attachment-original size-original" alt="" srcset=""
                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-4.jpg 1440w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-4-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-4-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-4-768x432.jpg 768w"
                    sizes="(max-width: 1440px) 100vw, 1440px">
            </div>

            <style>
                #image_991074530 {
                    width: 100%;
                }
            </style>
        </div>

        <span class="scroll-to" data-label="Scroll to: #matbang" data-bullet="true" data-link="#matbang"
            data-title="Mặt Bằng"><a name="matbang"></a></span>
        <section class="section dark" id="section_153971018">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-1885869517">

                    <div id="col-1153791967" class="col small-12 large-12">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;">MẶT
                                    BẰNG VÀ THIẾT KẾ VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>
                    </div>



                    <div id="col-179054147" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;">Dự án Vinhomes Green Paradise Cần Giờ có tổng diện
                                2.870 ha, được chia thành nhiều giai đoạn thi công và 4 phân khu. Với thiết kế
                                mặt bằng tổng thể là hình vòng cung ôm sát bờ biên dài, hoang sơ, xinh đẹp,
                                Vinhomes Green Paradise Cần Giờ mang đến không không gian thoáng mát, rộng rãi
                                cũng như tận dụng được diện tích một cách thông minh.</p>
                        </div>
                    </div>


                </div>
                <div class="row" id="row-1338358193">

                    <div id="col-1087107516" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1818404112">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-ich-vinhomes-green-paradise.jpg">
                                    <div class="img-inner dark">
                                        <img decoding="async" width="2560" height="1530"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201530%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-scaled.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-scaled.jpg 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-300x179.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-1024x612.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-768x459.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-1536x918.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/MAT-BANG-TONG-VINHOMES-GREEN-PARADISE-min-2048x1224.jpg 2048w"
                                            sizes="(max-width: 2560px) 100vw, 2560px">
                                    </div>
                                </a>
                                <style>
                                    #image_1818404112 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-1751299105" class="col medium-6 small-12 large-6">
                        <div class="col-inner">


                            <h4 style="text-align: center;"><span style="font-size: 100%; color: #ffd085;">Phân
                                    Khu The Haven Bay Vinhomes Green Paradise Cần Giờ</span></h4>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_853667983">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio.jpg">
                                    <div class="img-inner image-cover dark" style="padding-top:75%;">
                                        <img decoding="async" width="2000" height="1554"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202000%201554%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio.jpg 2000w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio-300x233.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio-1024x796.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio-768x597.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-A-vinhomes-green-paradise-can-gio-1536x1193.jpg 1536w"
                                            sizes="(max-width: 2000px) 100vw, 2000px">
                                    </div>
                                </a>
                                <style>
                                    #image_853667983 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-2106542007" class="col medium-6 small-12 large-6">
                        <div class="col-inner">


                            <h4 style="text-align: center;"><span style="font-size: 100%; color: #ffd085;">Phân
                                    Khu The Green Bay Vinhomes Green Paradise Cần Giờ</span></h4>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1039317504">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio.jpg">
                                    <div class="img-inner image-cover dark" style="padding-top:75%;">
                                        <img decoding="async" width="2000" height="1398"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202000%201398%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio.jpg 2000w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio-300x210.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio-1024x716.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio-768x537.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-B-vinhomes-green-paradise-can-gio-1536x1074.jpg 1536w"
                                            sizes="(max-width: 2000px) 100vw, 2000px">
                                    </div>
                                </a>
                                <style>
                                    #image_1039317504 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-1547999218" class="col medium-6 small-12 large-6">
                        <div class="col-inner">


                            <h4 style="text-align: center;"><span style="font-size: 100%; color: #ffd085;">Phân
                                    Khu The Paradise Vinhomes Green Paradise Cần Giờ</span></h4>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1307522160">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio.jpg">
                                    <div class="img-inner image-cover dark" style="padding-top:75%;">
                                        <img decoding="async" width="2000" height="1576"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202000%201576%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio.jpg 2000w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio-300x236.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio-1024x807.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio-768x605.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/Khu-C-vinhomes-green-paradise-can-gio-1536x1210.jpg 1536w"
                                            sizes="(max-width: 2000px) 100vw, 2000px">
                                    </div>
                                </a>
                                <style>
                                    #image_1307522160 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-246582595" class="col medium-6 small-12 large-6">
                        <div class="col-inner">


                            <h4 style="text-align: center;"><span style="font-size: 100%; color: #ffd085;">Phân
                                    Khu The Grand Island Vinhomes Green Paradise Cần Giờ</span></h4>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1502306462">
                                <a class=""
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio.jpg">
                                    <div class="img-inner image-cover dark" style="padding-top:75%;">
                                        <img decoding="async" width="2000" height="1381"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202000%201381%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio.jpg"
                                            class="lazy-load attachment-original size-original" alt="" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio.jpg 2000w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio-300x207.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio-1024x707.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio-768x530.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/khu-D-vinhomes-green-paradise-can-gio-1536x1061.jpg 1536w"
                                            sizes="(max-width: 2000px) 100vw, 2000px">
                                    </div>
                                </a>
                                <style>
                                    #image_1502306462 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>


                </div>
                <div class="row" id="row-221032205">

                    <div id="col-2048883730" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <div class="row" id="row-220773658">

                                <div id="col-697885983" class="col small-12 large-12">
                                    <div class="col-inner">


                                        <h3 style="text-align: center;"><span
                                                style="color: #ffd085; font-size: 130%;">Các phân khu Vinhomes
                                                Green Paradise Cần Giờ</span></h3>
                                        <p style="text-align: justify;">Dự án Vinhomes Green Paradise hay còn
                                            gọi là Vinhomes Cần Giờ với quy mô <strong>2.870ha</strong>, được
                                            chia thành <strong>4 phân khu</strong>. Mỗi phân khu mang những đặc
                                            tính riêng biệt, đa dạng chức năng:</p>
                                        <ol>
                                            <li style="text-align: justify;"><b>Khu The Haven Bay – diện tích
                                                    ~771,1ha:</b> Vịnh Tiên – Thiên đường vui chơi giải trí –
                                                thể thao – nghỉ dưỡng, là phân khu khởi động đầu tiên cho dự án
                                                Vinhomes Green Paradise Cần Giờ.</li>
                                            <li style="text-align: justify;"><b>Khu The Green Bay – diện tích
                                                    ~586,9ha:</b> Vịnh Ngọc – Thành phố sức khỏe – xanh – sinh
                                                thái</li>
                                            <li style="text-align: justify;"><b>Khu The Paradise – diện tích
                                                    ~303,05ha:</b> Mũi danh vọng – Thành phố Cảng – Tài chính –
                                                Công nghệ – Trí tuệ quốc tế.</li>
                                            <li style="text-align: justify;"><b>Khu The Grand Island – diện tích
                                                    lần lượt là ~449,8ha:</b> Đảo Mặt trời – Hòn đảo Lễ hội Biển
                                                Nhiệt đới</li>
                                        </ol>
                                    </div>
                                </div>



                                <div id="col-1136016749" class="col small-12 large-12">
                                    <div class="col-inner">


                                        <!-- LEGAL PAGE - Vinhomes style (RIGHT COLUMN ONLY) -->
                                        <section class="vh-legal">
                                            <main class="vh-legal__main">
                                                <div class="vh-docs" id="vhDocs">
                                                    <!-- Giữ nguyên các item của bạn --> <!-- 1 -->
                                                    <article class="vh-doc"
                                                        data-title="438/TTg Chấp thuận chủ trương đầu tư"
                                                        data-date="2023-04-25">
                                                        <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                                viewBox="0 0 48 60" width="42" height="52">
                                                                <path
                                                                    d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                                    fill="#e74c3c"></path>
                                                                <path d="M30 0v12c0 3.3 2.7 6 6 6h12"
                                                                    fill="#c0392b"></path><text x="10" y="48"
                                                                    font-size="14" fill="#fff"
                                                                    font-family="Arial, sans-serif">PDF</text>
                                                            </svg> </div>
                                                        <div class="vh-doc__meta">
                                                            <h3 class="vh-doc__title"> <a
                                                                    href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                    target="_blank" rel="noopener">Mặt bằng chi
                                                                    tiết phân khu B - The Green Bay</a> </h3>
                                                            <div class="vh-doc__info"><span>Cập nhật ngày:
                                                                    <b>27/09/2025</b></span><span>Kích thước:
                                                                    <b>3.2 MB</b></span></div>
                                                        </div>
                                                        <div class="vh-doc__actions"> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                download="">Tải về</a> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                target="_blank" rel="noopener">Xem</a> </div>
                                                    </article>

                                                    <article class="vh-doc"
                                                        data-title="QĐ 1234/QĐ-UBND Phê duyệt quy hoạch"
                                                        data-date="2024-08-12">
                                                        <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                                viewBox="0 0 48 60" width="42" height="52">
                                                                <path
                                                                    d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                                    fill="#e74c3c"></path>
                                                                <path d="M30 0v12c0 3.3 2.7 6 6 6h12"
                                                                    fill="#c0392b"></path><text x="10" y="48"
                                                                    font-size="14" fill="#fff"
                                                                    font-family="Arial, sans-serif">PDF</text>
                                                            </svg> </div>
                                                        <div class="vh-doc__meta">
                                                            <h3 class="vh-doc__title"><a
                                                                    href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                    target="_blank" rel="noopener">Mặt bằng chi
                                                                    tiết phân khu A - The Haven Bay</a></h3>
                                                            <div class="vh-doc__info"><span>Cập nhật ngày:
                                                                    <b>27/09/2025</b></span><span>Kích thước:
                                                                    <b>1.8 MB</b></span></div>
                                                        </div>
                                                        <div class="vh-doc__actions"> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                download="">Tải về</a> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                target="_blank" rel="noopener">Xem</a> </div>
                                                    </article>


                                                    <article class="vh-doc"
                                                        data-title="QĐ 1234/QĐ-UBND Phê duyệt quy hoạch"
                                                        data-date="2024-08-12">
                                                        <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                                viewBox="0 0 48 60" width="42" height="52">
                                                                <path
                                                                    d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                                    fill="#e74c3c"></path>
                                                                <path d="M30 0v12c0 3.3 2.7 6 6 6h12"
                                                                    fill="#c0392b"></path><text x="10" y="48"
                                                                    font-size="14" fill="#fff"
                                                                    font-family="Arial, sans-serif">PDF</text>
                                                            </svg> </div>
                                                        <div class="vh-doc__meta">
                                                            <h3 class="vh-doc__title"><a
                                                                    href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                    target="_blank" rel="noopener">Mặt bằng chi
                                                                    tiết phân khu D - The Grand Island</a></h3>
                                                            <div class="vh-doc__info"><span>Cập nhật ngày:
                                                                    <b>27/09/2025</b></span><span>Kích thước:
                                                                    <b>1.8 MB</b></span></div>
                                                        </div>
                                                        <div class="vh-doc__actions"> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                download="">Tải về</a> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                target="_blank" rel="noopener">Xem</a> </div>
                                                    </article>

                                                    <article class="vh-doc"
                                                        data-title="QĐ 1234/QĐ-UBND Phê duyệt quy hoạch"
                                                        data-date="2024-08-12">
                                                        <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                                viewBox="0 0 48 60" width="42" height="52">
                                                                <path
                                                                    d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                                    fill="#e74c3c"></path>
                                                                <path d="M30 0v12c0 3.3 2.7 6 6 6h12"
                                                                    fill="#c0392b"></path><text x="10" y="48"
                                                                    font-size="14" fill="#fff"
                                                                    font-family="Arial, sans-serif">PDF</text>
                                                            </svg> </div>
                                                        <div class="vh-doc__meta">
                                                            <h3 class="vh-doc__title"><a
                                                                    href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                    target="_blank" rel="noopener">Mặt bằng chi
                                                                    tiết phân khu C - The Paradise</a></h3>
                                                            <div class="vh-doc__info"><span>Cập nhật ngày:
                                                                    <b>27/09/2025</b></span><span>Kích thước:
                                                                    <b>1.8 MB</b></span></div>
                                                        </div>
                                                        <div class="vh-doc__actions"> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                download="">Tải về</a> <a
                                                                class="vh-btn vh-btn--ghost"
                                                                href="https://vinhomecangio.vn/Mat-bang-Khu-B-vinhomesgreenparadise.pdf"
                                                                target="_blank" rel="noopener">Xem</a> </div>
                                                    </article>


                                                    <!-- (3…8) các mục khác giữ nguyên giống bạn dán -->


                                                </div>
                                            </main>
                                        </section>
                                        <style>
                                            /* ===== Base (đổi về 1 cột và/hoặc ẩn aside nếu muốn) ===== */
                                            .vh-legal {
                                                display: grid;
                                                grid-template-columns: 1fr;
                                                max-width: 1200px;
                                                margin: 0 auto;
                                                box-sizing: border-box;
                                                font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif
                                            }

                                            .vh-legal * {
                                                box-sizing: border-box
                                            }

                                            .vh-legal a {
                                                color: #0b5cab;
                                                text-decoration: none
                                            }

                                            .vh-legal a:hover {
                                                text-decoration: underline
                                            }

                                            /* Nếu không cần logo ở aside, bỏ comment dòng dưới để ẩn hoàn toàn cột trái .vh-legal__aside{display:none} */
                                            .vh-legal__main {
                                                min-width: 0
                                            }

                                            .vh-legal__header {
                                                margin-bottom: 16px
                                            }

                                            .vh-badge {
                                                display: inline-block;
                                                background: #0052cc;
                                                color: #fff;
                                                padding: 6px 10px;
                                                border-radius: 999px;
                                                font-weight: 600;
                                                font-size: 13px;
                                                letter-spacing: .3px
                                            }

                                            .vh-subtitle {
                                                margin: .35rem 0 0;
                                                font-size: 24px;
                                                font-weight: 700;
                                                color: #0b1f33
                                            }

                                            .vh-legal__tools {
                                                display: flex;
                                                gap: 10px;
                                                margin-top: 14px
                                            }

                                            .vh-legal__tools input[type=search] {
                                                flex: 1;
                                                padding: 10px 12px;
                                                border: 1px solid #e5e7eb;
                                                border-radius: 10px;
                                                outline: none
                                            }

                                            .vh-legal__tools select {
                                                padding: 10px 12px;
                                                border: 1px solid #e5e7eb;
                                                border-radius: 10px;
                                                background: #fff;
                                                cursor: pointer
                                            }

                                            @media (max-width: 640px) {
                                                .vh-legal__tools {
                                                    flex-direction: column
                                                }
                                            }

                                            /* ===== Docs list ===== */
                                            .vh-docs {
                                                display: flex;
                                                flex-direction: column;
                                                gap: 10px
                                            }

                                            .vh-doc {
                                                display: grid;
                                                grid-template-columns: 52px 1fr auto;
                                                gap: 12px;
                                                align-items: center;
                                                background: #fff;
                                                border: 1px solid #eef0f4;
                                                border-radius: 14px;
                                                padding: 12px
                                            }

                                            .vh-doc__icon {
                                                width: 52px;
                                                height: 52px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center
                                            }

                                            .vh-doc__title {
                                                margin: 0 0 6px;
                                                font-size: 16px;
                                                line-height: 1.35
                                            }

                                            .vh-doc__info {
                                                display: flex;
                                                gap: 16px;
                                                color: #556174;
                                                font-size: 13px
                                            }

                                            .vh-doc__actions {
                                                display: flex;
                                                gap: 8px
                                            }

                                            .vh-btn {
                                                display: inline-block;
                                                padding: 8px 12px;
                                                border-radius: 10px;
                                                background: #0e5ec0;
                                                color: #fff;
                                                text-decoration: none;
                                                font-weight: 600
                                            }

                                            .vh-btn:hover {
                                                opacity: .95;
                                                text-decoration: none
                                            }

                                            .vh-btn--ghost {
                                                background: transparent;
                                                color: #0e5ec0;
                                                border: 1px solid #0e5ec0
                                            }

                                            @media (max-width: 640px) {
                                                .vh-doc {
                                                    grid-template-columns: 52px 1fr;
                                                    grid-template-areas: "icon meta" "actions actions"
                                                }

                                                .vh-doc__icon {
                                                    grid-area: icon
                                                }

                                                .vh-doc__meta {
                                                    grid-area: meta
                                                }

                                                .vh-doc__actions {
                                                    grid-area: actions
                                                }
                                            }

                                            /* ===== Hover highlight nhẹ như demo ===== */
                                            .vh-doc:hover {
                                                box-shadow: 0 4px 18px rgba(2, 16, 43, .06);
                                                border-color: #e6ecf4
                                            }

                                            .vh-doc:hover {
                                                background: #ff6a00 !important;
                                                /* nền cam đậm */
                                                border-color: #ff6a00 !important;
                                                /* viền cam đồng bộ */
                                            }

                                            .vh-doc:hover .vh-doc__title a,
                                            .vh-doc:hover .vh-doc__info,
                                            .vh-doc:hover .vh-btn,
                                            .vh-doc:hover .vh-btn--ghost {
                                                color: #fff !important;
                                                /* chữ đổi sang trắng */
                                            }

                                            .vh-doc:hover .vh-btn--ghost {
                                                border-color: #fff !important;
                                                /* viền nút dạng ghost cũng trắng */
                                            }
                                        </style>
                                        <script>
                                            // Quick filter function vhFilterDocs(){ const q = (document.getElementById('vhSearch').value || '').trim().toLowerCase(); document.querySelectorAll('#vhDocs .vh-doc').forEach(item=>{ const t = (item.dataset.title || '').toLowerCase(); item.style.display = t.includes(q) ? '' : 'none'; }); } // Sort by date/title function vhSortDocs(){ const val = document.getElementById('vhSort').value; const wrap = document.getElementById('vhDocs'); const items = Array.from(wrap.querySelectorAll('.vh-doc')); items.sort((a,b)=>{ if(val==='newest'){ return (b.dataset.date||'').localeCompare(a.dataset.date||''); } if(val==='oldest'){ return (a.dataset.date||'').localeCompare(b.dataset.date||''); } if(val==='az'){ return (a.dataset.title||'').localeCompare(b.dataset.title||''); } if(val==='za'){ return (b.dataset.title||'').localeCompare(a.dataset.title||''); } return 0; }); items.forEach(el=>wrap.appendChild(el)); } // Init default sort vhSortDocs(); 
                                        </script>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>



                    <div id="col-364116691" class="col small-12 large-12">
                        <div class="col-inner">


                            <div id="gap-1080008972" class="gap-element clearfix"
                                style="display:block; height:auto;">

                                <style>
                                    #gap-1080008972 {
                                        padding-top: 30px;
                                    }
                                </style>
                            </div>


                            <div class="tabbed-content">
                                <h4 class="uppercase text-left">Mặt bằng sản phẩm nhà thấp tầng phân khu vịnh
                                    ngọc</h4>
                                <ul class="nav nav-outline nav-uppercase nav-size-normal nav-left">
                                    <li class="tab active has-icon"><a href="#tab_biệt-thự-mẫu"><span>Biệt thự
                                                mẫu</span></a></li>
                                    <li class="tab has-icon"><a href="#tab_biệt-thự-song-lập"><span>biệt thự
                                                song lập</span></a></li>
                                    <li class="tab has-icon"><a href="#tab_nhà-liền-kề"><span>nhà liền
                                                kề</span></a></li>
                                </ul>
                                <div class="tab-panels">
                                    <div class="panel active entry-content" id="tab_biệt-thự-mẫu">
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14115"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202410%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"
                                                    alt="" width="2410" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg 2410w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-300x202.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1024x691.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-768x518.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1536x1036.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-2048x1382.jpg 2048w"
                                                    sizes="(max-width: 2410px) 100vw, 2410px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14116"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202378%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"
                                                    alt="" width="2378" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg 2378w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-300x205.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1024x700.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-768x525.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1536x1050.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-mau-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-2048x1400.jpg 2048w"
                                                    sizes="(max-width: 2378px) 100vw, 2378px"></a></p>
                                    </div>
                                    <div class="panel entry-content" id="tab_biệt-thự-song-lập">
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14117"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202378%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"
                                                    alt="" width="2378" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg 2378w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-300x205.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1024x700.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-768x525.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1536x1050.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-2048x1400.jpg 2048w"
                                                    sizes="(max-width: 2378px) 100vw, 2378px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14124"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202362%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg"
                                                    alt="" width="2362" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg 2362w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-300x207.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-1024x705.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-768x529.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-1536x1057.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-2048x1410.jpg 2048w"
                                                    sizes="(max-width: 2362px) 100vw, 2362px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14121"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202410%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg"
                                                    alt="" width="2410" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg 2410w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-300x202.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-1024x691.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-768x518.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-1536x1036.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-2048x1382.jpg 2048w"
                                                    sizes="(max-width: 2410px) 100vw, 2410px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14119"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202378%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"
                                                    alt="" width="2378" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg 2378w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-300x205.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1024x700.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-768x525.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1536x1050.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-biet-thu-song-lap-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-2048x1400.jpg 2048w"
                                                    sizes="(max-width: 2378px) 100vw, 2378px"></a></p>
                                    </div>
                                    <div class="panel entry-content" id="tab_nhà-liền-kề">
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14125"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202378%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg"
                                                    alt="" width="2378" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1.jpg 2378w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-300x205.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1024x700.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-768x525.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-1536x1050.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-1-2048x1400.jpg 2048w"
                                                    sizes="(max-width: 2378px) 100vw, 2378px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14129"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202362%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg"
                                                    alt="" width="2362" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4.jpg 2362w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-300x207.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-1024x705.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-768x529.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-1536x1057.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-4-2048x1410.jpg 2048w"
                                                    sizes="(max-width: 2362px) 100vw, 2362px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14127"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202410%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg"
                                                    alt="" width="2410" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3.jpg 2410w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-300x202.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-1024x691.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-768x518.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-1536x1036.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-3-2048x1382.jpg 2048w"
                                                    sizes="(max-width: 2410px) 100vw, 2410px"></a></p>
                                        <p><a
                                                href="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"><img
                                                    decoding="async"
                                                    class="lazy-load aligncenter size-full wp-image-14126"
                                                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202354%201626%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg"
                                                    alt="" width="2354" height="1626" srcset=""
                                                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2.jpg 2354w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-300x207.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1024x707.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-768x530.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-1536x1061.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/10/mat-bang-lien-ke-khu-vinh-ngoc-vinhomes-green-paradise-can-gio-2-2048x1415.jpg 2048w"
                                                    sizes="(max-width: 2354px) 100vw, 2354px"></a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div id="col-686582663" class="col small-12 large-12">
                        <div class="col-inner">


                            <div id="gap-53093888" class="gap-element clearfix"
                                style="display:block; height:auto;">

                                <style>
                                    #gap-53093888 {
                                        padding-top: 30px;
                                    }
                                </style>
                            </div>

                            <h3><span style="color: #ffd085; font-size: 130%;">Đa dạng loại hình sản phẩm tại
                                    Vinhomes Green Paradise Cần Giờ</span></h3>
                            <p>Với tổng quy mô 2.870ha, Vinhomes Green Paradise Cần Giờ được định hình là một
                                đại đô thị nghỉ dưỡng – sinh thái đẳng cấp quốc tế, mang đến cho cư dân và nhà
                                đầu tư danh mục sản phẩm bất động sản vô cùng phong phú. Sự đa dạng này không
                                chỉ đáp ứng nhu cầu ở thực mà còn mở ra cơ hội khai thác kinh doanh và đầu tư
                                sinh lời bền vững.</p>
                        </div>
                    </div>



                    <div id="col-1995406272" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_675304930">
                                <div class="img-inner dark">
                                    <img decoding="async" width="1440" height="810"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201440%20810%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5.jpg"
                                        class="lazy-load attachment-original size-original" alt="" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5.jpg 1440w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-768x432.jpg 768w"
                                        sizes="(max-width: 1440px) 100vw, 1440px">
                                </div>

                                <style>
                                    #image_675304930 {
                                        width: 100%;
                                    }
                                </style>
                            </div>

                        </div>
                    </div>



                    <div id="col-486251187" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;">Bộ sưu tập kiến trúc với<strong> hơn 60 mẫu
                                    nhà</strong> ở thấp tầng, biệt thự, thể hiện <strong>8 ngôn ngữ kiến
                                    trúc</strong> khác nhau đa dạng trên thế giới, trong đó có tới <strong>15
                                    mẫu nhà xanh</strong>, truyền tải sứ mệnh xanh – thông minh – sinh thái &
                                tái tạo khác biệt của Siêu đô thị.</p>
                            <ul>
                                <li style="font-weight: 400;" aria-level="1"><b>Biệt thự thấp tầng</b><span
                                        style="font-weight: 400;">: Kiến tạo nên những dãy biệt thự sang trọng,
                                        nằm ven hồ, ven kênh hoặc hướng ra biển, mang lại không gian sống hài
                                        hòa với thiên nhiên, thích hợp cho những chủ nhân yêu thích sự riêng tư
                                        và đẳng cấp.</span><span style="font-weight: 400;"><br>
                                    </span></li>
                                <li style="font-weight: 400;" aria-level="1"><b>Biệt thự nghỉ dưỡng ven biển &
                                        biệt thự golf</b><span style="font-weight: 400;">: Sở hữu vị trí độc
                                        bản, tầm nhìn panorama ra biển Cần Giờ hoặc sân golf 155,2ha, dòng sản
                                        phẩm này hướng đến giới thượng lưu, vừa để an cư vừa là tài sản giá trị
                                        gia tăng theo thời gian.</span><span style="font-weight: 400;"><br>
                                    </span></li>
                                <li style="font-weight: 400;" aria-level="1"><b>Nhà phố liền kề & Shophouse
                                        thương mại</b><span style="font-weight: 400;">: Nằm trên các trục đường
                                        chính và khu vực trung tâm, shophouse được quy hoạch thành dãy phố mua
                                        sắm – ẩm thực sầm uất, tạo nên nhịp sống sôi động, đồng thời mở ra cơ
                                        hội khai thác kinh doanh, cho thuê và đầu tư.</span><span
                                        style="font-weight: 400;"><br>
                                    </span></li>
                                <li style="font-weight: 400;" aria-level="1"><b>Căn hộ cao tầng</b><span
                                        style="font-weight: 400;">: Được thiết kế hiện đại, có tầm nhìn thoáng
                                        đãng ra sông nước và hệ sinh thái rừng ngập mặn, dòng sản phẩm này hướng
                                        đến nhóm khách hàng trẻ và gia đình năng động, ưu tiên sự tiện nghi cùng
                                        khả năng kết nối hạ tầng nhanh chóng.</span><span
                                        style="font-weight: 400;"><br>
                                    </span></li>
                                <li style="font-weight: 400;" aria-level="1"><b>Sản phẩm nghỉ dưỡng – du
                                        lịch</b><span style="font-weight: 400;">: Bao gồm condotel, resort mini
                                        và các khu lưu trú cao cấp, đáp ứng nhu cầu nghỉ dưỡng ngày càng gia
                                        tăng của du khách trong và ngoài nước, đồng thời tạo nguồn lợi nhuận ổn
                                        định cho nhà đầu tư.</span><span style="font-weight: 400;"><br>
                                    </span></li>
                            </ul>
                        </div>
                    </div>


                </div>
                <div class="row row-full-width" id="row-628248233">

                    <div id="col-475113338" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="slider-wrapper relative" id="slider-722450763">
                                <div class="slider slider-nav-circle slider-nav-large slider-nav-light slider-style-focus"
                                    data-flickity-options="{
            " cellalign":="" "center" ,="" "imagesloaded" :="" true,="" "lazyload" :="" 1,="" "freescroll" :=""
                                    false,="" "wraparound" :="" "autoplay" :=""
                                    6000,="" "pauseautoplayonhover"="" :="" "prevnextbuttons"
                                    :="" "contain"="" "adaptiveheight"="" "dragthreshold"=""
                                    10,="" "percentposition" :="" "pagedots" :="" "righttoleft" :="" "draggable"
                                    :="" "selectedattraction" :="" 0.1,="" "parallax"="" 0,="" "friction" :=""
                                    0.6="" }"="">

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1948809018">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1168"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201168%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19-300x183.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19-1024x623.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19-768x467.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-19-1536x934.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_1948809018 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_416257688">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1857" height="1108"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201857%201108%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18.jpg 1857w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-300x179.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-1024x611.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-768x458.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-18-1536x916.jpg 1536w"
                                                sizes="(max-width: 1857px) 100vw, 1857px">
                                        </div>

                                        <style>
                                            #image_416257688 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_438192516">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1440" height="810"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201440%20810%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-98.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-98.jpg 1440w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-98-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-98-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-98-768x432.jpg 768w"
                                                sizes="(max-width: 1440px) 100vw, 1440px">
                                        </div>

                                        <style>
                                            #image_438192516 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_241054880">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1173"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201173%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1-300x183.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1-1024x626.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1-768x469.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhomes-can-gio-1-1-1536x938.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_241054880 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1781239948">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1177"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201177%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10-300x184.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10-1024x628.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10-768x471.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-10-1536x942.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_1781239948 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1464846211">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1170"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201170%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-300x183.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-1024x624.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-768x468.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/bo-suu-tap-kien-truc-vinhome-can-gio-11-1536x936.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_1464846211 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_332740878">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1080"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/vinhomes-green-paradise-can-gio-102-1536x864.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_332740878 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                </div>

                                <div class="loading-spin dark large centered"></div>

                            </div>


                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_153971018 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(0, 65, 71);
                }

                #section_153971018 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_153971018 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #chinhsach" data-bullet="true" data-link="#chinhsach"
            data-title="Chính Sách"><a name="chinhsach"></a></span>
        <section class="section" id="section_381085474">
            <div class="bg section-bg fill bg-fill  ">


                <div class="section-bg-overlay absolute fill"></div>


            </div>



            <div class="section-content relative">

                <div class="row" id="row-214005440">

                    <div id="col-1084825462" class="col small-12 large-12">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;">CHÍNH
                                    SÁCH BÁN HÀNG VINHOMES GREEN PARADISE</span></h2>
                            <p><span style="color: #095c63;"><strong>Phương án thanh toán sớm:</strong> Chiết
                                    khấu dự kiến tới <span
                                        style="font-size: 110%;"><strong>7,5%</strong></span></span></p>
                            <p><span style="color: #095c63;"><strong>Phương án vay linh hoạt</strong></span></p>
                            <ul>
                                <li><span style="color: #095c63;">Vay <span
                                            style="font-size: 110%;"><strong>70%</strong></span> hoặc <span
                                            style="font-size: 110%;"><strong>hơn 70%</strong></span> tùy nhu cầu
                                        (*)</span></li>
                                <li><span style="color: #095c63;">Nếu khách hàng vay theo gói HTLS 70% thì chi
                                        phí tương ứng cộng thêm từ giá thanh toán theo tiến độ chuẩn như
                                        sau:</span>
                                    <ul>
                                        <li><span style="color: #095c63;">HTLS trong 18 tháng: <span
                                                    style="font-size: 110%;"><strong>+3,5%</strong></span></span>
                                        </li>
                                        <li><span style="color: #095c63;">HTLS trong 24 tháng: <span
                                                    style="font-size: 110%;"><strong>+ 7%</strong></span></span>
                                        </li>
                                        <li><span style="color: #095c63;">HTLS trong 30 tháng: <span
                                                    style="font-size: 110%;"><strong>+
                                                        11,5%</strong></span></span></li>
                                        <li><span style="color: #095c63;">HTLS trong 36 tháng: <span
                                                    style="font-size: 110%;"><strong>+
                                                        17,5%</strong></span></span></li>
                                    </ul>
                                </li>
                            </ul>
                            <p><span style="color: #095c63;"><strong>Ưu đãi chính sách khách hàng thân thiết
                                        (VinClub):</strong> Ưu đãi thêm lên tới <span
                                        style="font-size: 110%;"><strong>0,5%</strong></span> tùy hạng thành
                                    viên</span></p>
                            <p><span style="color: #095c63;"><a style="color: #095c63;"
                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio.jpg"><img
                                            decoding="async"
                                            class="lazy-load aligncenter size-full wp-image-14046"
                                            src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201600%202000%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                            data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio.jpg"
                                            alt="" width="1600" height="2000" srcset=""
                                            data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio.jpg 1600w, https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio-240x300.jpg 240w, https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio-819x1024.jpg 819w, https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio-768x960.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/10/chinh-sach-ban-hang-du-kien-vinhomes-green-paradise-can-gio-1229x1536.jpg 1229w"
                                            sizes="(max-width: 1600px) 100vw, 1600px"></a></span></p>
                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_381085474 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(232, 241, 247);
                }

                #section_381085474 .section-bg-overlay {
                    background-color: rgba(255, 255, 255, 0.5);
                }

                #section_381085474 .section-bg.bg-loaded {
                    background-image: url(images/vinhomes-green-paradise.png);
                }

                #section_381085474 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_381085474 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #thanhtoan" data-bullet="true" data-link="#thanhtoan"
            data-title="Thanh Toán"><a name="thanhtoan"></a></span>
        <section class="section" id="section_1087702012">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-1859888356">

                    <div id="col-651807923" class="col small-12 large-12">
                        <div class="col-inner dark">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;">TIẾN
                                    ĐỘ THANH TOÁN VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                            <p><strong>Sản phẩm giãn xây:</strong></p>
                            <ul>
                                <li>Giá trị Quyền sử dụng đất và thương mại thanh toán trong vòng <strong><span
                                            style="color: #ffd085;">270 ngày</span>.</strong></li>
                                <li>Giá trị xây dựng: Sau 540 ngày mới bắt đầu thanh toán và thanh toán dần
                                    trong vòng từ <span style="color: #ffd085;"><strong>450-720
                                            ngày</strong></span> (tùy khu).</li>
                            </ul>
                            <p><strong>Sản phẩm xây luôn:</strong> Thời gian thanh toán trong vòng <span
                                    style="color: #ffd085;"><strong>450 – 720 ngày</strong></span> (tùy khu).
                            </p>
                            <p><a
                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio.jpg"><img
                                        decoding="async" class="lazy-load aligncenter wp-image-14044"
                                        src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201200%201569%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                        data-src="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio.jpg"
                                        alt="" width="1200" height="1569" srcset=""
                                        data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio.jpg 979w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio-229x300.jpg 229w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio-783x1024.jpg 783w, https://vinhomecangio.vn/wp-content/uploads/2025/10/tien-do-thanh-toan-vinhomes-green-paradise-can-gio-768x1004.jpg 768w"
                                        sizes="(max-width: 1200px) 100vw, 1200px"></a></p>
                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_1087702012 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(0, 65, 71);
                }

                #section_1087702012 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_1087702012 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #phaply" data-bullet="true" data-link="#phaply"
            data-title="Pháp Lý"><a name="phaply"></a></span>
        <section class="section" id="section_1011366116">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-1119198371">

                    <div id="col-76209999" class="col small-12 large-12">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;">PHÁP
                                    LÝ DỰ ÁN VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>
                    </div>



                    <div id="col-20976469" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;"><span
                                    style="font-weight: 400; color: #095c63;">Vinhomes Green Paradise Cần Giờ đã
                                    hoàn thiện pháp lý quan trọng với Bản đồ quy hoạch chi tiết 1/500, được UBND
                                    TP.HCM phê duyệt theo<strong> Quyết định số 340/QĐ-UBND ngày
                                        24/01/2025</strong>. Đây chính là “tấm hộ chiếu” pháp lý cho toàn bộ dự
                                    án, đảm bảo cơ sở triển khai xây dựng, cấp phép, đầu tư và thẩm định ngân
                                    hàng.</span></p>
                            <p style="text-align: justify;"><span style="color: #095c63;"><b>Thông tin chính từ
                                        quy hoạch 1/500</b></span></p>
                            <ul style="text-align: justify;">
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Dự án:</strong> Khu đô
                                        thị du lịch lấn biển Cần Giờ – Vinhomes Green Paradise Cần Giờ</span>
                                </li>
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Quy mô:</strong>
                                        khoảng 2.870 ha, gồm 04 phân khu A, B, C, D-E</span></li>
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Vị trí dự án:</strong>
                                        xã Long Hòa & thị trấn Cần Thạnh, huyện Cần Giờ, TP.HCM</span></li>
                            </ul>
                            <p style="text-align: justify;"><span style="color: #095c63;"><b>Điểm nổi bật của
                                        bản đồ 1/500</b></span></p>
                            <ul style="text-align: justify;">
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Phân định rõ chức năng
                                            từng khu:</strong> nhà ở, biệt thự, căn hộ, shophouse, thương mại,
                                        nghỉ dưỡng, tiện ích cộng đồng.</span></li>
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Thể hiện chi
                                            tiết</strong> ranh giới, trục giao thông, cảnh quan biển và mặt
                                        nước.</span></li>
                                <li style="font-weight: 400;" aria-level="1"><span
                                        style="font-weight: 400; color: #095c63;"><strong>Bố trí hạ tầng đồng
                                            bộ:</strong> giao thông, điện, cấp thoát nước… phục vụ cư dân và du
                                        khách.</span></li>
                            </ul>
                            <p style="text-align: justify;"><span style="font-weight: 400; color: #095c63;">Với
                                    cơ sở pháp lý minh bạch và vững chắc, Vinhomes Cần Giờ khẳng định sự an toàn
                                    cho nhà đầu tư và tính bền vững trong quá trình triển khai.</span></p>
                            <!-- LEGAL PAGE - Vinhomes style (RIGHT COLUMN ONLY) -->
                            <section class="vh-legal">
                                <main class="vh-legal__main">
                                    <div class="vh-docs" id="vhDocs"> <!-- Giữ nguyên các item của bạn -->
                                        <!-- 1 -->

                                        <article class="vh-doc" data-title="01. Công khai thông tin CG-CTC.pdf"
                                            data-date="2023-04-25">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"> <a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/01.-Cong-khai-thong-tin-CG-CTC.pdf"
                                                        target="_blank" rel="noopener">01. Công khai thông tin
                                                        CG-CTC.pdf</a> </h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>3.2
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/01.-Cong-khai-thong-tin-CG-CTC.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/01.-Cong-khai-thong-tin-CG-CTC.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>

                                        <article class="vh-doc" data-title="02. Công khai thông tin CG-NSPN.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/02.-Cong-khai-thong-tin-CG-NSPN.pdf"
                                                        target="_blank" rel="noopener">02. Công khai thông tin
                                                        CG-NSPN.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>1.8
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/02.-Cong-khai-thong-tin-CG-NSPN.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/02.-Cong-khai-thong-tin-CG-NSPN.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="03. Quyết định số 826 PD điều chỉnh chủ trương đầu tư mở rộng dự án.pdf">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/03.-Quyet-dinh-so-826-PD-dieu-chinh-chu-truong-dau-tu-mo-rong-du-an.pdf"
                                                        target="_blank" rel="noopener">03. Quyết định số 826 PD
                                                        điều chỉnh chủ trương đầu tư mở rộng dự án.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>1.9
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/03.-Quyet-dinh-so-826-PD-dieu-chinh-chu-truong-dau-tu-mo-rong-du-an.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/03.-Quyet-dinh-so-826-PD-dieu-chinh-chu-truong-dau-tu-mo-rong-du-an.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>

                                        <article class="vh-doc"
                                            data-title="04. Quyết định 340 về duyệt đồ án quy hoạch 1.500 của 4 phân khu A, B, C và D_E.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/04.-Quyet-dinh-340-ve-duyet-do-an-quy-hoach-1.500-cua-4-phan-khu-A-B-C-va-D_E.pdf"
                                                        target="_blank" rel="noopener">04. Quyết định 340 về
                                                        duyệt đồ án quy hoạch 1.500 của 4 phân khu A, B, C và
                                                        D_E.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>3.8
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/04.-Quyet-dinh-340-ve-duyet-do-an-quy-hoach-1.500-cua-4-phan-khu-A-B-C-va-D_E.pdf"
                                                    download="">Tải về</a> <a 10="" 2025=""
                                                    class="vh-btn vh-btn--ghost" https:="" vinhomecangio.vn=""
                                                    wp-content="" uploads=""
                                                    04.-quyet-dinh-340-ve-duyet-do-an-quy-hoach-1.500-cua-4-phan-khu-a-b-c-va-d_e.pdf"=""
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>

                                        <article class="vh-doc"
                                            data-title="05. Quyết định số 3086 về việc giao đất thực hiện dự án lấn biển Cần Giờ.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/05.-Quyet-dinh-so-3086-ve-viec-giao-dat-thuc-hien-du-an-lan-bien-Can-Gio.pdf"
                                                        target="_blank" rel="noopener">05. Quyết định số 3086 về
                                                        việc giao đất thực hiện dự án lấn biển Cần Giờ.pdf</a>
                                                </h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>4.3
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/05.-Quyet-dinh-so-3086-ve-viec-giao-dat-thuc-hien-du-an-lan-bien-Can-Gio.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/05.-Quyet-dinh-so-3086-ve-viec-giao-dat-thuc-hien-du-an-lan-bien-Can-Gio.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="06. Quyết định số 1424 về việc giao đất điều chỉnh và bổ sung 2294ha.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/06.-Quyet-dinh-so-1424-ve-viec-giao-dat-dieu-chinh-va-bo-sung-2294ha.pdf"
                                                        target="_blank" rel="noopener">06. Quyết định số 1424 về
                                                        việc giao đất điều chỉnh và bổ sung 2294ha.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>10.1
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/06.-Quyet-dinh-so-1424-ve-viec-giao-dat-dieu-chinh-va-bo-sung-2294ha.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/06.-Quyet-dinh-so-1424-ve-viec-giao-dat-dieu-chinh-va-bo-sung-2294ha.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="07. GPXD số 422 hạng mục hạ tầng kỹ thuật Cần Giờ.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/07.-GPXD-so-422-hang-muc-ha-tang-ky-thuat-Can-Gio.pdf"
                                                        target="_blank" rel="noopener">07. GPXD số 422 hạng mục
                                                        hạ tầng kỹ thuật Cần Giờ.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>15.2
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/07.-GPXD-so-422-hang-muc-ha-tang-ky-thuat-Can-Gio.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/07.-GPXD-so-422-hang-muc-ha-tang-ky-thuat-Can-Gio.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="08. GPXD số 08 hạng mục lấn biển (san nền, kè).pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/08.-GPXD-so-08-hang-muc-lan-bien-san-nen-ke.pdf"
                                                        target="_blank" rel="noopener">08. GPXD số 08 hạng mục
                                                        lấn biển (san nền, kè).pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>100.8
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/08.-GPXD-so-08-hang-muc-lan-bien-san-nen-ke.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/08.-GPXD-so-08-hang-muc-lan-bien-san-nen-ke.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="09. GPXD số 152 hệ thống công trình lấn biển và hạ tầng kỹ thuật.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/09.-GPXD-so-152-he-thong-cong-trinh-lan-bien-va-ha-tang-ky-thuat.pdf"
                                                        target="_blank" rel="noopener">09. GPXD số 152 hệ thống
                                                        công trình lấn biển và hạ tầng kỹ thuật.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>19
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/09.-GPXD-so-152-he-thong-cong-trinh-lan-bien-va-ha-tang-ky-thuat.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/09.-GPXD-so-152-he-thong-cong-trinh-lan-bien-va-ha-tang-ky-thuat.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>


                                        <article class="vh-doc"
                                            data-title="10. Quyết định số 1868 chấp thuận điều chỉnh nhà đầu tư cho Công ty TNHH Capitaland Tower.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/10.-Quyet-dinh-so-1868-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-TNHH-Capitaland-Tower.pdf"
                                                        target="_blank" rel="noopener">10. Quyết định số 1868
                                                        chấp thuận điều chỉnh nhà đầu tư cho Công ty TNHH
                                                        Capitaland Tower.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>18
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/10.-Quyet-dinh-so-1868-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-TNHH-Capitaland-Tower.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/10.-Quyet-dinh-so-1868-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-TNHH-Capitaland-Tower.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>

                                        <article class="vh-doc"
                                            data-title="11. Quyết định số 1866 chấp thuận điều chỉnh nhà đầu tư cho Công ty Ngôi Sao Phương Nam.pdf"
                                            data-date="2024-08-12">
                                            <div class="vh-doc__icon" aria-hidden="true"> <svg
                                                    viewBox="0 0 48 60" width="42" height="52">
                                                    <path
                                                        d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z"
                                                        fill="#e74c3c"></path>
                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                    <text x="10" y="48" font-size="14" fill="#fff"
                                                        font-family="Arial, sans-serif">PDF</text>
                                                </svg> </div>
                                            <div class="vh-doc__meta">
                                                <h3 class="vh-doc__title"><a
                                                        href="https://vinhomecangio.vn/wp-content/uploads/2025/10/11.-Quyet-dinh-so-1866-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-Ngoi-Sao-Phuong-Nam.pdf"
                                                        target="_blank" rel="noopener">11. Quyết định số 1866
                                                        chấp thuận điều chỉnh nhà đầu tư cho Công ty Ngôi Sao
                                                        Phương Nam.pdf</a></h3>
                                                <div class="vh-doc__info"><span>Cập nhật ngày:
                                                        <b>27/09/2025</b></span><span>Kích thước: <b>28
                                                            MB</b></span></div>
                                            </div>
                                            <div class="vh-doc__actions"> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/11.-Quyet-dinh-so-1866-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-Ngoi-Sao-Phuong-Nam.pdf"
                                                    download="">Tải về</a> <a class="vh-btn vh-btn--ghost"
                                                    href="https://vinhomecangio.vn/wp-content/uploads/2025/10/11.-Quyet-dinh-so-1866-chap-thuan-dieu-chinh-nha-dau-tu-cho-Cong-ty-Ngoi-Sao-Phuong-Nam.pdf"
                                                    target="_blank" rel="noopener">Xem</a> </div>
                                        </article>

                                        <!-- (3…8) các mục khác giữ nguyên giống bạn dán -->


                                    </div>
                                </main>
                            </section>
                            <style>
                                /* ===== Base (đổi về 1 cột và/hoặc ẩn aside nếu muốn) ===== */
                                .vh-legal {
                                    display: grid;
                                    grid-template-columns: 1fr;
                                    max-width: 1200px;
                                    margin: 0 auto;
                                    box-sizing: border-box;
                                    font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif
                                }

                                .vh-legal * {
                                    box-sizing: border-box
                                }

                                .vh-legal a {
                                    color: #0b5cab;
                                    text-decoration: none
                                }

                                .vh-legal a:hover {
                                    text-decoration: underline
                                }

                                /* Nếu không cần logo ở aside, bỏ comment dòng dưới để ẩn hoàn toàn cột trái .vh-legal__aside{display:none} */
                                .vh-legal__main {
                                    min-width: 0
                                }

                                .vh-legal__header {
                                    margin-bottom: 16px
                                }

                                .vh-badge {
                                    display: inline-block;
                                    background: #0052cc;
                                    color: #fff;
                                    padding: 6px 10px;
                                    border-radius: 999px;
                                    font-weight: 600;
                                    font-size: 13px;
                                    letter-spacing: .3px
                                }

                                .vh-subtitle {
                                    margin: .35rem 0 0;
                                    font-size: 24px;
                                    font-weight: 700;
                                    color: #0b1f33
                                }

                                .vh-legal__tools {
                                    display: flex;
                                    gap: 10px;
                                    margin-top: 14px
                                }

                                .vh-legal__tools input[type=search] {
                                    flex: 1;
                                    padding: 10px 12px;
                                    border: 1px solid #e5e7eb;
                                    border-radius: 10px;
                                    outline: none
                                }

                                .vh-legal__tools select {
                                    padding: 10px 12px;
                                    border: 1px solid #e5e7eb;
                                    border-radius: 10px;
                                    background: #fff;
                                    cursor: pointer
                                }

                                @media (max-width: 640px) {
                                    .vh-legal__tools {
                                        flex-direction: column
                                    }
                                }

                                /* ===== Docs list ===== */
                                .vh-docs {
                                    display: flex;
                                    flex-direction: column;
                                    gap: 10px
                                }

                                .vh-doc {
                                    display: grid;
                                    grid-template-columns: 52px 1fr auto;
                                    gap: 12px;
                                    align-items: center;
                                    background: #fff;
                                    border: 1px solid #eef0f4;
                                    border-radius: 14px;
                                    padding: 12px
                                }

                                .vh-doc__icon {
                                    width: 52px;
                                    height: 52px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center
                                }

                                .vh-doc__title {
                                    margin: 0 0 6px;
                                    font-size: 16px;
                                    line-height: 1.35
                                }

                                .vh-doc__info {
                                    display: flex;
                                    gap: 16px;
                                    color: #556174;
                                    font-size: 13px
                                }

                                .vh-doc__actions {
                                    display: flex;
                                    gap: 8px
                                }

                                .vh-btn {
                                    display: inline-block;
                                    padding: 8px 12px;
                                    border-radius: 10px;
                                    background: #0e5ec0;
                                    color: #fff;
                                    text-decoration: none;
                                    font-weight: 600
                                }

                                .vh-btn:hover {
                                    opacity: .95;
                                    text-decoration: none
                                }

                                .vh-btn--ghost {
                                    background: transparent;
                                    color: #0e5ec0;
                                    border: 1px solid #0e5ec0
                                }

                                @media (max-width: 640px) {
                                    .vh-doc {
                                        grid-template-columns: 52px 1fr;
                                        grid-template-areas: "icon meta" "actions actions"
                                    }

                                    .vh-doc__icon {
                                        grid-area: icon
                                    }

                                    .vh-doc__meta {
                                        grid-area: meta
                                    }

                                    .vh-doc__actions {
                                        grid-area: actions
                                    }
                                }

                                /* ===== Hover highlight nhẹ như demo ===== */
                                .vh-doc:hover {
                                    box-shadow: 0 4px 18px rgba(2, 16, 43, .06);
                                    border-color: #e6ecf4
                                }

                                .vh-doc:hover {
                                    background: #ff6a00 !important;
                                    /* nền cam đậm */
                                    border-color: #ff6a00 !important;
                                    /* viền cam đồng bộ */
                                }

                                .vh-doc:hover .vh-doc__title a,
                                .vh-doc:hover .vh-doc__info,
                                .vh-doc:hover .vh-btn,
                                .vh-doc:hover .vh-btn--ghost {
                                    color: #fff !important;
                                    /* chữ đổi sang trắng */
                                }

                                .vh-doc:hover .vh-btn--ghost {
                                    border-color: #fff !important;
                                    /* viền nút dạng ghost cũng trắng */
                                }
                            </style>
                            <script>
                                // Quick filter function vhFilterDocs(){ const q = (document.getElementById('vhSearch').value || '').trim().toLowerCase(); document.querySelectorAll('#vhDocs .vh-doc').forEach(item=>{ const t = (item.dataset.title || '').toLowerCase(); item.style.display = t.includes(q) ? '' : 'none'; }); } // Sort by date/title function vhSortDocs(){ const val = document.getElementById('vhSort').value; const wrap = document.getElementById('vhDocs'); const items = Array.from(wrap.querySelectorAll('.vh-doc')); items.sort((a,b)=>{ if(val==='newest'){ return (b.dataset.date||'').localeCompare(a.dataset.date||''); } if(val==='oldest'){ return (a.dataset.date||'').localeCompare(b.dataset.date||''); } if(val==='az'){ return (a.dataset.title||'').localeCompare(b.dataset.title||''); } if(val==='za'){ return (b.dataset.title||'').localeCompare(a.dataset.title||''); } return 0; }); items.forEach(el=>wrap.appendChild(el)); } // Init default sort vhSortDocs(); 
                            </script>
                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_1011366116 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(225, 242, 255);
                }

                #section_1011366116 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_1011366116 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #thanhtoan" data-bullet="true" data-link="#thanhtoan"
            data-title="Thanh Toán"><a name="thanhtoan"></a></span>
        <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1358376832">
            <div class="img-inner image-cover dark" style="padding-top:56.25%;">
                <img decoding="async" width="1067" height="600"
                    src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201067%20600%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                    data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1.jpg"
                    class="lazy-load attachment-original size-original" alt="" srcset=""
                    data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1.jpg 1067w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-vinhomes-green-paradise-can-gio-5-1-768x432.jpg 768w"
                    sizes="(max-width: 1067px) 100vw, 1067px">
            </div>

            <style>
                #image_1358376832 {
                    width: 100%;
                }
            </style>
        </div>

        <span class="scroll-to" data-label="Scroll to: #chudautu" data-bullet="true" data-link="#chudautu"
            data-title="Chủ Đầu Tư"><a name="chudautu"></a></span>
        <section class="section" id="section_2016834027">
            <div class="bg section-bg fill bg-fill  bg-loaded">





            </div>



            <div class="section-content relative">

                <div class="row" id="row-1371647831">

                    <div id="col-597884489" class="col small-12 large-12" data-animate="fadeInUp">
                        <div class="col-inner">


                            <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;">SƠ
                                    LƯỢC VỀ CHỦ ĐẦU TƯ DỰ ÁN VINHOMES GREEN PARADISE CẦN GIỜ</span></h2>
                        </div>
                    </div>



                    <div id="col-1826788083" class="col small-12 large-12">
                        <div class="col-inner">


                            <p style="text-align: justify;"><span style="color: #095c63;">Chủ đầu tư của dự án
                                    Vinhomes Green Paradise Cần Giờ chính là tập đoàn Vingroup, đây là một trong
                                    những tập đoàn kinh tế tư nhân lớn nhất Châu Á, với 3 lĩnh vực kinh doanh
                                    cốt lõi đó là: Công nghệ, công nghiệp và thương mại dịch vụ.</span></p>
                            <p style="text-align: justify;"><span style="color: #095c63;">Tiền thân của Vingroup
                                    là một tập đoàn được thành lập từ năm 1993 tại Ucraina với tên gọi
                                    Technocom, năm 2000 tập đoàn này trở về Việt Nam, phát triển mạnh mẽ trong
                                    lĩnh vực BĐS và du lịch với 2 thương hiệu Vincom và Vinpearl đến năm 2012
                                    thì chính thức xác nhập và trở thành Vingroup.</span></p>
                            <p style="text-align: justify;"><span style="color: #095c63;">Với đội ngủ nhân sự
                                    vững mạnh, giàu kinh nghiệm và nhiệt huyết trong công việc Vingroup đã không
                                    ngừng cố gắng đưa tập đoàn gặt hái được nhiều thành công trong khu vực, góp
                                    phần mang đến những sản phẩm chất lượng đạt tiêu chuẩn quốc tế đến với đời
                                    sống cư dân.</span></p>
                        </div>
                    </div>



                    <div id="col-443152969" class="col small-12 large-12">
                        <div class="col-inner">


                            <div class="slider-wrapper relative" id="slider-1831365734">
                                <div class="slider slider-nav-circle slider-nav-large slider-nav-dark slider-style-focus"
                                    data-flickity-options="{
            " cellalign":="" "center" ,="" "imagesloaded" :="" true,="" "lazyload" :="" 1,="" "freescroll" :=""
                                    false,="" "wraparound" :="" "autoplay" :=""
                                    6000,="" "pauseautoplayonhover"="" :="" "prevnextbuttons"
                                    :="" "contain"="" "adaptiveheight"="" "dragthreshold"=""
                                    10,="" "percentposition" :="" "pagedots" :="" "righttoleft" :="" "draggable"
                                    :="" "selectedattraction" :="" 0.1,="" "parallax"="" 0,="" "friction" :=""
                                    0.6="" }"="">

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_831735041">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="1920" height="1080"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201920%201080%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1.jpg 1920w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1-300x169.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1-1024x576.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1-768x432.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-1-1536x864.jpg 1536w"
                                                sizes="(max-width: 1920px) 100vw, 1920px">
                                        </div>

                                        <style>
                                            #image_831735041 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1409055778">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="2200" height="1227"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202200%201227%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2.jpg 2200w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2-300x167.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2-1024x571.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2-768x428.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2-1536x857.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/09/du-an-chu-dau-tu-vingroup-2-2048x1142.jpg 2048w"
                                                sizes="(max-width: 2200px) 100vw, 2200px">
                                        </div>

                                        <style>
                                            #image_1409055778 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_2106984701">
                                        <div class="img-inner dark">
                                            <img decoding="async" width="2560" height="1280"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202560%201280%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3.jpg"
                                                class="lazy-load attachment-original size-original" alt=""
                                                srcset=""
                                                data-srcset="https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3.jpg 2560w, https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3-300x150.jpg 300w, https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3-1024x512.jpg 1024w, https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3-768x384.jpg 768w, https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3-1536x768.jpg 1536w, https://vinhomecangio.vn/wp-content/uploads/2025/12/du-an-chu-dau-tu-vingroup-3-2048x1024.jpg 2048w"
                                                sizes="(max-width: 2560px) 100vw, 2560px">
                                        </div>

                                        <style>
                                            #image_2106984701 {
                                                width: 100%;
                                            }
                                        </style>
                                    </div>

                                </div>

                                <div class="loading-spin dark large centered"></div>

                            </div>


                        </div>
                    </div>


                </div>
                <div class="row" id="row-74669897">

                    <div id="col-1864281906" class="col medium-4 small-12 large-4">
                        <div class="col-inner">


                        </div>
                    </div>



                    <div id="col-865766891" class="col medium-4 small-12 large-4">
                        <div class="col-inner">


                            <style>
                                .promo-strip {
                                    position: sticky;
                                    top: 0;
                                    width: 100%;
                                    background: #fff;
                                    border-bottom: 4px solid #f3e7d6;
                                    padding: 14px 10px;
                                    text-align: center;
                                    z-index: 9999;
                                    font-family: Arial, Helvetica, sans-serif;
                                    ;
                                    font-size: 30px;
                                    color: #e32020;
                                    line-height: 1.2
                                }

                                .promo-strip .key {
                                    display: none;
                                    color: #0a7c2f
                                }
                            </style>

                            <div id="mg-strip" class="promo-strip" style="display:none">
                                <span id="mg-label">Mã Giảm Giá: </span>
                                <span id="mg-time">00:00</span>
                                <span id="mg-key" class="key">x9314kemyzhmsmd</span>
                            </div>

                            <script>
                                (function() {
                                    // ---- Nhận diện đến từ Google (nới lỏng) + debug ----
                                    var ref = document.referrer || "";
                                    var url = new URL(window.location.href);
                                    var hasUtmGoogle = (url.searchParams.get('utm_source') || '').toLowerCase() === 'google';
                                    var hasGclid = url.searchParams.has('gclid');
                                    var hasSi = url.searchParams.has('si'); // param hay có khi click từ Google
                                    var debugForce = url.searchParams.get('debug_timer') === '1';

                                    var fromGoogle = /google\./i.test(ref) || hasUtmGoogle || hasGclid || hasSi;

                                    if (!(fromGoogle || debugForce)) return;

                                    var strip = document.getElementById("mg-strip");
                                    var label = document.getElementById("mg-label");
                                    var tEl = document.getElementById("mg-time");
                                    var keyEl = document.getElementById("mg-key");

                                    // Random 50–90 giây
                                    var total = Math.floor(Math.random() * 41) + 50; // 50..90
                                    var remain = total;

                                    function fmt(sec) {
                                        var m = Math.floor(sec / 60),
                                            s = sec % 60;
                                        return (m < 10 ? "0" : "") + m + ":" + (s < 10 ? "0" : "") + s;
                                    }

                                    strip.style.display = "block";
                                    tEl.textContent = fmt(remain);

                                    var timerId = null;
                                    var lastTick = Date.now();

                                    function tick() {
                                        var now = Date.now();
                                        var d = Math.floor((now - lastTick) / 1000);
                                        if (d >= 1) {
                                            remain = Math.max(0, remain - d);
                                            lastTick = now;
                                            tEl.textContent = fmt(remain);
                                            if (remain <= 0) {
                                                stop();
                                                tEl.style.display = "none";
                                                label.textContent = "Key: ";
                                                keyEl.style.display = "inline";
                                            }
                                        }
                                    }

                                    function start() {
                                        if (timerId) return;
                                        lastTick = Date.now();
                                        timerId = setInterval(tick, 300);
                                    }

                                    function stop() {
                                        if (!timerId) return;
                                        clearInterval(timerId);
                                        timerId = null;
                                    }

                                    // Pause khi rời tab, resume khi quay lại
                                    document.addEventListener("visibilitychange", function() {
                                        if (document.visibilityState === "hidden") stop();
                                        else start();
                                    });

                                    if (document.visibilityState !== "hidden") start();
                                })();
                            </script>

                        </div>
                    </div>



                    <div id="col-681217485" class="col medium-4 small-12 large-4">
                        <div class="col-inner">


                        </div>
                    </div>


                </div>
            </div>


            <style>
                #section_2016834027 {
                    padding-top: 45px;
                    padding-bottom: 45px;
                    background-color: rgb(225, 242, 255);
                }

                #section_2016834027 .ux-shape-divider--top svg {
                    height: 150px;
                    --divider-top-width: 100%;
                }

                #section_2016834027 .ux-shape-divider--bottom svg {
                    height: 150px;
                    --divider-width: 100%;
                }
            </style>
        </section>

        <span class="scroll-to" data-label="Scroll to: #lienhe" data-bullet="true" data-link="#lienhe"
            data-title="Liên Hệ"><a name="lienhe"></a></span>

    </div>



</main>

<?php
get_footer();
