<?php
/**
 * Une recette parmi les 20 plus recentes, choisie par PHP avant le rendu HTML.
 *
 * Utilisation sur l'accueil Divi 5 :
 * [gdd_home_random_recipe category="3" pool="20"]
 *
 * Pas de JavaScript, pas de requete SQL ORDER BY RAND() : on recupere les
 * 20 derniers posts, puis on en choisit un aleatoirement en PHP.
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('gdd_home_random_recipe_shortcode')) {
    function gdd_home_random_recipe_shortcode($atts = array()) {
        $atts = shortcode_atts(array(
            'category' => 3,
            'pool'     => 20,
        ), $atts, 'gdd_home_random_recipe');

        $category = absint($atts['category']);
        $pool     = max(1, min(20, absint($atts['pool'])));
        if (!$category) {
            return '';
        }

        $posts = get_posts(array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'category__in'        => array($category),
            'posts_per_page'      => $pool,
            'orderby'             => array('date' => 'DESC', 'ID' => 'DESC'),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
            'suppress_filters'    => false,
        ));
        if (!$posts) {
            return '';
        }

        $post = $posts[wp_rand(0, count($posts) - 1)];
        $id   = (int) $post->ID;
        $url  = get_permalink($id);
        $name = get_the_title($id);
        if (!$url) {
            return '';
        }

        $image = get_the_post_thumbnail($id, 'large', array(
            'class'    => 'gdd-home-random-recipe__image',
            'loading'  => 'eager',
            'decoding' => 'async',
        ));

        $html = '<div class="et_pb_blog et_pb_module gdd-home-random-recipe">';
        $html .= '<article class="et_pb_post post-' . esc_attr($id) . '">';
        if ($image) {
            $html .= '<a class="entry-featured-image-url" href="' . esc_url($url) . '" aria-label="' . esc_attr($name) . '">';
            $html .= $image . '</a>';
        }
        $html .= '<h2 class="entry-title"><a href="' . esc_url($url) . '">' . esc_html($name) . '</a></h2>';
        $html .= '</article></div>';
        return $html;
    }
}

add_shortcode('gdd_home_random_recipe', 'gdd_home_random_recipe_shortcode');
