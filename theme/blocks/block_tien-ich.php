<?php
$title = get_field('title');
$content = get_field('content');
$list_content = get_field('list_content');
?>
<span class="scroll-to" data-label="Scroll to: #tienich" data-bullet="true" data-link="#tienich"
    data-title="Tiện Ích"><a name="tienich"></a></span>
<section class="section" id="section_367780767">
    <div class="bg section-bg fill bg-fill  bg-loaded">
    </div>
    <div class="section-content relative">

        <div class="row" id="row-572890872">

            <div id="col-1911968858" class="col small-12 large-12">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;"><?php echo esc_html($title); ?></span></h2>
                </div>
            </div>



            <div id="col-1904818359" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content; ?>

                </div>
            </div>


        </div>
        <div class="row row-full-width" id="row-1540722465">

            <div id="col-235866498" class="col small-12 large-12">
                <div class="col-inner">


                    <div class="slider-wrapper relative" id="slider-1088464546">
                        <div class="slider slider-nav-circle slider-nav-large slider-nav-dark slider-nav-outside slider-style-normal"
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

                            <?php if ($list_content) :
                                // Chia mảng ảnh thành các nhóm 4 ảnh (mỗi slide)
                                $chunks = array_chunk($list_content, 4);
                                foreach ($chunks as $chunk) :
                            ?>
                                    <div class="row row-full-width row-dashed">
                                        <?php foreach ($chunk as $item) :
                                            $img_url = wp_get_attachment_image_url($item['img'], 'full');
                                        ?>
                                            <div class="col medium-6 small-12 large-6">
                                                <div class="col-inner">
                                                    <div class="img has-hover x md-x lg-x y md-y lg-y" style="width: 100%;">
                                                        <div class="img-inner image-cover dark" style="padding-top:56.25%;">
                                                            <img decoding="async"
                                                                src="<?php echo esc_url($img_url); ?>"
                                                                data-src="<?php echo esc_url($img_url); ?>"
                                                                class="lazy-load attachment-original size-original" alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                            <?php endforeach;
                            endif; ?>

                        </div>

                        <div class="loading-spin dark large centered"></div>

                    </div>


                </div>
            </div>

        </div><!-- end row-1540722465 -->
    </div><!-- end section-content -->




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