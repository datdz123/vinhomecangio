<?php
// Tab 1: Nội dung
$title = get_field('title');
$content = get_field('content');
$list_mat_bang = get_field('list_mat_bang');

// Tab 2: Nội dung phân khu
$title_phan_khu = get_field('title_phan_khu');
$content_phan_khu = get_field('content_phan_khu');
$list_file = get_field('list_file');

// Tab 3: Danh sách tab
$title_tab = get_field('title_tab');
$list_tab = get_field('list_tab');

// Tab 4: Nội dung phía cuối
$content_last = get_field('content_last');
$list_slide = get_field('list_slide');
?>
<span class="scroll-to" data-label="Scroll to: #matbang" data-bullet="true" data-link="#matbang"
    data-title="Mặt Bằng"><a name="matbang"></a></span>
<section class="section dark" id="section_153971018">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row" id="row-1885869517">

            <div id="col-1153791967" class="col small-12 large-12">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #ffd085;"><?php echo esc_html($title); ?></span></h2>
                </div>
            </div>



            <div id="col-179054147" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content; ?>
                </div>
            </div>


        </div>
        <div class="row" id="row-1338358193">
            <?php if ($list_mat_bang) :
                // Phần tử đầu tiên - ảnh lớn full width
                $first = $list_mat_bang[0];
                if ($first) :
                    $img_url = wp_get_attachment_image_url($first['img_mat_bang'], 'full');
            ?>
                    <div class="col small-12 large-12">
                        <div class="col-inner">
                            <div class="img has-hover x md-x lg-x y md-y lg-y" style="width: 100%;">
                                <div class="img-inner dark">
                                    <img decoding="async"
                                        src="<?php echo esc_url($img_url); ?>"
                                        data-src="<?php echo esc_url($img_url); ?>"
                                        class="lazy-load attachment-original size-original"
                                        alt="<?php echo esc_attr($first['name_mat_bang']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                endif;
                // Các phần tử còn lại - ảnh nhỏ 2 cột
                $others = array_slice($list_mat_bang, 1);
                foreach ($others as $item) :
                    $img_url = wp_get_attachment_image_url($item['img_mat_bang'], 'full');
                ?>
                    <div class="col medium-6 small-12 large-6">
                        <div class="col-inner">
                            <h4 style="text-align: center;"><span style="font-size: 100%; color: #ffd085;"><?php echo esc_html($item['name_mat_bang']); ?></span></h4>
                            <div class="img has-hover x md-x lg-x y md-y lg-y" style="width: 100%;">
                                <div class="img-inner image-cover dark" style="padding-top:75%;">
                                    <img decoding="async"
                                        src="<?php echo esc_url($img_url); ?>"
                                        data-src="<?php echo esc_url($img_url); ?>"
                                        class="lazy-load attachment-original size-original"
                                        alt="<?php echo esc_attr($item['name_mat_bang']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
            <?php endforeach;
            endif; ?>

        </div>
        <div class="row" id="row-221032205">

            <div id="col-2048883730" class="col small-12 large-12" data-animate="fadeInUp">
                <div class="col-inner">


                    <div class="row" id="row-220773658">

                        <div id="col-697885983" class="col small-12 large-12">
                            <div class="col-inner">


                                <h3 style="text-align: center;"><span style="color: #ffd085; font-size: 130%;"><?php echo esc_html($title_phan_khu); ?></span></h3>
                                <?php echo $content_phan_khu; ?>
                            </div>
                        </div>



                        <div id="col-1136016749" class="col small-12 large-12">
                            <div class="col-inner">


                                <!-- LEGAL PAGE - Vinhomes style (RIGHT COLUMN ONLY) -->
                                <section class="vh-legal">
                                    <main class="vh-legal__main">
                                        <div class="vh-docs" id="vhDocs">
                                            <?php if ($list_file) :
                                                foreach ($list_file as $item) :
                                                    $file = $item['them_file'];
                                                    if ($file) :
                                                        $file_url = $file['url'];
                                                        $file_title = $file['title'];
                                                        $file_size = size_format($file['filesize']);
                                                        $file_date = date('d/m/Y', strtotime($file['modified']));
                                            ?>
                                                        <article class="vh-doc">
                                                            <div class="vh-doc__icon" aria-hidden="true">
                                                                <svg viewBox="0 0 48 60" width="42" height="52">
                                                                    <path d="M30 0H6C2.7 0 0 2.7 0 6v48c0 3.3 2.7 6 6 6h36c3.3 0 6-2.7 6-6V18L30 0z" fill="#e74c3c"></path>
                                                                    <path d="M30 0v12c0 3.3 2.7 6 6 6h12" fill="#c0392b"></path>
                                                                    <text x="10" y="48" font-size="14" fill="#fff" font-family="Arial, sans-serif">PDF</text>
                                                                </svg>
                                                            </div>
                                                            <div class="vh-doc__meta">
                                                                <h3 class="vh-doc__title">
                                                                    <a href="<?php echo esc_url($file_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($file_title); ?></a>
                                                                </h3>
                                                                <div class="vh-doc__info">
                                                                    <span>Cập nhật ngày: <b><?php echo $file_date; ?></b></span>
                                                                    <span>Kích thước: <b><?php echo $file_size; ?></b></span>
                                                                </div>
                                                            </div>
                                                            <div class="vh-doc__actions">
                                                                <a class="vh-btn vh-btn--ghost" href="<?php echo esc_url($file_url); ?>" download="">Tải về</a>
                                                                <a class="vh-btn vh-btn--ghost" href="<?php echo esc_url($file_url); ?>" target="_blank" rel="noopener">Xem</a>
                                                            </div>
                                                        </article>
                                            <?php
                                                    endif;
                                                endforeach;
                                            endif;
                                            ?>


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
                        <h4 class="uppercase text-left"><?php echo esc_html($title_tab); ?></h4>
                        <ul class="nav nav-outline nav-uppercase nav-size-normal nav-left">
                            <?php if ($list_tab) :
                                foreach ($list_tab as $index => $tab) :
                                    $tab_id = sanitize_title($tab['title']);
                                    $active_class = ($index === 0) ? 'active' : '';
                            ?>
                                    <li class="tab <?php echo $active_class; ?> has-icon">
                                        <a href="#tab_<?php echo $tab_id; ?>">
                                            <span><?php echo esc_html($tab['title']); ?></span>
                                        </a>
                                    </li>
                            <?php endforeach;
                            endif; ?>
                        </ul>
                        <div class="tab-panels">
                            <?php if ($list_tab) :
                                foreach ($list_tab as $index => $tab) :
                                    $tab_id = sanitize_title($tab['title']);
                                    $active_class = ($index === 0) ? 'active' : '';
                            ?>
                                    <div class="panel <?php echo $active_class; ?> entry-content" id="tab_<?php echo $tab_id; ?>">
                                        <?php echo $tab['img']; ?>
                                    </div>
                            <?php endforeach;
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>










            <div id="col-486251187" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content_last; ?>
                </div>
            </div>


        </div>
        <div class="row row-full-width" id="row-628248233">

            <div id="col-475113338" class="col small-12 large-12">
                <div class="col-inner">


                    <div class="slider-wrapper relative" id="slider-722450763">
                        <div class="slider slider-nav-circle slider-nav-large slider-nav-light slider-style-focus"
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

                            <?php if ($list_slide) :
                                foreach ($list_slide as $item) :
                                    $img_url = wp_get_attachment_image_url($item['img_slide'], 'full');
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
        .tab-panels p{
            width:100%;
            margin:20px auto;
            max-width:100%;
        }
    </style>
</section>

