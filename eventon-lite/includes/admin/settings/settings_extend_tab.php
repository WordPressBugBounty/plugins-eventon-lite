<?php
/**
 * EventON Settings Tab for extending
 * @version Lite 2.6
 */

?>
<style type='text/css'>
	.evo_set_right{display: none;}
</style>
<div id="evcal_4" class="postbox evcal_admin_meta curve" style='overflow: hidden;padding:20px'>	
	<div class='evo_extend_page inside'>
		<div class='evo_ft_compare'>
			
			<div class=''>
				
				<p class='evottu evomarb5i'>EventON Full</p>
				<h2 class='evoff_1 evofz36i evofw800i'>Ready to Scale?</h2>
				<p class='evofz14i evopadb20i'>Thank you for using EventON Lite. Unlock the full power of EventON for better event management, smarter automation, AI assistance, advanced customization and the entire EventON addon ecosystem with <a href='/full'>EventON Full.</a></p>
				<p><a class='evo_btn' href='https://myeventon.com/full' target='_blank'><?php _e('Explore EventON Full');?> <i class='fa fa-arrow-right'></i></a></p>				
			</div>

			<div class='evodfx evofxdrr evofxww evopadt20i' style="gap:10px;">
				<?php 

				foreach([
					['fa fa-robot', 'Automation', 'Automate cleanup of past and completed events.'],
					['fa fa-plug', 'Addons', 'Capability to use all eventON addons.'],
					['fa fa-wand-magic-sparkles', 'AI', 'Use AI assistance on more event data fields.'],
					['fa fa-language', 'Language & Localization', 'Language corresponding events & AI powered translations.'],
					['fa fa-image', 'Unlimited Images', 'Add unlimited event images to events.'],
					['fa fa-filter', 'Multi Data Types', 'Advanced multi data types for event data re-use, sync and populating.'],
					['fa fa-microphone', 'Expanded Organizers', 'Rearrange organizers, set multiple organizer images, set related organizers & customize how organizer link is open.'],

					['fa fa-fill', 'EventTop', 'Customize EventTop text colors for each event, choose from more eventTop designs & EventTop layout designer.'],
					['fa fa-asterisk', 'Custom Highlights', 'Add unlimited custom event highlights'],
					['fa fa-map', 'Advanced Geolocation', 'Localized maps, open location in maps, type address to get directions, pick location on map'],
					['fa fa-circle-question', 'FAQs', 'Create, sync and assign unlimited FAQs to events'],
					['fa fa-globe', 'Virtual Events', 'After event content and ability to choose when to show'],
						
				] as $D){
					echo "<div class='evobr15 evopad30 ".( $D[3]?? '')." evoboxbb' style='background-color:#e5f7ff; flex-basis:32%'>					
						<p class='evofz16i evofw800i evoff_1i'><i class='{$D[0]} evofz18i evomarb10i'></i><br/>{$D[1]}</p>
						<p class='evofz14i'>{$D[2]}</p>
					</div>";
				}
				?>
				

			</div>

			<h2 class='evoff_1 evofz24i evomarb20i evomart30i'><i class='fa fa-bolt evomarr10'></i> More Capabilities Included</h2>
			<div class='evodfx evofxdrr evogap10'>
				<?php 
				foreach([
					'Custom Meta Fields' => ['Set field visible time','File upload field type'],					
					'Advance Options' => ['Set custom query data size','Cache calendar event data for speed','Set HTTP communication method'],
					'Single Event Page' => ['Ability to hide event title on single event page'],
					'Third Party' => ['Zoom API support','Webhooks support', 'More AI features'],
				] as $FF=>$F){
					echo "<div class='evofxb25 evoboxbb evobr10 evopad15' style='background-color:var(--evoclg10)'>";
					echo "<p class='evofz16i evoff_1i'>{$FF}</p>";
				    echo "<p class='evodfx evofxdrc evogap10 evofwww evopadb20i'>";

				    foreach ($F as $g) {
				        echo "<span class=''>{$g}</span>";
				    }

				    echo "</p>";
				    echo "</div>";
				}
				?>
			</div>

			<h2 class='evoff_1 evofz24i evomarb20i evomart30i'><i class='fa fa-layer-group marr10'></i> Choose the Right Level for Your Needs</h2>

			<?php
			// Comparisons
			$comparison = [
			    'Core Calendar' 			=> ['Included','Included'],
			    'AI Assistance' 			=> ['Standard','Extensive'],
			    'Organizers' 				=> ['Standard', 'Extensive'],
			    'Event Images' 				=> ['Limited','Unlimited'],
			    'Locations & Maps' 			=> ['Basic','Advanced'],
			    'Language Support' 			=> ['Basic','Multiple & Advanced'],
			    'Event Highlights' 			=> ['Basic','Custom unlimited'],
			    'FAQs' 						=> ['-','Unlimited'],
			    'Virtual Events Features' => ['Basic','Extended'],
			    'Compatibility with EventON Addons' => ['-','Included'],
			];

			$last_key = array_key_last($comparison); 

			?>

			<div class='evoboxbb evobr10 evoofh' style=''>
			    <div class='evodfx'>
			        <div class='evofx_1'>
			        	<div class='evofx_1 evopad20 evoff_1 evopadl10 evoboxbb' style="height:50px;padding: 20px 10px;">Features</div>
			            <?php  foreach($comparison as $feature => $included): ?>
			                <div class='evopad10i <?php echo ($feature === $last_key) ? '' : 'evoborderb'; ?> evoboxbb' style='height:40px;'>
			                    <span class='evofz14'><?php echo esc_html($feature); ?></span>
			                </div>
			            <?php endforeach; ?>
			        </div>

			        <div class='evofxb20 evofct'>
			        	<div class='evofxb20 evopad20 evofct evofw700 evotac evoboxbb' style="height:50px;">Lite</div>
			            <?php  foreach($comparison as $feature => $included): ?>
			                <div class='evopad10i evotac evoboxbb <?php echo ($feature === $last_key) ? '' : 'evoborderb'; ?>' style='height:40px;'>
			                    <?php echo $included[0];?>
			                </div>
			            <?php endforeach; ?>
			        </div>

			        <div class='evofxb20 evofct evobgclg8 evobr15'>
			        	<div class='evofxb20 evopad20 evofct evofw700 evotac evoboxbb' style='height:50px;'>Full</div>
			            <?php  foreach($comparison as $feature => $included): ?>
			                <div class='evopad10i evotac evoboxbb <?php echo ($feature === $last_key) ? '' : 'evoborderb'; ?>' style='height:40px;'>
			                    <?php echo $included[1];?>
			                </div>
			            <?php endforeach; ?>
			        </div>

			    </div>
			</div>

			<div class=''>
				<h2 class='evoff_1 evofz24i evomarb0i evomart30i'>Go Pro. Unlock the complete EventON ecosystem</h2>
				<p class='evofz16i'>Take your event calendar to the next level with EventON Full.</p>
				<p class='evomart20i'><a class='evo_btn prime' href='https://myeventon.com/full' target='_blank'><?php _e('Get the Complete EventON Experience');?> <i class='fa fa-arrow-right'></i></a></p>
			</div>	

			<?php 
			/*
			<h3 style='    text-transform: uppercase;font-size: 36px; font-weight: 900;'><?php esc_html_e('Compare Calendars','eventon');?></h3>

			<div class='evoft_row fixed_top'>
				<div class='evoft_cell' style='background-color: #42c2f3'>
					<h3><a href='https://myeventon.com' target='_blank'><?php esc_html_e('EventON','eventon');?></a> <?php esc_html_e('Full Version','eventon');?></h3>
				</div>
				<div class='evoft_cell' style='background-color: #ffd548'>
					<h3><a href='https://myeventon.com/lite' target='_blank'><?php esc_html_e('EventON Lite','eventon');?></a></h3>
				</div>
			</div>


			// 2023.9.11
			foreach( array(
				array(__('Support daily, hourly, weekly, monthly, yearly and custom repeat events','eventon'),
					'Support daily, weekly, monthly, yearly and custom repeat events',
						__('General Features','eventon')),
				array(__('Interactive Shortcode Generator','eventon'),__('Interactive Shortcode Generator','eventon')),
				//array(__('','eventon'),__('','eventon')),
				array('Language corresponding events','—'),
				array('Event custom timezone text','—'),
				array('Autonomous Functions - Auto move past events to trash and set all past events as completed','No Autonomous Functions'),
				array('Remove EventON generated meta data from website header','Meta data stays on all the time'),
				array('Hide add eventon shortcode generator button from wp-admin','Can not hide'),
				array('Custom event calendar WP_Query methods for faster loading','Basic WP_Query method'),
				array('Add additional images to an event','Support one featured event image'),
				array('Gutenberg Calendar Block','same'),
				array('Elementor Basic Widget','same'),
				array('Diagnose eventon environment','No Diagnostics'),
				array('Additional search queries support - taxonomies, subtitle & postmeta values','Search event title and event details'),
				array('Healthcare Guidelines','same'),
				array('Virtual and physical event support','same'),
				array('Event Subtitle','same'),
				array('Various Event User Interaction Methods (On click, slide down, open single event page, open as lightbox, open external link or do nothing)','same'),
				array('Related Events Support','same'),			
				array('Customize no events section','—'),
				array('Event edit content load via ajax','Event edit content load on page'),
				array('Supports all EventON Addon','Require EventON'),
				
				array('Main Interactive Calendar','same','Calendar Design & Styles'),
				array('Live now calendar','same'),
				array('Schedule View with additional data','Schedule View'),
				array('Basic Events lists','same'),
				array('Various Event Tiles','same'),
				array('Separate Mobile Only User Interaction','Global User Interaction Only'),			
				array('Support Calendar Multi view switcher','—'),
				array('Tabbed Calendar view with multiple shortcodes (Beta)','—'),
				array('Gradient EventTop Colors','same'),

				array('Virtual event stream links with pass','Virtual event stream links with pass','Virtual Events'),
				array('Support after event content in virtual event box','—'),
				array('Ability to set when to show after event content','—'),

				array('Google API based maps','Google API based maps','Maps'),
				array('Support custom map styles','Default 1 map style'),
				array('Generate maps from address by default','Must enable when saving'),
				array('Restrict location info to loggedin users','No location info restrictions'),

				array('Support sorting options','same', 'Sorting & Filtering'),
				array('Support filter options','Support filter option'),
				array('Globally hide sort & filter bar on calendar','Can hide via shortcode'),
				array('Filter active indication','—'),
				array('Ability to reset filters on calendar','—'),

				array('Ability to disable JS libraries','Ability to disable JS libraries', 'Scripting'),
				array('Concatenate all eventon addon styles (Beta)','Require EventON'),

				array('Single Event Box Anywhere','same','Single Event'),
				array('Show only certain event data values','same'),
				array('Link to single event from anywhere','—'),
				array('Override event colors with event type colors on single event page','—'),
				array('Load current repeat event by default on single event page','—'),
				
				array('Support enabling/disabling various data fields','Support enabling/disabling various data fields','EventTop'),
				array('Show edit event button for each event on frontend for admin','—'),
				array('Ability to set default eventtop style','same'),
				array('White wash bubble event date style','same'),
				array('Show event custom meta data on eventtop','—'),
				array('EventTop Designer','—'),
				array('Crystal clear design style','—'),
				array('Immersive flow single event page design style','—'),

				array('EventCard Designer','EventCard Designer','EventCard'),			
				array('7 Eventcard designer layouts','5 Eventcard designer layouts'),
				array('Ability to set default event image','—'),
				array('ICS/iCAL and google calendar','ICS/iCAL and google calendar'),
				array('Various event image display styles','Various event image display styles'),

				array('Supports 5 default categories','Supports 5 default categories', 'Categories'),
				array('Ability to extend category count','Ability to extend category count'),
				array('Support multi data types','—'),
				array('Support event location & organizer taxonomy','Support event location & organizer taxonomy'),
				array('Support multiple organizers for an event','—'),
				
				array('Basic Paypal API support','Basic Paypal API support','3rd Party APIs'),
				array('Jitsi Integration','Jitsi Integration'),
				array('Zoom Integration','—'),
				array('Webhook Support','—'),
				
				array('Primary Support via helpdesk.ashanjay.com','Basic support via wordpress.org','Software Support'),

				array('<b>USD$ 25</b> for life via <a href="https://codecanyon.net/item/eventon-wordpress-event-calendar-plugin/1211017">codecanyon</a>','Free for life','Pricing'),
								
			) as $row){
				if( empty($row[0])) continue;
				?>
				<div class='evoft_row'>
					<div class='evoft_header <?php echo isset($row[2])?'rowheader_style':'';?>'><span><?php echo isset($row[2])? wp_kses_post( $row[2] ):'';?></span></div>
					<div class='evoft_cell evoft_cell_1'><span><?php echo wp_kses_post( $row[0] );?></span></div>
					<div class='evoft_cell'><span><?php echo $row[1] == 'same'? wp_kses_post( $row[0] ): wp_kses_post( $row[1] );?></span></div>
				</div>
				<?php
			}
			*/

			?>
		</div>
	</div>
	
</div>