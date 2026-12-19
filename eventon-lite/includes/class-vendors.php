<?php
/**
 * EVO_Vendors Class
 * Custom taxonomy for Event Vendors
 * @version 2.6
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class EVO_Vendors {
    public $opt;
    public $tax_slug = 'event_vendor';

    public function __construct() {
        $this->opt = EVO()->cal->get_op('evcal_1');

        add_action('admin_init', array($this, 'admin_init'));
        add_action('eventon_register_taxonomy', array($this, 'register'), 10);

        // Frontend event card integration
        add_filter('eventon_eventcard_boxes', array($this, 'eventcard_inclusion'), 10, 1);
        add_filter('eventon_eventcard_array', array($this, 'eventcard_array'), 10, 4);
        add_filter('evo_eventcard_adds', array($this, 'eventcard_adds'), 10, 1);
        add_filter('eventon_eventCard_'. $this->tax_slug, array($this, 'frontend_box'), 10, 3);
        add_filter('eventon_extra_tax', array($this, 'cal_filter_support'), 10, 1);

        // Custom icon for vendor
        add_filter('evo_settings_icons_selection', array($this, 'custom_icons'), 10, 1);

        // Taxonomy form fields
        add_filter('evo_taxonomy_form_fields_array', array($this, 'form_field_array'), 10, 3);
        add_filter('evo_single_event_taxonomy_meta_array', array($this, 'tax_meta_array'), 10, 3);
        add_filter('evo_tax_translated_names', array($this, 'human_tax_name'), 10, 2);

        // Templating
        add_filter('evo_template_loadr_default_file', [$this, 'def_template'], 10,2);
        add_filter('evo_template_loader_evo_template', [$this, 'evo_template'], 10,2);
        add_filter('evo_block_templates', [$this, 'evo_block_temp'], 10,2);

        // Admin tax term fields and views
        add_action("event_vendor_term_edit_form_top", array($this,'edit_form_top'), 10 ,2); 
        add_filter("manage_edit-event_vendor_columns", array($this,'eventon_theme_columns'));  
        add_filter("manage_event_vendor_custom_column", array($this,'eventon_manage_columns'), 10, 3); 
        add_action( 'event_vendor_add_form_fields', array($this,'eventon_taxonomy_add_new_meta_field'), 10, 2 );
        add_action( 'event_vendor_edit_form_fields', array($this,'eventon_taxonomy_edit_meta_field_org'), 10, 2 );
        add_action( 'edited_event_vendor', array($this,'evo_save_taxonomy_custom_meta'), 10, 2 );  
        add_action( 'create_event_vendor', array($this,'evo_save_taxonomy_custom_meta'), 10, 2 );

        // Uninstall
        add_filter('evo_uninstall_tax', [$this, 'uninstall'], 10, 1);
    }

    // Calendar filter support
        public function cal_filter_support( $array ){
            $array['evven'] = $this->tax_slug;
            return $array;
        }

    // Admin Views
        // pre edit form
            function edit_form_top($tag, $taxonomy){
                if( !isset( $tag->name ) ) return;
                echo __('Vendor ID') . ': #'. $tag->term_id;
            }
        // remove some columns
            function eventon_theme_columns($theme_columns) {
                $new_columns = array(
                    'cb' => '<input type="checkbox" />',
                    'id' => __('ID','eventon'),
                    'name' => __('Vendor','eventon'),
                    'posts' => __('Count','eventon'),
                    'slug' => __('Slug')
                    );
                return $new_columns;
            }
        // Add event columns
            function eventon_manage_columns($out, $column_name, $term_id) {
                //$TAX = new EVO_Tax();
                //$term_meta = $TAX->get_term_meta( $this->tax_slug, $term_id );
                switch ($column_name) {
                    
                    case 'id': 
                        $out = $term_id;
                    break;                 
                    default:
                        break;
                }
                return $out;    
            }
        // add term page
            function eventon_taxonomy_add_new_meta_field() {
                $tax_fields = $this->form_field_array([], $this->tax_slug );
                foreach( $tax_fields[ $this->tax_slug] as $field=>$value){
                    
                    if( in_array( $field , array('term_name','description','submit') ) ) continue;
                    
                    if($value['type'] == 'images'):
                    ?>
                        <div class="form-field ">
                            <div class='evo_tax_img_holder'>
                            <?php
                                EVO()->elements->get_element(array(
                                    '_echo'=>true,
                                    'type'=>'image',
                                    'id'=> 'term_meta[img]',
                                    'value'=> '',
                                    'name'=> __( '(Optional) Image','eventon' ),
                                ));
                                ?>
                            </div>                              
                            
                        </div>
                    <?php else:?>
                        <div class="form-field">
                            <label for="term_meta[<?php echo $field;?>]"><?php echo $value['name']; ?></label>
                            <input type="text" name="term_meta[<?php echo $field;?>]" id="term_meta[<?php echo $field;?>]" value="">
                        </div>
                    <?php
                    endif;
                }

                do_action('evo_vendor_add_term_fields');?>                
            <?php
            }
        // Edit term
            function eventon_taxonomy_edit_meta_field_org($term) {  

                $TAX = new EVO_Tax();
     
                // put the term ID into a variable
                $t_id = $term->term_id;
                $term_meta = $TAX->get_term_meta( $this->tax_slug, $t_id);
                $tax_fields = $this->form_field_array([], $this->tax_slug );
                
                //  fields
                    foreach( $tax_fields[ $this->tax_slug] as $field=>$value){

                        if( in_array( $field , array('term_name','description', 'submit') ) ) continue;
                        $placeholder = $value['default'] ?? '';
                                                                       
                        if($value['type'] == 'images'):?>
                            <tr class="form-field">
                            <th scope="row" valign="top">
                                <label for="term_meta[img]"><?php _e( 'Image', 'eventon' ); ?></label>
                            </th>
                            <td class=''>
                                <div class='evo_tax_img_holder'>
                                <?php
                                    $img_id = !empty($term_meta[ 'img' ]) ? $term_meta[ 'img' ] : null;                     

                                    EVO()->elements->get_element(array(
                                        '_echo'=>true,
                                        'type'=>'image',
                                        'id'=> "term_meta[img]",
                                        'value'=> $img_id,
                                        'name'=> '',
                                    ));
                                    ?>
                                </div>                                
                                <p class="description"><?php _e( '(Optional) Vendor Image','eventon' ); ?></p>
                            </td>
                            </tr>

                        <?php continue; endif;?>

                        <tr class="form-field">
                            <th scope="row" valign="top"><label for="term_meta[<?php echo $field;?>]"><?php echo $value['name']; ?></label></th>
                            <td>
                                <input type="text" name="term_meta[<?php echo $field;?>]" id="term_meta[<?php echo $field;?>]" value="<?php echo !empty($term_meta[$field]) ? esc_attr( $term_meta[$field] ) : ''; ?>" placeholder="<?= $placeholder;?>">
                            </td>
                        </tr>
                        <?php
                    }

                do_action('evo_vendor_edit_term_fields', $t_id, $term_meta);?>               
            <?php
            }
        
        // Save extra taxonomy fields callback function.
            public function evo_save_taxonomy_custom_meta( $term_id , $oo) {
                $helper = EVO()->helper;  
                $postdata = $helper->sanitize_array( $_POST );
                $san_html_fields = array('description','description2'); 

                if ( isset( $postdata['term_meta'] ) ) {
                    $t_id = $term_id;

                    $taxonomy = $postdata['taxonomy'];
                    
                    //$term_meta = get_option( "taxonomy_$t_id" );
                    $term_meta = array();
                    
                    $cat_keys = array_keys( $postdata['term_meta'] );
                    foreach ( $cat_keys as $key ) {
                        if( empty( $key )) continue;

                        if( in_array($key, $san_html_fields)){
                            $postdata = $helper->sanitize_html($_POST);
                        }              

                        $term_meta[$key] = (isset($postdata['term_meta'][$key]))?
                            $postdata['term_meta'][$key]:null;
                    }

                    // Save the option array.
                    evo_save_term_metas($taxonomy, $t_id, $term_meta);
                }
            }  

    // Templating
        public function def_template($def_file, $class){
            if( is_tax(array( $this->tax_slug)) ){
                return 'taxonomy-event_vendor.php';            
            }
            return $def_file;
        }
        public function evo_template($evo_temp, $class)    {
            if( is_tax(array( $this->tax_slug)) ){
                return true;           
            }
            return $evo_temp;
        }
        public function evo_block_temp($allowed, $slug) {
            $allowed[] = 'taxonomy-' . $this->tax_slug;
            return $allowed;
        }
    // Uninstall
    public function uninstall($array){        
        $array[] = $this->tax_slug;
        return $array;
    }
    public function admin_init() {
        // Event meta box
        add_filter('eventon_event_metaboxs', array($this, 'event_metabox'), 5, 2);
        add_action('evo_event_main_boxes', array($this, 'event_box_content'), 10, 2);
        add_action('eventon_save_meta', array($this, 'save_event_post'), 10, 2);
    }

    // Register the event_vendor taxonomy
    public function register() {
        $__capabilities = array(
            'manage_terms' => 'manage_eventon_terms',
            'edit_terms' => 'edit_eventon_terms',
            'delete_terms' => 'delete_eventon_terms',
            'assign_terms' => 'assign_eventon_terms',
        );

        register_taxonomy( $this->tax_slug , 
            apply_filters('eventon_taxonomy_objects_evo_vendor', array('ajde_events')),
            apply_filters('eventon_taxonomy_args_evo_vendor', array(
                'hierarchical' => false,
                'label' => __('Event Vendors', 'eventon'),
                'show_ui' => true,
                'show_in_menu' => true,
                'show_in_nav_menus' => true,
                'show_tagcloud' => false,
                'show_admin_column' => false,
                'show_in_quick_edit' => false,
                'meta_box_cb' => false,
                'query_var' => true,
                'capabilities' => $__capabilities,
                'rewrite' => array('slug' => 'event-vendor')
            ))
        );
    }

    // Frontend Integration
    public function eventcard_inclusion($array) {
        $array[ $this->tax_slug ] = array( $this->tax_slug , __('Event Vendors', 'eventon'));
        return $array;
    }

    public function custom_icons($array) {
        $array[] = array(
            'id' => 'evcal__'. $this->tax_slug,
            'type' => 'icon',
            'name' => __('Event Vendor Icon', 'eventon'),
            'default' => 'fa-shop'
        );
        return $array;
    }

    public function frontend_box($object, $helpers, $EVENT) {
        $terms = wp_get_post_terms($object->event_id, $object->tax);

        if ($terms && !is_wp_error($terms)) {
            $terms_count = count($terms);
            $index = 0;
            ob_start();
            ?>
            <div class='evo_metarow_ven evorow evcal_evdata_row evcal_evrow_sm <?php echo $helpers['end_row_class']; ?>' data-event_id='<?php echo $EVENT->ID; ?>'>
                <span class='evcal_evdata_icons'><i class='fa <?php echo get_eventON_icon('evcal__'. $this->tax_slug, 'fa-shop', $helpers['evOPT']); ?>'></i></span>
                <div class='evcal_evdata_cell'>
                    <h3 class='evo_h3'><?php evo_lang_e( 'Vendors' ); ?></h3>
                    <?php if (!empty($EVENT->get_prop('_evo_vendor_subheader')) ) : ?>
                        <p class='evo_ven_subtitle evomarb15i'><?php echo esc_html( $EVENT->get_prop('_evo_vendor_subheader') ); ?></p>
                    <?php endif; ?>
                    <div class='evo_vendor_data evogap20 evodfx evofxdrr evofxww'>
                        <?php 

                        // use saved order
                        $order_raw = get_post_meta( $EVENT->ID, '_evotax_order_' . $object->tax, true) ?? '';
                        $order_ids = array_map('intval', array_filter(explode(',', (string)$order_raw)));

                        $tax_data = $this->get_term_data( $object->tax );

                        // Reorder terms according to saved order (if any)
                        if ($order_ids && $terms) {
                            $order_map = array_flip($order_ids);
                            usort($terms, fn($a, $b) =>
                                ($order_map[$a->term_id] ?? PHP_INT_MAX) <=> ($order_map[$b->term_id] ?? PHP_INT_MAX)
                            );
                        }

                        foreach ($terms as $term) : 

                            $term_id = $term->term_id;
                            $term_data = $tax_data[ $term_id ];
                            $img = ( !empty($term_data['img'])  ) ? $term_data['img'] : false;
                            $img_attr = ( $img) ? wp_get_attachment_image_src( $img, 'full' ) : '';
                            
                        ?>
                            <div class='evo_vendor_item evomarb10 evopadb0 evodfx evofxdrc evogap10' data-id='<?= $term_id;?>'>
                                <?php 
                                if( $img_attr){
                                    echo "<div class='evo_img_triglb  evobgsc evobgpc evobr15 evodb evomarb15' style='height:200px; width:200px; background-image: url(". $img_attr[0].");box-shadow: 0px 0px 40px 20px #0000000a;' data-f='{$img_attr[0]}' data-w='{$img_attr[1]}' data-h='{$img_attr[2]}' ></div>";
                                }
                                ?>
                                <h4 class='evoff_1i evomar0 evomarb10i evopad0i evocurp evodfx evofxjcsb evohoop7 '><?php echo $term->name; ?></h4>
                                <?php if( $term->description):?><div class=' evopadb10'><?php echo apply_filters('the_content', $term->description); ?></div><?php endif;?>

                                <?php 
                                    $map = [
                                        'phone'   => ['icon' => 'fa-phone',   'prefix' => 'tel:',      'mode' => 'text'],
                                        'email'   => ['icon' => 'fa-envelope', 'prefix' => 'mailto:',  'mode' => 'text'],
                                        'website' => ['icon' => 'fa-link',    'prefix' => 'https://', 'mode' => 'text'], // Default to https
                                        'ig'      => ['icon' => 'fa-instagram','prefix' => 'https://instagram.com/', 'mode' => 'icon'],
                                        'fb'      => ['icon' => 'fa-facebook', 'prefix' => 'https://facebook.com/', 'mode' => 'icon'],
                                        'wa'      => ['icon' => 'fa-whatsapp', 'prefix' => 'https://wa.me/', 'mode' => 'icon'],
                                    ];

                                    $contact_items = [];
                                    $social_items  = [];

                                    foreach ($map as $key => $config) {
                                        if (!empty($term_data[$key])) {
                                            $val = $term_data[$key];
                                            
                                            // WhatsApp needs numbers only for the URL to work
                                            if ($key === 'wa') {
                                                $val = preg_replace('/[^0-9]/', '', $val);
                                            }

                                            $href  = $config['prefix'] . $val;
                                            $icon  = $config['icon'];
                                            $text  = ($config['mode'] === 'text') ? esc_html($val) : '';

                                            $item_html = sprintf(
                                                '<span class="difxi evogap10 evohoop7"><a href="%s" class="evotdn %s evodfx evofxdrr evogap10 evocl1i" rel="noreferrer"><i class="fa %s "></i>%s</a></span>',
                                                
                                                esc_attr($href), $icon, 
                                                ($config['mode'] === 'icon' ? 'evopad5 evoHbgclg30 evobr10' : ''),
                                                $text
                                            );

                                            if ($config['mode'] === 'text') {
                                                $contact_items[] = $item_html;
                                            } else {
                                                $social_items[] = $item_html;
                                            }
                                        }
                                    }
                                    ?>

                                <?php if (!empty($contact_items)) : ?>
                                    <div class="evodfx evofxdrr evofxww evofxaic evogap10 evofz14 evoff_2 evobordert evopadt10">
                                        <?php echo implode('<span class="evoclg50">|</span>', $contact_items); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($social_items)) : ?>
                                    <div class="evodfx evofxdrr evofxaic evogap10 evofz14 evoff_2 evobordert evopadt10">
                                        <?php echo implode('', $social_items); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php $index++;
                        endforeach; ?>
                    </div>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    public function eventcard_array($array, $pmv, $eventid, $__repeatInterval) {
        $array[ $this->tax_slug ] = array(
            'event_id' => $eventid,
            'x' => 1,
            'tax' => $this->tax_slug,
            '__repeatInterval' => (!empty($__repeatInterval) ? $__repeatInterval : 0)
        );
        return $array;
    }

    public function eventcard_adds($array) {
        $array[] = $this->tax_slug;
        return $array;
    }

    // Event Post Meta Box
    public function event_metabox($array, $EVENT) {
        $new_metabox = array(
            'id' => $this->tax_slug,
            'name' => __('Vendors', 'eventon'),
            'variation' => 'customfield',
            'hiddenVal' => '',
            'iconURL' => get_eventON_icon('evcal__'. $this->tax_slug, 'fa-shop', $this->opt),
            'iconPOS' => '',
            'type' => 'code',
            'content' => '',
            'slug' => $this->tax_slug
        );

        $all_ids = array_column($array, 'id');

        $target_index = array_search('ev_uint', $all_ids);

        if ($target_index !== false) {
            /**
             * Use array_splice to inject the new metabox.
             * We use $target_index + 1 so it appears AFTER the organizer.
             * array_splice(array, offset, length, replacement)
             */
            array_splice($array, $target_index + 1, 0, array($new_metabox));
        } else {
            // Fallback: If tax isn't found for some reason, just append to the end
            $array[] = $new_metabox;
        }

        return $array;
    }

    public function event_box_content($mBOX, $EVENT) {
        if( $mBOX['id'] != $this->tax_slug ) return;
         ?>
        <div class='evcal_data_block_style1'>
            <div class='evcal_db_data'>
                <p>
                    <input type="text" id="evcal_subheader_vendor" name="_evo_vendor_subheader" value="<?php echo esc_attr( $EVENT->get_prop('_evo_vendor_subheader') ); ?>" style="width:100%"/>
                    <label for="evcal_subheader_vendor"><?php _e('Section subtitle text', 'eventon'); ?></label>
                </p>
                <div class='evo_singular_tax_for_event <?= $this->tax_slug;?>'>
                    <?php echo EVO()->taxonomies->get_meta_box_content( $this->tax_slug, $EVENT->ID); ?>
                </div>
            </div>
        </div>
        <?php
    }

    public function save_event_post($fields, $post_id) {
        if (isset($_POST['_evo_vendor_subheader'])) {
            update_post_meta($post_id, '_evo_vendor_subheader', sanitize_text_field( $_POST['_evo_vendor_subheader']) );
        } else {
            delete_post_meta($post_id, '_evo_vendor_subheader');
        }
    }

    // Taxonomy Form Fields
    public function form_field_array($array, $tax, $event_tax_term = '') {
        if ($tax !==  $this->tax_slug) return $array;

        $array[ $this->tax_slug ] = array(
            'term_name' => array(
                'type' => 'text',
                'name' => __('Vendor Name', 'eventon'),
                'value' => ($event_tax_term ? $event_tax_term->name : ''),
                'var' => 'term_name',
                'tooltip'=> __('Changing the vendor name will create a new vendor after initial creation.')
            ),
            'description' => array(
                'type' => 'textarea',
                'name' => __('Vendor Description', 'eventon'),
                'var' => 'description',
                'value' => ($event_tax_term ? $event_tax_term->description : ''),
            ),            
            'img' => array(
                'type'=>'images',
                'name'=>__('Vendor Image/ Logo','eventon'),
                'var'=> 'img',
                'max_images'=> 1
            ),            
        );

        return $array;
    }

    public function tax_meta_array( $meta_data, $taxonomy, $class){
        $fields = $this->form_field_array( [], $taxonomy);
        if( !isset( $fields[ $taxonomy ] )) return $meta_data;
        foreach( $fields[ $taxonomy ] as $field => $value ){
            if( in_array( $field , array('term_name','description', 'submit') ) ) continue;

            $meta_data[ $this->tax_slug ][ $field ] = $field;

        }
        return $meta_data;
    }

    private function get_term_data($tax){
        $output = [];
        $TAX = new EVO_Tax();

        $terms = get_terms($tax, array('hide_empty'=>false));
        if ( $terms && ! is_wp_error( $terms ) ){
            
            $fields = $this->form_field_array([], $tax);
            $tax_fields = $fields[ $this->tax_slug ];
            
            foreach($terms as $term){

                $termmeta = $TAX->get_term_meta($tax,$term->term_id);

                $output[$term->term_id]['name'] = $term->name;
                $output[$term->term_id]['description'] = $term->description;

                // each additional data field
                foreach($tax_fields as $field=>$val){
                    if(in_array($field, array('name','description'))) continue;
                    if(empty($termmeta[$field])) continue;
                    $output[$term->term_id][$field] = $termmeta[$field];
                }
            }
        }
        return $output;
    }

    public function human_tax_name($array, $tax) {
        if ($tax === $this->tax_slug ) {
            $array[ $this->tax_slug ] = __('Event Vendor', 'eventon');
        }
        return $array;
    }
}