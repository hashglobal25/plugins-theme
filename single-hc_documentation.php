<?php get_header(); ?>
<main id="main">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-heading"><div class="container"><?php pc_breadcrumbs(); ?><span class="eyebrow"><?php esc_html_e( 'Documentation', 'plugin-crafter' ); ?></span><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div></section>
		<section class="content-wrap"><div class="container"><article <?php post_class( 'content-card entry-content hc-doc-content' ); ?>><?php the_content(); ?></article></div></section>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
