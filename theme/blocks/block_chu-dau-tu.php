<?php
$title = get_field('title');
$content = get_field('content');
$list_img = get_field('list_img');
?>
<span id="chu-dau-tu" class="scroll-to" data-label="Scroll to: #chudautu" data-bullet="true" data-link="#chudautu"
    data-title="Chủ Đầu Tư"><a name="chudautu"></a></span>
<section class="section" id="section_2016834027">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row" id="row-1371647831">

            <div id="col-597884489" class="col small-12 large-12" data-animate="fadeInUp">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63; font-weight:600"><?php echo esc_html($title); ?></span></h2>
                </div>
            </div>



            <div id="col-1826788083" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content; ?>
                </div>
            </div>



            <div id="col-443152969" class="col small-12 large-12">
                <div class="col-inner">


                    <div class="slider-wrapper relative" id="slider-1831365734">
                        <div class="slider slider-nav-circle slider-nav-large slider-nav-dark slider-style-focus"
                            data-flickity-options='{
                                                "cellAlign": "center",
                                                "imagesLoaded": true,
                                                "lazyLoad": 1,
                                                "freeScroll": false,
                                                "wrapAround": true,
                                                "autoPlay": 6000,
                                                "pauseAutoPlayOnHover": true,
                                                "prevNextButtons": true,
                                                "contain": true,
                                                "adaptiveHeight": true,
                                                "dragThreshold": 10,
                                                "percentPosition": true,
                                                "pageDots": true,
                                                "rightToLeft": false,
                                                "draggable": true,
                                                "selectedAttraction": 0.1,
                                                "parallax": 0,
                                                "friction": 0.6
                                            }'>

                            <?php if ($list_img) :
                                foreach ($list_img as $item) :
                                    $img_url = wp_get_attachment_image_url($item['img'], 'full');
                            ?>
                                    <div class="img has-hover x md-x lg-x y md-y lg-y" style="width: 100%;">
                                        <div class="img-inner dark">
                                            <img decoding="async"
                                                src="<?php echo esc_url($img_url); ?>"
                                                data-src="<?php echo esc_url($img_url); ?>"
                                                class="lazy-load attachment-original size-original" alt="">
                                        </div>
                                    </div>
                            <?php endforeach;
                            endif; ?>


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