<?php
$title = get_field('title');
$content = get_field('content');
$list_file = get_field('list_file');
?>
<span class="scroll-to" data-label="Scroll to: #phaply" data-bullet="true" data-link="#phaply"
    data-title="Pháp Lý"><a name="phaply"></a></span>
<section class="section" id="section_1011366116">
    <div class="bg section-bg fill bg-fill  bg-loaded">





    </div>



    <div class="section-content relative">

        <div class="row" id="row-1119198371">

            <div id="col-76209999" class="col small-12 large-12">
                <div class="col-inner">


                    <h2 style="text-align: center;"><span style="font-size: 150%; color: #095c63; font-weight:600";><?php echo esc_html($title); ?></span></h2>
                </div>
            </div>



            <div id="col-20976469" class="col small-12 large-12">
                <div class="col-inner">


                    <?php echo $content; ?>
                    <!-- LEGAL PAGE - Vinhomes style (RIGHT COLUMN ONLY) -->
                    <section class="vh-legal">
                        <main class="vh-legal__main">
                            <?php if ($list_file) :
                                foreach ($list_file as $item) :
                                    $file = $item['file'];
                                    if ($file) :
                                        $file_url = $file['url'];
                                        $file_title = $file['title'];
                                        $file_size = size_format($file['filesize']);
                                        $file_date = date('d/m/Y', strtotime($file['modified']));
                            ?>
                                        <article class="vh-doc" data-title="<?php echo esc_attr($file_title); ?>" data-date="<?php echo esc_attr($file['modified']); ?>">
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
                            <?php endif;
                                endforeach;
                            endif; ?>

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


<style>
    #section_1011366116 {
        padding-top: 45px;
        padding-bottom: 45px;
        background-color: rgb(225, 242, 255);
    }

    #section_1011366116 .ux-shape-divider--top svg {
        height: 150px;
        --divider-top-width: 100%;
    }

    #section_1011366116 .ux-shape-divider--bottom svg {
        height: 150px;
        --divider-width: 100%;
    }
</style>
</section>