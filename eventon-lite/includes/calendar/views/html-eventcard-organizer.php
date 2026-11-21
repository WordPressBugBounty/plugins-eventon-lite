<?php 
/**
 * EventCard Organizer html content
 * @version 2.6
 */


$EO = $event_organizer;
					

$OT.= "<div class='evo_metarow_organizer evorow evcal_evdata_row evcal_evrow_sm ".$end_row_class."'>
		<span class='evcal_evdata_icons'><i class='fa ".get_eventON_icon('evcal__fai_004', 'fa-headphones',$evOPT )."'></i></span>
		<div class='evcal_evdata_cell'>							
			<h3 class='evo_h3'>". evo_lang_get('evcal_evcard_org', 'Organizer') ."</h3>";

$OT.= "<div class='evo_evdata_cell_content evodfx evofxww evofxdrr evogap30'>";


// EACH Organizer
foreach( $event_organizer as $EOID=>$EO){
	// image
	$img_src = (!empty($EO->organizer_img_id)? 
		wp_get_attachment_image_src($EO->organizer_img_id,'medium'): null);

	$newdinwow = (!empty($EO->organizer_link_target) && $EO->organizer_link_target=='yes')? 'target="_blank"':'';

	// Organizer link
		$org_link = '';
		if(!empty($EO->organizer_link) || !empty($EO->link) ){	

			if( !empty($EO->link) ) $org_link = $EO->link;
			if( !empty($EO->organizer_link) ) $org_link = $EO->organizer_link;

			$orgNAME = "<span class='evo_card_organizer_name_t marb5'><a ".( $newdinwow )." href='" . 
				evo_format_link( $org_link ) . "' class='evocl1i'>".$EO->name."</a></span>";
		}else{
			$orgNAME = "<span class='evo_card_organizer_name_t marb5'>". $EO->name."</span>";
		}

	$OT.= "<div class='evo_card_organizer evofx_1 evodfxi evofxdrr evogap15 evofxww'>";

	$OT.= (!empty($img_src)? 
		"<p class='evo_data_val evo_card_organizer_image'><img src='{$img_src[0]}'/></p>":null)."
	<div class='evo_card_organizer' style='flex:1'>";

	$description = !empty($EO->description) ? stripslashes($EO->description): false;

	$org_data = '';
	$org_data .= "<h4 class='evo_h4 marb5'>" . $orgNAME . "</h4>" ;

	$org_data .= "<div class='evo_org_details'>";

		// description
		if( $description ) 
			$org_data .= "<div class='evo_card_organizer_description evomart5'>". apply_filters('the_content', $description ) ."</div>";

		// contact
		if(!empty($EO->contact_email) || !empty($EO->contact_phone) ){
			$org_data .= "<div class='evodb evomart10'><p>";
			if( !empty( $EO->contact_email )) 
				$org_data .= "<span class='evo_card_organizer_contact evomarr10'>". "<a href='mailto:{$EO->contact_email}'>$EO->contact_email</a>". "</span>";
			if( !empty( $EO->contact_phone )) 
				$org_data .= "<span class='evo_card_organizer_contact'>". stripslashes($EO->contact_phone). "</span>";
			$org_data .= "</p></div>";
		}

		// other contact
		if( !empty( $EO->organizer_contact)){
			$org_data .= "<div class='evodb evomart10'>";
			$org_data .= apply_filters('the_content', $EO->organizer_contact );
			$org_data .= "</div>";
		}

		// address
		if( !empty($EO->organizer_address) )
			$org_data .= "<span class='evo_card_organizer_address evomart10 evodb'>". stripslashes($EO->organizer_address). "</span>";

	$org_data .= "</div>";

	// organizer social share
		$org_social = '';
		foreach($EVENT->get_organizer_social_meta_array() as $key=>$val){

			if( empty($EO->$key )) continue;

			$url = urldecode( $EO->$key );

			if( $key == 'twitter') $key = 'x-'. $key;
				
			$org_social .= "<a target='_blank' rel='noopener noreferrer' href='". $url . "'><i class='fa fa-{$key}'></i></a>";
		}
		if( !empty($org_social)) 
			$org_data .= "<div class='evo_card_organizer_social'>" .$org_social ."</div>";


	$OT .= apply_filters('evo_organizer_event_card', $org_data, $ED, $EOID);

	$OT .= "</div>";
	$OT .= "</div>";
}
			

			$OT .= "</div>				
		</div>
	</div>";

echo wp_kses_post( $OT );