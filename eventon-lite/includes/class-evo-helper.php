<?php
/** 
 * Helper functions to be used by eventon or its addons
 * front-end only 
 * @version 2.4.5
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class evo_helper{	
	public $options2;
	public $opt2 = array();
	public $debug = 'good';
	
	public function __construct(){
		$this->opt2 = EVO()->cal->get_op('evcal_2');
	}


	// Process permalink appends
		public function process_link($link,  $var, $append, $force_par = false){
			if(strpos($link, '?')=== false ){

				if($force_par){
					if( substr($link,-1) == '/') $link = substr($link,0,-1);
					$link .= "?".$var."=".$append;
				}else{
					if( substr($link,-1) == '/') $link = substr($link,0,-1);
					$link .= "/".$var."/".$append;
				}
				
			}else{
				$link .= "&".$var."=".$append;
			}
			return $link;
		}
		

	// convert array to data element values - 3.1 / U 4.1
		public function array_to_html_data($array){
			$html = '';
			foreach($array as $k=>$v){
				if( is_array($v)) $v = htmlspecialchars( wp_json_encode($v), ENT_QUOTES);
				//$html .= 'data-'. $k .'="'. $v .'" ';
				$html .= 'data-'. $k ."='". $v ."'";
			}
			return $html;
		}
		public function print_array_to_html_data( $array ){
			echo $this->array_to_html_data( $array );
		}
		

	// sanitization
		// @since 2.4.5
		public function validate_request( 
			$nonce_field = 'nn', 
			$nonce_action = 'eventon_admin_nonce', 
			$capability = 'edit_eventons', //3 string|array|false -- array( array( 'edit_post', $post_id ), 'manage_eventon_terms' ),
			$require_admin = false, //4
			$require_auth = true, //5
			$output_type = 'json', //6
			$use_admin_referer = false, //7
			$verify_guest_nonce = true, //8
			$query_key = '', //9
			$require_all_caps = false //10 true = user must have every capability listed
		) {
			$error_msg = '';
			
			// Check if in admin context if required
			if ( $require_admin && ! is_admin() ) {
				$error_msg = __( 'Only available in admin side.', 'eventon' );
			}
			// Check authentication if required
			elseif ( $require_auth && ! is_user_logged_in() ) {
				$error_msg = __( 'Authentication required', 'eventon' );
			}
			// Verify user permissions if capability is specified
			elseif ( ! empty( $capability ) && ! $this->user_has_capability( $capability, $require_all_caps ) ) {
				EVO_Debug( 'Unauthorized access attempt to ' . $nonce_action );
				$error_msg = __( 'You do not have proper permission', 'eventon' );
			} 
			// admin referer check
			elseif ( $use_admin_referer ) {
				if ( ! check_admin_referer( $nonce_action, $nonce_field ) ) {
					EVO_Debug( 'Nonce failed for ' . $nonce_action );
					$error_msg = __( 'Nonce or referrer validation failed', 'eventon' );
				}
			} 
			// Verify nonce
			elseif ( empty( $_REQUEST[ $nonce_field ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST[ $nonce_field ] ) ), $nonce_action ) ) {

				// @since 5.0.3 disable nonce verification only for event loading
				if ( $query_key == 'evo_load_events' && EVO()->cal->check_yn( 'evo_dis_nonce' ) ) return true;

				if ( is_user_logged_in() || $verify_guest_nonce ) {
					EVO_Debug( 'Nonce failed for ' . $nonce_action );
					$error_msg = __( 'Nonce validation failed', 'eventon' );
				}
			}

			// Handle output based on $output_type
			if ( $error_msg ) {
				if ( $output_type === 'json' ) {
					wp_send_json( array( 'status' => 'bad', 'msg' => $error_msg ) );
				} else {
					wp_die( esc_html( $error_msg ) );
				}
			}

			return true;
		}

		/**
		 * @param string|array $caps  'edit_eventons'
		 *                            array( 'edit_eventons', 'manage_eventon_terms' )
		 *                            array( array( 'edit_post', $post_id ), 'manage_eventon_terms' )
		 *                            array( 'manage_eventon_terms', 'post_author' => $post_id )
		 * @param bool $require_all   true = must have all, false = any one is enough
		 */
		public function user_has_capability( $caps, $require_all = false ) {
			$caps = (array) $caps;

			// Post author always passes
			if ( isset( $caps['post_author'] ) ) {
				$user_id = get_current_user_id();
				$post_id = absint( $caps['post_author'] );
				unset( $caps['post_author'] );

				if ( $user_id && $post_id && (int) get_post_field( 'post_author', $post_id ) === $user_id ) return true;
				if ( empty( $caps ) ) return false;
			}

			foreach ( $caps as $cap ) {
				$has = current_user_can( ...(array) $cap ); // works for 'cap' and array( 'meta_cap', $id )
				if ( $has !== $require_all ) return $has;   // any: first true wins, all: first false fails
			}

			return $require_all;
		}

		/**
		 * Stop the request unless the post is an event the current user can edit.
		 * Call after validate_request(), which handles the nonce.
		 * @since 2.6.2
		 */
		public function validate_event_edit( $event_id, $tax = '' ){
			$event_id = absint( $event_id );

			$valid = $event_id 
				&& get_post_type( $event_id ) === 'ajde_events' 
				&& current_user_can( 'edit_post', $event_id )
				&& ( $tax === '' || is_object_in_taxonomy( 'ajde_events', $tax ) );

			if( !$valid ){
				wp_send_json( array( 'status' => 'bad', 'msg' => __( 'You do not have proper permission', 'eventon' ) ) );
			}
			return true;
		}

		// Sanitize lang string  @5.1.3
		public function sanitize_lang( $value, $default = 'L1' ){
			if( !is_scalar( $value ) ) return $default;

			$value = sanitize_text_field( wp_unslash( (string) $value ) );

			// must start with l/L followed by 1–3 digits; anything after is ignored
			if( preg_match( '/^l(\d{1,3})/i', $value, $m ) ){
				$num = (int) $m[1];
				if( $num >= 1 ) return 'L' . $num;
			}
			return $default;
		}

		/**
		 * Extract a non-negative repeat index from a value like "26" or "26event_x".
		 */
		function sanitize_ri( $value, $default = 0 ){
			if( !is_scalar( $value ) ) return $default;
			if( preg_match( '/^(\d{1,5})/', (string) $value, $m ) ) return (int) $m[1];
			return $default;
		}

		// @+ 4.0.3
		public function sanitize_array($array){
			return $this->recursive_sanitize_array_fields($array);
		}
		public function recursive_sanitize_array_fields($array){
			if(is_array($array)){
				$new_array = array();
				foreach ( $array as $key => $value ) {
		        	if ( is_array( $value ) ) {
		        		$key = sanitize_title($key);
		            	$new_array[ $key ] = $this->recursive_sanitize_array_fields($value);
		        	}
		        	else {
		            	$new_array[ $key ] = sanitize_text_field( $value );
		        	}
	    		}

	    		return $new_array;
	    	}else{
	    		return sanitize_text_field( $array );	    		
	    	}
		}		

		public function sanitize_xss($value){
			return str_replace(array(
				'alert(', 'onanimationstart', 'onclick'
			), '', $value);
		}

		// check ajax submissions for sanitation and nonce verification
		// @+3.1
		public function process_post($array, $nonce_key='', $nonce_code='', $filter = true){
			$array = $this->recursive_sanitize_array_fields( $array);

			if( !empty($nonce_key) && !empty($nonce_code)){

				if( !wp_verify_nonce( $array[ $nonce_key], $nonce_code ) ) return false;
			}

			if($filter)	$array = array_filter( $array );
			return $array;
		}	

		// sanitize html content @u 4.5.3
			// expects slashed content (as in $_POST) and returns it slashed
			function sanitize_html($content){
				if( is_array( $content ) ) return array_map( array( $this, 'sanitize_html' ), $content );

				if( !EVO()->cal->check_yn('evo_sanitize_html','evcal_1')){
					// same rule as WP core: only trusted users can save unfiltered HTML
					return current_user_can( 'unfiltered_html' ) ? $content : wp_slash( wp_kses_post( wp_unslash( $content ) ) );
				}

				return wp_slash( wp_kses( wp_unslash( $content ), apply_filters('evo_sanitize_html', array( 
				    'a' => array(
				        'href' => array(),
				        'title' => array()
				    ),
				    'br' => array(),
				    'p' => array(),
				    'i' => array(),
				    'b' => array(),
				    'u' => array(),			    
				    'ul' => array(),
				    'li' => array(),
				    'br' => array(),
				    'em' => array(),
				    'strong' => array(),
				    'span' => array(),
				    'font' => array('color' => array()),
				    'img' => array(
				    	'src'      => true,
				        'srcset'   => true,
				        'sizes'    => true,
				        'class'    => true,
				        'id'       => true,
				        'width'    => true,
				        'height'   => true,
				        'alt'      => true,
				        'align'    => true,
				    ),
				) ) ) );
			}
			function sanitize_html_for_eventtop( $content ){
				return wp_kses( $content, apply_filters('evo_sanitize_html_eventtop',
					array( 				    
				    'i' => array(),
				    'b' => array(),
				    'u' => array(),			    
				    'br' => array(),
				    'em' => array(),
				    'strong' => array(),
				    'img' => array(
				    	'src'      => true,
				        'srcset'   => true,
				        'sizes'    => true,
				        'class'    => true,
				        'id'       => true,
				        'width'    => true,
				        'height'   => true,
				        'alt'      => true,
				        'align'    => true,
				    ),
				) ) );
			}

	// Timezones
		//@2.3
		private function __get_evo_timezone_choices($selected_zone, $locale = null ){
			return apply_filters(
				'evo_events_timezone_choice',
				wp_timezone_choice( $selected_zone, $locale ),
				$selected_zone,
				$locale
			);
		}

		// return readable list of wp based timezone values @4.7.1
		function get_modified_wp_timezone_list($unix = ''){
			// using WP timezones
			$html = $this->__get_evo_timezone_choices('UTC');

			preg_match_all('/<option value="([^"]+)"[^>]*>/', $html, $matches);
			$tzs = $matches[1];

			$DD = new DateTime( 'now' );
			$updated_zones = ['UTC' => '(GMT+00:00) Universal Time UTC'];

			// if unix is passed adjust according to time present in unix
			//if( !empty( $unix ))	$DD->setTimestamp( $unix );

			foreach($tzs as $tz_string ){

				if(	strpos($tz_string, 'UTC') !== false ) continue;

				try {
					$DD->setTimezone( new DateTimeZone( $tz_string ));
				}
				catch (Exception $e) {
					// invalid timezone name
					error_log(print_r($e->getMessage(), TRUE));
					continue;
				}

				$updated_zones[ $tz_string ] = '(GMT'. $DD->format('P').') '. $tz_string;
				
			}

			return $updated_zones;
		}

		// @updated 4.5.7
		// $unix value passed to calculate DST for a given date - otherwise DST for now
		function get_timezone_array( $unix = '' , $adjusted = true) {
			return $this->get_modified_wp_timezone_list( $unix );
		}
		
		// return time offset from saved timezone values @4.5.2
		public function _get_tz_offset_seconds( $tz_key, $unix = ''){

			$DD = new DateTime( 'now' );

			// set passed on tz key
			try {
				$DD->setTimezone( new DateTimeZone( $tz_key ));
			}
			catch (Exception $e) {
				// invalid timezone name
				error_log(print_r($e->getMessage(), TRUE));	
				$DD->setTimezone( new DateTimeZone( 'UTC' ));			
			}

			if( !empty( $unix ))	$DD->setTimestamp( $unix );

			$GMT_value = $DD->format('P');

			// if it is UTC 0
			if(strpos($GMT_value, '+0:') !== false)	return 0;

			// alter
			if(strpos($GMT_value, '+') !== false){
				$ss = str_replace('+', '-', $GMT_value);
			}else{
				$ss = str_replace('-', '+', $GMT_value);	
			}

			// convert to seconds
			sscanf($ss, "%d:%d", $hours, $minutes);

			return $hours * 3600 + $minutes * 60;
		}

		// return GMT value
		function get_timezone_gmt($key, $unix = false){

			$DD = new DateTime();
			if($unix) $DD->setTimestamp($unix);
			$DD->setTimezone( new DateTimeZone( $key ));

			return 'GMT'. $DD->format('P');
		}

	// ICS modifications

		// return utc offset time for unix
		function get_ics_format_from_unix( $unix, $sep = true){
			
			$enviro = new EVO_Environment();

			$unix = $unix - $enviro->get_UTC_offset();

			if(!$sep) return $unix;
			
			$new_timeT = gmdate("Ymd", $unix);
			$new_timeZ = gmdate("Hi", $unix);
			return $new_timeT.'T'.$new_timeZ.'00Z';
		}

		// Escape ICS text
			function esc_ical_text( $text='' ) {
				
			    $text = str_replace("\\", "", $text);
			    $text = str_replace("\r", "\r\n ", $text);
			    $text = str_replace("\n", "\r\n ", $text);
			    $text = str_replace(",", "\, ", $text);
			    $text = EVO()->calendar->helper->htmlspecialchars_decode($text);
			    return $text;
			}

	// Humanly readable time
	// @added 2.5
		function get_human_time($time){

			$output = '';
			$minFix = $hourFix = $dayFix = 0;

			$day = $time/(60*60*24); // in day
			$dayFix = floor($day);
			$dayPen = $day - $dayFix;
			if($dayPen > 0)
			{
				$hour = $dayPen*(24); // in hour (1 day = 24 hour)
				$hourFix = floor($hour);
				$hourPen = $hour - $hourFix;
				if($hourPen > 0)
				{
					$min = $hourPen*(60); // in hour (1 hour = 60 min)
					$minFix = floor($min);
					$minPen = $min - $minFix;
					if($minPen > 0)
					{
						$sec = $minPen*(60); // in sec (1 min = 60 sec)
						$secFix = floor($sec);
					}
				}
			}
			$str = "";
			if($dayFix > 0)
				$str.= $dayFix . " " . ( $dayFix > 1 ? evo_lang('Days') : evo_lang('Day') );
			if($hourFix > 0)
				$str.= ' '. $hourFix . ' '. ( $hourFix > 1 ? evo_lang('Hours') : evo_lang('Hour') );
			if($minFix > 0)
				$str.= ' '. $minFix . ' '. ( $minFix > 1 ? evo_lang('Minutes') : evo_lang('Minute') );
			//if($secFix > 0)	$str.= $secFix." sec ";
			return $str;
		}

}