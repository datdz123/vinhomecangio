<?php
$title = get_field('title');
$content = get_field('content');
?>
<span class="scroll-to" data-label="Scroll to: #thanhtoan" data-bullet="true" data-link="#thanhtoan"
    data-title="Thanh Toán"><a name="thanhtoan"></a></span>
<section class="section" id="section_1087702012">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative" id="tiendo">

        <div class="row" id="row-1859888356">

            <div id="col-651807923" class="col small-12 large-12">
                <div class="col-inner dark">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;"><?php echo esc_html($title); ?></span></h2>
                    <?php echo $content; ?>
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