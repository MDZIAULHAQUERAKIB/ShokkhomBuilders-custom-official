<?php

namespace MyHomeCore\Acf;

class Field_Google_Map_New extends \acf_field {

	/**
	 * Initialize field type.
	 */
	public function initialize() {
		$this->name           = 'myhome_google_map_new';
		$this->label          = esc_html__( 'MyHome Google Map (New)', 'myhome-core' );
		$this->category       = 'advanced';
		$this->description    = esc_html__( 'An interactive UI for selecting a location using Google Maps Places API (New).', 'myhome-core' );
		$this->defaults       = array(
			'height'     => '',
			'center_lat' => '',
			'center_lng' => '',
			'zoom'       => '',
		);
		$this->default_values = array(
			'height'     => '400',
			'center_lat' => '-37.81411',
			'center_lng' => '144.96328',
			'zoom'       => '14',
		);
	}

	/**
	 * Enqueue field scripts.
	 */
	public function input_admin_enqueue_scripts() {
		acf_localize_text(
			array(
				'Sorry, this browser does not support geolocation' => __( 'Sorry, this browser does not support geolocation', 'acf' ),
				'Google Maps JavaScript API key is missing.'       => __( 'Google Maps JavaScript API key is missing.', 'myhome-core' ),
				'Google Maps JavaScript API failed to load.'       => __( 'Google Maps JavaScript API failed to load.', 'myhome-core' ),
				'Google Maps Places API is not available.'         => __( 'Google Maps Places API is not available.', 'myhome-core' ),
				'Google Maps Geocoder is not available.'           => __( 'Google Maps Geocoder is not available.', 'myhome-core' ),
				'Disable address autocomplete when marker position is changed (please click ENTER after typing text)' => __(
					'Disable address autocomplete when marker position is changed (please click ENTER after typing text)',
					'myhome-core'
				),
			)
		);

		if ( ! acf_get_setting( 'enqueue_google_maps' ) ) {
			return;
		}

		$api = $this->get_api_args();
		$has_credentials = ! empty( $api['key'] ) || ! empty( $api['client'] );

		if ( empty( $api['key'] ) ) {
			unset( $api['key'] );
		}
		if ( empty( $api['client'] ) ) {
			unset( $api['client'] );
		}
		if ( empty( $api['region'] ) ) {
			unset( $api['region'] );
		}

		$map_id = apply_filters( 'myhome/acf/google_map/map_id', '' );

		acf_localize_data(
			array(
				'myhome_google_map_api'         => $has_credentials ? add_query_arg( $api, 'https://maps.googleapis.com/maps/api/js' ) : '',
				'myhome_google_map_api_missing' => ! $has_credentials,
				'myhome_google_map_map_id'      => $map_id,
			)
		);

		$script_path = MYHOME_CORE_DIR . '/public/js/acf-google-map-new.js';
		$script_url  = $this->get_assets_url( 'public/js/acf-google-map-new.js' );
		$version     = file_exists( $script_path ) ? filemtime( $script_path ) : false;

		wp_enqueue_script( 'myhome-acf-google-map-new', $script_url, array( 'acf-input' ), $version, true );
	}

	/**
	 * Render field HTML.
	 *
	 * @param array $field
	 */
	public function render_field( $field ) {
		foreach ( $this->default_values as $key => $value ) {
			if ( ! $field[ $key ] ) {
				$field[ $key ] = $value;
			}
		}

		$attrs = array(
			'id'        => $field['id'],
			'class'     => "acf-google-map {$field['class']}",
			'data-lat'  => $field['center_lat'],
			'data-lng'  => $field['center_lng'],
			'data-zoom' => $field['zoom'],
		);

		$search = '';
		if ( $field['value'] ) {
			$attrs['class'] .= ' -value';
			$search          = $field['value']['address'];
		} else {
			$field['value'] = '';
		}
		?>
<div <?php echo acf_esc_attrs( $attrs ); ?>>
		<?php
		acf_hidden_input(
			array(
				'name'  => $field['name'],
				'value' => $field['value'],
			)
		);
		?>

	<div class="title">
		<input class="search" type="text" placeholder="<?php esc_attr_e( 'Search for address...', 'acf' ); ?>" value="<?php echo esc_attr( $search ); ?>" />

		<div class="acf-actions -hover">
			<button type="button" data-name="search" class="acf-icon -search grey" aria-label="<?php esc_attr_e( 'Search', 'acf' ); ?>"></button>
			<button type="button" data-name="clear" class="acf-icon -cancel grey" aria-label="<?php esc_attr_e( 'Clear location', 'acf' ); ?>"></button>
			<button type="button" data-name="locate" class="acf-icon -location grey" aria-label="<?php esc_attr_e( 'Find current location', 'acf' ); ?>"></button>
		</div>

		<i class="acf-loading"></i>
	</div>

	<div class="myhome-google-map-options">
		<label>
			<input type="checkbox" class="myhome-google-map-disable-autocomplete" />
			<?php esc_html_e( 'Disable address autocomplete when marker position is changed (please click ENTER after typing text)', 'myhome-core' ); ?>
		</label>
	</div>

	<div class="canvas" style="<?php echo esc_attr( 'height: ' . $field['height'] . 'px' ); ?>"></div>
</div>
		<?php
	}

	/**
	 * Render field settings.
	 *
	 * @param array $field
	 */
	public function render_field_settings( $field ) {
		acf_render_field_setting(
			$field,
			array(
				'label'       => __( 'Center', 'acf' ),
				'hint'        => __( 'Center the initial map', 'acf' ),
				'type'        => 'text',
				'name'        => 'center_lat',
				'prepend'     => 'lat',
				'placeholder' => $this->default_values['center_lat'],
			)
		);

		acf_render_field_setting(
			$field,
			array(
				'label'       => __( 'Center', 'acf' ),
				'hint'        => __( 'Center the initial map', 'acf' ),
				'type'        => 'text',
				'name'        => 'center_lng',
				'prepend'     => 'lng',
				'placeholder' => $this->default_values['center_lng'],
				'_append'     => 'center_lat',
			)
		);

		acf_render_field_setting(
			$field,
			array(
				'label'        => __( 'Zoom', 'acf' ),
				'instructions' => __( 'Set the initial zoom level', 'acf' ),
				'type'         => 'text',
				'name'         => 'zoom',
				'placeholder'  => $this->default_values['zoom'],
			)
		);

		acf_render_field_setting(
			$field,
			array(
				'label'        => __( 'Height', 'acf' ),
				'instructions' => __( 'Customize the map height', 'acf' ),
				'type'         => 'text',
				'name'         => 'height',
				'append'       => 'px',
				'placeholder'  => $this->default_values['height'],
			)
		);
	}

	/**
	 * Load value from database.
	 *
	 * @param mixed $value
	 * @param mixed $post_id
	 * @param array $field
	 * @return array|false
	 */
	public function load_value( $value, $post_id, $field ) {
		if ( $value ) {
			return wp_parse_args(
				$value,
				array(
					'address' => '',
					'lat'     => 0,
					'lng'     => 0,
				)
			);
		}

		return false;
	}

	/**
	 * Filter value before saving.
	 *
	 * @param mixed $value
	 * @param mixed $post_id
	 * @param array $field
	 * @return array|false
	 */
	public function update_value( $value, $post_id, $field ) {
		if ( is_string( $value ) ) {
			$value = json_decode( wp_unslash( $value ), true );
		}

		if ( $value ) {
			return (array) $value;
		}

		return false;
	}

	/**
	 * REST API schema.
	 *
	 * @param array $field
	 * @return array
	 */
	public function get_rest_schema( array $field ) {
		return array(
			'type'       => array( 'object', 'null' ),
			'required'   => ! empty( $field['required'] ),
			'properties' => array(
				'address'           => array(
					'type' => 'string',
				),
				'lat'               => array(
					'type' => array( 'string', 'float' ),
				),
				'lng'               => array(
					'type' => array( 'string', 'float' ),
				),
				'zoom'              => array(
					'type' => array( 'string', 'int' ),
				),
				'place_id'          => array(
					'type' => 'string',
				),
				'name'              => array(
					'type' => 'string',
				),
				'street_number'     => array(
					'type' => array( 'string', 'int' ),
				),
				'street_name'       => array(
					'type' => 'string',
				),
				'street_name_short' => array(
					'type' => 'string',
				),
				'city'              => array(
					'type' => 'string',
				),
				'state'             => array(
					'type' => 'string',
				),
				'state_short'       => array(
					'type' => 'string',
				),
				'post_code'         => array(
					'type' => array( 'string', 'int' ),
				),
				'country'           => array(
					'type' => 'string',
				),
				'country_short'     => array(
					'type' => 'string',
				),
			),
		);
	}

	/**
	 * Format value for REST responses.
	 *
	 * @param mixed $value
	 * @param string|int $post_id
	 * @param array $field
	 * @return mixed
	 */
	public function format_value_for_rest( $value, $post_id, array $field ) {
		if ( ! $value ) {
			return null;
		}

		return acf_format_numerics( $value );
	}

	/**
	 * Build API arguments for Maps JS API.
	 *
	 * @return array
	 */
	protected function get_api_args() {
		$api = array(
			'key'       => $this->get_api_key(),
			'client'    => '',
			'libraries' => 'places',
			'v'         => 'weekly',
			'callback'  => 'Function.prototype',
			'language'  => function_exists( 'acf_get_locale' ) ? acf_get_locale() : get_locale(),
			'region'    => '',
		);

		return apply_filters( 'myhome/acf/google_map/api', $api );
	}

	/**
	 * Resolve API key value.
	 *
	 * @return string
	 */
	protected function get_api_key() {
		$key = '';

		if ( function_exists( 'My_Home_Theme' ) ) {
			$theme = My_Home_Theme();
			if ( $theme && isset( $theme->settings ) && method_exists( $theme->settings, 'get' ) ) {
				$key = $theme->settings->get( 'google-api-key' );
			}
		}

		if ( empty( $key ) && function_exists( 'acf_get_setting' ) ) {
			$key = acf_get_setting( 'google_api_key' );
		}

		return apply_filters( 'myhome_google_map_api_key', $key );
	}

	/**
	 * Build legacy plugin asset URL.
	 *
	 * @param string $path
	 * @return string
	 */
	protected function get_assets_url( $path ) {
		$base_url = plugin_dir_url( MYHOME_CORE_DIR . '/myhome-core.php' );

		return $base_url . ltrim( $path, '/' );
	}
}
