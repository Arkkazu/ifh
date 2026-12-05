<?php

/**
 * ページ専用Viteエントリを優先順に返す。
 */
function ifh_page_script_candidates(): array {
  $candidates = [];

  if (is_front_page()) {
    $candidates[] = 'front-page';
  } elseif (is_page('welfare')) {
    // 福利厚生ページは専用モジュールを優先する。
    $candidates[] = 'page-welfare';
  }

  if (!empty($GLOBALS['template'])) {
    $candidates[] = basename($GLOBALS['template'], '.php');
  }

  if (is_post_type_archive()) {
    $post_type = get_query_var('post_type');
    if (is_array($post_type)) {
      $post_type = reset($post_type);
    }
    if (is_string($post_type) && $post_type !== '') {
      $candidates[] = 'archive-' . $post_type;
    }
  } elseif (is_singular()) {
    $candidates[] = 'single-' . get_post_type();
  }

  if (is_page()) {
    $slug = get_post_field('post_name');
    if (is_string($slug) && $slug !== '') {
      $candidates[] = 'page-' . $slug;
    }
  }

  return array_unique($candidates);
}
