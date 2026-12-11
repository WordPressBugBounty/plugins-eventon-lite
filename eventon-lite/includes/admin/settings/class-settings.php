<?php
/**
 *	EventON Settings Main Object
 *	@version 2.6.1
 */
class EVO_Settings extends EVO_Settings_Designer{
	
	public $page; 
	public $focus_tab;
	public $current_section, $options_pre;
	private $tab_props = false;

	public function __construct(){
		$this->page = (isset($_GET['page']) )? sanitize_key( $_GET['page'] ):false;
		//$this->focus_tab = (isset($_GET['tab']) )? sanitize_text_field( urldecode($_GET['tab'])):'evcal_1';
		$this->current_section = (isset($_GET['section']) )? sanitize_key( urldecode($_GET['section'])):'';
		$this->options_pre = 'evcal_options_';
		

		// update focus tab based on page
			$page_tabs = array(
				'eventon'=>'evcal_1',
				'eventon-lang'=>'evcal_2',
				'eventon-styles'=>'evcal_3',
				'eventon-extend'=>'evcal_4',
				'eventon-support'=>'evcal_5',
			);
			if( $this->page && array_key_exists( $this->page, $page_tabs) ) $this->focus_tab = $page_tabs[ $this->page ];


		$this->options_pre = 'evcal_options_';

		
	}

// Styles and scripts
	public function load_styles_scripts(){
		wp_enqueue_media();	

		wp_enqueue_script('evcal_functions', EVO()->assets_path. 'js/eventon_functions.js', array('jquery'), EVO()->version ,true );

		wp_enqueue_style('settings_styles');
		wp_enqueue_script('settings_script');

		EVO()->elements->load_colorpicker();
	}

	public function register_ss(){
		$this->register_styles();
		$this->register_scripts();

		EVO()->elements->register_colorpicker();
	}
	public function register_styles(){
		wp_register_style( 'settings_styles',EVO()->assets_path.'lib/settings/settings.css','',EVO()->version);		
	}

	public function register_scripts(){
		wp_register_script('settings_script',EVO()->assets_path.'lib/settings/settings.js', array('jquery', 'jquery-ui-core', 'jquery-ui-sortable'), EVO()->version, true );
		wp_localize_script('settings_script', 'evoajax', [
	        'nonce' => wp_create_nonce('eventon_settings_save_nonce'),
	    ]);
		
		EVO()->elements->register_shortcode_generator_styles_scripts();

		// Extra settings
		add_filter( 'eventon_settings_3rdparty', array($this, 'settings'), 10, 1);
		add_action( 'eventon_settings_3rdparty_headers', array( $this, 'setting_headers' ), 10, 1 );

	}

// CONTENT
	public function print_page(){
			
		// Get current section
			//$this->focus_tab = (isset($_GET['tab']) )? sanitize_text_field( urldecode($_GET['tab'])):'eventon';
			$this->current_section = (isset($_GET['section']) )? sanitize_text_field( urldecode($_GET['section'])):'';	
			
		// Load eventon settings values for current tab
			$evcal_opt = $this->get_current_tab_values();	
		
		// OTHER options
				$genral_opt = get_option('evcal_options_evcal_1');

		// TABBBED HEADER	
		extract( array(
			'version'=>get_option('eventon_plugin_version'),
			'title'=>__('EventON Lite','eventon'),
			'tabs'=> apply_filters('eventon_settings_tabs',array(
				'eventon'=> 		__('Settings', 'eventon'), 
				'eventon-lang'=> 	__('Language', 'eventon'),
				'eventon-styles'=>	__('Styles', 'eventon'),
				'eventon-extend'=>	__('Extend', 'eventon'),
				'eventon-support'=>	__('Support', 'eventon'),
			)),
			'tab_page'=>'?page=',
			'tab_attr_field'=>'evcal_meta',
			'tab_attr_pre'=>'evcal_',
			'tab_id'=>'evcal_settings'
		) );	

		?>
		<div class="wrap ajde_settings <?php echo $this->focus_tab;?>" id='<?php echo $tab_id;?>'>
			<div class='evo_settings_header evodnix evoposst' style="top: 32px; z-index: 9;">
				<h2 class='settings_m_header evow100p'>
					<div class="evodfx evofxdrr evogap10 evofxaic">
						<svg id="evo_icon" viewBox="0 0 32 32" style='height: 30px;'><path d="<?php echo EVO()->elements->get_icon('evo_icon');?>"></path></svg>
						<?php echo $title;?> <a class='evotdn' href='<?php echo esc_url( admin_url( 'index.php?page=evo-changelog' ) ); ?>' title='<?php esc_attr_e( "What's new", 'eventon' ); ?>'><?php echo $version;?></a>

						<button id='evosetting_trig_collapse' class='evonobtn evobgt'>
							<svg class="evobr10 evopad10 evoHbgclg20 evotrans evotooltipfree U" data-d='<?php _e('Toggle Left Menu','eventon');?>' title="Close Menu" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.85719 3H15.1428C16.2266 2.99999 17.1007 2.99998 17.8086 3.05782C18.5375 3.11737 19.1777 3.24318 19.77 3.54497C20.7108 4.02433 21.4757 4.78924 21.955 5.73005C22.2568 6.32234 22.3826 6.96253 22.4422 7.69138C22.5 8.39925 22.5 9.27339 22.5 10.3572V13.6428C22.5 14.7266 22.5 15.6008 22.4422 16.3086C22.3826 17.0375 22.2568 17.6777 21.955 18.27C21.4757 19.2108 20.7108 19.9757 19.77 20.455C19.1777 20.7568 18.5375 20.8826 17.8086 20.9422C17.1008 21 16.2266 21 15.1428 21H8.85717C7.77339 21 6.89925 21 6.19138 20.9422C5.46253 20.8826 4.82234 20.7568 4.23005 20.455C3.28924 19.9757 2.52433 19.2108 2.04497 18.27C1.74318 17.6777 1.61737 17.0375 1.55782 16.3086C1.49998 15.6007 1.49999 14.7266 1.5 13.6428V10.3572C1.49999 9.27341 1.49998 8.39926 1.55782 7.69138C1.61737 6.96253 1.74318 6.32234 2.04497 5.73005C2.52433 4.78924 3.28924 4.02433 4.23005 3.54497C4.82234 3.24318 5.46253 3.11737 6.19138 3.05782C6.89926 2.99998 7.77341 2.99999 8.85719 3ZM6.35424 5.05118C5.74907 5.10062 5.40138 5.19279 5.13803 5.32698C4.57354 5.6146 4.1146 6.07354 3.82698 6.63803C3.69279 6.90138 3.60062 7.24907 3.55118 7.85424C3.50078 8.47108 3.5 9.26339 3.5 10.4V13.6C3.5 14.7366 3.50078 15.5289 3.55118 16.1458C3.60062 16.7509 3.69279 17.0986 3.82698 17.362C4.1146 17.9265 4.57354 18.3854 5.13803 18.673C5.40138 18.8072 5.74907 18.8994 6.35424 18.9488C6.97108 18.9992 7.76339 19 8.9 19H9.5V5H8.9C7.76339 5 6.97108 5.00078 6.35424 5.05118ZM11.5 5V19H15.1C16.2366 19 17.0289 18.9992 17.6458 18.9488C18.2509 18.8994 18.5986 18.8072 18.862 18.673C19.4265 18.3854 19.8854 17.9265 20.173 17.362C20.3072 17.0986 20.3994 16.7509 20.4488 16.1458C20.4992 15.5289 20.5 14.7366 20.5 13.6V10.4C20.5 9.26339 20.4992 8.47108 20.4488 7.85424C20.3994 7.24907 20.3072 6.90138 20.173 6.63803C19.8854 6.07354 19.4265 5.6146 18.862 5.32698C18.5986 5.19279 18.2509 5.10062 17.6458 5.05118C17.0289 5.00078 16.2366 5 15.1 5H11.5ZM5 8.5C5 7.94772 5.44772 7.5 6 7.5H7C7.55229 7.5 8 7.94772 8 8.5C8 9.05229 7.55229 9.5 7 9.5H6C5.44772 9.5 5 9.05229 5 8.5ZM5 12C5 11.4477 5.44772 11 6 11H7C7.55229 11 8 11.4477 8 12C8 12.5523 7.55229 13 7 13H6C5.44772 13 5 12.5523 5 12Z" fill="currentColor"></path></svg> 
						</button> 
						<p class=''>							
							<a class='evobgclg10 evoHbgcg5 evobr15 evopad5-10 evotdn' href='https://myeventon.com' target='_blank'><i class='fa fa-bolt evomarr5'></i>Upgrade to Full</a>
						</p>
						
					</div>
					<span class='evo_set_right'>
						<?php
						do_action('evo_admin_settings_header_right');

						// SETTINGS SAVED MESSAGE
							$updated_code = (isset($_POST['settings-updated']) && $_POST['settings-updated']=='true')? '<div class="evo_updated updatedx fade"><p>'.__('Settings Saved','eventon').'</p></div>':null;
							echo $updated_code;	
						?>
						<span class='evo_trig_form_save evo_admin_btn btn_blue'><?php _e('Save Changes','eventon');?></span>
					</span>
				</h2>
			</div>
		<?php

		require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/class-settings-content.php');
	}

// INITIATION
	function get_current_tab_values(){		
		$current_tab_number = substr($this->focus_tab, -1);
		EVO()->cal->reload_option_data( $this->focus_tab );

		$tab_props = $this->tab_props = EVO()->cal->get_op( $this->focus_tab  );

		return array( $current_tab_number => $tab_props );
	}

	function get_prop($field){
		if(!isset($this->tab_props[$field])) return false;
		return $this->tab_props[$field];
	}


// OTHER
	public function settings($array){

		$array[] = array('type'=>'sub_section_open',
			'name'=> __('Zoom','eventon'),
			'id'=> 'zoom'
		);
		$array[] = array('id'=>'evozm_note','type'=>'customcode',			
			'code'=> sprintf('<p class="evofz16">%s</p><p class="">%s <a href="%s" target="_blank">%s <i class="fa fa-arrow-right"></i></a></p>',
				"Seamless Zoom Integration",
				"Host professional virtual events without leaving your dashboard. Create Zoom meetings directly from your event settings and provide a seamless transition for your attendees from your event page to the Zoom meeting.",
				'https://myeventon.com/full',
				__('Available with EventON Full','eventon'),
			)
		);	
		$array[] = array('type'=>'sub_section_close');

		$array[] = array('type'=>'sub_section_open',
			'name'=> __('Webhooks','eventon'),
			'id'=> 'webhook'
		);
		$array[] = array('id'=>'evozm_note','type'=>'customcode',			
			'code'=> sprintf('<p class="evofz16">%s</p><p class="">%s <a href="%s" target="_blank">%s <i class="fa fa-arrow-right"></i></a></p>',
				"Automate Your Workflow with Webhooks",
				__('Connect EventON to Zapier and hundreds of other apps via Webhooks to automate tasks instantly. Trigger actions whenever an event is published, updated, or deleted, or when there is a change in RSVP or ticket status.'),
				'https://myeventon.com/full',
				__('Available with EventON Full','eventon'),
			)
		);	
		$array[] = array('type'=>'sub_section_close');

		return $array;
	}
	public function setting_headers( $arr){
		$arr['zoom'] = [__('Zoom','eventon'), '<i class="fa fa-vr-cardboard evomarr5 evofz18"></i>'];
		$arr['webhook'] = [__('Webhooks','eventon'), '<i class="fa fa-cloud evomarr5 evofz18"></i>'];
		return $arr;
	}
	public function settings_tab_start($args){
		?>
		<form class='evo_settings_form' method="post" action="">
			<?php settings_fields($args['field_group']); ?>
			<?php wp_nonce_field( $args['nonce_key'], $args['nonce_field'] );?>
		<div id="<?php echo esc_attr($args['tab_id']);?>" class="<?php echo esc_attr( implode(' ', $args['classes']) );?>">
			<div class="<?php echo esc_attr( implode(' ', $args['inside_classes']) );?>">
				<?php
	}
	public function settings_tab_end(){
		?></div></div><?php
	}
	

}