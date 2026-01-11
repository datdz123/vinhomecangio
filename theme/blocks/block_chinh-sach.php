<?php
$img = get_field('img');
$title = get_field('title');
$content = get_field('content');
$img_url = $img ? wp_get_attachment_image_url($img, 'full') : '';
?>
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


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63;"><?php echo esc_html($title); ?></span></h2>
                    <?php echo $content; ?>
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
            <?php if ($img_url) : ?>background-image: url(<?php echo esc_url($img_url); ?>);
            <?php else : ?>background-image: url(images/vinhomes-green-paradise.png);
            <?php endif; ?>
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