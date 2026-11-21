<?php
/**
 * EVO_HIGH Class
 * Event Highlights Section
 * @version 2.6
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class EVO_HIGH {
    public $opt;

    public function __construct() {
        add_action('admin_init', array($this, 'admin_init'));

        // Frontend event card integration
        add_filter('eventon_eventcard_boxes', array($this, 'eventcard_inclusion'), 10, 1);
        add_filter('eventon_eventcard_array', array($this, 'eventcard_array'), 10, 4);
        add_filter('evo_eventcard_adds', array($this, 'eventcard_adds'), 10, 1);
        add_filter('eventon_eventCard_evo_high', array($this, 'frontend_box'), 10, 3);

        // Custom icon for FAQs
        add_filter('eventon_custom_icons', array($this, 'custom_icons'), 10, 1);
    }   

    public function admin_init() {
        // Event meta box
        add_filter('eventon_event_metaboxs', array($this, 'event_metabox'), 10, 2);
        add_action('evo_event_main_boxes', array($this, 'event_box_content'), 10, 2);
        add_filter('eventon_event_metafields', [$this, 'event_meta_fields'],10, 2);
    }

    // Frontend Integration
    public function eventcard_inclusion($array) {
        $array['evo_high'] = array('evo_high', __('Highlights', 'eventon'));
        return $array;
    }

    public function custom_icons($array) {
        $array[] = array(
            'id' => 'evcal__evo_high',
            'type' => 'icon',
            'name' => __('Event Highlights Icon', 'eventon'),
            'default' => 'fa-asterisk'
        );
        return $array;
    }

    public function frontend_box($object, $helpers, $EVENT) {

        ob_start();

        $inside_item_class = 'evopad5-10 evobr10 evobgclg20';
        foreach($this->fields( $EVENT) as $field){

            $fieldID = $field['id'];

            if( !$EVENT->get_prop( $fieldID )) continue;
            if( !isset($field['icon'])) continue;

            $icon = $field['icon'];
            $value = $EVENT->get_prop( $fieldID );
            $option = $field[ 'options'][ $value ];
            $setValue = $option[0];

            // for sub child option
            if( isset( $option[1]) && is_array( $option[1] ) ){
                $childID = $option[1][2];
                $childOptions = $option[1][1];
                $childValue = $option[1][3];

                $setValue = $childOptions[ $childValue ];

                // front end extra adds
                if( isset($option[1]['front'])){
                    $setValue .= ' '. $option[1]['front'];
                }
            }

            echo "<div class='evodfx evofxdrr evogap10 evofxaic {$inside_item_class}'>
                <i class='{$icon}'></i>
                <p class=''>{$setValue}</p>
            </div>";
        }

        $inside_content = ob_get_clean();

        if( empty($inside_content)) return;

        ob_start();
        ?>
        <div class='evo_metarow_high evo_metarow_highlights evorow evcal_evdata_row evcal_evrow_sm <?php echo $helpers['end_row_class']; ?>' data-event_id='<?php echo $EVENT->ID; ?>'>
            <span class='evcal_evdata_icons'><i class='fa <?php echo get_eventON_icon('evcal__evo_high', 'fa-asterisk', $helpers['evOPT']); ?>'></i></span>
            <div class='evcal_evdata_cell'>
                <h3 class='evo_h3'><?php echo __( 'Highlights','eventon' ); ?></h3>
                <?php if (!empty($EVENT->get_prop('_evo_high_subheader')) ) : ?>
                    <p class='evo_high_subtitle evomarb15i'><?php echo $EVENT->get_prop('_evo_high_subheader'); ?></p>
                <?php endif; ?>

                <div class='evo_high_data evodfx evogap10 evofxdrr evofxww evopadt10'>
                    <?php echo $inside_content;?>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function eventcard_array($array, $pmv, $eventid, $__repeatInterval) {
        $array['evo_high'] = array(
            'event_id' => $eventid,
            'x' => 1,
            '__repeatInterval' => (!empty($__repeatInterval) ? $__repeatInterval : 0)
        );
        return $array;
    }

    public function eventcard_adds($array) {
        $array[] = 'evo_high';
        return $array;
    }




    // Event Post Meta Box
    public function event_metabox($array, $EVENT) {
        $new_metabox = array(
            'id' => 'evo_high',
            'name' => __('Highlights', 'eventon'),
            'variation' => 'customfield',
            'hiddenVal' => '',
            'iconURL' => get_eventON_icon('evcal__evo_high', 'fa-asterisk', $this->opt),
            'iconPOS' => '',
            'type' => 'code',
            'content' => '',
            'slug' => 'evo_high'
        );
        
        $array[] = $new_metabox;

        return $array;
    }

    private function fields($EVENT){
        $class_add = ' evopadb15 evomarb15';
        return [
        [
            'type' => 'step_buttons',
            'label' => __('Is there an age restriction for the event?', 'eventon'),
            'row_class'=> 'evoborderb' . $class_add,
            'id' => 'evo_age_restrict',
            'value' => $EVENT->get_prop('evo_age_restrict'),
            'options'=> [
                'all'=> [ 
                    __('All ages allowed','eventon') 
                ],
                'age'=> [ 
                    __('There is an age restriction','eventon') ,
                    [
                        __('Allowed ages','eventon'),
                        [
                            '2'=> '2+',
                            '3'=> '3+',
                            '4'=> '4+',
                            '5'=> '5+',
                            '6'=> '6+',
                            '7'=> '7+',
                            '8'=> '8+',
                            '9'=> '9+',
                            '10'=> '10+',
                            '11'=> '11+',
                            '12'=> '12+',
                            '13'=> '13+',
                            '14'=> '14+',
                            '15'=> '15+',
                            '16'=> '16+',
                            '17'=> '17+',
                            '18'=> '18+',
                            '19'=> '19+',
                            '20'=> '20+',
                            '21'=> '21+',
                        ],
                        'evo_eventedit_res_age',
                        $EVENT->get_prop('evo_eventedit_res_age'),
                        '18',
                        'front'=> __('Age Limit','eventon'),
                    ],
                ],
                'parent'=> [ 
                    __('Parent or gaurdian needed','eventon'),
                    [
                        __('What age need parent or guardian?','eventon'),
                        [
                            'u14'=> __("Under 14",'eventon'),
                            'u16'=> __("Under 16",'eventon'),
                            'u18'=> __("Under 18",'eventon'),
                            'u20'=> __("Under 20",'eventon'),
                            'u21'=> __("Under 21",'eventon'),
                        ],
                        'evo_eventedit_res_par',
                        $EVENT->get_prop('evo_eventedit_res_par'),
                        'u18',
                        'front'=> __('with parent or legal gaurdian','eventon'),
                    ],                                  

                ],
            ],
            'icon'=> 'fa fa-id-card'
        ],
        [
            'type' => 'step_buttons',
            'label' => __('Is there parking at the event?', 'eventon'),
            'id' => 'evo_parking',
            'row_class'=> 'evoborderb' . $class_add,
            'value' => $EVENT->get_prop('evo_parking'),
            'options'=> [
                'free'=> [ __('Free Parking','eventon') ],
                'paid'=> [ __('Paid Parking','eventon') ],
                'no'=> [ __('No Parking Options','eventon') ],
            ],
            'icon'=> 'fa fa-square-parking'
        ],[
            'type' => 'step_buttons',
            'label' => __('Wheelchair Accessibility', 'eventon'),
            'id' => 'evo_wheelchair',
            'row_class'=> 'evoborderb' . $class_add,
            'value' => $EVENT->get_prop('evo_wheelchair'),
            'options'=> [
                'level'=> [ __('Level Access','eventon') ],
                'ramps'=> [ __('Ramps Available','eventon') ],
                'elevator'=> [ __('Elevator Available','eventon') ],
                'no'=> [ __('Not Wheelchair Friendly','eventon') ],
            ],
            'icon'=> 'fa fa-wheelchair',
            'multi'=> true
        ],[
            'type' => 'step_buttons',
            'label' => __('Food at the event', 'eventon'),
            'id' => 'evo_food',
            'value' => $EVENT->get_prop('evo_food'),
            'options'=> [
                'byob'=> [ __('BYOB bring your own food','eventon') ],
                'provided'=> [ __('Food provided','eventon') ],
                'purchase'=> [ __('Food can be purchased','eventon') ],
                'no'=> [ __('No food or beverages allowed at the event','eventon') ],
            ],
            'icon'=> 'fa fa-utensils',
            'multi'=> true
        ]
        ];
    }
    public function event_box_content($mBOX, $EVENT) {

        if( $mBOX['id'] != 'evo_high') return;
        ?>
        <div class='evcal_data_block_style1'>
            <div class='evcal_db_data'>
                <p class='evopadb15i'><?php _e('Include specific information about the event, that is useful to know for attendees prior to the event.','eventon');?></p>
                <p class='evopadb15i'>
                    <input type="text" id="evcal_subheader_high" name="_evo_high_subheader" value="<?php echo $EVENT->get_prop('_evo_high_subheader'); ?>" style="width:100%" placeholder="<?php _e('Section subtitle text', 'eventon'); ?>"/>
                </p>

                <div class='evo_edit_fieldbox_highlights'>
                <?php
                echo EVO()->elements->process_multiple_elements( $this->fields( $EVENT ) );
                ?>
                </div>
                
            </div>

            <div class='evobgclg8 evopad5-15 evobr10'>
                <p class='evodfx evofxdrr evofxaic evopad0i evofxjcsb'>
                    <span class=''><i class='fa fa-lightbulb evomarr10'></i>Add unlimited custom highlights with</span> 
                    <a href='https://www.myeventon.com/' target='_blank' class='evobgclg20 evoHbgclg30 evotrans evobr10 evopad5-10 evotdn' style="margin-left: 10px;">EventON Full <i class='fa fa-chevron-right evomarl5'></i></a>
                </p>
            </div>
        </div>
        <?php
    }

    // add highlights field keys to event post meta array
    public function event_meta_fields( $array, $event_id){
        $array[] = '_evo_high_subheader';
        $array[] = 'evo_age_restrict';
        $array[] = 'evo_eventedit_res_age';
        $array[] = 'evo_eventedit_res_par';
        $array[] = 'evo_parking';
        $array[] = 'evo_wheelchair';
        $array[] = 'evo_food';
        return $array;
    }


}