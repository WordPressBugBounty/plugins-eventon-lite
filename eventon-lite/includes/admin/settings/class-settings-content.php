<?php
/**
 * Settings Content
 * inside EVO_Settings()
 * @version 2.6
 */

?>
<div class='evo_settings_box'>	
<?php
// SETTINGS SAVED MESSAGE
	if(isset($_POST['settings-updated']) && $_POST['settings-updated']=='true'){
		echo '<div class="updated fade"><p>'. esc_html( __('Settings Saved','eventon') ).'</p></div>';
	} 
	
// TABS
switch ($this->focus_tab):	
	
	case "evcal_1":		
		// Event type custom taxonomy NAMES
		$event_type_names = evo_get_ettNames($evcal_opt[1]);
		$evt_name = $event_type_names[1];
		$evt_name2 = $event_type_names[2];

		$this->settings_tab_start(array(
			'field_group'=>'evcal_field_group',
			'nonce_key'=>AJDE_EVCAL_BASENAME,
			'nonce_field'=>'evcal_noncename',
			'tab_id'=>'evcal_1',
			'classes'=>array('evcal_admin_meta'. 'evcal_focus'),
			'inside_classes'=> array('evo_inside')
		));		
					
			require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/class-settings-settings.php');
			
			$settings = new evo_settings_settings($evcal_opt);			
			
			$this->print_ajde_customization_form($settings->content(), $evcal_opt[1]);
		
		$this->settings_tab_end();


		// lightbox
		EVO()->lightbox->admin_lightbox_content(array(
			'class'=>'evo_log_lightbox', 
			'content'=>"<p class='evo_lightbox_loading'></p>",
			'title'=>__('EventON System Log','eventon'),
			'width'=>'900'
			)
		);

		?>	
		</form>

		<?php /*
		<div class='evomart20 evopad30 evobr20 evomar20' style="background-color: #ffe4af;">
			<h3 class='evomar0i'><i class='fa fa-bullhorn evomarr10'></i> EventON News</h3>
			<p class='evomar0i evomart10i evodfx evofxdrr evofxjcsb'>We are currently working on the 2.6 version for EventON Lite! Hoping to add lot of cool features!<i>Oct 5, 2026</i></p>
		</div>
		*/?>

		
	
<?php  
	break;
		
	// LANGUAGE TAB
	case "evcal_2":		
			
		include_once('class-settings-language.php');
		include_once('settings_language_tab.php');

		$settings_lang = new evo_settings_lang($evcal_opt);
		$settings_lang->get_content();
	
	break;
	
	// STYLES TAB
	case "evcal_3":
		
		echo '<form method="post" action="">';
		
		//settings_fields('evcal_field_group'); 
		wp_nonce_field( AJDE_EVCAL_BASENAME, 'evcal_noncename' );
				
		// styles settings tab content
		require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/settings_styles_tab.php');
	
	break;
	
	// Extend TAB
	case "evcal_4":
		
		// Addons settings tab content
		require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/settings_extend_tab.php');
	
	break;
	
	// support TAB
	case "evcal_5":
		
		// Addons settings tab content
		require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/settings_support_tab.php');
	
	break;	
	
		
	// ADVANDED extra field
	case "extra":
	
		// advanced tab content
		require_once(AJDE_EVCAL_PATH.'/includes/admin/settings/settings_advanced_tab.php');		
		
	break;


	// pluggable	
	default:
		do_action('eventon_settings_tabs_'. $this->focus_tab );
	break;
		
endswitch;

echo "</div>";
echo "</div>";