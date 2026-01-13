<?php
$content = get_field('content');
$mo_ta_them = get_field('mo_tả_them');
$img_1_id = get_field('img_1');
$img_2_id = get_field('img_2');

$img_1_url = $img_1_id ? wp_get_attachment_image_url($img_1_id, 'full') : '';
$img_2_url = $img_2_id ? wp_get_attachment_image_url($img_2_id, 'full') : '';
?>
<span class="scroll-to" data-label="Scroll to: #gioithieu" data-bullet="true" data-link="#gioithieu"
    data-title="Giới Thiệu"><a name="gioithieu"></a></span>
<section class="section" id="section_584141174">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row" id="row-888633072">

            <div id="col-2038604508" class="col small-12 large-12" data-animate="fadeInUp">
                <div class="col-inner" style="color: #095c63;">
                    <?php echo $content; ?>
                </div>
            </div>



            <div id="col-1283603414" class="col small-12 large-12">
                <div class="col-inner">


                    <div class="img has-hover x md-x lg-x y md-y lg-y" id="image_632550965">
                        <div class="img-inner dark">
                            <img decoding="async" width="1024" height="215"
                                src="<?php echo esc_url($img_1_url); ?>"
                                data-src="<?php echo esc_url($img_1_url); ?>"
                                class="lazy-load attachment-original size-original" alt="Vinhomes Green Paradise Cần Giờ - Hình ảnh giới thiệu 1" srcset=""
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
                                src="<?php echo esc_url($img_2_url); ?>"
                                data-src="<?php echo esc_url($img_2_url); ?>"
                                class="lazy-load attachment-original size-original" alt="Vinhomes Green Paradise Cần Giờ - Hình ảnh giới thiệu 2" srcset=""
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


                    <p><span style="color: #095c63;"><?php echo nl2br(esc_html($mo_ta_them)); ?></span></p>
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