<?php
$img = get_field('img');
$img_url = wp_get_attachment_image_url($img, 'full');
$img_alt = get_post_meta($img, '_wp_attachment_image_alt', true);
if (!$img_alt) $img_alt = 'Vinhomes Green Paradise Cần Giờ - Hình ảnh dự án';
?>
<div class="img has-hover x md-x lg-x y md-y lg-y" id="image_1705235944">
    <div class="img-inner dark">
        <img decoding="async" width="1440" height="810"
            src="<?php echo esc_url($img_url); ?>"
            data-src="<?php echo esc_url($img_url); ?>"
            class="lazy-load attachment-original size-original" alt="<?php echo esc_attr($img_alt); ?>" srcset=""
            data-srcset="<?php echo esc_url($img_url); ?>"
            sizes="(max-width: 1440px) 100vw, 1440px">
    </div>

    <style>
        #image_1705235944 {
            width: 100%;
        }
    </style>
</div>