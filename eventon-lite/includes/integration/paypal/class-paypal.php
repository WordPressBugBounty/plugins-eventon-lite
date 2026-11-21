<?php 
/**
 * Paypal Integration with EventON
 * @version 2.6
 */

class EVO_Paypal{
	public function __construct(){
		//add_action('admin_init',array($this,'init'));
		add_filter('eventon_settings_3rdparty', array($this, 'settings'), 10, 1);
		add_action( 'eventon_settings_3rdparty_headers', array( $this, 'setting_headers' ), 10, 1 );

	}
	public function setting_headers( $arr){
		$arr['paypal'] = [__('PayPal','eventon'), '<i class="fab fa-paypal evomarr5 evofz18"></i>'];
		return $arr;
	}

	public function settings($data){
		

		$data[] = array('type'=>'sub_section_open','name'=>__('Paypal','eventon'), 'id'=> 'paypal');

		$data[] = array('id'=>'evcal_paypal_pay','type'=>'yesno','name'=>__('Enable PayPal event ticket payments','eventon'),'afterstatement'=>'evcal_paypal_pay', 'legend'=>'This will allow you to add a paypal direct link to each event that will allow visitors to pay for event via paypal.');
		$data[] = array('id'=>'evcal_paypal_pay','type'=>'begin_afterstatement');
		$data[] = array('id'=>'evcal_pp_email','type'=>'text','name'=>__('Your paypal email address to receive payments','eventon'));				
		$data[] = array('id'=>'evcal_pp_cur','type'=>'dropdown','name'=>__('Select your currency','eventon'), 'options'=> array(
				'AUD'=>'Australian Dollar',
				'BRL'=>'Brazilian Real',
				'CAD'=>'Canadian Dollar',
				'CNY'=>'Chinese Renminbi',
				'CZK'=>'Czech Koruna',
				'DKK'=>'Danish Krone',
				'EUR'=>'Euro',
				'HKD'=>'Hong Kong Dollar',
				'HUF'=>'Hungarian Forint',
				'ILS'=>'Israeli New Shekel',
				'JPY'=>'Japanese Yen',
				'MYR'=>'Malaysian Ringgit',
				'MXN'=>'Mexican Peso',
				'TWD'=>'New Taiwan Dollar',
				'NZD'=>'New Zealand Dollar',
				'NOK'=>'Norwegian Krone',
				'PHP'=>'Philippine Peso',
				'PLN'=>'Polish Zloty',
				'GBP'=>'Pound Sterling',
				'RUB'=>'Russian Ruble',
				'SGD'=>'Singapore Dollar',
				'SEK'=>'Swedish Krona',
				'CHF'=>'Swiss Franc',
				'THB'=>'Thai Baht',
				'USD'=>'U.S. Dollar',
			),
			'legend'=> __('PayPal Currently supports 25 currencies','eventon') 
		);				
		$data[] = array('id'=>'evcal_paypal_pay','type'=>'end_afterstatement');

		$data[] = array('type'=>'sub_section_close');
		return $data;
	}
} 

new EVO_Paypal();