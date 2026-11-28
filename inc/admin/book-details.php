<?php
if (!defined('ABSPATH')) exit;
function exhibitio_book_fields(){return ['subtitle'=>['Subtitle','text'],'type'=>['Publication type','select',['Novel','Novella','Novelette','Short Story','Anthology','Other']],'status'=>['Publication status','select',['Published','Coming Soon','Currently Writing']],'release'=>['Release date','date'],'publisher'=>['Publisher','text']];}
add_action('add_meta_boxes_book',function(){add_meta_box('exhibitio-book-details','Book Details & Purchase Links','exhibitio_book_box','book','normal','high');});
function exhibitio_book_box($post){
 wp_nonce_field('exhibitio_save_book','exhibitio_book_nonce');
 foreach(exhibitio_book_fields() as $key=>$field){$v=get_post_meta($post->ID,'_book_'.$key,true); echo '<p><label for="book_'.esc_attr($key).'"><strong>'.esc_html($field[0]).'</strong></label><br>';
 if($field[1]==='select'){echo '<select id="book_'.esc_attr($key).'" name="book_details['.esc_attr($key).']"><option value="">Select</option>';foreach($field[2] as $option) echo '<option '.selected($v,$option,false).'>'.esc_html($option).'</option>';echo '</select>';}
 else echo '<input class="widefat" id="book_'.esc_attr($key).'" type="'.esc_attr($field[1]).'" name="book_details['.esc_attr($key).']" value="'.esc_attr($v).'">';echo '</p>';}
 $links=get_post_meta($post->ID,'_book_links',true);if(!is_array($links))$links=[];
 echo '<hr><h3>Purchase &amp; Reading Links</h3><p>Add retailer names and direct URLs. Leave unused rows empty.</p><div id="book-link-rows">';
 foreach($links as $link) exhibitio_book_link_row($link);echo '</div><button type="button" class="button" id="book-add-link">+ Add Purchase Link</button><template id="book-link-template">';exhibitio_book_link_row([]);echo '</template>';
 ?>
 <script>document.addEventListener('DOMContentLoaded',function(){const rows=document.getElementById('book-link-rows'),add=document.getElementById('book-add-link'),tpl=document.getElementById('book-link-template');if(!rows||!add||!tpl)return;add.addEventListener('click',()=>rows.appendChild(tpl.content.cloneNode(true)));rows.addEventListener('click',e=>{const b=e.target.closest('.book-remove');if(b)b.closest('.book-link-row').remove();});});</script>
 <?php
}
function exhibitio_book_link_row($link){?>
 <div class="book-link-row" style="display:flex;gap:8px;margin:10px 0;flex-wrap:wrap">
 <input type="text" aria-label="Button label" name="book_link_label[]" placeholder="Amazon" value="<?php echo esc_attr($link['label']??''); ?>" style="flex:1;min-width:120px">
 <input type="url" aria-label="Destination URL" name="book_link_url[]" placeholder="https://" value="<?php echo esc_attr($link['url']??''); ?>" style="flex:2;min-width:180px">
 <button type="button" class="button book-remove">Remove</button></div><?php }
add_action('save_post_book',function($id){
 if(!isset($_POST['exhibitio_book_nonce'])||!is_string($_POST['exhibitio_book_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['exhibitio_book_nonce'])),'exhibitio_save_book')||wp_is_post_autosave($id)||wp_is_post_revision($id)||!current_user_can('edit_post',$id))return;
 $details=isset($_POST['book_details'])&&is_array($_POST['book_details'])?wp_unslash($_POST['book_details']):[];
 foreach(exhibitio_book_fields() as $key=>$field){$v=sanitize_text_field($details[$key]??'');if($field[1]==='select'&&!in_array($v,$field[2],true))$v='';if($key==='release'&&$v!==''&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$v)||!checkdate((int)substr($v,5,2),(int)substr($v,8,2),(int)substr($v,0,4))))$v='';update_post_meta($id,'_book_'.$key,$v);}
 $labels=isset($_POST['book_link_label'])&&is_array($_POST['book_link_label'])?wp_unslash($_POST['book_link_label']):[];$urls=isset($_POST['book_link_url'])&&is_array($_POST['book_link_url'])?wp_unslash($_POST['book_link_url']):[];$links=[];
 foreach($labels as $i=>$label){if(!is_string($label)||!is_string($urls[$i]??null))continue;$label=sanitize_text_field($label);$url=esc_url_raw($urls[$i],['http','https']);if($label&&$url&&in_array(wp_parse_url($url,PHP_URL_SCHEME),['http','https'],true)&&wp_parse_url($url,PHP_URL_HOST))$links[]=['label'=>$label,'url'=>$url];}update_post_meta($id,'_book_links',$links);
});
