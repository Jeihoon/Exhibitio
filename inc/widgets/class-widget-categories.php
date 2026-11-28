<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Exhibitio_Categories_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'exhibitio_categories', __( 'Exhibitio Categories', 'exhibitio' ), [ 'description' => __( 'Categories with independent colors and layout settings.', 'exhibitio' ) ] );
    }
    private function colors() {
        return [ 'bg' => ['Background', '#ffffff'], 'hover_bg' => ['Hover background', '#f5f5f5'], 'text' => ['Text', '#444444'], 'hover_text' => ['Hover text', '#503AA8'], 'border' => ['Border', '#dddddd'], 'arrow' => ['Arrow', '#748e9c'], 'count' => ['Post count', '#888888'] ];
    }
    private function numbers() {
        return [ 'border_width' => ['Border thickness',1,0,10], 'radius' => ['Border radius',0,0,50], 'font_size' => ['Font size',16,10,40], 'padding' => ['Card padding',14,0,50], 'gap' => ['Card gap',12,0,50] ];
    }
    private function defaults() {
        $d = ['title'=>'Categories','show_count'=>1,'show_arrow'=>1,'hide_empty'=>1,'orderby'=>'name','weight'=>'inherit','exclude'=>''];
        foreach ($this->colors() as $k=>$v) { $d[$k]=$v[1]; $d[$k.'_opacity']=100; }
        foreach ($this->numbers() as $k=>$v) $d[$k]=$v[1];
        return $d;
    }
    private function rgba($hex,$opacity) {
        $hex=ltrim($hex,'#');
        if(strlen($hex)===3) $hex=preg_replace('/(.)/','$1$1',$hex);
        return sprintf('rgba(%d,%d,%d,%.2F)',hexdec(substr($hex,0,2)),hexdec(substr($hex,2,2)),hexdec(substr($hex,4,2)),$opacity/100);
    }
    public function widget($args,$instance) {
        $s=$this->update(wp_parse_args($instance,$this->defaults()),[]);
        $terms=get_categories(['hide_empty'=>(bool)$s['hide_empty'],'orderby'=>$s['orderby'],'order'=>$s['orderby']==='count'?'DESC':'ASC','exclude'=>wp_parse_id_list($s['exclude'])]);
        if(is_wp_error($terms)||!$terms) return;
        $style='';
        foreach($this->colors() as $k=>$v) $style.='--ec-'.str_replace('_','-',$k).':'.$this->rgba($s[$k],$s[$k.'_opacity']).';';
        foreach($this->numbers() as $k=>$v) $style.='--ec-'.str_replace('_','-',$k).':'.$s[$k].'px;';
        $style.='--ec-weight:'.$s['weight'].';';
        echo $args['before_widget'];
        $title=apply_filters('widget_title',$s['title'],$s,$this->id_base);
        if($title!=='') echo $args['before_title'].esc_html($title).$args['after_title'];
        echo '<ul class="exhibitio-categories" style="'.esc_attr($style).'">';
        foreach($terms as $term) {
            $url=get_term_link($term); if(is_wp_error($url)) continue;
            echo '<li><a class="ec-link" href="'.esc_url($url).'"'.(is_category($term->term_id)?' aria-current="page"':'').'><span class="ec-name">'.esc_html($term->name).'</span>';
            if($s['show_count']) echo '<span class="ec-count">('.absint($term->count).')</span>';
            if($s['show_arrow']) echo '<span class="ec-arrow" aria-hidden="true">&#8594;</span>';
            echo '</a></li>';
        }
        echo '</ul>'.$args['after_widget'];
    }
    private function field($key,$label,$value,$type='text',$extra=[]) {
        $id=$this->get_field_id($key);
        echo '<p><label for="'.esc_attr($id).'">'.esc_html($label).'</label><br><input class="widefat'.($type==='text'&&isset($extra['data-default-color'])?' exhibitio-categories-color':'').'" type="'.esc_attr($type).'" id="'.esc_attr($id).'" name="'.esc_attr($this->get_field_name($key)).'" value="'.esc_attr($value).'"';
        foreach($extra as $k=>$v) echo ' '.esc_attr($k).'="'.esc_attr($v).'"';
        echo '></p>';
    }
    public function form($instance) {
        $s=wp_parse_args($instance,$this->defaults());
        $this->field('title',__('Widget title','exhibitio'),$s['title']);
        foreach(['show_count'=>'Show post count','show_arrow'=>'Show arrow','hide_empty'=>'Hide empty categories'] as $k=>$label) {
            echo '<p><label><input type="checkbox" name="'.esc_attr($this->get_field_name($k)).'" value="1" '.checked($s[$k],1,false).'> '.esc_html($label).'</label></p>';
        }
        foreach(['orderby'=>['name'=>'Name (A–Z)','count'=>'Post count (highest first)','id'=>'Category ID'],'weight'=>['inherit'=>'Theme default','300'=>'Light','400'=>'Normal','500'=>'Medium','600'=>'Semibold','700'=>'Bold']] as $k=>$options) {
            echo '<p><label for="'.esc_attr($this->get_field_id($k)).'">'.esc_html($k==='orderby'?'Sort by':'Font weight').'</label><select class="widefat" id="'.esc_attr($this->get_field_id($k)).'" name="'.esc_attr($this->get_field_name($k)).'">';
            foreach($options as $v=>$label) echo '<option value="'.esc_attr($v).'" '.selected($s[$k],$v,false).'>'.esc_html($label).'</option>';
            echo '</select></p>';
        }
        $this->field('exclude','Exclude category IDs (comma separated)',$s['exclude']);
        echo '<hr><h4>Category Colors</h4>';
        foreach($this->colors() as $k=>$v) {
            $this->field($k,$v[0].' color',$s[$k],'text',['data-default-color'=>$v[1]]);
            $this->field($k.'_opacity',$v[0].' opacity (%)',$s[$k.'_opacity'],'number',['min'=>0,'max'=>100,'step'=>1]);
        }
        echo '<hr><h4>Category Appearance</h4>';
        foreach($this->numbers() as $k=>$v) $this->field($k,$v[0].' (px)',$s[$k],'number',['min'=>$v[2],'max'=>$v[3],'step'=>1]);
    }
    public function update($new,$old) {
        $d=$this->defaults(); $s=[];
        $s['title']=sanitize_text_field($new['title']??'');
        foreach(['show_count','show_arrow','hide_empty'] as $k) $s[$k]=empty($new[$k])?0:1;
        $s['orderby']=in_array($new['orderby']??'', ['name','count','id'],true)?$new['orderby']:'name';
        $s['weight']=in_array($new['weight']??'', ['inherit','300','400','500','600','700'],true)?$new['weight']:'inherit';
        $s['exclude']=implode(',',wp_parse_id_list($new['exclude']??''));
        foreach($this->colors() as $k=>$v) { $s[$k]=sanitize_hex_color($new[$k]??'')?:$v[1]; $s[$k.'_opacity']=max(0,min(100,(int)($new[$k.'_opacity']??100))); }
        foreach($this->numbers() as $k=>$v) $s[$k]=max($v[2],min($v[3],(int)($new[$k]??$v[1])));
        return $s;
    }
}
add_action('widgets_init',function(){register_widget('Exhibitio_Categories_Widget');});
function exhibitio_categories_picker_assets() {
    wp_enqueue_style('wp-color-picker'); wp_enqueue_script('wp-color-picker');
    wp_add_inline_script('wp-color-picker', <<<'JS'
jQuery(function($){
    function init(){
        $('.exhibitio-categories-color').each(function(){
            var $el=$(this);
            if($el.closest('.wp-picker-container').length) return;
            function notify(){setTimeout(function(){$el.trigger('change');},0);}
            $el.wpColorPicker({change:notify,clear:notify});
        });
    }
    init(); $(document).on('widget-added widget-updated',init);
    if(window.MutationObserver && document.body){
        var pending=false;
        new MutationObserver(function(){if(!pending){pending=true;requestAnimationFrame(function(){pending=false;init();});}}).observe(document.body,{childList:true,subtree:true});
    }
});
JS
    ,'after');
}
add_action('admin_enqueue_scripts',function($hook){if($hook==='widgets.php') exhibitio_categories_picker_assets();});
add_action('customize_controls_enqueue_scripts','exhibitio_categories_picker_assets');
