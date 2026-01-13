  <?php
    $title = get_field('title');
    $img_id = get_field('img');
    $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'full') : '';
    $list_content = get_field('list_content');
    ?>
  <span class="scroll-to" data-label="Scroll to: #tongquan" data-bullet="true" data-link="#tongquan"
      data-title="Tổng Quan"><a name="tongquan"></a></span>
  <section class="section dark" id="section_1804295625">
      <div class="bg section-bg fill bg-fill  bg-loaded">





      </div>



      <div class="section-content relative">

          <div class="row" id="row-2114005871">

              <div id="col-1662023304" class="col small-12 large-12" data-animate="fadeInUp">
                  <div class="col-inner">


                      <h2 style="text-align: center;"><span style="color: #ffd085; font-size: 150%;"><?php echo esc_html($title); ?></span></h2>
                  </div>

                  <style>
                      #col-1662023304>.col-inner {
                          padding: 45px 0px 0px 0px;
                      }
                  </style>
              </div>



              <div id="col-2007951664" class="col small-12 large-12">
                  <div class="col-inner">


                      <table style="border-collapse: collapse; width: 100%;">
                          <tbody>
                              <?php if ($list_content) : ?>
                                  <?php foreach ($list_content as $item) : ?>
                                      <tr>
                                          <td style="width: 28.6408%;"><strong><?php echo esc_html($item['title']); ?></strong></td>
                                          <td style="width: 71.3592%;"><?php echo $item['content']; ?></td>
                                      </tr>
                                  <?php endforeach; ?>
                              <?php endif; ?>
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
                                      src="<?php echo esc_url($img_url); ?>"
                                      data-src="<?php echo esc_url($img_url); ?>"
                                      class="lazy-load attachment-original size-original" alt="<?php echo esc_attr($title); ?>" srcset=""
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