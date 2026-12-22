<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<article class="product-card" data-plugin-card>
	<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s details', 'plugin-crafter' ), get_the_title() ) ); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'alt' => get_the_title() ) ); } else { ?><div class="product-preview" aria-hidden="true"><div class="preview-card"><div class="preview-top"><span class="preview-logo">HC</span><span><strong><?php the_title(); ?></strong><small>Hashcrafter Plugin</small></span></div><div class="preview-rows"><div class="preview-row"><span><?php esc_html_e( 'Customer follow-up', 'plugin-crafter' ); ?></span><span>●</span></div><div class="preview-row"><span><?php esc_html_e( 'Service reminders', 'plugin-crafter' ); ?></span><span>●</span></div></div></div></div><?php } ?></a>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p><?php echo esc_html( get_the_excerpt() ?: pc_field( 'short_description' ) ); ?></p>
	<div class="product-card-foot"><span class="price"><?php echo esc_html( pc_product_price() ); ?></span><span class="badge <?php echo 'available' === pc_product_status() ? 'badge-available' : ''; ?>"><?php echo esc_html( 'available' === pc_product_status() ? __( 'Available', 'plugin-crafter' ) : __( 'Coming soon', 'plugin-crafter' ) ); ?></span></div>
	<p><a class="button button-secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View details', 'plugin-crafter' ); ?> <span aria-hidden="true">→</span></a></p>
</article>
