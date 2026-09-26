<?php
add_action( 'acf/init', 'my_acf_init_block_types' );
function my_acf_init_block_types() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type( array(
			'name'              => 'block_home-banner',
			'title'             => '[Block] Home banner',
			'description'       => 'Banner homepage',
			'render_template'   => 'blocks/block_banner-homepage.php',
			'keywords'          => array( 'block_home-banner', 'banner' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_gioi-thieu',
			'title'             => '[Block] Gioi thieu',
			'description'       => 'Gioi thieu',
			'render_template'   => 'blocks/block_gioi-thieu.php',
			'keywords'          => array( 'block_gioi-thieu', 'gioi-thieu' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_tong-quan',
			'title'             => '[Block] Tong quan',
			'description'       => 'Tong quan',
			'render_template'   => 'blocks/block_tong-quan.php',
			'keywords'          => array( 'block_tong-quan', 'tong-quan' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_4-phan-khu',
			'title'             => '[Block] 4 phan khu',
			'description'       => '4 phan khu',
			'render_template'   => 'blocks/block_4-phan-khu.php',
			'keywords'          => array( 'block_4-phan-khu', '4-phan-khu' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_bang-gia',
			'title'             => '[Block] Bang gia',
			'description'       => 'Bang gia',
			'render_template'   => 'blocks/block_bang-gia.php',
			'keywords'          => array( 'block_bang-gia', 'bang-gia' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_vi-tri',
			'title'             => '[Block] Vi tri',
			'description'       => 'Vi tri',
			'render_template'   => 'blocks/block_vi-tri.php',
			'keywords'          => array( 'block_vi-tri', 'vi-tri' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_tien-ich',
			'title'             => '[Block] Tien ich',
			'description'       => 'Tien ich',
			'render_template'   => 'blocks/block_tien-ich.php',
			'keywords'          => array( 'block_tien-ich', 'tien-ich' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_mat-bang',
			'title'             => '[Block] Mat bang',
			'description'       => 'Mat bang',
			'render_template'   => 'blocks/block_mat-bang.php',
			'keywords'          => array( 'block_mat-bang', 'mat-bang' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_chinh-sach',
			'title'             => '[Block] Chinh sach',
			'description'       => 'Chinh sach',
			'render_template'   => 'blocks/block_chinh-sach.php',
			'keywords'          => array( 'block_chinh-sach', 'chinh-sach' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_thanh-toan',
			'title'             => '[Block] Thanh toan',
			'description'       => 'Thanh toan',
			'render_template'   => 'blocks/block_thanh-toan.php',
			'keywords'          => array( 'block_thanh-toan', 'thanh-toan' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_phap-ly',
			'title'             => '[Block] Phap ly',
			'description'       => 'Phap ly',
			'render_template'   => 'blocks/block_phap-ly.php',
			'keywords'          => array( 'block_phap-ly', 'phap-ly' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_chu-dau-tu',
			'title'             => '[Block] Chu dau tu',
			'description'       => 'Chu dau tu',
			'render_template'   => 'blocks/block_chu-dau-tu.php',
			'keywords'          => array( 'block_chu-dau-tu', 'chu-dau-tu' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );

		acf_register_block_type( array(
			'name'              => 'block_hinh-anh',
			'title'             => '[Block] Hinh anh',
			'description'       => 'Hinh anh',
			'render_template'   => 'blocks/block_hinh-anh.php',
			'keywords'          => array( 'block_hinh-anh', 'hinh-anh' ),
			'supports'          => array(
				'anchor' => true,
				'mode'   => true,
				'jsx'    => true,
			),
			'mode'              => 'auto',
			'api_version'       => 2,
			'acf_block_version' => 2,
		) );
	}
}
