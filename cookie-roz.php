<?php
/**
 * Plugin Name: Cookie Roz
 * Plugin URI: https://astronautulroz.ro/
 * Description: Modul complet pentru Cookie Consent si Tracking WooCommerce (Google Analytics, GTM, Meta Pixel).
 * Version: 1.3.0
 * Author: Astronautul Roz
 * Author URI: https://astronautulroz.ro/
 * Text Domain: cookie-roz
 */

if (!defined('ABSPATH')) {
	exit;
}

// Default options
function cookie_roz_default_options() {
	return [
		// Cookie Consent Settings
			'cookie_text'        => 'Folosim sistemul cookies pentru a asigura buna functionare a website-ului. Daca doresti sa utilizezi site-ul in continuare inseamna ca esti de acord cu politica de cookies si o accepti',
			'cookie_button_text' => 'Accept',
			'cookie_reject_button_text' => 'Refuz',
			'cookie_link'        => '/politica-de-confidentialitate',
			'cookie_z_index'     => '9999',
			'cookie_svg_top'     => '0',

		// Tracking General Settings
			'enable_tracking'    => '1',
			'google_mode'        => 'gtm', // gtm, ga4, both, off
			'ga4_measurement_id' => '',
			'enable_meta'        => '0',
			'enable_debug'       => '1',

		// Tracking Events Checklist
			'track_view_item_list'     => '1',
			'track_select_item'        => '1',
			'track_view_item'           => '1',
			'track_add_to_cart'        => '1',
			'track_remove_from_cart'   => '1',
			'track_view_cart'          => '1',
			'track_begin_checkout'     => '1',
			'track_start_checkout_form' => '1',
			'track_add_shipping_info'  => '1',
			'track_add_payment_info'   => '1',
			'track_purchase'           => '1',
		// Custom Code
			'head_code'                => '',
			'footer_code'              => '',
		// Support
			'show_support_text'        => '1',
	];
}

function cookie_roz_get_options() {
	$saved = get_option('cookie_roz_options', []);
	return wp_parse_args(is_array($saved) ? $saved : [], cookie_roz_default_options());
}

// Sanitize options
function cookie_roz_sanitize_options($input) {
	$output = [];
	$defaults = cookie_roz_default_options();

	foreach ($defaults as $key => $default) {
		if (isset($input[$key])) {
			if (in_array($key, ['head_code', 'footer_code'])) {
				$output[$key] = $input[$key]; // Allow HTML/JS
			} else {
				$output[$key] = sanitize_text_field($input[$key]);
			}
		} else {
			// Checkboxes that are not sent should be '0' if they were expected to be '1' or '0'
			if (strpos($key, 'track_') === 0 || in_array($key, ['enable_meta', 'enable_debug', 'enable_tracking', 'show_support_text'])) {
				$output[$key] = '0';
			} else {
				$output[$key] = $default;
			}
		}
	}
	return $output;
}

// Register settings
add_action('admin_init', function () {
	register_setting('cookie_roz_settings_group', 'cookie_roz_options', [
			'sanitize_callback' => 'cookie_roz_sanitize_options',
	]);
});

// Admin menu
add_action('admin_menu', function () {
	add_menu_page(
			'Cookie Roz',
			'Cookie Roz',
			'manage_options',
			'cookie-roz',
			'cookie_roz_settings_page',
			'dashicons-chart-bar'
	);
});

function cookie_roz_settings_page() {
	$options = cookie_roz_get_options();
	$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'general';
	?>
	<div class="wrap">
		<h1>Cookie Roz - Astronautul Roz</h1>
		<h2 class="nav-tab-wrapper">
			<a href="?page=cookie-roz&tab=general" class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">Setari Generale (Cookie)</a>
			<a href="?page=cookie-roz&tab=tracking" class="nav-tab <?php echo $active_tab == 'tracking' ? 'nav-tab-active' : ''; ?>">Setari Tracking</a>
			<a href="?page=cookie-roz&tab=custom_code" class="nav-tab <?php echo $active_tab == 'custom_code' ? 'nav-tab-active' : ''; ?>">Cod Custom</a>
			<a href="?page=cookie-roz&tab=info" class="nav-tab <?php echo $active_tab == 'info' ? 'nav-tab-active' : ''; ?>">Informatii Setup</a>
		</h2>

		<form method="post" action="options.php">
			<?php
			settings_fields('cookie_roz_settings_group');

			if ($active_tab == 'general') {
				?>
				<table class="form-table">
					<tr>
						<th scope="row">Text Consimtamant Cookie</th>
						<td>
							<textarea name="cookie_roz_options[cookie_text]" rows="4" class="large-text"><?php echo esc_textarea($options['cookie_text']); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row">Text Buton Accept</th>
						<td>
							<input type="text" name="cookie_roz_options[cookie_button_text]" value="<?php echo esc_attr($options['cookie_button_text']); ?>" class="regular-text">
						</td>
					</tr>
					<tr>
						<th scope="row">Text Buton Refuz</th>
						<td>
							<input type="text" name="cookie_roz_options[cookie_reject_button_text]" value="<?php echo esc_attr($options['cookie_reject_button_text']); ?>" class="regular-text">
						</td>
					</tr>
					<tr>
						<th scope="row">Link Politica (URL)</th>
						<td>
							<input type="text" name="cookie_roz_options[cookie_link]" value="<?php echo esc_attr($options['cookie_link']); ?>" class="regular-text">
						</td>
					</tr>
					<tr>
						<th scope="row">Z-index Modul</th>
						<td>
							<input type="number" name="cookie_roz_options[cookie_z_index]" value="<?php echo esc_attr($options['cookie_z_index']); ?>" class="small-text">
							<p class="description">Valoarea z-index determină dacă modulul apare peste un popup sau sub alte elemente (ex: footer). Setează o valoare corectă astfel încât să fie vizibil și accesibil pe site-ul tău.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Pozitie Top SVG (px)</th>
						<td>
							<input type="number" name="cookie_roz_options[cookie_svg_top]" value="<?php echo esc_attr($options['cookie_svg_top']); ?>" class="small-text">
							<p class="description">Ajustează poziția pe verticală a pictogramei (SVG) în banner. Valoarea este în pixeli. 0 este valoarea implicită.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Afiseaza Text Suport</th>
						<td>
							<label>
								<input type="checkbox" name="cookie_roz_options[show_support_text]" value="1" <?php checked($options['show_support_text'], '1'); ?>>
								Afiseaza "Dezvoltat de Astronautul Roz" pe website
							</label>
						</td>
					</tr>
				</table>
				<?php
			} elseif ($active_tab == 'tracking') {
				?>
				<table class="form-table">
					<tr>
						<th scope="row">Activeaza Tracking</th>
						<td>
							<input type="checkbox" name="cookie_roz_options[enable_tracking]" value="1" <?php checked($options['enable_tracking'], '1'); ?>>
						</td>
					</tr>
					<tr>
						<th scope="row">Mod Google</th>
						<td>
							<select name="cookie_roz_options[google_mode]">
								<option value="gtm" <?php selected($options['google_mode'], 'gtm'); ?>>Google Tag Manager / dataLayer</option>
								<option value="ga4" <?php selected($options['google_mode'], 'ga4'); ?>>Google Analytics direct / gtag</option>
								<option value="both" <?php selected($options['google_mode'], 'both'); ?>>Ambele: GTM + GA4 direct</option>
								<option value="off" <?php selected($options['google_mode'], 'off'); ?>>Oprit</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">GA4 Measurement ID</th>
						<td>
							<input type="text" name="cookie_roz_options[ga4_measurement_id]" value="<?php echo esc_attr($options['ga4_measurement_id']); ?>" placeholder="G-XXXXXXXXXX" class="regular-text">
						</td>
					</tr>
					<tr>
						<th scope="row">Meta Pixel (fbq)</th>
						<td>
							<label>
								<input type="checkbox" name="cookie_roz_options[enable_meta]" value="1" <?php checked($options['enable_meta'], '1'); ?>>
								Trimite evenimente catre Meta Pixel (fbq)
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">Debug Console</th>
						<td>
							<label>
								<input type="checkbox" name="cookie_roz_options[enable_debug]" value="1" <?php checked($options['enable_debug'], '1'); ?>>
								Afiseaza log-uri in consola browserului
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">Evenimente de Trackuit</th>
						<td>
							<fieldset>
								<?php
								$events = [
										'track_view_item_list'      => 'View Item List (Pagini categorie/magazin) <code>[view_item_list]</code>',
										'track_select_item'         => 'Select Item (Click pe produs in lista) <code>[select_item]</code>',
										'track_view_item'           => 'View Item (Pagina produs) <code>[view_item]</code>',
										'track_add_to_cart'         => 'Add to Cart <code>[add_to_cart]</code>',
										'track_remove_from_cart'    => 'Remove from Cart <code>[remove_from_cart]</code>',
										'track_view_cart'           => 'View Cart <code>[view_cart]</code>',
										'track_begin_checkout'      => 'Begin Checkout <code>[begin_checkout]</code>',
										'track_start_checkout_form' => 'Start Checkout Form (Focus in campuri) <code>[start_checkout_form]</code>',
										'track_add_shipping_info'   => 'Add Shipping Info <code>[add_shipping_info]</code>',
										'track_add_payment_info'    => 'Add Payment Info <code>[add_payment_info]</code>',
										'track_purchase'            => 'Purchase <code>[purchase]</code>',
								];
								foreach ($events as $key => $label) {
									echo '<label style="display:block; margin-bottom:5px;">';
									echo '<input type="checkbox" name="cookie_roz_options[' . $key . ']" value="1" ' . checked($options[$key], '1', false) . '> ' . $label;
									echo '</label>';
								}
								?>
							</fieldset>
						</td>
					</tr>
				</table>
				<?php
			} elseif ($active_tab == 'custom_code') {
				?>
				<table class="form-table">
					<tr>
						<th scope="row">Cod in Head<br><small>(Ex: Google Tag Manager, Scripts)</small></th>
						<td>
							<textarea name="cookie_roz_options[head_code]" rows="10" class="large-text code" placeholder="<script>...</script>"><?php echo esc_textarea($options['head_code']); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row">Cod in Footer<br><small>(Ex: Custom Tracking, Chat)</small></th>
						<td>
							<textarea name="cookie_roz_options[footer_code]" rows="10" class="large-text code" placeholder="<script>...</script>"><?php echo esc_textarea($options['footer_code']); ?></textarea>
						</td>
					</tr>
				</table>

				<div class="card" style="max-width: 100%; margin-top: 20px;">
					<h3>Exemplu cod de conversii (Evenimente click pe Tel/Mail/WA)</h3>
					<p>Poti copia codul de mai jos in zona de "Cod in Footer" (incluzand tag-urile <code>&lt;script&gt;</code>):</p>
					<details>
						<summary style="cursor: pointer; font-weight: bold; color: #2271b1; margin-bottom: 10px;">Vezi exemplul de cod</summary>
						<pre style="background: #f0f0f1; padding: 15px; border-radius: 4px; overflow-x: auto;">
&lt;script&gt;
setTimeout(function(){

    var versiong = 'gtag';
    jQuery('a[href^="tel:"]').attr('target', '_blank');
    //Astronautul Roz sytle
    let obj = {
        'a[href^="tel:"]':'Apeluri',
        'a[href^="mailto:"]':'Email',
        'a[href^="https://api.whatsapp"]':'Whatsapp',
        'a[href^="https://wa.me/"]':'Whatsapp',
    };

    Object.keys(obj).forEach(function(k){
        jQuery(k).click(function(){
            if (typeof gtag === 'function') {
                gtag('event', obj[k], {
                    'event_category' : obj[k],
                    'event_label' : 'click pe'+ obj[k]
                });

                gtag('event', 'click', {
                    'event_category' : obj[k],
                    'event_label' : 'click pe'+ obj[k]
                });
            }
            // Meta Pixel tracking
            if (typeof fbq !== 'undefined') {
                fbq('track', 'Contact', {
                    content_name: obj[k],
                    content_category: obj[k]
                });

                fbq('trackCustom', obj[k], {
                    action: 'click',
                    label: 'click pe ' + obj[k]
                });

                // Verificare
                if (window.cookieRozSettings && window.cookieRozSettings.debug) {
                    console.log('Meta Pixel: ' + obj[k] + ' apasat');
                }
            } else {
                if (window.cookieRozSettings && window.cookieRozSettings.debug) {
                    console.warn('Meta Pixel (fbq) nu este disponibil');
                }
            }


            //Verificare
            if (window.cookieRozSettings && window.cookieRozSettings.debug) {
                console.log(obj[k] + ' apasat');
            }
        });
    });

}, 2500);
&lt;/script&gt;
                        </pre>
					</details>
				</div>
				<?php
			} elseif ($active_tab == 'info') {
				?>
				<div class="card" style="max-width: 800px; margin-top: 20px; padding: 20px;">
					<h2>Cum se configureaza Modulul Cookie Roz</h2>
					<p><strong>1. Cookie Consent:</strong> Bannerul apare automat in site pana cand utilizatorul accepta sau refuza. Setarile vizuale se pot face din Tab-ul "Setari Generale".</p>
					<p><strong>2. Google Tag Manager:</strong> Daca folositi GTM, asigurati-va ca aveti un container instalat. Plugin-ul va trimite evenimente de tip <code>ecommerce</code> catre <code>dataLayer</code>.</p>
					<p><strong>3. Google Analytics 4:</strong> Daca introduceti Measurement ID-ul, plugin-ul va incarca automat libraria <code>gtag.js</code> si va trimite evenimentele.</p>
					<p><strong>4. Meta Pixel:</strong> Evenimentele sunt trimise doar daca <code>window.fbq</code> este deja definit in site (prin GTM sau manual).</p>
					<p><strong>5. Google Consent Mode v2:</strong> Modulul implementeaza automat noile cerinte Google (martie 2024), gestionand semnalele de consimtamant inainte de incarcarea tag-urilor.</p>
					<hr>
					<p><em>Dezvoltat de Astronautul Roz. Pentru suport vizitati <a href="https://astronautulroz.ro/" target="_blank">astronautulroz.ro</a>.</em></p>
				</div>
				<?php
			}

			if ($active_tab != 'info') {
				submit_button();
			}
			?>
		</form>
	</div>
	<?php
}

// Helper to check if WC is active
function cookie_roz_is_wc_active() {
	return class_exists('WooCommerce');
}

// CONSENT INIT (Early in head)
add_action('wp_head', 'cookie_roz_consent_init', 1);
function cookie_roz_consent_init() {
	?>
	<script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}

        function getCookieRoz(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            return (parts.length === 2) ? parts.pop().split(';').shift() : undefined;
        }

        function setCookieRoz(name, value, options = {}) {
            options = { path: '/', SameSite: 'Lax', ...options };
            if (options.expires instanceof Date) options.expires = options.expires.toUTCString();
            else if (typeof options.expires === 'number') {
                var d = new Date(); d.setTime(d.getTime() + (options.expires*24*60*60*1000));
                options.expires = d.toUTCString();
            }

            if (location.protocol === 'https:') {
                options.Secure = true;
            }

            let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);
            for (let optionKey in options) {
                updatedCookie += "; " + optionKey;
                let optionValue = options[optionKey];
                if (optionValue !== true) updatedCookie += "=" + optionValue;
            }
            document.cookie = updatedCookie;
        }

        function allConsentGranted() {
            gtag('consent', 'update', {
                'ad_storage': 'granted',
                'ad_user_data': 'granted',
                'ad_personalization': 'granted',
                'analytics_storage': 'granted',
                'functionality_storage': 'granted',
                'personalization_storage': 'granted',
                'security_storage': 'granted'
            });
        }

        function allConsentDenied(mode = 'default') {
            gtag('consent', mode, {
                'ad_storage': 'denied',
                'ad_user_data': 'denied',
                'ad_personalization': 'denied',
                'analytics_storage': 'denied',
                'functionality_storage': 'denied',
                'personalization_storage': 'denied',
                'security_storage': 'granted'
            });
        }

        (function() {
            var consent = getCookieRoz('astronautul_roz_consent');
            if (consent === 'granted') {
                allConsentGranted();
            } else {
                allConsentDenied('default');
            }
        })();
	</script>
	<?php
}

// COOKIE CONSENT BANNER
add_action('wp_footer', 'cookie_roz_render_banner');
function cookie_roz_render_banner() {
	$options = cookie_roz_get_options();
	?>
	<div class="cookie-astronautul-roz">
		<div class="cookie-consent-astronautul-roz">
			<div class="flex-data">
				<svg height="40px" width="40px" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve">
					<path style="fill:#FFE6A1;" d="M479.632,248.36l-24.341,4.868c-8.1,1.62-16.241-2.593-19.596-10.142l-26.073-58.666
						c-2.207-4.967-6.579-8.639-11.851-9.958l-13.583-3.395c-7.86-1.965-13.373-9.026-13.373-17.128V59.803
						c0-4.399-1.643-8.64-4.606-11.892l-32.794-35.986c-29.567-9.363-61.439-13.54-94.575-11.358
						C111.485,8.957,8.316,112.557,0.545,239.95C-8.522,388.608,109.356,512,256.055,512c139.923,0,253.554-112.275,255.89-251.641
						l-20.954-10.477C487.479,248.125,483.482,247.59,479.632,248.36z"></path>
					<g>
						<path style="fill:#FFD796;" d="M335.503,432.551c-1.554,0-3.085-0.089-4.632-0.117c-9.7,10.881-23.782,17.772-39.506,17.772
							c-23.16,0-42.796-14.89-49.993-35.598c-31.679-12.537-60.253-31.189-84.267-54.537c-3.633,1.095-7.406,1.859-11.396,1.859
							c-21.939,0-39.724-17.785-39.724-39.724c0-7.662,2.272-14.753,6.03-20.821c-0.269-0.481-0.556-0.948-0.823-1.431
							c-27.555-1.868-49.344-24.753-49.344-52.782c0-16.519,7.566-31.264,19.417-40.978c-1.123-9.731-1.762-19.609-1.762-29.643
							c0-50.349,14.594-97.262,39.697-136.854C47.614,85.085,0.055,164.964,0.055,256c0,141.385,114.615,256,256,256
							c91.036,0,170.914-47.559,216.303-119.145C432.766,417.958,385.853,432.551,335.503,432.551z"></path>
						<circle style="fill:#FFD796;" cx="198.676" cy="189.793" r="22.069"></circle>
						<circle style="fill:#FFD796;" cx="432.607" cy="335.448" r="22.069"></circle>
						<circle style="fill:#FFD796;" cx="231.779" cy="342.069" r="15.448"></circle>
						<circle style="fill:#FFD796;" cx="350.952" cy="200.827" r="15.448"></circle>
						<circle style="fill:#FFD796;" cx="289.159" cy="64" r="15.448"></circle>
					</g>
					<g>
						<path style="fill:#B97850;" d="M243.209,227.386l-10.205,17.009c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594
							c9.46,2.365,19.046-3.386,21.41-12.846l3.475-13.9c0.703-2.812,0.703-5.752,0-8.564l-3.674-14.697
							c-2.285-9.143-11.349-14.879-20.59-13.031l-19.972,3.994C250.008,220.133,245.769,223.121,243.209,227.386z"></path>
						<path style="fill:#B97850;" d="M294.162,336.673l-10.643,17.738c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941
							c10.102,5.052,22.284-0.552,25.024-11.509l3.49-13.96l4.079-16.319c2.539-10.156-4.267-20.279-14.632-21.76l-30.809-4.402
							C304.766,327.273,297.816,330.582,294.162,336.673z"></path>
						<path style="fill:#B97850;" d="M108.413,231.358l-12.989,21.649c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.443
							c7.441,7.441,19.697,6.762,26.271-1.455l17.525-21.907c3.442-4.302,4.678-9.965,3.341-15.311l-3.997-15.988
							c-1.655-6.62-6.975-11.692-13.665-13.031l-20.982-4.196C119.698,221.666,112.252,224.96,108.413,231.358z"></path>
						<path style="fill:#B97850;" d="M180.291,88.019l-10.016,16.694c-5.811,9.685-1.159,22.261,9.556,25.833l21.735,7.245
							c6.344,2.114,13.338,0.463,18.067-4.265l11.699-11.699c4.385-4.385,6.148-10.75,4.644-16.766l-3.06-12.239
							c-1.965-7.861-9.027-13.375-17.129-13.375h-20.358C189.229,79.448,183.482,82.702,180.291,88.019z"></path>
						<path style="fill:#B97850;" d="M393.516,224.47l-10.219,10.219c-6.894,6.894-6.894,18.073,0,24.968l5.001,5.001
							c5.374,5.374,13.582,6.706,20.38,3.307l28.917-14.458c7.401-3.701,11.24-12.045,9.233-20.073l-1.31-5.239
							c-2.285-9.143-11.349-14.879-20.59-13.031l-22.389,4.478C399.12,220.324,395.981,222.005,393.516,224.47z"></path>
						<path style="fill:#B97850;" d="M327.869,98.456l-11.725,15.634c-4.307,5.742-4.708,13.522-1.015,19.677l10.849,18.081
							c5.186,8.644,16.545,11.198,24.932,5.607l22.03-14.687c8.434-5.622,10.412-17.175,4.331-25.283l-11.976-15.968
							c-2.155-2.873-5.134-5.021-8.541-6.156l-9.178-3.06C340.366,89.896,332.428,92.376,327.869,98.456z"></path>
						<path style="fill:#B97850;" d="M176.789,377.385l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422l15.485,6.194
							c4.21,1.684,8.905,1.684,13.114,0l17.378-6.952c10.412-4.164,14.354-16.855,8.134-26.186l-2.985-4.477
							c-1.705-2.557-4.046-4.623-6.794-5.998l-18.35-9.175C191.024,368.9,181.989,370.885,176.789,377.385z"></path>
					</g>
					<g>
						<path style="fill:#A5694B;" d="M140.428,292.921l-20.442-20.442c-5.728-5.728-6.824-14.621-2.655-21.567l12.989-21.649
							c1.108-1.846,2.572-3.345,4.191-4.633l-7.496-1.498c-7.316-1.463-14.763,1.831-18.602,8.228l-12.989,21.649
							c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.442c6.897,6.897,17.875,6.731,24.685,0.139
							C142.23,294.511,141.29,293.784,140.428,292.921z"></path>
						<path style="fill:#A5694B;" d="M219.248,131.506l-21.735-7.244c-10.714-3.572-15.368-16.148-9.556-25.833l10.016-16.694
							c0.509-0.85,1.182-1.549,1.813-2.287h-4.358c-6.201,0-11.948,3.254-15.139,8.572l-10.016,16.693
							c-5.812,9.685-1.16,22.261,9.556,25.833l21.735,7.245c6.344,2.114,13.338,0.463,18.067-4.265l1.645-1.645
							C220.6,131.741,219.914,131.728,219.248,131.506z"></path>
						<path style="fill:#A5694B;" d="M290.988,273.124l-30.376-7.594c-11.502-2.876-16.958-16.045-10.857-26.211l10.205-17.009
							c1.215-2.025,2.829-3.734,4.69-5.105l-9.764,1.953c-4.877,0.975-9.118,3.964-11.677,8.23l-10.205,17.009
							c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594c6.399,1.6,12.799-0.572,17.038-5.035
							C291.179,273.143,291.084,273.148,290.988,273.124z"></path>
						<path style="fill:#A5694B;" d="M342.469,150.321L331.62,132.24c-3.693-6.155-3.292-13.933,1.015-19.677L344.36,96.93
							c1.284-1.713,2.878-3.055,4.606-4.168l-1.391-0.463c-7.21-2.403-15.148,0.077-19.708,6.156l-11.724,15.633
							c-4.307,5.743-4.708,13.522-1.015,19.677l10.849,18.081c5.169,8.615,16.466,11.17,24.844,5.653
							C347.464,156.102,344.492,153.692,342.469,150.321z"></path>
						<path style="fill:#A5694B;" d="M402.467,263.482c-6.895-6.895-6.895-18.073,0-24.968l10.219-10.219
							c2.464-2.464,5.603-4.145,9.022-4.828l18.845-3.769c-4.032-3.832-9.789-5.703-15.626-4.535l-22.389,4.478
							c-3.418,0.684-6.557,2.364-9.022,4.828l-10.219,10.219c-6.894,6.895-6.894,18.073,0,24.968l5.001,5.001
							c5.041,5.041,12.541,6.362,19.065,3.723L402.467,263.482z"></path>
						<path style="fill:#A5694B;" d="M312.633,377.805c-9.198-4.599-12.535-16.056-7.243-24.875l10.643-17.737
							c1.396-2.325,3.369-4.088,5.545-5.517l-9.78-1.397c-7.032-1.005-13.981,2.303-17.635,8.394l-10.643,17.738
							c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941c6.753,3.377,14.374,1.919,19.543-2.643L312.633,377.805z"></path>
						<path style="fill:#A5694B;" d="M205.631,422.46l-15.485-6.194c-10.999-4.399-14.63-18.171-7.23-27.422l11.528-14.41
							c0.732-0.915,1.554-1.715,2.422-2.447c-7.106-2.721-15.242-0.647-20.077,5.398l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422
							l15.485,6.194c4.21,1.684,8.905,1.684,13.114,0l6.177-2.471C206.72,422.781,206.163,422.673,205.631,422.46z"></path>
					</g>
					<path style="fill:#C98850;" d="M70.665,361.922c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.181-6.13-7.482-3.948-11.844
						l8.828-17.655c2.182-4.362,7.47-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
						C77.023,360.137,73.907,361.922,70.665,361.922z"></path>
					<path style="fill:#925F4A;" d="M229.572,476.689h-8.828c-4.875,0-8.828-3.948-8.828-8.828c0-4.879,3.953-8.828,8.828-8.828h8.828
						c4.875,0,8.828,3.948,8.828,8.828C238.4,472.741,234.447,476.689,229.572,476.689z"></path>
					<path style="fill:#C98850;" d="M194.253,308.965c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.182-6.13-7.483-3.948-11.844
						l8.828-17.655c2.177-4.353,7.466-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
						C200.611,307.181,197.494,308.965,194.253,308.965z"></path>
					<g>
						<path style="fill:#925F4A;" d="M141.288,167.724c-1.323,0-2.673-0.301-3.939-0.931l-17.655-8.828
							c-4.362-2.182-6.13-7.482-3.948-11.844c2.177-4.353,7.47-6.121,11.844-3.948L145.245,151c4.362,2.182,6.13,7.482,3.948,11.844
							C147.646,165.939,144.529,167.724,141.288,167.724z"></path>
						<path style="fill:#925F4A;" d="M247.228,44.137h-17.655c-4.875,0-8.828-3.948-8.828-8.828s3.953-8.828,8.828-8.828h17.655
							c4.875,0,8.828,3.948,8.828,8.828S252.103,44.137,247.228,44.137z"></path>
					</g>
					<path style="fill:#C98850;" d="M282.547,176.551c-3.242,0-6.358-1.784-7.905-4.879l-8.828-17.655
						c-2.182-4.362-0.414-9.664,3.948-11.844c4.371-2.173,9.668-0.405,11.844,3.948l8.828,17.655c2.182,4.362,0.414,9.664-3.948,11.844
						C285.218,176.25,283.87,176.551,282.547,176.551z"></path>
					<g>
						<path style="fill:#925F4A;" d="M40.286,219.777c-1.187-0.585-2.264-1.452-3.123-2.577c-2.95-3.884-2.191-9.421,1.694-12.37
							l15.722-11.936c3.881-2.951,9.414-2.185,12.37,1.694c2.95,3.884,2.191,9.421-1.694,12.37l-15.721,11.935
							C46.777,220.985,43.193,221.209,40.286,219.777z"></path>
						<path style="fill:#925F4A;" d="M370.814,317.793c-2.259,0-4.518-0.862-6.241-2.586l-17.655-17.655
							c-3.448-3.448-3.448-9.035,0-12.483s9.035-3.448,12.483,0l17.655,17.655c3.448,3.448,3.448,9.035,0,12.483
							C375.331,316.931,373.072,317.793,370.814,317.793z"></path>
					</g>
					<path style="fill:#C98850;" d="M388.469,406.069c-2.259,0-4.518-0.862-6.241-2.586c-3.448-3.448-3.448-9.035,0-12.483l8.828-8.828
						c3.448-3.448,9.035-3.448,12.483,0c3.448,3.448,3.448,9.035,0,12.483l-8.828,8.828C392.986,405.207,390.728,406.069,388.469,406.069
						z"></path>
					<g>
						<path style="fill:#FFE6A1;" d="M406.124,35.31v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593
							c3.351-1.341,5.549-4.587,5.549-8.196V35.31c0-4.875-3.953-8.828-8.828-8.828h-26.483C410.077,26.482,406.124,30.435,406.124,35.31
							z"></path>
						<path style="fill:#FFE6A1;" d="M424.997,104.904l-5.633,39.434c-1.325,9.276,4.828,17.972,14.015,19.809l16.167,3.233
							c7.016,1.404,14.184-1.566,18.153-7.519l6.08-9.12c3.149-4.725,3.835-10.676,1.841-15.992l-18.417-49.111
							c-2.291-6.108-10.126-7.805-14.739-3.192l-12.472,12.471C427.29,97.618,425.538,101.123,424.997,104.904z"></path>
					</g>
					<g>
						<path style="fill:#FFD796;" d="M469.253,151.699l-16.167-3.233c-9.188-1.838-15.34-10.534-14.015-19.809l5.633-39.433
							c0.503-3.517,2.143-6.729,4.529-9.343c-2.396-0.121-4.856,0.65-6.769,2.562l-12.473,12.472c-2.701,2.701-4.454,6.206-4.993,9.987
							l-5.633,39.433c-1.325,9.277,4.828,17.972,14.015,19.809l16.167,3.233c7.015,1.402,14.184-1.566,18.153-7.519l5.319-7.978
							C471.767,151.905,470.514,151.952,469.253,151.699z"></path>
						<path style="fill:#FFD796;" d="M435.885,48.122c-5.799,2.319-12.106-1.951-12.106-8.196V26.482h-8.828
							c-4.875,0-8.828,3.953-8.828,8.828v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593c3.351-1.341,5.549-4.586,5.549-8.196
							v-4.617L435.885,48.122z"></path>
						<path style="fill:#FFD796;" d="M472.318,192.523l-5.218,10.436c-1.242,2.485-1.242,5.41,0,7.895l2.381,4.764
							c2.375,4.749,8.374,6.343,12.792,3.398l14.231-9.487c2.456-1.638,3.931-4.394,3.931-7.345v-9.511c0-6.025-5.903-10.28-11.619-8.374
							l-11.395,3.798C475.201,188.836,473.365,190.428,472.318,192.523z"></path>
					</g>
				</svg>
				<p><?php echo esc_html($options['cookie_text']); ?> <a href="<?php echo esc_url($options['cookie_link']); ?>" target="_blank" rel="noopener">Politica cookies</a></p>
			</div>
			<div id="accept" onclick="acceptRozCookies()" class="button-roz"><?php echo esc_html($options['cookie_button_text']); ?></div>
			<div id="decline" onclick="declineRozCookies()" class="button-roz"><?php echo esc_html($options['cookie_reject_button_text']); ?></div>

			<?php if ($options['show_support_text'] === '1') : ?>
				<p class="link-astronautul-roz" style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
					<em>Dezvoltat de Astronautul Roz. Pentru suport vizitati <a href="https://astronautulroz.ro/" target="_blank" rel="noopener">astronautulroz.ro</a>.</em>
				</p>
			<?php endif; ?>
		</div>

		<div class="cookie-consent-set">
			<svg onclick="toggleCookieDropdown()" height="40px" width="40px" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve">
            <path style="fill:#FFE6A1;" d="M479.632,248.36l-24.341,4.868c-8.1,1.62-16.241-2.593-19.596-10.142l-26.073-58.666
                c-2.207-4.967-6.579-8.639-11.851-9.958l-13.583-3.395c-7.86-1.965-13.373-9.026-13.373-17.128V59.803
                c0-4.399-1.643-8.64-4.606-11.892l-32.794-35.986c-29.567-9.363-61.439-13.54-94.575-11.358
                C111.485,8.957,8.316,112.557,0.545,239.95C-8.522,388.608,109.356,512,256.055,512c139.923,0,253.554-112.275,255.89-251.641
                l-20.954-10.477C487.479,248.125,483.482,247.59,479.632,248.36z"></path>
				<g>
					<path style="fill:#FFD796;" d="M335.503,432.551c-1.554,0-3.085-0.089-4.632-0.117c-9.7,10.881-23.782,17.772-39.506,17.772
                    c-23.16,0-42.796-14.89-49.993-35.598c-31.679-12.537-60.253-31.189-84.267-54.537c-3.633,1.095-7.406,1.859-11.396,1.859
                    c-21.939,0-39.724-17.785-39.724-39.724c0-7.662,2.272-14.753,6.03-20.821c-0.269-0.481-0.556-0.948-0.823-1.431
                    c-27.555-1.868-49.344-24.753-49.344-52.782c0-16.519,7.566-31.264,19.417-40.978c-1.123-9.731-1.762-19.609-1.762-29.643
                    c0-50.349,14.594-97.262,39.697-136.854C47.614,85.085,0.055,164.964,0.055,256c0,141.385,114.615,256,256,256
                    c91.036,0,170.914-47.559,216.303-119.145C432.766,417.958,385.853,432.551,335.503,432.551z"></path>
					<circle style="fill:#FFD796;" cx="198.676" cy="189.793" r="22.069"></circle>
					<circle style="fill:#FFD796;" cx="432.607" cy="335.448" r="22.069"></circle>
					<circle style="fill:#FFD796;" cx="231.779" cy="342.069" r="15.448"></circle>
					<circle style="fill:#FFD796;" cx="350.952" cy="200.827" r="15.448"></circle>
					<circle style="fill:#FFD796;" cx="289.159" cy="64" r="15.448"></circle>
				</g>
				<g>
					<path style="fill:#B97850;" d="M243.209,227.386l-10.205,17.009c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594
                    c9.46,2.365,19.046-3.386,21.41-12.846l3.475-13.9c0.703-2.812,0.703-5.752,0-8.564l-3.674-14.697
                    c-2.285-9.143-11.349-14.879-20.59-13.031l-19.972,3.994C250.008,220.133,245.769,223.121,243.209,227.386z"></path>
					<path style="fill:#B97850;" d="M294.162,336.673l-10.643,17.738c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941
                    c10.102,5.052,22.284-0.552,25.024-11.509l3.49-13.96l4.079-16.319c2.539-10.156-4.267-20.279-14.632-21.76l-30.809-4.402
                    C304.766,327.273,297.816,330.582,294.162,336.673z"></path>
					<path style="fill:#B97850;" d="M108.413,231.358l-12.989,21.649c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.443
                    c7.441,7.441,19.697,6.762,26.271-1.455l17.525-21.907c3.442-4.302,4.678-9.965,3.341-15.311l-3.997-15.988
                    c-1.655-6.62-6.975-11.692-13.665-13.031l-20.982-4.196C119.698,221.666,112.252,224.96,108.413,231.358z"></path>
					<path style="fill:#B97850;" d="M180.291,88.019l-10.016,16.694c-5.811,9.685-1.159,22.261,9.556,25.833l21.735,7.245
                    c6.344,2.114,13.338,0.463,18.067-4.265l11.699-11.699c4.385-4.385,6.148-10.75,4.644-16.766l-3.06-12.239
                    c-1.965-7.861-9.027-13.375-17.129-13.375h-20.358C189.229,79.448,183.482,82.702,180.291,88.019z"></path>
					<path style="fill:#B97850;" d="M393.516,224.47l-10.219,10.219c-6.894,6.894-6.894,18.073,0,24.968l5.001,5.001
                    c5.374,5.374,13.582,6.706,20.38,3.307l28.917-14.458c7.401-3.701,11.24-12.045,9.233-20.073l-1.31-5.239
                    c-2.285-9.143-11.349-14.879-20.59-13.031l-22.389,4.478C399.12,220.324,395.981,222.005,393.516,224.47z"></path>
					<path style="fill:#B97850;" d="M327.869,98.456l-11.725,15.634c-4.307,5.742-4.708,13.522-1.015,19.677l10.849,18.081
                    c5.186,8.644,16.545,11.198,24.932,5.607l22.03-14.687c8.434-5.622,10.412-17.175,4.331-25.283l-11.976-15.968
                    c-2.155-2.873-5.134-5.021-8.541-6.156l-9.178-3.06C340.366,89.896,332.428,92.376,327.869,98.456z"></path>
					<path style="fill:#B97850;" d="M176.789,377.385l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422l15.485,6.194
                    c4.21,1.684,8.905,1.684,13.114,0l17.378-6.952c10.412-4.164,14.354-16.855,8.134-26.186l-2.985-4.477
                    c-1.705-2.557-4.046-4.623-6.794-5.998l-18.35-9.175C191.024,368.9,181.989,370.885,176.789,377.385z"></path>
				</g>
				<g>
					<path style="fill:#A5694B;" d="M140.428,292.921l-20.442-20.442c-5.728-5.728-6.824-14.621-2.655-21.567l12.989-21.649
                    c1.108-1.846,2.572-3.345,4.191-4.633l-7.496-1.498c-7.316-1.463-14.763,1.831-18.602,8.228l-12.989,21.649
                    c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.442c6.897,6.897,17.875,6.731,24.685,0.139
                    C142.23,294.511,141.29,293.784,140.428,292.921z"></path>
					<path style="fill:#A5694B;" d="M219.248,131.506l-21.735-7.244c-10.714-3.572-15.368-16.148-9.556-25.833l10.016-16.694
                    c0.509-0.85,1.182-1.549,1.813-2.287h-4.358c-6.201,0-11.948,3.254-15.139,8.572l-10.016,16.693
                    c-5.812,9.685-1.16,22.261,9.556,25.833l21.735,7.245c6.344,2.114,13.338,0.463,18.067-4.265l1.645-1.645
                    C220.6,131.741,219.914,131.728,219.248,131.506z"></path>
					<path style="fill:#A5694B;" d="M290.988,273.124l-30.376-7.594c-11.502-2.876-16.958-16.045-10.857-26.211l10.205-17.009
                    c1.215-2.025,2.829-3.734,4.69-5.105l-9.764,1.953c-4.877,0.975-9.118,3.964-11.677,8.23l-10.205,17.009
                    c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594c6.399,1.6,12.799-0.572,17.038-5.035
                    C291.179,273.143,291.084,273.148,290.988,273.124z"></path>
					<path style="fill:#A5694B;" d="M342.469,150.321L331.62,132.24c-3.693-6.155-3.292-13.933,1.015-19.677L344.36,96.93
                    c1.284-1.713,2.878-3.055,4.606-4.168l-1.391-0.463c-7.21-2.403-15.148,0.077-19.708,6.156l-11.724,15.633
                    c-4.307,5.743-4.708,13.522-1.015,19.677l10.849,18.081c5.169,8.615,16.466,11.17,24.844,5.653
                    C347.464,156.102,344.492,153.692,342.469,150.321z"></path>
					<path style="fill:#A5694B;" d="M402.467,263.482c-6.895-6.895-6.895-18.073,0-24.968l10.219-10.219
                    c2.464-2.464,5.603-4.145,9.022-4.828l18.845-3.769c-4.032-3.832-9.789-5.703-15.626-4.535l-22.389,4.478
                    c-3.418,0.684-6.557,2.364-9.022,4.828l-10.219,10.219c-6.894,6.895-6.894,18.073,0,24.968l5.001,5.001
                    c5.041,5.041,12.541,6.362,19.065,3.723L402.467,263.482z"></path>
					<path style="fill:#A5694B;" d="M312.633,377.805c-9.198-4.599-12.535-16.056-7.243-24.875l10.643-17.737
                    c1.396-2.325,3.369-4.088,5.545-5.517l-9.78-1.397c-7.032-1.005-13.981,2.303-17.635,8.394l-10.643,17.738
                    c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941c6.753,3.377,14.374,1.919,19.543-2.643L312.633,377.805z"></path>
					<path style="fill:#A5694B;" d="M205.631,422.46l-15.485-6.194c-10.999-4.399-14.63-18.171-7.23-27.422l11.528-14.41
                    c0.732-0.915,1.554-1.715,2.422-2.447c-7.106-2.721-15.242-0.647-20.077,5.398l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422
                    l15.485,6.194c4.21,1.684,8.905,1.684,13.114,0l6.177-2.471C206.72,422.781,206.163,422.673,205.631,422.46z"></path>
				</g>
				<path style="fill:#C98850;" d="M70.665,361.922c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.181-6.13-7.482-3.948-11.844
                l8.828-17.655c2.182-4.362,7.47-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
                C77.023,360.137,73.907,361.922,70.665,361.922z"></path>
				<path style="fill:#925F4A;" d="M229.572,476.689h-8.828c-4.875,0-8.828-3.948-8.828-8.828c0-4.879,3.953-8.828,8.828-8.828h8.828
                c4.875,0,8.828,3.948,8.828,8.828C238.4,472.741,234.447,476.689,229.572,476.689z"></path>
				<path style="fill:#C98850;" d="M194.253,308.965c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.182-6.13-7.483-3.948-11.844
                l8.828-17.655c2.177-4.353,7.466-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
                C200.611,307.181,197.494,308.965,194.253,308.965z"></path>
				<g>
					<path style="fill:#925F4A;" d="M141.288,167.724c-1.323,0-2.673-0.301-3.939-0.931l-17.655-8.828
                    c-4.362-2.182-6.13-7.482-3.948-11.844c2.177-4.353,7.47-6.121,11.844-3.948L145.245,151c4.362,2.182,6.13,7.482,3.948,11.844
                    C147.646,165.939,144.529,167.724,141.288,167.724z"></path>
					<path style="fill:#925F4A;" d="M247.228,44.137h-17.655c-4.875,0-8.828-3.948-8.828-8.828s3.953-8.828,8.828-8.828h17.655
                    c4.875,0,8.828,3.948,8.828,8.828S252.103,44.137,247.228,44.137z"></path>
				</g>
				<path style="fill:#C98850;" d="M282.547,176.551c-3.242,0-6.358-1.784-7.905-4.879l-8.828-17.655
                c-2.182-4.362-0.414-9.664,3.948-11.844c4.371-2.173,9.668-0.405,11.844,3.948l8.828,17.655c2.182,4.362,0.414,9.664-3.948,11.844
                C285.218,176.25,283.87,176.551,282.547,176.551z"></path>
				<g>
					<path style="fill:#925F4A;" d="M40.286,219.777c-1.187-0.585-2.264-1.452-3.123-2.577c-2.95-3.884-2.191-9.421,1.694-12.37
                    l15.722-11.936c3.881-2.951,9.414-2.185,12.37,1.694c2.95,3.884,2.191,9.421-1.694,12.37l-15.721,11.935
                    C46.777,220.985,43.193,221.209,40.286,219.777z"></path>
					<path style="fill:#925F4A;" d="M370.814,317.793c-2.259,0-4.518-0.862-6.241-2.586l-17.655-17.655
                    c-3.448-3.448-3.448-9.035,0-12.483s9.035-3.448,12.483,0l17.655,17.655c3.448,3.448,3.448,9.035,0,12.483
                    C375.331,316.931,373.072,317.793,370.814,317.793z"></path>
				</g>
				<path style="fill:#C98850;" d="M388.469,406.069c-2.259,0-4.518-0.862-6.241-2.586c-3.448-3.448-3.448-9.035,0-12.483l8.828-8.828
                c3.448-3.448,9.035-3.448,12.483,0c3.448,3.448,3.448,9.035,0,12.483l-8.828,8.828C392.986,405.207,390.728,406.069,388.469,406.069
                z"></path>
				<g>
					<path style="fill:#FFE6A1;" d="M406.124,35.31v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593
                    c3.351-1.341,5.549-4.587,5.549-8.196V35.31c0-4.875-3.953-8.828-8.828-8.828h-26.483C410.077,26.482,406.124,30.435,406.124,35.31
                    z"></path>
					<path style="fill:#FFE6A1;" d="M424.997,104.904l-5.633,39.434c-1.325,9.276,4.828,17.972,14.015,19.809l16.167,3.233
                    c7.016,1.404,14.184-1.566,18.153-7.519l6.08-9.12c3.149-4.725,3.835-10.676,1.841-15.992l-18.417-49.111
                    c-2.291-6.108-10.126-7.805-14.739-3.192l-12.472,12.471C427.29,97.618,425.538,101.123,424.997,104.904z"></path>
				</g>
				<g>
					<path style="fill:#FFD796;" d="M469.253,151.699l-16.167-3.233c-9.188-1.838-15.34-10.534-14.015-19.809l5.633-39.433
                    c0.503-3.517,2.143-6.729,4.529-9.343c-2.396-0.121-4.856,0.65-6.769,2.562l-12.473,12.472c-2.701,2.701-4.454,6.206-4.993,9.987
                    l-5.633,39.433c-1.325,9.277,4.828,17.972,14.015,19.809l16.167,3.233c7.015,1.402,14.184-1.566,18.153-7.519l5.319-7.978
                    C471.767,151.905,470.514,151.952,469.253,151.699z"></path>
					<path style="fill:#FFD796;" d="M435.885,48.122c-5.799,2.319-12.106-1.951-12.106-8.196V26.482h-8.828
                    c-4.875,0-8.828,3.953-8.828,8.828v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593c3.351-1.341,5.549-4.586,5.549-8.196
                    v-4.617L435.885,48.122z"></path>
					<path style="fill:#FFD796;" d="M472.318,192.523l-5.218,10.436c-1.242,2.485-1.242,5.41,0,7.895l2.381,4.764
                    c2.375,4.749,8.374,6.343,12.792,3.398l14.231-9.487c2.456-1.638,3.931-4.394,3.931-7.345v-9.511c0-6.025-5.903-10.28-11.619-8.374
                    l-11.395,3.798C475.201,188.836,473.365,190.428,472.318,192.523z"></path>
				</g>
        </svg>
			<div class="cookie-consent-set-dropdown hidden">
				<div class="cookie-consent-set-dropdown-text">
					<div class="flex-data">
						<svg height="40px" width="40px" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve">
							<path style="fill:#FFE6A1;" d="M479.632,248.36l-24.341,4.868c-8.1,1.62-16.241-2.593-19.596-10.142l-26.073-58.666
								c-2.207-4.967-6.579-8.639-11.851-9.958l-13.583-3.395c-7.86-1.965-13.373-9.026-13.373-17.128V59.803
								c0-4.399-1.643-8.64-4.606-11.892l-32.794-35.986c-29.567-9.363-61.439-13.54-94.575-11.358
								C111.485,8.957,8.316,112.557,0.545,239.95C-8.522,388.608,109.356,512,256.055,512c139.923,0,253.554-112.275,255.89-251.641
								l-20.954-10.477C487.479,248.125,483.482,247.59,479.632,248.36z"></path>
							<g>
								<path style="fill:#FFD796;" d="M335.503,432.551c-1.554,0-3.085-0.089-4.632-0.117c-9.7,10.881-23.782,17.772-39.506,17.772
									c-23.16,0-42.796-14.89-49.993-35.598c-31.679-12.537-60.253-31.189-84.267-54.537c-3.633,1.095-7.406,1.859-11.396,1.859
									c-21.939,0-39.724-17.785-39.724-39.724c0-7.662,2.272-14.753,6.03-20.821c-0.269-0.481-0.556-0.948-0.823-1.431
									c-27.555-1.868-49.344-24.753-49.344-52.782c0-16.519,7.566-31.264,19.417-40.978c-1.123-9.731-1.762-19.609-1.762-29.643
									c0-50.349,14.594-97.262,39.697-136.854C47.614,85.085,0.055,164.964,0.055,256c0,141.385,114.615,256,256,256
									c91.036,0,170.914-47.559,216.303-119.145C432.766,417.958,385.853,432.551,335.503,432.551z"></path>
								<circle style="fill:#FFD796;" cx="198.676" cy="189.793" r="22.069"></circle>
								<circle style="fill:#FFD796;" cx="432.607" cy="335.448" r="22.069"></circle>
								<circle style="fill:#FFD796;" cx="231.779" cy="342.069" r="15.448"></circle>
								<circle style="fill:#FFD796;" cx="350.952" cy="200.827" r="15.448"></circle>
								<circle style="fill:#FFD796;" cx="289.159" cy="64" r="15.448"></circle>
							</g>
							<g>
								<path style="fill:#B97850;" d="M243.209,227.386l-10.205,17.009c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594
									c9.46,2.365,19.046-3.386,21.41-12.846l3.475-13.9c0.703-2.812,0.703-5.752,0-8.564l-3.674-14.697
									c-2.285-9.143-11.349-14.879-20.59-13.031l-19.972,3.994C250.008,220.133,245.769,223.121,243.209,227.386z"></path>
								<path style="fill:#B97850;" d="M294.162,336.673l-10.643,17.738c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941
									c10.102,5.052,22.284-0.552,25.024-11.509l3.49-13.96l4.079-16.319c2.539-10.156-4.267-20.279-14.632-21.76l-30.809-4.402
									C304.766,327.273,297.816,330.582,294.162,336.673z"></path>
								<path style="fill:#B97850;" d="M108.413,231.358l-12.989,21.649c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.443
									c7.441,7.441,19.697,6.762,26.271-1.455l17.525-21.907c3.442-4.302,4.678-9.965,3.341-15.311l-3.997-15.988
									c-1.655-6.62-6.975-11.692-13.665-13.031l-20.982-4.196C119.698,221.666,112.252,224.96,108.413,231.358z"></path>
								<path style="fill:#B97850;" d="M180.291,88.019l-10.016,16.694c-5.811,9.685-1.159,22.261,9.556,25.833l21.735,7.245
									c6.344,2.114,13.338,0.463,18.067-4.265l11.699-11.699c4.385-4.385,6.148-10.75,4.644-16.766l-3.06-12.239
									c-1.965-7.861-9.027-13.375-17.129-13.375h-20.358C189.229,79.448,183.482,82.702,180.291,88.019z"></path>
								<path style="fill:#B97850;" d="M393.516,224.47l-10.219,10.219c-6.894,6.894-6.894,18.073,0,24.968l5.001,5.001
									c5.374,5.374,13.582,6.706,20.38,3.307l28.917-14.458c7.401-3.701,11.24-12.045,9.233-20.073l-1.31-5.239
									c-2.285-9.143-11.349-14.879-20.59-13.031l-22.389,4.478C399.12,220.324,395.981,222.005,393.516,224.47z"></path>
								<path style="fill:#B97850;" d="M327.869,98.456l-11.725,15.634c-4.307,5.742-4.708,13.522-1.015,19.677l10.849,18.081
									c5.186,8.644,16.545,11.198,24.932,5.607l22.03-14.687c8.434-5.622,10.412-17.175,4.331-25.283l-11.976-15.968
									c-2.155-2.873-5.134-5.021-8.541-6.156l-9.178-3.06C340.366,89.896,332.428,92.376,327.869,98.456z"></path>
								<path style="fill:#B97850;" d="M176.789,377.385l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422l15.485,6.194
									c4.21,1.684,8.905,1.684,13.114,0l17.378-6.952c10.412-4.164,14.354-16.855,8.134-26.186l-2.985-4.477
									c-1.705-2.557-4.046-4.623-6.794-5.998l-18.35-9.175C191.024,368.9,181.989,370.885,176.789,377.385z"></path>
							</g>
							<g>
								<path style="fill:#A5694B;" d="M140.428,292.921l-20.442-20.442c-5.728-5.728-6.824-14.621-2.655-21.567l12.989-21.649
									c1.108-1.846,2.572-3.345,4.191-4.633l-7.496-1.498c-7.316-1.463-14.763,1.831-18.602,8.228l-12.989,21.649
									c-4.168,6.947-3.073,15.839,2.655,21.568l20.442,20.442c6.897,6.897,17.875,6.731,24.685,0.139
									C142.23,294.511,141.29,293.784,140.428,292.921z"></path>
								<path style="fill:#A5694B;" d="M219.248,131.506l-21.735-7.244c-10.714-3.572-15.368-16.148-9.556-25.833l10.016-16.694
									c0.509-0.85,1.182-1.549,1.813-2.287h-4.358c-6.201,0-11.948,3.254-15.139,8.572l-10.016,16.693
									c-5.812,9.685-1.16,22.261,9.556,25.833l21.735,7.245c6.344,2.114,13.338,0.463,18.067-4.265l1.645-1.645
									C220.6,131.741,219.914,131.728,219.248,131.506z"></path>
								<path style="fill:#A5694B;" d="M290.988,273.124l-30.376-7.594c-11.502-2.876-16.958-16.045-10.857-26.211l10.205-17.009
									c1.215-2.025,2.829-3.734,4.69-5.105l-9.764,1.953c-4.877,0.975-9.118,3.964-11.677,8.23l-10.205,17.009
									c-6.1,10.166-0.644,23.336,10.857,26.211l30.376,7.594c6.399,1.6,12.799-0.572,17.038-5.035
									C291.179,273.143,291.084,273.148,290.988,273.124z"></path>
								<path style="fill:#A5694B;" d="M342.469,150.321L331.62,132.24c-3.693-6.155-3.292-13.933,1.015-19.677L344.36,96.93
									c1.284-1.713,2.878-3.055,4.606-4.168l-1.391-0.463c-7.21-2.403-15.148,0.077-19.708,6.156l-11.724,15.633
									c-4.307,5.743-4.708,13.522-1.015,19.677l10.849,18.081c5.169,8.615,16.466,11.17,24.844,5.653
									C347.464,156.102,344.492,153.692,342.469,150.321z"></path>
								<path style="fill:#A5694B;" d="M402.467,263.482c-6.895-6.895-6.895-18.073,0-24.968l10.219-10.219
									c2.464-2.464,5.603-4.145,9.022-4.828l18.845-3.769c-4.032-3.832-9.789-5.703-15.626-4.535l-22.389,4.478
									c-3.418,0.684-6.557,2.364-9.022,4.828l-10.219,10.219c-6.894,6.895-6.894,18.073,0,24.968l5.001,5.001
									c5.041,5.041,12.541,6.362,19.065,3.723L402.467,263.482z"></path>
								<path style="fill:#A5694B;" d="M312.633,377.805c-9.198-4.599-12.535-16.056-7.243-24.875l10.643-17.737
									c1.396-2.325,3.369-4.088,5.545-5.517l-9.78-1.397c-7.032-1.005-13.981,2.303-17.635,8.394l-10.643,17.738
									c-5.291,8.819-1.955,20.276,7.243,24.875l33.882,16.941c6.753,3.377,14.374,1.919,19.543-2.643L312.633,377.805z"></path>
								<path style="fill:#A5694B;" d="M205.631,422.46l-15.485-6.194c-10.999-4.399-14.63-18.171-7.23-27.422l11.528-14.41
									c0.732-0.915,1.554-1.715,2.422-2.447c-7.106-2.721-15.242-0.647-20.077,5.398l-11.528,14.41c-7.401,9.251-3.77,23.021,7.23,27.422
									l15.485,6.194c4.21,1.684,8.905,1.684,13.114,0l6.177-2.471C206.72,422.781,206.163,422.673,205.631,422.46z"></path>
							</g>
							<path style="fill:#C98850;" d="M70.665,361.922c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.181-6.13-7.482-3.948-11.844
								l8.828-17.655c2.182-4.362,7.47-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
								C77.023,360.137,73.907,361.922,70.665,361.922z"></path>
							<path style="fill:#925F4A;" d="M229.572,476.689h-8.828c-4.875,0-8.828-3.948-8.828-8.828c0-4.879,3.953-8.828,8.828-8.828h8.828
								c4.875,0,8.828,3.948,8.828,8.828C238.4,472.741,234.447,476.689,229.572,476.689z"></path>
							<path style="fill:#C98850;" d="M194.253,308.965c-1.323,0-2.673-0.301-3.939-0.931c-4.362-2.182-6.13-7.483-3.948-11.844
								l8.828-17.655c2.177-4.353,7.466-6.112,11.844-3.948c4.362,2.182,6.13,7.482,3.948,11.844l-8.828,17.655
								C200.611,307.181,197.494,308.965,194.253,308.965z"></path>
							<g>
								<path style="fill:#925F4A;" d="M141.288,167.724c-1.323,0-2.673-0.301-3.939-0.931l-17.655-8.828
									c-4.362-2.182-6.13-7.482-3.948-11.844c2.177-4.353,7.47-6.121,11.844-3.948L145.245,151c4.362,2.182,6.13,7.482,3.948,11.844
									C147.646,165.939,144.529,167.724,141.288,167.724z"></path>
								<path style="fill:#925F4A;" d="M247.228,44.137h-17.655c-4.875,0-8.828-3.948-8.828-8.828s3.953-8.828,8.828-8.828h17.655
									c4.875,0,8.828,3.948,8.828,8.828S252.103,44.137,247.228,44.137z"></path>
							</g>
							<path style="fill:#C98850;" d="M282.547,176.551c-3.242,0-6.358-1.784-7.905-4.879l-8.828-17.655
								c-2.182-4.362-0.414-9.664,3.948-11.844c4.371-2.173,9.668-0.405,11.844,3.948l8.828,17.655c2.182,4.362,0.414,9.664-3.948,11.844
								C285.218,176.25,283.87,176.551,282.547,176.551z"></path>
							<g>
								<path style="fill:#925F4A;" d="M40.286,219.777c-1.187-0.585-2.264-1.452-3.123-2.577c-2.95-3.884-2.191-9.421,1.694-12.37
									l15.722-11.936c3.881-2.951,9.414-2.185,12.37,1.694c2.95,3.884,2.191,9.421-1.694,12.37l-15.721,11.935
									C46.777,220.985,43.193,221.209,40.286,219.777z"></path>
								<path style="fill:#925F4A;" d="M370.814,317.793c-2.259,0-4.518-0.862-6.241-2.586l-17.655-17.655
									c-3.448-3.448-3.448-9.035,0-12.483s9.035-3.448,12.483,0l17.655,17.655c3.448,3.448,3.448,9.035,0,12.483
									C375.331,316.931,373.072,317.793,370.814,317.793z"></path>
							</g>
							<path style="fill:#C98850;" d="M388.469,406.069c-2.259,0-4.518-0.862-6.241-2.586c-3.448-3.448-3.448-9.035,0-12.483l8.828-8.828
								c3.448-3.448,9.035-3.448,12.483,0c3.448,3.448,3.448,9.035,0,12.483l-8.828,8.828C392.986,405.207,390.728,406.069,388.469,406.069
								z"></path>
							<g>
								<path style="fill:#FFE6A1;" d="M406.124,35.31v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593
									c3.351-1.341,5.549-4.587,5.549-8.196V35.31c0-4.875-3.953-8.828-8.828-8.828h-26.483C410.077,26.482,406.124,30.435,406.124,35.31
									z"></path>
								<path style="fill:#FFE6A1;" d="M424.997,104.904l-5.633,39.434c-1.325,9.276,4.828,17.972,14.015,19.809l16.167,3.233
									c7.016,1.404,14.184-1.566,18.153-7.519l6.08-9.12c3.149-4.725,3.835-10.676,1.841-15.992l-18.417-49.111
									c-2.291-6.108-10.126-7.805-14.739-3.192l-12.472,12.471C427.29,97.618,425.538,101.123,424.997,104.904z"></path>
							</g>
							<g>
								<path style="fill:#FFD796;" d="M469.253,151.699l-16.167-3.233c-9.188-1.838-15.34-10.534-14.015-19.809l5.633-39.433
									c0.503-3.517,2.143-6.729,4.529-9.343c-2.396-0.121-4.856,0.65-6.769,2.562l-12.473,12.472c-2.701,2.701-4.454,6.206-4.993,9.987
									l-5.633,39.433c-1.325,9.277,4.828,17.972,14.015,19.809l16.167,3.233c7.015,1.402,14.184-1.566,18.153-7.519l5.319-7.978
									C471.767,151.905,470.514,151.952,469.253,151.699z"></path>
								<path style="fill:#FFD796;" d="M435.885,48.122c-5.799,2.319-12.106-1.951-12.106-8.196V26.482h-8.828
									c-4.875,0-8.828,3.953-8.828,8.828v22.272c0,6.246,6.307,10.516,12.106,8.196l26.483-10.593c3.351-1.341,5.549-4.586,5.549-8.196
									v-4.617L435.885,48.122z"></path>
								<path style="fill:#FFD796;" d="M472.318,192.523l-5.218,10.436c-1.242,2.485-1.242,5.41,0,7.895l2.381,4.764
									c2.375,4.749,8.374,6.343,12.792,3.398l14.231-9.487c2.456-1.638,3.931-4.394,3.931-7.345v-9.511c0-6.025-5.903-10.28-11.619-8.374
									l-11.395,3.798C475.201,188.836,473.365,190.428,472.318,192.523z"></path>
							</g>
						</svg>
						<p><?php echo esc_html($options['cookie_text']); ?> <a href="<?php echo esc_url($options['cookie_link']); ?>" target="_blank" rel="noopener">Politica cookies</a></p>
					</div>

				</div>
				<div id="accept" onclick="acceptRozCookies()" class="button-roz"><?php echo esc_html($options['cookie_button_text']); ?></div>
				<div id="decline" onclick="declineRozCookies()" class="button-roz"><?php echo esc_html($options['cookie_reject_button_text']); ?></div>

				<?php if ($options['show_support_text'] === '1') : ?>
					<p class="link-astronautul-roz" style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
						<em>Dezvoltat de Astronautul Roz. Pentru suport vizitati <a href="https://astronautulroz.ro/" target="_blank" rel="noopener">astronautulroz.ro</a>.</em>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<style>
        .cookie-astronautul-roz svg{ width: 40px; height: 40px; }
        .cookie-consent-astronautul-roz{
            display: none; opacity: 0; position: fixed; transition: .3s ease all;
            z-index: <?php echo esc_attr($options['cookie_z_index']); ?>;
            width: calc(100% - 20px); margin: 15px; border-radius: 10px; padding: 10px;
            max-width: 320px; bottom: 0; left: 0; background-color: #fff; box-shadow: 0 0 10px 0 rgba(0,0,0,.2);
        }
        .cookie-consent-set{
            display: none; opacity: 0; position: fixed; transition: .3s ease all;
            z-index: <?php echo esc_attr($options['cookie_z_index']); ?>;
            width: calc(100% - 20px); margin: 15px; border-radius: 10px; padding: 10px;
            max-width: 50px; bottom: <?php echo esc_attr($options['cookie_svg_top']); ?>px; left: 0;
        }
        .cookie-consent-set svg{ cursor: pointer; }
        .cookie-consent-set-dropdown{
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background-color: #fff; box-shadow: 0 0 10px 0 rgba(0,0,0,.2); border-radius: 10px;
            padding: 10px 20px; position: absolute; bottom: 100%; left: 0;
            z-index: <?php echo esc_attr($options['cookie_z_index']); ?>;
            transition: .3s ease all; min-width: 250px;
        }
        .cookie-consent-set-dropdown-text{ font-size: 12px; }
        .cookie-consent-set-dropdown-text a{ color: #333; text-decoration: none; font-weight: 700; }
        .show-astronautul-roz{ display: block; opacity: 1; }
        .cookie-astronautul-roz .button-roz{
            border: none; padding: 8px 8px; cursor: pointer; border-radius: 5px; margin-top: 10px;
            transition: .3s ease all; text-transform: uppercase; text-align: center; font-weight: 700; width: 100%; font-size: 14px;
        }
        .cookie-astronautul-roz #accept{ background-color: #000; color: #fff; }
        .cookie-astronautul-roz #decline{ background-color: #fff; color: #000; border: 1px solid #000; }
        .cookie-consent-astronautul-roz .flex-data svg { position: relative; top: <?php echo esc_attr($options['cookie_svg_top']); ?>px; }
        .cookie-consent-astronautul-roz p{ font-size: 12px; margin-bottom: 20px; line-height: 1.5; }
        .cookie-consent-astronautul-roz a{ color: #333; text-decoration: none; font-weight: 700; }
        .cookie-consent-astronautul-roz .flex-data, .cookie-consent-set-dropdown .flex-data{ display: inline-grid; grid-template-columns: 40px 1fr; grid-gap: 10px; align-items: center; }
        .cookie-consent-set-dropdown .hidden{ display: none; }
        .link-astronautul-roz{ display: block; text-align: center; font-size: 10px; color: #999; text-decoration: none; margin-top: 7px; }
	</style>

	<script>
        function acceptRozCookies() {
            var consent = document.querySelector('.cookie-consent-astronautul-roz');
            if (consent) consent.classList.remove('show-astronautul-roz');
            var dropdown = document.querySelector('.cookie-consent-set-dropdown');
            if (dropdown) dropdown.classList.add('hidden');
            allConsentGranted();
            setCookieRoz('astronautul_roz_consent', 'granted', {expires: 365, path: '/'});
            var setBtn = document.querySelector('.cookie-consent-set');
            if (setBtn) {
                setBtn.style.display = 'block';
                setTimeout(function(){ setBtn.classList.add('show-astronautul-roz'); }, 100);
            }
        }
        function declineRozCookies() {
            var consent = document.querySelector('.cookie-consent-astronautul-roz');
            if (consent) consent.classList.remove('show-astronautul-roz');
            var dropdown = document.querySelector('.cookie-consent-set-dropdown');
            if (dropdown) dropdown.classList.add('hidden');
            allConsentDenied('update');
            setCookieRoz('astronautul_roz_consent', 'denied', {expires: 365, path: '/'});
            var setBtn = document.querySelector('.cookie-consent-set');
            if (setBtn) {
                setBtn.style.display = 'block';
                setTimeout(function(){ setBtn.classList.add('show-astronautul-roz'); }, 100);
            }
        }
        function toggleCookieDropdown(){
            var el = document.querySelector('.cookie-consent-set-dropdown');
            if (el) el.classList.toggle('hidden');
        }
        (function(){
            try {
                var astronautul_roz_consent = getCookieRoz('astronautul_roz_consent');
                if (astronautul_roz_consent === undefined) {
                    var consent = document.querySelector('.cookie-consent-astronautul-roz');
                    if (consent) {
                        consent.style.display = 'block';
                        setTimeout(function(){ consent.classList.add('show-astronautul-roz'); }, 100);
                    }
                } else {
                    var setBtn = document.querySelector('.cookie-consent-set');
                    if (setBtn) {
                        setBtn.style.display = 'block';
                        setTimeout(function(){ setBtn.classList.add('show-astronautul-roz'); }, 100);
                    }
                }
            } catch(e) {}
        })();
	</script>
	<?php
}

// TRACKING LOGIC (From aroz-woocommerce-tracking.php)
add_action('wp_head', function () {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1') return;

	$ga_id = trim($options['ga4_measurement_id']);
	if ($ga_id && in_array($options['google_mode'], ['ga4', 'both'], true)) {
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga_id); ?>"></script>
		<script>
            gtag('js', new Date());
            gtag('config', <?php echo wp_json_encode($ga_id); ?>);
		</script>
		<?php
	}
	?>
	<script>
        window.cookieRozSettings = <?php echo wp_json_encode([
				'googleMode' => $options['google_mode'],
				'enableMeta' => $options['enable_meta'] === '1',
				'debug'      => $options['enable_debug'] === '1',
		]); ?>;

        window.cookieRozSend = function(eventName, ecommerce, context) {
            var settings = window.cookieRozSettings || {};
            if (settings.debug) console.log('[Cookie Roz] Event prepared:', eventName, {ecommerce: ecommerce, context: context});

            if (settings.googleMode === 'gtm' || settings.googleMode === 'both') {
                window.dataLayer.push({ ecommerce: null });
                window.dataLayer.push({ event: eventName, ecommerce: ecommerce, context: context });
            }
            if (settings.googleMode === 'ga4' || settings.googleMode === 'both') {
                if (typeof window.gtag === 'function') window.gtag('event', eventName, ecommerce);
            }
            if (settings.enableMeta && typeof window.fbq === 'function') {
                var map = {view_item: 'ViewContent', add_to_cart: 'AddToCart', begin_checkout: 'InitiateCheckout', add_payment_info: 'AddPaymentInfo', purchase: 'Purchase'};
                var metaEvent = map[eventName] || eventName;
                var standardEvents = ['ViewContent', 'AddToCart', 'InitiateCheckout', 'AddPaymentInfo', 'Purchase'];
                var metaMethod = standardEvents.indexOf(metaEvent) !== -1 ? 'track' : 'trackCustom';

                var metaPayload = {
                    value: ecommerce.value || ecommerce.cart_total || 0,
                    currency: ecommerce.currency || '',
                    content_ids: ecommerce.content_ids || [],
                    content_type: 'product',
                    contents: (ecommerce.items || []).map(function(item) {
                        return { id: item.item_id || '', quantity: item.quantity || 1, item_price: item.price || 0 };
                    }),
                    num_items: ecommerce.items_count || (ecommerce.items ? ecommerce.items.length : 0)
                };
                window.fbq(metaMethod, metaEvent, metaPayload);
            }
        };
	</script>
	<?php
}, 1);

// WooCommerce integration functions
function cookie_roz_get_product_category($product_id) {
	$terms = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'names']);
	return (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : '';
}

function cookie_roz_get_product_item($product, $quantity = 1, $list_name = '') {
	if (!$product || !is_a($product, 'WC_Product')) return [];
	$product_id = $product->get_id();
	$parent_id  = $product->is_type('variation') ? $product->get_parent_id() : $product_id;
	$item = [
			'item_id'       => (string) $product_id,
			'item_sku'      => (string) $product->get_sku(),
			'item_name'     => (string) $product->get_name(),
			'item_category' => (string) cookie_roz_get_product_category($parent_id),
			'price'         => (float) wc_get_price_to_display($product),
			'quantity'      => (int) $quantity,
	];
	if ($list_name) $item['item_list_name'] = $list_name;
	if ($product->is_type('variation')) $item['item_variant'] = implode(' / ', $product->get_variation_attributes());
	return $item;
}

function cookie_roz_get_content_ids_from_items($items) {
	$ids = [];
	foreach ($items as $item) if (!empty($item['item_id'])) $ids[] = (string) $item['item_id'];
	return $ids;
}

function cookie_roz_get_page_context($page_type = '') {
	$user_id = get_current_user_id();
	return [
			'page_type'      => $page_type,
			'user_logged_in' => is_user_logged_in(),
			'customer_id'    => $user_id ? (string) $user_id : '',
			'customer_type'  => $user_id ? 'logged_in' : 'guest',
	];
}

function cookie_roz_get_cart_data() {
	if (!cookie_roz_is_wc_active() || !WC()->cart) return ['currency' => get_woocommerce_currency(), 'value' => 0, 'items' => []];
	$items = [];
	foreach (WC()->cart->get_cart() as $cart_item) {
		if (!empty($cart_item['data'])) $items[] = cookie_roz_get_product_item($cart_item['data'], $cart_item['quantity'] ?? 1);
	}
	return [
			'currency'      => get_woocommerce_currency(),
			'value'         => (float) WC()->cart->get_cart_contents_total(),
			'cart_total'    => (float) WC()->cart->get_total('edit'),
			'items_count'   => (int) WC()->cart->get_cart_contents_count(),
			'items'         => $items,
			'content_ids'   => cookie_roz_get_content_ids_from_items($items),
	];
}

add_action('wp_ajax_cookie_roz_get_product_event', 'cookie_roz_get_product_event_ajax');
add_action('wp_ajax_nopriv_cookie_roz_get_product_event', 'cookie_roz_get_product_event_ajax');
function cookie_roz_get_product_event_ajax() {
	if (!cookie_roz_is_wc_active()) wp_send_json_error();
	$product_id   = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
	$variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
	$quantity     = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;
	$list_name    = isset($_POST['list_name']) ? sanitize_text_field(wp_unslash($_POST['list_name'])) : '';
	$product = wc_get_product($variation_id ?: $product_id);
	if (!$product) wp_send_json_error();
	$item = cookie_roz_get_product_item($product, $quantity, $list_name);
	wp_send_json_success([
			'currency'    => get_woocommerce_currency(),
			'value'       => (float) ($item['price'] ?? 0) * $quantity,
			'items'       => [$item],
			'content_ids' => cookie_roz_get_content_ids_from_items([$item]),
	]);
}

// Event Tracking Triggers
add_action('wp_footer', function () {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1' || $options['track_view_item_list'] !== '1' || !cookie_roz_is_wc_active()) return;
	if (!(is_shop() || is_product_category() || is_product_tag() || is_search())) return;

	global $wp_query;
	if (empty($wp_query->posts)) return;

	$list_name = is_shop() ? 'Shop' : (is_search() ? 'Search Results' : single_term_title('', false));
	$items = []; $pos = 1;
	foreach ($wp_query->posts as $post) {
		if ($post->post_type !== 'product') continue;
		$product = wc_get_product($post->ID);
		if (!$product) continue;
		$item = cookie_roz_get_product_item($product, 1, $list_name);
		$item['index'] = $pos++;
		$items[] = $item;
	}
	if ($items) {
		echo "<script>window.cookieRozSend && window.cookieRozSend('view_item_list', " . wp_json_encode([
						'currency' => get_woocommerce_currency(), 'item_list_name' => $list_name, 'items' => $items, 'content_ids' => cookie_roz_get_content_ids_from_items($items)
				]) . ", " . wp_json_encode(cookie_roz_get_page_context('shop')) . ");</script>";
	}
});

add_action('wp_footer', function () {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1' || !cookie_roz_is_wc_active()) return;
	?>
	<script>
        (function($) {
            // Select Item
			<?php if ($options['track_select_item'] === '1'): ?>
            $(document).on('click', '.products .product a.woocommerce-LoopProduct-link, .products .product a.woocommerce-loop-product__link', function() {
                var $product = $(this).closest('.product');
                var match = ($product.attr('class') || '').match(/post-(\d+)/);
                if (!match) return;
                $.post('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    action: 'cookie_roz_get_product_event', product_id: match[1], quantity: 1
                }, function(r) {
                    if (r.success) window.cookieRozSend('select_item', r.data, <?php echo wp_json_encode(cookie_roz_get_page_context('product_list')); ?>);
                });
            });
			<?php endif; ?>

            // Add to Cart
			<?php if ($options['track_add_to_cart'] === '1'): ?>
            $(document.body).on('added_to_cart', function(e, f, h, b) {
                var $b = $(b);
                $.post('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    action: 'cookie_roz_get_product_event', product_id: $b.data('product_id'), quantity: $b.data('quantity') || 1
                }, function(r) {
                    if (r.success) window.cookieRozSend('add_to_cart', r.data, <?php echo wp_json_encode(cookie_roz_get_page_context('add_to_cart')); ?>);
                });
            });
			<?php endif; ?>

            // Remove from Cart
			<?php if ($options['track_remove_from_cart'] === '1'): ?>
            $(document).on('click', '.product-remove a.remove, a.remove_from_cart_button', function() {
                var id = $(this).data('product_id');
                if (!id) return;
                $.post('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    action: 'cookie_roz_get_product_event', product_id: id, quantity: 1
                }, function(r) {
                    if (r.success) window.cookieRozSend('remove_from_cart', r.data, <?php echo wp_json_encode(cookie_roz_get_page_context('cart')); ?>);
                });
            });
			<?php endif; ?>
        })(jQuery);
	</script>
	<?php
}, 30);

add_action('wp_footer', function() {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1' || !cookie_roz_is_wc_active()) return;

	// View Item
	if ($options['track_view_item'] === '1' && is_product()) {
		$product = wc_get_product(get_the_ID());
		if ($product) {
			$item = cookie_roz_get_product_item($product, 1);
			echo "<script>window.cookieRozSend('view_item', " . wp_json_encode([
							'currency' => get_woocommerce_currency(), 'value' => (float)$item['price'], 'items' => [$item], 'content_ids' => cookie_roz_get_content_ids_from_items([$item])
					]) . ", " . wp_json_encode(cookie_roz_get_page_context('product')) . ");</script>";
		}
	}

	// View Cart
	if ($options['track_view_cart'] === '1' && is_cart()) {
		echo "<script>window.cookieRozSend('view_cart', " . wp_json_encode(cookie_roz_get_cart_data()) . ", " . wp_json_encode(cookie_roz_get_page_context('cart')) . ");</script>";
	}

	// Begin Checkout
	if ($options['track_begin_checkout'] === '1' && is_checkout() && !is_order_received_page()) {
		echo "<script>window.cookieRozSend('begin_checkout', " . wp_json_encode(cookie_roz_get_cart_data()) . ", " . wp_json_encode(cookie_roz_get_page_context('checkout')) . ");</script>";
	}
});

// Checkout Form Interactions
add_action('wp_footer', function() {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1' || !cookie_roz_is_wc_active() || !is_checkout() || is_order_received_page()) return;
	$cart = cookie_roz_get_cart_data();
	?>
	<script>
        (function($) {
            var started = false, shipSent = false, paySent = false;
			<?php if ($options['track_start_checkout_form'] === '1'): ?>
            $(document).on('focusin', 'form.checkout input', function() {
                if (started) return; started = true;
                window.cookieRozSend('start_checkout_form', <?php echo wp_json_encode($cart); ?>, <?php echo wp_json_encode(cookie_roz_get_page_context('checkout_form')); ?>);
            });
			<?php endif; ?>

			<?php if ($options['track_add_shipping_info'] === '1'): ?>
            $(document.body).on('updated_checkout', function() {
                var method = $('input[name^="shipping_method"]:checked').val();
                if (!method || shipSent) return; shipSent = true;
                var data = <?php echo wp_json_encode($cart); ?>; data.shipping_tier = method;
                window.cookieRozSend('add_shipping_info', data, <?php echo wp_json_encode(cookie_roz_get_page_context('checkout_shipping')); ?>);
            });
			<?php endif; ?>

			<?php if ($options['track_add_payment_info'] === '1'): ?>
            $(document).on('change', 'input[name="payment_method"]', function() {
                if (paySent) return; paySent = true;
                var data = <?php echo wp_json_encode($cart); ?>; data.payment_type = $(this).val();
                window.cookieRozSend('add_payment_info', data, <?php echo wp_json_encode(cookie_roz_get_page_context('checkout_payment')); ?>);
            });
			<?php endif; ?>
        })(jQuery);
	</script>
	<?php
}, 30);

// Purchase event
add_action('woocommerce_thankyou', function ($order_id) {
	$options = cookie_roz_get_options();
	if ($options['enable_tracking'] !== '1' || $options['track_purchase'] !== '1' || !$order_id) return;
	$order = wc_get_order($order_id);
	if (!$order || $order->get_meta('_cookie_roz_tracking_sent')) return;

	$items = [];
	foreach ($order->get_items() as $item) {
		$p = $item->get_product();
		if ($p) $items[] = cookie_roz_get_product_item($p, $item->get_quantity());
	}
	$data = [
			'transaction_id' => (string)$order->get_order_number(),
			'value'          => (float)$order->get_total(),
			'currency'       => $order->get_currency(),
			'items'          => $items,
			'content_ids'    => cookie_roz_get_content_ids_from_items($items),
	];
	$order->update_meta_data('_cookie_roz_tracking_sent', 1);
	$order->save();
	echo "<script>window.cookieRozSend('purchase', " . wp_json_encode($data) . ", " . wp_json_encode(cookie_roz_get_page_context('thank_you')) . ");</script>";
}, 20);

// Custom Code Injection
add_action('wp_head', function() {
	$options = cookie_roz_get_options();
	if (!empty($options['head_code'])) {
		echo $options['head_code'] . "\n";
	}
}, 100);

add_action('wp_footer', function() {
	$options = cookie_roz_get_options();
	if (!empty($options['footer_code'])) {
		echo $options['footer_code'] . "\n";
	}
}, 100);
