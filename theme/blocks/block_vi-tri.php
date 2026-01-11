<?php
$title = get_field('title');
$content = get_field('content');
?>
<span class="scroll-to" data-label="Scroll to: #vitri" data-bullet="true" data-link="#vitri"
    data-title="Vị Trí"><a name="vitri"></a></span>
<section class="section dark" id="section_780210454">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row" id="row-1510846381">

            <div id="col-2068265698" class="col small-12 large-12" data-animate="fadeInUp">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;"><?php echo esc_html($title); ?></span></h2>
                </div>
            </div>



            <div id="col-465672131" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content; ?>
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