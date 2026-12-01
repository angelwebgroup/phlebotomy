<?php
/**
 * Default Fallback Index Template
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="mc-section">
	<div class="mc-container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article style="margin-bottom:32px;padding-bottom:24px;border-bottom:1px solid #E2E8F0;">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>No content found.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
