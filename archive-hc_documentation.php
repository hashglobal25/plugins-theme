<?php get_header(); ?>
<main id="main">
	<section class="page-heading"><div class="container"><?php pc_breadcrumbs(); ?><span class="eyebrow"><?php esc_html_e( 'Help center', 'plugin-crafter' ); ?></span><h1><?php esc_html_e( 'Documentation', 'plugin-crafter' ); ?></h1><p><?php esc_html_e( 'Setup guides, walkthroughs, and answers for Hashcrafter plugins.', 'plugin-crafter' ); ?></p></div></section>
	<section class="section"><div class="container">
		<?php if ( have_posts() ) : ?><div class="hc-doc-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'hc-doc-card' ); ?>>
					<?php $categories = get_the_terms( get_the_ID(), 'hc_documentation_category' ); if ( $categories && ! is_wp_error( $categories ) ) : ?><div class="hc-doc-categories"><?php foreach ( $categories as $category ) : ?><span class="badge"><?php echo esc_html( $category->name ); ?></span><?php endforeach; ?></div><?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( get_the_excerpt() ?: wp_trim_words( get_the_content(), 28 ) ); ?></p>
					<a class="hc-doc-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read guide', 'plugin-crafter' ); ?> <span aria-hidden="true">→</span></a>
				</article>
			<?php endwhile; ?>
		</div><div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'plugin-crafter' ), 'next_text' => __( 'Next', 'plugin-crafter' ) ) ); ?></div>
		<?php else : ?><div class="empty-state"><h2><?php esc_html_e( 'Documentation is coming soon', 'plugin-crafter' ); ?></h2><p><?php esc_html_e( 'Guides will appear here as they are published.', 'plugin-crafter' ); ?></p></div><?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
