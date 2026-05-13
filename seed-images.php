<?php
define('WP_DEBUG', false);
require_once '/var/www/html/wp-load.php';
require_once '/var/www/html/wp-admin/includes/file.php';
require_once '/var/www/html/wp-admin/includes/media.php';
require_once '/var/www/html/wp-admin/includes/image.php';

$admin = get_users(['role' => 'administrator', 'number' => 1]);
if (empty($admin)) { die("No admin found\n"); }
wp_set_current_user($admin[0]->ID);

$image_map = [
  'Artisan Sourdough' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgI3P5WgY5Dr73n3maiqxgSoVR-4b37xP09hZidX_5iVxIj8WBaNpr3UKwgojYC9DCUzAxOyAWyPJwRqHkOd75IoDSKDoXwZgPJK9kDqUN3vdVEe3WR9P2ZXIBaguHXBLjiCR9xQ373F_zrvA5C6bmP7qkxX2D9Oyt8OzUxH1rQPmdudD5tY8_T9nZwSDxSub-3gY1kE9G4pdyiEbNL4NOCwVtiyc6ow1_wE1JDeTZOucYda0AXJ2efMRo1fgBUwxP3t46KSDPtXs',
  'Summer Berry Tart' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDjQ7wRept8LXr1u0YouQHwQwtGeYRcyYwRIcinnQ83yy8F2ZMK8e4mAvFnfh5D3bu653j8_Lz7HpyZeVFNUW4ZbzHLJyxCMzFlPbFjpK-c5cLwE-Qk0_kK-oRps6tZsXtROG1qStEzkdoqyvbkBVW6oewk-eFskFHotqvBosPYSwUWb0MEwS5d2JnzXLlAKIJCmqyit_YFWS3HNUQEtk7ePOflFrKfsQSO1d74ovz8MoHLDMArQFN4pT4ZC9L-aIrGRQMO6GCfHEM',
  'Classic Beef Bourguignon' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJpCu93cFcvs0bDlDcc3vO-f-yHnAV8Wz2OGSqhzI-Rj3czpl6fX3yccpcV4ogK8aTfST8CHroK2XvGUZIUP4kVf-lyq--SS-t5PNHS_xF75FbtOzG3mfTU4H7O4qHvrv_vEvgXJY_QRXQRCICo7qnNppzIwlbpXHLQfZ02JmYrTwq5F80VGq5lOeNdnlV7T_rMryGoW_kaE1RvwYD0DjLD4RikyYoAez1VahapkTZh_j1UlehNZpOOnLkkGy8CNBSmOLQAzrR6ts',
  'Vibrant Matcha Latte' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBqCCzFIVUXQd6-_Tbr-eU4aMRbFjFZ0EJC35qvV01xRmj5qVdxzi40wlqnuAwJYkqsJtHAitsD3dmL6iCAdAVE0TRltbsiz7m3h6pGhyzlF_wBisJwQL26ZnUd6QYFeAP9gYxhTnnRNtUobADjoVmEn3dE63WmLv3sOqsGClSxfBCf9a5v-b0LTba-BlkZLWKIrfRy3biv8iKWLYgbSS-qVNNRXMREorIos-vbZSxYwYtePTz8hUs31JM4Q0ieHodUbp1KuVpzpAk',
  'Rustic Tomato Galette' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBL0yuqSKC3P9sKJRqcnUJRPlg0uV2pZqDSfbJ1vaMJjUSl2mVeQPI-GbIuIpP1Q4PjVccaYXon08zUcghd26fR80x9fmudR3JXhlfU1i6O7oHg39otuvjNHFwGDiESJ2GGz5txbCETiNWNGkwS4Z3tHl5xqTFN8Hwschrxio1FwTh5xZ1B3o0B-IlKyLTbr4r1sR2d-OvS47xfEo1SRnqE4fnftMmwXi7U9z4_OrgB7-zK5ZjB8UEqg3VImuV9k5MzOD3ibuU9zoI',
  'Spicy Basil Noodles' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAOLaVpKwm61UXGCRWv8ziEP7LxE3NE4Csm9W4cXwR3-VgesSxeFuyIWKhfanX1LW2l340Me0EpQ3tFZDUVKV5BswuelfCD03kzhPR85SPaWo7PbAWteb_jA32um7ylz--SjSQlAqdJd1hV20a_HlDgMKnwSPYgi5_VBy_jrkUyoRs48x6CWTQsYyZ9p_qB1BlL5HlqHvfQ92j3ufl1JfbbNW405mikTRo75dEHxxJhWm0v3jhyaqaUCbVoyrXjPlfKQs3_qWp1eRQ',
  'Lemon Ricotta Pancakes' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDkzWLuyr5Ih5lSqrZg5eZ9J9YrDA2nBIhRsRpfwgNxabRRM1ohQdnUgCX6_UXMUWPC-lIsBkj5yg3oshJQ1xzf5o8zBniIQNOvWNbf-k5vx8mzkaf5QDxG3twhI5KJh8I6vSOnmn_tmn0dGhSW946GMQ3WqudIAqqEEcu-gb5sXf_YVCoNu1uVtVNTQrN7idpKX6Y-TH-B-ew-YVpL7HySolk99TPr0H3Vic0vS5WcFAP0qr0yeZjNPveqxO_X18cHx7-0qfmSrG4',
  'Miso Glazed Salmon' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC8sNAV91ALQc_KH-Bq2S7kDdfV-DKt71BsZ84RP_zEnEiUK1EDy6lO4-p6Cp1B53V71ZKRajeROxNWC548lfA39HV4_tBIAEfMOLCSMxifCvVez5cRyj-5hDlYUKHcFy2xyUT-FL4-H9R3iTovl7x-ZjLDnnRrRjr5pcr8H_hGFmEDujVHabhKIOjW3QNlYyfXU456vw_fYw7qWxf4Y1oifXMGXzX_dlvZCFkBxqXmE5ENva1cJcA7E6PS-0loHXcfImKatPhNSSQ',
  'Chocolate Lava Cake' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAF8oh_Mly5UcFTou-0GYAqntO8lxSmHSX0sWDKSgadbp-MnEst24F2XTE4mAFr8EvVzR1xNNu2BPzcFLsXhcv3Gl3uhjnMBda_l9Ly2KPs43digbSVnO4jNaUaXgrh10Q3lfl8FNiz77-o6NATNi2_2LVxGXTKScWZcj0ODj8PS0aA3Hh1VUG1f-MOHVemGKnjFveo8IAPEKyjSpVOT_ApUkjiWyZlwIIYmiGhNEPFwkHW7B5FOpSa7E0fa7hMmTOaTmqIBRK70wU',
];

$recipes = get_posts(['post_type' => 'recipe', 'posts_per_page' => 9, 'orderby' => 'date', 'order' => 'ASC']);

foreach ($recipes as $recipe) {
  $url = $image_map[$recipe->post_title] ?? null;
  if (!$url) {
    echo "No image for: {$recipe->post_title}\n";
    continue;
  }

  $tmp = download_url($url);
  if (is_wp_error($tmp)) {
    echo "Download error for {$recipe->post_title}: {$tmp->get_error_message()}\n";
    continue;
  }

  $file_array = [
    'name'     => sanitize_title($recipe->post_title) . '.jpg',
    'type'     => 'image/jpeg',
    'tmp_name' => $tmp,
    'error'    => 0,
    'size'     => filesize($tmp),
  ];

  $attach_id = media_handle_sideload($file_array, $recipe->ID);
  if (is_wp_error($attach_id)) {
    echo "Sideload error for {$recipe->post_title}: {$attach_id->get_error_message()}\n";
    @unlink($tmp);
    continue;
  }

  set_post_thumbnail($recipe->ID, $attach_id);
  echo "OK: {$recipe->post_title}\n";
  @unlink($tmp);
}

echo "Done!\n";
