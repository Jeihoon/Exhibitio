<?php
if (!defined('ABSPATH')) exit;
$links=get_post_meta(get_the_ID(),'_book_links',true);
if(!is_array($links)||!$links)return;
?>
<div class="book-purchase"><h3><?php esc_html_e('Available from','exhibitio'); ?></h3><div class="book-links">
<?php foreach($links as $link): ?>
<a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($link['label']); ?> <span aria-hidden="true">↗</span></a>
<?php endforeach; ?></div></div>
