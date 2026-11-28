<?php
if (!defined('ABSPATH')) exit;
function exhibitio_register_books_post_type() {
 register_post_type('book', [
 'labels'=>['name'=>__('Books','exhibitio'),'singular_name'=>__('Book','exhibitio'),'menu_name'=>__('Books','exhibitio'),'add_new_item'=>__('Add New Book','exhibitio'),'edit_item'=>__('Edit Book','exhibitio'),'all_items'=>__('All Books','exhibitio'),'featured_image'=>__('Book Cover','exhibitio'),'set_featured_image'=>__('Set Book Cover','exhibitio')],
 'public'=>true,'has_archive'=>'books','rewrite'=>['slug'=>'books','with_front'=>false],'menu_icon'=>'dashicons-book-alt','show_in_rest'=>true,'supports'=>['title','editor','excerpt','thumbnail','revisions','page-attributes']]);
}
add_action('init','exhibitio_register_books_post_type');
add_action('after_switch_theme',function(){exhibitio_register_books_post_type();flush_rewrite_rules();});
require_once dirname(__DIR__).'/admin/book-details.php';
add_action('wp_enqueue_scripts',function(){if(is_post_type_archive('book')||is_singular('book')) wp_enqueue_style('exhibitio-books',get_template_directory_uri().'/assets/css/books.css',[],filemtime(get_template_directory().'/assets/css/books.css'));});
add_action('pre_get_posts',function($q){if(!is_admin()&&$q->is_main_query()&&$q->is_post_type_archive('book')) $q->set('orderby',['menu_order'=>'ASC','date'=>'DESC']);});
