<?php
/**
 * Resultados de búsqueda: solo productos, con el mismo grid de la tienda.
 */

get_header();
?>

<div id="content" class="site-content">
	<div class="ast-container">

		<div id="primary" class="content-area primary">
			<main id="main" class="site-main">

				<div class="woocommerce">

					<header class="nps-search-head">
						<p class="nps-eyebrow">Búsqueda</p>
						<h1 class="entry-title">
							<?php
							$term = get_search_query();
							echo $term ? 'Resultados para «' . esc_html( $term ) . '»' : 'Resultados de búsqueda';
							?>
						</h1>
						<?php if ( have_posts() ) : ?>
							<p class="nps-search-count">
								<?php echo (int) $GLOBALS['wp_query']->found_posts; ?> pieza<?php echo (int) $GLOBALS['wp_query']->found_posts === 1 ? '' : 's'; ?> encontrada<?php echo (int) $GLOBALS['wp_query']->found_posts === 1 ? '' : 's'; ?>
							</p>
						<?php endif; ?>
					</header>

					<?php if ( have_posts() ) : ?>

						<?php
						wc_set_loop_prop( 'columns', wc_get_default_products_per_row() );
						wc_set_loop_prop( 'total', (int) $GLOBALS['wp_query']->found_posts );
						woocommerce_product_loop_start();

						while ( have_posts() ) :
							the_post();
							$GLOBALS['product'] = wc_get_product( get_the_ID() );
							wc_get_template_part( 'content', 'product' );
						endwhile;

						woocommerce_product_loop_end();
						?>

						<div class="nps-search-pagination">
							<?php woocommerce_pagination(); ?>
						</div>

					<?php else : ?>

						<div class="nps-search-empty">
							<p>No encontramos piezas con ese nombre.</p>
							<p>Prueba con «aretes», «collar», «anillo» o «pulsera».</p>
							<a class="nps-btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Ver toda la tienda</a>
						</div>

					<?php endif; ?>

				</div>

			</main>
		</div>

	</div>
</div>

<?php
get_footer();
