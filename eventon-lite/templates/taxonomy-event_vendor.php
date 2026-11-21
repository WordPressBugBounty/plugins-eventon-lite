<?php	
/*
 *	The template for displaying event categoroes - event vendor 
 *
 *	Override this template by coping it to ../yourtheme/eventon/ folder
 
 *	@Author: AJDE
 *	@EventON
 *	@version: 2.6
 */	
	

	evo_get_page_header();

	$help = new evo_helper();

	$taxonomy = get_query_var( 'taxonomy' );
	$term = get_query_var( 'term' );
	$term = get_term_by( 'slug', $term, $taxonomy );

	$TAX = new EVO_Tax();

	do_action('eventon_before_main_content');
	
	$temp_data = $TAX->get_term_data( $taxonomy, $term->term_id); 


	// link
		$link_target = $term_name = $term_link = '';
		if( !empty( $temp_data->website ) ){
			$link_target = '_blank';
			$rel = $link_target == '_blank' ? 'rel="noopener noreferrer"': '';
			$term_link = $temp_data->website;
			$term_name = $term_link ? 
				'<a target="'.$link_target.'" href="'. $term_link .'" '. $rel.'>' .  $term->name . '</a>':
				 $term->name;
		}

?>

<div class='wrap evotax_term_card evo_organizer_card alignwide'>
	<div class='evo_card_wrapper'>	

		<div id='' class="content-area">

			<div class='eventon site-main'>
				<header class='page-header'>
					<h1 class="page-title"><?php echo $term_name;?></span></h1>
				</header>

				<div class='entry-content'>
					<div class='evo_term_top_section dfx evofx_dr_r evogap10 evomarb10'>
						
						<?php 
						// image
						do_action('evo_taxlb_images', $TAX, $taxonomy, $temp_data->img );	
						?>	

						<div class='evo_tax_details'>
									
							<?php 
							//description
							if( !empty( $temp_data->description_full )):?>
								<div class='tax_term_description padt20 padb20'>
									<?php echo $temp_data->description_full;?>								
								</div>
							<?php 	endif;?>
									

							<?php if( $term_link):?>
								<p class='mar0 pad0'><a class='evo_btn evcal_btn' href='<?php echo $term_link;?>' target='<?php echo $link_target;?>' <?php echo $rel;?>><?php evo_lang_e('Learn More');?></a></p>
							<?php endif;?>

						</div>
					</div>

					<?php do_action('evo_taxlb_upcoming_events', $taxonomy, $temp_data); ?>	

				</div>
			</div>
		</div>

		<?php evo_get_page_sidebar(); ?>
	</div>
</div>

<?php	do_action('eventon_after_main_content'); ?>

<?php 	evo_get_page_footer(); ?>