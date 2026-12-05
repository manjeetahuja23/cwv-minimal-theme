<?php
/**
 * Single post template.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'templates/partials/header' );
?>
<section class="container page-content">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> aria-labelledby="post-title-<?php the_ID(); ?>">
				<h1 id="post-title-<?php the_ID(); ?>"><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts found.', 'cwv-minimal' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_template_part( 'templates/partials/footer' );
