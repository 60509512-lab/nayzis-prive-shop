<?php
/**
 * Plugin Name: Nayza Store
 * Description: Ajustes de la tienda Nayzis Privé Shop: barra de anuncios, sellos de confianza, avisos de envío, búsqueda de productos, botón de WhatsApp y pago con Yape.
 * Version: 1.1.0
 * Author: Nayzis Privé Shop
 * Text Domain: nayza-store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Número de WhatsApp de la tienda (código de país + número, sin símbolos).
 */
define( 'NPS_WHATSAPP', '51983795770' );

/**
 * Calidad de las imágenes derivadas (miniaturas y versiones redimensionadas).
 */
add_filter(
	'wp_editor_set_quality',
	function ( $quality, $mime_type ) {
		return 'image/jpeg' === $mime_type ? 92 : $quality;
	},
	10,
	2
);

/**
 * Miniaturas de la galería del producto sin recorte (se ven completas).
 */
add_filter(
	'woocommerce_get_image_size_gallery_thumbnail',
	function ( $size ) {
		$size['width']  = 200;
		$size['height'] = 200;
		$size['crop']   = 0;
		return $size;
	}
);

/**
 * Devuelve un enlace de WhatsApp con mensaje precargado.
 *
 * @param string $message Mensaje inicial.
 * @return string
 */
function nps_whatsapp_url( $message ) {
	return 'https://wa.me/' . NPS_WHATSAPP . '?text=' . rawurlencode( $message );
}

/**
 * Icono de WhatsApp reutilizable.
 *
 * @param int $size Tamaño en píxeles.
 * @return string
 */
function nps_whatsapp_icon( $size = 24 ) {
	return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.09.55 4.14 1.59 5.94L.06 24l6.3-1.66a11.88 11.88 0 0 0 5.69 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.17-1.23-6.16-3.48-8.4"/></svg>';
}

/**
 * Barra de anuncios sobre el header.
 */
add_action(
	'wp_body_open',
	function () {
		echo '<div class="nps-announcement"><span class="nps-announcement__desktop">Envíos a todo el Perú &nbsp;·&nbsp; Envío gratis desde S/ 120 &nbsp;·&nbsp; Pago con Yape o Plin</span><span class="nps-announcement__mobile">Envío gratis desde S/ 120 &nbsp;·&nbsp; Yape o Plin</span></div>';
	},
	5
);

/**
 * Sellos de confianza en la ficha de producto.
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		echo '<ul class="nps-trust">';
		echo '<li><strong>Envío seguro</strong>A todo el Perú</li>';
		echo '<li><strong>Pago flexible</strong>Yape, Plin o contra entrega</li>';
		echo '<li><strong>Atención cercana</strong>Te ayudamos a elegir</li>';
		echo '</ul>';
	},
	35
);

/**
 * Aviso de envío gratis en el carrito.
 */
add_action(
	'woocommerce_before_cart',
	function () {
		echo '<div class="nps-shipping-note">Envío gratis en compras desde <strong>S/ 120</strong>. En Lima entregamos en 1-2 días hábiles.</div>';
	}
);

/**
 * Aviso de envío gratis en el checkout.
 */
add_action(
	'woocommerce_before_checkout_form',
	function () {
		echo '<div class="nps-shipping-note">Envío gratis en compras desde <strong>S/ 120</strong>. Coordinamos la entrega por WhatsApp después de tu compra.</div>';
	},
	5
);

/**
 * Las páginas usan HTML propio: evitamos que wpautop envuelva bloques en <p>.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_page() ) {
			remove_filter( 'the_content', 'wpautop', 10 );
		}
	}
);

/**
 * Título de la página de pedido recibido.
 */
add_filter(
	'woocommerce_endpoint_order-received_title',
	function () {
		return 'Pedido recibido';
	}
);

/**
 * Título visible en la página de pedido recibido.
 */
add_filter(
	'the_title',
	function ( $title, $id = null ) {
		if ( is_admin() || ! is_wc_endpoint_url( 'order-received' ) ) {
			return $title;
		}
		if ( (int) $id !== wc_get_page_id( 'checkout' ) ) {
			return $title;
		}
		return 'Pedido recibido';
	},
	10,
	2
);

/**
 * La búsqueda del sitio devuelve solo productos.
 */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
			return;
		}
		$query->set( 'post_type', array( 'product' ) );
		$query->set( 'posts_per_page', 12 );
	}
);

/**
 * Plantilla propia para los resultados de búsqueda.
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_search() ) {
			$custom = __DIR__ . '/templates/search-products.php';
			if ( file_exists( $custom ) ) {
				return $custom;
			}
		}
		return $template;
	}
);

/**
 * Botón flotante de WhatsApp.
 */
add_action(
	'wp_footer',
	function () {
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			return;
		}
		$url = nps_whatsapp_url( 'Hola Nayzis Privé, me interesa una pieza de la tienda. ¿Me ayudas a elegir?' );
		?>
		<div class="nps-wa-float">
			<a href="<?php echo esc_url( $url ); ?>" class="nps-wa-float__link" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
				<span class="nps-wa-float__label">Escríbenos</span>
				<?php echo nps_whatsapp_icon( 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
		<?php
	},
	99
);

/**
 * URL del QR de Yape (con versión para evitar caché vieja).
 *
 * @return string
 */
function nps_yape_qr_url() {
	$upload = wp_upload_dir();
	$path   = $upload['basedir'] . '/2026/12/yape/qr-yape.png';
	$url    = $upload['baseurl'] . '/2026/12/yape/qr-yape.png';
	if ( file_exists( $path ) ) {
		$url = add_query_arg( 'v', filemtime( $path ), $url );
	}
	return $url;
}

/**
 * Shortcode de la página de pago con Yape: [nayza_yape]
 */
add_shortcode(
	'nayza_yape',
	function () {
		$qr_url   = esc_url( nps_yape_qr_url() );
		$wa_url   = esc_url( nps_whatsapp_url( 'Hola Nayzis Privé, adjunto mi comprobante de pago por Yape. Mi número de pedido es: ' ) );
		$shop_url = esc_url( wc_get_page_permalink( 'shop' ) );

		ob_start();
		?>
		<section class="nps-yape">
			<header class="nps-yape__head">
				<p class="nps-eyebrow">Pagos</p>
				<h2>Escanea y paga en segundos</h2>
				<p class="nps-yape__lead">Abre tu app Yape, escanea el código y envíanos el comprobante por WhatsApp.</p>
			</header>

			<div class="nps-yape__grid">
				<figure class="nps-yape__qr">
					<img src="<?php echo $qr_url; ?>" alt="Código QR de Yape de Nayzis Privé Shop" width="600" height="600" loading="lazy" decoding="async">
					<figcaption>Escanea con tu app Yape</figcaption>
				</figure>

				<div class="nps-yape__side">
					<h3>Cómo pagar</h3>
					<ol class="nps-yape__steps">
						<li><span>1</span><p>Abre tu app <strong>Yape</strong>.</p></li>
						<li><span>2</span><p>Selecciona <strong>Escanear QR</strong>.</p></li>
						<li><span>3</span><p>Escanea el código y coloca el monto de tu pedido.</p></li>
						<li><span>4</span><p>Envíanos el comprobante por WhatsApp para confirmar tu compra.</p></li>
					</ol>

					<p class="nps-yape__note">También aceptamos <strong>Plin</strong> y transferencia bancaria. Escríbenos y te compartimos los datos.</p>

					<a class="nps-btn nps-btn--wa" href="<?php echo $wa_url; ?>" target="_blank" rel="noopener">
						<?php echo nps_whatsapp_icon( 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Enviar comprobante
					</a>

					<p class="nps-yape__meta">Yape <strong>983 795 770</strong> · Titular: Nayza Margot Cari Quispe</p>

					<a class="nps-yape__back" href="<?php echo $shop_url; ?>">Seguir comprando</a>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
);

/**
 * Recuadro informativo dentro del método de pago "Yape / Plin / Transferencia".
 * Solo aparece cuando la pasarela está seleccionada en el checkout.
 */
add_filter(
	'woocommerce_gateway_description',
	function ( $description, $gateway_id ) {
		if ( 'bacs' !== $gateway_id ) {
			return $description;
		}

		$qr_url   = esc_url( nps_yape_qr_url() );
		$page_url = esc_url( home_url( '/pagar-con-yape/' ) );

		ob_start();
		?>
		<div class="nps-pay-info">
			<img class="nps-pay-info__qr" src="<?php echo $qr_url; ?>" alt="QR de Yape de Nayzis Privé Shop" width="600" height="600" loading="lazy" decoding="async">
			<div class="nps-pay-info__body">
				<strong>Yape o Plin</strong>
				<p>Yapea al <strong>983 795 770</strong> (Nayza Margot Cari Quispe) o escanea el QR desde otro dispositivo. Envíanos tu comprobante por WhatsApp.</p>
				<a class="nps-pay-info__link" href="<?php echo $page_url; ?>">Ver cómo pagar</a>
			</div>
		</div>
		<?php
		return $description . ob_get_clean();
	},
	10,
	2
);

/**
 * Bloque de pago Yape con QR y botón de comprobante en la página de pedido recibido.
 */
add_action(
	'woocommerce_thankyou',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || 'bacs' !== $order->get_payment_method() ) {
			return;
		}

		$message = 'Hola Nayzis Privé, adjunto mi comprobante de pago del pedido #' . $order->get_order_number() . '.';
		$url     = nps_whatsapp_url( $message );
		$total   = wp_strip_all_tags( wc_price( $order->get_total() ) );
		$qr_url  = esc_url( nps_yape_qr_url() );
		?>
		<div class="nps-thankyou-pay">
			<img class="nps-thankyou-pay__qr" src="<?php echo $qr_url; ?>" alt="QR de Yape de Nayzis Privé Shop" width="600" height="600" loading="lazy" decoding="async">
			<div class="nps-thankyou-pay__body">
				<strong>Completa tu pago con Yape</strong>
				<p>Escanea el QR o yapea al <strong>983 795 770</strong> (Nayza Margot Cari Quispe). Monto a pagar: <strong><?php echo esc_html( $total ); ?></strong>.</p>
				<a class="nps-btn nps-btn--wa" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
					<?php echo nps_whatsapp_icon( 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Enviar comprobante por WhatsApp
				</a>
			</div>
		</div>
		<?php
	},
	5
);

/**
 * Botón para coordinar la entrega por WhatsApp en pedidos contra entrega.
 */
add_action(
	'woocommerce_thankyou',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || 'cod' !== $order->get_payment_method() ) {
			return;
		}

		$message = 'Hola Nayzis Privé, quiero coordinar la entrega de mi pedido #' . $order->get_order_number() . '.';
		$url     = nps_whatsapp_url( $message );
		?>
		<p class="nps-thankyou-wa">
			<a class="nps-btn nps-btn--wa" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
				<?php echo nps_whatsapp_icon( 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				Coordinar entrega por WhatsApp
			</a>
		</p>
		<?php
	},
	6
);

/**
 * WPvivid: la URL del sitio contiene %20 (carpeta con espacios) y eso
 * rompía la descarga de respaldos. Usamos espacios en el nombre del archivo.
 */
add_filter(
	'wpvivid_backup_file_prefix',
	function ( $file_prefix ) {
		return str_replace( '%20', ' ', $file_prefix );
	}
);
