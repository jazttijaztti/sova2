<?php
// === ニュース投稿タイプ ===

add_action('init', function () {
  $labels = array(
    'name'               => 'ニュース',
    'singular_name'      => 'ニュース',
    'add_new'            => '新規追加',
    'add_new_item'       => 'ニュースを追加',
    'edit_item'          => 'ニュースを編集',
    'new_item'           => '新規ニュース',
    'view_item'          => 'ニュースを表示',
    'search_items'       => 'ニュースを検索',
    'not_found'          => 'ニュースは見つかりませんでした',
    'not_found_in_trash' => 'ゴミ箱にニュースはありません',
    'all_items'          => 'ニュース一覧',
    'menu_name'          => 'ニュース',
  );

  register_post_type('news', array(
    'labels' => $labels,
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-megaphone',
    'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
    'has_archive' => false, // アーカイブは使わない
    'rewrite' => array('slug' => 'news', 'with_front' => false),
    'show_in_rest' => true, // ブロックエディタ対応
  ));
});

// サムネイルサポート（newsでも有効に）
add_action('after_setup_theme', function () {
  add_theme_support('post-thumbnails', array('post', 'page', 'news'));
  // 必要なら独自サイズ
  // add_image_size('news-thumb', 640, 360, true);
});

// === タクソノミー（カテゴリ的） news-ctg ===
add_action('init', function () {
  $labels = array(
    'name'              => 'ニュースカテゴリ',
    'singular_name'     => 'ニュースカテゴリ',
    'search_items'      => 'カテゴリを検索',
    'all_items'         => 'すべてのカテゴリ',
    'parent_item'       => '親カテゴリ',
    'parent_item_colon' => '親カテゴリ：',
    'edit_item'         => 'カテゴリを編集',
    'update_item'       => 'カテゴリを更新',
    'add_new_item'      => '新規カテゴリを追加',
    'new_item_name'     => '新規カテゴリ名',
    'menu_name'         => 'ニュースカテゴリ',
  );

  register_taxonomy('news-ctg', array('news'), array(
    'hierarchical' => true, // カテゴリ型
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'news-ctg', 'with_front' => false),
    'show_in_rest' => true,
  ));
});

// === タクソノミー（タグ的） news-tag ===
add_action('init', function () {
  $labels = array(
    'name'                       => 'ニュースタグ',
    'singular_name'              => 'ニュースタグ',
    'search_items'               => 'タグを検索',
    'popular_items'              => 'よく使うタグ',
    'all_items'                  => 'すべてのタグ',
    'edit_item'                  => 'タグを編集',
    'update_item'                => 'タグを更新',
    'add_new_item'               => '新規タグを追加',
    'new_item_name'              => '新規タグ名',
    'separate_items_with_commas' => 'タグはカンマ区切り',
    'add_or_remove_items'        => 'タグの追加・削除',
    'choose_from_most_used'      => 'よく使うタグから選択',
    'menu_name'                  => 'ニュースタグ',
  );

  register_taxonomy('news-tag', 'news', array(
    'hierarchical' => false, // タグ型
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'update_count_callback' => '_update_post_term_count',
    'query_var' => true,
    'rewrite' => array('slug' => 'news-tag', 'with_front' => false),
    'show_in_rest' => true,
  ));
});

add_action('init', function () {
  $labels = array(
    'name'               => 'スッタフ',
    'singular_name'      => 'スッタフ',
    'add_new'            => '新規追加',
    'add_new_item'       => 'スッタフを追加',
    'edit_item'          => 'スッタフを編集',
    'new_item'           => '新規スッタフ',
    'view_item'          => 'スッタフを表示',
    'search_items'       => 'スッタフを検索',
    'not_found'          => 'スッタフは見つかりませんでした',
    'not_found_in_trash' => 'ゴミ箱にスッタフはありません',
    'all_items'          => 'スッタフ一覧',
    'menu_name'          => 'スッタフ',
  );

  register_post_type('staff', array(
    'labels' => $labels,
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-megaphone',
    'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
    'has_archive' => false, // アーカイブは使わない
    'show_in_rest' => true, // ブロックエディタ対応
  ));
});
add_action('init', function () {
  $labels = array(
    'name'                       => 'スタッフタグ',
    'singular_name'              => 'スタッフタグ',
    'search_items'               => 'スタッフを検索',
    'popular_items'              => 'よく使うタグ',
    'all_items'                  => 'すべてのタグ',
    'edit_item'                  => 'タグを編集',
    'update_item'                => 'タグを更新',
    'add_new_item'               => '新規タグを追加',
    'new_item_name'              => '新規タグ名',
    'separate_items_with_commas' => 'タグはカンマ区切り',
    'add_or_remove_items'        => 'タグの追加・削除',
    'choose_from_most_used'      => 'よく使うタグから選択',
    'menu_name'                  => 'スタッフタグ',
  );

  register_taxonomy('staff-tag', array('staff', 'news'), array(
    'hierarchical' => false, // タグ型
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'update_count_callback' => '_update_post_term_count',
    'query_var' => true,
    'show_in_rest' => true,
  ));
});
