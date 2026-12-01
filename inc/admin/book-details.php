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
 <input type="hidden" id="book-link-count" name="book_link_count" value="<?php echo esc_attr( count( $links ) ); ?>">
 <script>
 document.addEventListener('DOMContentLoaded', function () {
     const rows = document.getElementById('book-link-rows');
     const add = document.getElementById('book-add-link');
     const template = document.getElementById('book-link-template');
     const count = document.getElementById('book-link-count');
     if (!rows || !add || !template || !count) return;

     add.addEventListener('click', function () {
         rows.appendChild(template.content.cloneNode(true));
         count.value = rows.children.length;
     });
     rows.addEventListener('click', function (event) {
         const button = event.target.closest('.book-remove');
         if (button) {
             button.closest('.book-link-row').remove();
             count.value = rows.children.length;
         }
     });
 });
 </script>
 <?php
}
function exhibitio_book_link_row($link){?>
 <div class="book-link-row" style="display:flex;gap:8px;margin:10px 0;flex-wrap:wrap">
 <input type="text" aria-label="Button label" name="book_link_label[]" placeholder="Amazon" value="<?php echo esc_attr($link['label']??''); ?>" style="flex:1;min-width:120px">
 <input type="url" aria-label="Destination URL" name="book_link_url[]" placeholder="https://" value="<?php echo esc_attr($link['url']??''); ?>" style="flex:2;min-width:180px">
 <button type="button" class="button book-remove">Remove</button></div><?php }
add_action(
	'save_post_book',
	function ( $id ) {
		if (
			! isset( $_POST['exhibitio_book_nonce'] ) ||
			! is_string( $_POST['exhibitio_book_nonce'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['exhibitio_book_nonce'] ) ), 'exhibitio_save_book' ) ||
			wp_is_post_autosave( $id ) ||
			wp_is_post_revision( $id ) ||
			! current_user_can( 'edit_post', $id )
		) {
			return;
		}

		if ( isset( $_POST['book_details'] ) && is_array( $_POST['book_details'] ) ) {
			$details = wp_unslash( $_POST['book_details'] );
			$updates = array();

			foreach ( exhibitio_book_fields() as $key => $field ) {
				if ( ! array_key_exists( $key, $details ) ) {
					continue;
				}

				$value = $details[ $key ];
				if ( ! is_string( $value ) ) {
					$updates = array();
					break;
				}
				if ( 'select' === $field[1] && '' !== $value && ! in_array( $value, $field[2], true ) ) {
					$updates = array();
					break;
				}
				if ( 'release' === $key && '' !== $value &&
					( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/D', $value ) ||
						! checkdate( (int) substr( $value, 5, 2 ), (int) substr( $value, 8, 2 ), (int) substr( $value, 0, 4 ) ) ) ) {
					$updates = array();
					break;
				}

				$updates[ '_book_' . $key ] = sanitize_text_field( $value );
			}

			foreach ( $updates as $key => $value ) {
				if ( get_post_meta( $id, $key, true ) !== $value ) {
					update_post_meta( $id, $key, wp_slash( $value ) );
				}
			}
		}

		// The count follows both link inputs and distinguishes an intentional clear.
		$count  = $_POST['book_link_count'] ?? null;
		$labels = array_key_exists( 'book_link_label', $_POST ) ? $_POST['book_link_label'] : array();
		$urls   = array_key_exists( 'book_link_url', $_POST ) ? $_POST['book_link_url'] : array();
		if (
			! is_string( $count ) ||
			! is_array( $labels ) ||
			! is_array( $urls ) ||
			(string) count( $labels ) !== $count ||
			array_keys( $labels ) !== array_keys( $urls )
		) {
			return;
		}

		$labels = wp_unslash( $labels );
		$urls   = wp_unslash( $urls );
		$links  = array();
		foreach ( $labels as $index => $raw_label ) {
			if ( ! is_int( $index ) || $index < 0 || ! is_string( $raw_label ) || ! is_string( $urls[ $index ] ) ) {
				return;
			}

			$raw_url = trim( $urls[ $index ] );
			if ( '' === trim( $raw_label ) && '' === $raw_url ) {
				continue;
			}

			$label = sanitize_text_field( $raw_label );
			$url   = esc_url_raw( $raw_url, array( 'http', 'https' ) );
			if ( '' === $label || '' === $url ||
				! in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) ||
				! wp_parse_url( $url, PHP_URL_HOST ) ) {
				return;
			}

			$links[] = array(
				'label' => $label,
				'url'   => $url,
			);
		}

		$stored_links = get_post_meta( $id, '_book_links', true );
		if ( $stored_links !== $links && ( array() !== $links || metadata_exists( 'post', $id, '_book_links' ) ) ) {
			update_post_meta( $id, '_book_links', wp_slash( $links ) );
		}
	}
);
