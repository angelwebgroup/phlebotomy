<?php
/**
 * Template Name: Phlebotomy Blog & Clinical Guides
 *
 * Powers /phlebotomy-blog/ cleanly (resolving legacy 403 route) and lists all
 * 6 migrated SEO informational guides plus any future WordPress blog posts.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$blog_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$book_url = mc_get_page_url( 'book-your-clinic-slot' );
?>

<section class="mc-dark-hero">
	<div class="mc-container" style="max-width:820px;text-align:center;">
		<div class="mc-breadcrumb-dark">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Phlebotomy Blog</span>
		</div>
		<span class="mc-pill-emerald"><?php echo esc_html( mc_pf( 'kicker', 'NHS STANDARDS & CAREER GUIDES' ) ); ?></span>
		<h1><?php echo esc_html( mc_pf( 'h1', 'Phlebotomy Training Blog & UK Career Guides' ) ); ?></h1>
		<p><?php echo esc_html( mc_pf( 'subtitle', 'Expert clinical articles on venepuncture standards, CLSI patient identification, becoming a certified phlebotomist in the UK, and NHS career pathways.' ) ); ?></p>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<?php if ( $blog_query->have_posts() ) : ?>
			<div class="mc-benefit-grid">
				<?php
				while ( $blog_query->have_posts() ) :
					$blog_query->the_post();
					?>
					<article class="mc-benefit-card" style="display:flex;flex-direction:column;justify-content:space-between;">
						<div>
							<span class="mc-fc-cat" style="margin-bottom:12px;display:inline-block;">Phlebotomy Guide</span>
							<h2 style="font-size:19px;margin-bottom:10px;"><a href="<?php the_permalink(); ?>" style="color:#0F172A;"><?php the_title(); ?></a></h2>
							<p style="margin-bottom:16px;"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 24 ) ); ?></p>
						</div>
						<a href="<?php the_permalink(); ?>" class="mc-link-arrow">Read Full Guide &rarr;</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="mc-info-box" style="text-align:center;">
				<p>Clinical phlebotomy guides will appear here once published.</p>
			</div>
		<?php endif; ?>

		<div class="mc-dark-cta-banner" style="margin-top:42px;">
			<div>
				<h3>Turn Reading Into Hands-On Clinical Competence</h3>
				<p>Join our 1-Day London Theory + Dry Lab + Supervised Hospital Live Bloods training.</p>
			</div>
			<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Book Your Clinic Slot &rarr;</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
