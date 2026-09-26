<?php
$title = get_field('title');
$img_banner_id = get_field('img_banner');
$img_banner_url = $img_banner_id ? wp_get_attachment_image_url($img_banner_id, 'full') : '';
$list_bang_gia = get_field('list_bang_gia');
?>
<span class="scroll-to" data-label="Scroll to: #banggia" data-bullet="true" data-link="#banggia"
    data-title="Bảng Giá"><a name="banggia"></a></span>
<section class="section show-for-medium" id="section_407349996">
    <div class="bg section-bg fill bg-fill  bg-loaded">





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
                            style="color: #095c63; font-size: 200%;"><strong><?php echo esc_html($title); ?></strong></span></p>
                </div>
            </div>


        </div>
        <div class="row row-full-width" id="row-1493719654">

            <?php if ($list_bang_gia) : ?>
                <?php foreach ($list_bang_gia as $item) :
                    $item_img_url = wp_get_attachment_image_url($item['img'], 'full');
                ?>
                    <div class="col medium-4 small-12 large-4" data-animate="fadeInLeft">
                        <div class="col-inner">
                            <div class="img has-hover x md-x lg-x y md-y lg-y" style="width: 100%;">
                                <div class="img-inner image-cover dark" style="padding-top:75%;">
                                    <img decoding="async" width="1920" height="1080"
                                        src="<?php echo esc_url($item_img_url); ?>"
                                        data-src="<?php echo esc_url($item_img_url); ?>"
                                        class="lazy-load attachment-original size-original" alt=""
                                        sizes="(max-width: 1920px) 100vw, 1920px">
                                </div>
                            </div>

                            <div class="gap-element clearfix" style="display:block; height:auto; padding-top: 15px;"></div>

                            <p style="text-align: center;"><span style="font-size: 180%; color: #095c63;"><strong><?php echo esc_html($item['title']); ?></strong></span></p>

                            <table style="border-collapse: collapse; width: 100%;">
                                <tbody>
                                    <?php if ($item['list_content']) : ?>
                                        <?php foreach ($item['list_content'] as $row) : ?>
                                            <tr style="height: 21px;">
                                                <td style="width: 50%; height: 21px;"><strong><?php echo esc_html($row['title_gia']); ?></strong></td>
                                                <td style="width: 50%; height: 21px;"><strong><span style="color: #095c63;"><?php echo esc_html($row['content']); ?></span></strong></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>

                            <a class="button primary is-bevel lowercase banggia" style="border-radius:10px;">
                                <span>Nhận bảng giá chi tiết</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>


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
            background-image: url(<?php echo esc_url($img_banner_url); ?>);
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