<?php
$title = get_field('title');
$img_id = get_field('img');
$img_url = $img_id ? wp_get_attachment_image_url($img_id, 'full') : '';
$list_phan_khu = get_field('list_phan_khu');
$img_full_id = get_field('img_full');
$img_full_url = $img_full_id ? wp_get_attachment_image_url($img_full_id, 'full') : '';
?>
<section class="section dark" id="section_557897091">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row row-full-width" id="row-2034333227">

            <div id="col-507053343" class="col small-12 large-12">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;"><?php echo esc_html($title); ?></span></h2>
                    <figure id="attachment_13852" aria-describedby="caption-attachment-13852"
                        style="width: 2560px" class="wp-caption aligncenter"><a
                            href="<?php echo esc_url($img_url); ?>"><img
                                decoding="async" class="lazy-load size-full wp-image-13852"
                                src="<?php echo esc_url($img_url); ?>"
                                data-src="<?php echo esc_url($img_url); ?>"
                                alt="" width="2560" height="1530" srcset=""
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
                            <div id="button-vinh-ngoc" class="image-button active" data-target="vinh-ngoc">
                                <img class="lazy-load" decoding="async"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[0]['img_button'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[0]['img_button'] ?? 0, 'full')); ?>"
                                    alt="Vịnh Ngọc">
                            </div>
                            <div id="button-vinh-tien" class="image-button" data-target="vinh-tien">
                                <img class="lazy-load" decoding="async"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[1]['img_button'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[1]['img_button'] ?? 0, 'full')); ?>"
                                    alt="Vịnh Tiên">
                            </div>
                            <div id="button-mui-danh-vong" class="image-button" data-target="mui-danh-vong">
                                <img class="lazy-load" decoding="async"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[2]['img_button'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[2]['img_button'] ?? 0, 'full')); ?>"
                                    alt="Mũi Danh Vọng">
                            </div>
                            <div id="button-dao-mat-troi" class="image-button" data-target="dao-mat-troi">
                                <img class="lazy-load" decoding="async"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[3]['img_button'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[3]['img_button'] ?? 0, 'full')); ?>"
                                    alt="Đảo Mặt Trời">
                            </div>
                        </div>
                        <p><!-- KHỐI ẢNH (id trùng data-target) --></p>
                        <?php if ($list_phan_khu) : ?>
                            <div id="vinh-ngoc" class="switcher-map-image active">
                                <img decoding="async" class="lazy-load size-full wp-image-34019"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[0]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[0]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    alt="" width="1024" height="725">
                            </div>
                            <div id="dao-mat-troi" class="switcher-map-image">
                                <img decoding="async" class="lazy-load size-full wp-image-34020"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[3]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[3]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    alt="" width="1024" height="725">
                            </div>
                            <div id="mui-danh-vong" class="switcher-map-image">
                                <img decoding="async" class="lazy-load size-full wp-image-34021"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[2]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[2]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    alt="" width="1024" height="725">
                            </div>
                            <div id="vinh-tien" class="switcher-map-image">
                                <img decoding="async" class="lazy-load size-full wp-image-34022"
                                    src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[1]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    data-src="<?php echo esc_url(wp_get_attachment_image_url($list_phan_khu[1]['img_phan_khu'] ?? 0, 'full')); ?>"
                                    alt="" width="2560" height="1811">
                            </div>
                        <?php endif; ?>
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
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13596"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-1.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13597"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-2.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13598"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-3.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13599"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-4.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13600"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-5.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
                                                decoding="async"
                                                class="lazy-load aligncenter size-full wp-image-13601"
                                                src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%20804%2056%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E"
                                                data-src="https://vinhomecangio.vn//wp-content/uploads/2025/10/loai-duong-vinhomes-green-paradise-6.png"
                                                alt="" width="804" height="56"></a> <a
                                            href="#"><img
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
            background-image: url(<?php echo esc_url($img_full_url); ?>);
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



<script type="text/javascript" id="map-switcher-js-js-after">
    document.querySelectorAll(".map-switcher-wrap").forEach(function(root) {
        var buttons = root.querySelectorAll(".image-button");

        function activate(targetId, btn) {
            root.querySelectorAll(".image-button").forEach(function(b) {
                b.classList.remove("active");
            });
            if (btn) btn.classList.add("active");
            root.querySelectorAll(".switcher-map-image").forEach(function(im) {
                im.classList.remove("active");
            });
            var show = root.querySelector("#" + targetId);
            if (show) show.classList.add("active");
            if (history && history.replaceState) {
                history.replaceState(null, "", location.pathname + location.search + "#" + targetId);
            }
        }
        buttons.forEach(function(btn) {
            btn.addEventListener("click", function(e) {
                e.preventDefault();
                var targetId = btn.getAttribute("data-target") || (btn.id || "").replace("button-", "");
                if (targetId) activate(targetId, btn);
            });
        });
        var hash = (location.hash || "").replace("#", "");
        if (hash) {
            var found = root.querySelector('.image-button[data-target="' + hash + '"], #button-' + hash);
            if (found) found.click();
        }
    });

    /* ]]> */
</script>