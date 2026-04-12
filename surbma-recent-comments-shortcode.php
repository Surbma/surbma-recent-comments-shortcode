<?php

/*
Plugin Name: Surbma | Recent Comments Shortcode
Plugin URI: https://surbma.com/wordpress-plugins/
Description: A simple shortcode to display recent comments.

Version: 2.0.1

Author: Surbma
Author URI: https://surbma.com/

License: GPLv2

Text Domain: surbma-recent-comments-shortcode
Domain Path: /languages/
*/

// Prevent direct access to the plugin
if ( !defined( 'ABSPATH' ) ) exit( 'Good try! :)' );

// Localization
function surbma_recent_comments_shortcode_init() {
	load_plugin_textdomain( 'surbma-recent-comments-shortcode', false, plugin_basename( dirname( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'surbma_recent_comments_shortcode_init' );

function surbma_recent_comments_shortcode_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'author__not_in' => '',
			'number' => '5',
			'order' => 'DESC',
			'author' => 'show',
			'title' => 'show',
			'excerpt' => 'show',
			'morelink' => 'Read the post »',
		),
		$atts,
		'recent-comments'
	);

	$author__not_in = array();
	if ( ! empty( $atts['author__not_in'] ) ) {
		$author__not_in = wp_parse_id_list( $atts['author__not_in'] );
	}

	$number = absint( $atts['number'] );
	if ( $number < 1 ) {
		$number = 5;
	}

	$order = strtoupper( $atts['order'] );
	if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
		$order = 'DESC';
	}

	$show_author = ( 'show' === $atts['author'] );
	$show_title = ( 'show' === $atts['title'] );
	$show_excerpt = ( 'show' === $atts['excerpt'] );

	$morelink = sanitize_text_field( wp_unslash( $atts['morelink'] ) );

	$args = array(
		'author__not_in' => $author__not_in,
		'number' => $number,
		'order' => $order,
		'status' => 'approve',
	);

	$comments = get_comments( $args );

	$content = '';

	$content .= '<ul class="surbma-recent-comments">';
	foreach ( $comments as $comment ) {
		$content .= '<li class="surbma-recent-comment">';
		if ( $show_author ) {
			$content .= '<span class="surbma-recent-comment-author">' . esc_html( $comment->comment_author ) . ' - </span>';
		}
		if ( $show_title ) {
			$content .= '<a class="surbma-recent-comment-title" href="' . esc_url( get_comment_link( $comment->comment_ID ) ) . '">' . esc_html( get_the_title( $comment->comment_post_ID ) ) . '</a>';
		}
		if ( $show_excerpt ) {
			$content .= '<div class="surbma-recent-comment-content">' . esc_html( get_comment_excerpt( $comment->comment_ID ) ) . '</div>';
		}
		if ( $morelink !== '' ) {
			$content .= '<a class="surbma-recent-comment-more-link" href="' . esc_url( get_permalink( $comment->comment_post_ID ) ) . '">' . esc_html( $morelink ) . '</a>';
		}
		$content .= '</li>';
	}
	$content .= '</ul>';

	return $content;
}
add_shortcode( 'recent-comments', 'surbma_recent_comments_shortcode_shortcode' );
