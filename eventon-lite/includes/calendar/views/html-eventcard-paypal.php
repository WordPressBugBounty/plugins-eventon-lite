<?php
/** Paypal Content for EventCard
 * @version 2.6
 */

?>
							

<div class='evo_metarow_paypal evorow evcal_evdata_row evo_paypal'>
	<span class='evcal_evdata_icons'><i class='fa <?php echo esc_html( get_eventON_icon('evcal__fai_007', 'fa-ticket',$evOPT ) );?>'></i></span>
	<div class='evcal_evdata_cell'>
		<p style='padding-bottom:5px;'><?php echo esc_html( $text );?></p>
		<form target="_blank" name="_xclick" action="https://www.paypal.com/us/cgi-bin/webscr" method="post">
			<input type="hidden" name="cmd" value="_xclick">
			<input type="hidden" name="business" value="<?php echo esc_html( $email );?>">
			<input type="hidden" name="currency_code" value="<?php echo esc_html( $currency );?>">
			<input type="hidden" name="item_name" value="<?php echo esc_html( $EVENT->post_title.' '.$_event_time );?>">
			<input type="hidden" name="amount" value="<?php echo esc_html( $EVENT->get_prop('evcal_paypal_item_price') );?>">
			<input type='submit' class='evcal_btn' value='<?php echo esc_html( evo_lang_get('evcal_evcard_btn1','Buy Now') );?>'/>
		</form>										
	</div></div>							
<?php 