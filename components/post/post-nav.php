<?php
/**
 * Template part for displaying the single post navigation.
 * Version: 7.0
 *
 * @version 7.0
 *
 * @package Memberlite
 */

if ( memberlite_get_display_theme_mod( 'memberlite_post_nav' ) && ! get_post_meta( get_the_ID(), '_memberlite_hide_page_nav', true ) ) {
	memberlite_post_nav();
}
