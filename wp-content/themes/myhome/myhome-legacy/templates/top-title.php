<?php

$myhome_top                  = true;
$myhome_top_title_class      = array( 'mh-top-title' );
$myhome_top_title_title      = '';
$myhome_top_title_text       = '';
$myhome_top_title_background = '';

if ( is_home() ) :
	$myhome_top_title_show = My_Home_Theme()->settings->get( 'top-title-show' );
	if ( ! class_exists( 'ReduxFramework' )
	     || ( ! empty( $myhome_top_title_show ) )
	) :
		$myhome_top_title_title = apply_filters( 'wpml_translate_single_string', My_Home_Theme()->settings->get( 'blog-title' ), 'myhome', 'mh-blog-title' );
		if ( empty( $myhome_top_title_title ) ) :
			$myhome_top_title_title = esc_html__( 'Blog', 'myhome' );
		endif;
		$myhome_top_title_text  = apply_filters( 'wpml_translate_single_string', My_Home_Theme()->settings->get( 'blog-subtitle' ), 'myhome', 'mh-blog-subtitle' );
		$myhome_top_title_style = My_Home_Theme()->layout->top_title_style();
		if ( $myhome_top_title_style == 'image' ) :
			$myhome_top_title_background = My_Home_Theme()->layout->get_top_title_background_image_url();
			if ( ! empty( $myhome_top_title_background ) ) {
				array_push( $myhome_top_title_class, 'mh-top-title--image-background lazyload' );
			}
		endif;
	else :
		$myhome_top = false;
	endif;
elseif ( is_post_type_archive( 'estate' ) ) :
	global $myhome_breadcrumbs;
	$myhome_breadcrumbs = new \MyHomeCore\Common\Breadcrumbs\Breadcrumbs();

	$myhome_archive_title = apply_filters(
		'wpml_translate_single_string',
		My_Home_Theme()->settings->get( 'estate_archive-name' ),
		'MyHome - Settings',
		'Breadcrumbs archive title'
	);
	if ( empty( $myhome_archive_title ) ) :
		$myhome_archive_title = esc_html__( 'Properties', 'myhome' );
	endif;
	$myhome_top_title_title = $myhome_archive_title;

	$myhome_archive_image = My_Home_Theme()->settings->get( 'estate_archive-image' );

	if ( ! empty( $myhome_archive_image ) && ! empty( $myhome_archive_image['id'] ) ) :
		array_push( $myhome_top_title_class, 'mh-top-title--image-background lazyload' );
		$myhome_top_title_background = $myhome_archive_image['id'];
	endif;
elseif ( is_category() || is_tag() || ( is_archive() && ! is_tax() && ! is_author() ) ) :
	$myhome_top_title_show = My_Home_Theme()->settings->get( 'top-title-show' );
	if ( ! class_exists( 'ReduxFramework' ) || ! empty( $myhome_top_title_show ) ) :
		$myhome_top_title_title = get_the_archive_title();
		$myhome_top_title_text  = get_the_archive_description();
		$myhome_top_title_style = My_Home_Theme()->layout->top_title_style();
		if ( $myhome_top_title_style == 'image' ) :
			$myhome_top_title_background = My_Home_Theme()->layout->get_top_title_background_image_url();
			if ( ! empty( $myhome_top_title_background ) ) {
				array_push( $myhome_top_title_class, 'mh-top-title--image-background lazyload' );
			}
		endif;
	else:
		$myhome_top = false;
	endif;
elseif ( is_singular( 'post' ) ) :
	$myhome_top_title_show = My_Home_Theme()->settings->get( 'top-title-show' );
	if ( ! class_exists( 'ReduxFramework' ) || ! empty( $myhome_top_title_show ) ) :
		$myhome_top_title_title = apply_filters( 'wpml_translate_single_string', My_Home_Theme()->settings->get( 'blog-title' ), 'myhome', 'mh-blog-title' );
		if ( empty( $myhome_top_title_title ) ) :
			$myhome_top_title_title = esc_html__( 'Blog', 'myhome' );
		endif;
		$myhome_top_title_text  = apply_filters( 'wpml_translate_single_string', My_Home_Theme()->settings->get( 'blog-subtitle' ), 'myhome', 'mh-blog-subtitle' );
		$myhome_top_title_style = My_Home_Theme()->layout->top_title_style();
		if ( $myhome_top_title_style == 'image' ) :
			$myhome_top_title_background = My_Home_Theme()->layout->get_top_title_background_image_url();
			if ( ! empty( $myhome_top_title_background ) ) {
				array_push( $myhome_top_title_class, 'mh-top-title--image-background lazyload' );
			}
		endif;
	else:
		$myhome_top = false;
	endif;
elseif ( is_singular( 'page' ) || is_singular( 'testimonial' ) ) :
	$myhome_top_title_title = get_the_title();
	global $post;
	$myhome_image = get_post_meta( $post->ID, 'term_image_wide', true );
	if ( ! empty( $myhome_image ) ) :
		$myhome_top_title_background = $myhome_image;
	endif;
	if ( ! empty( $myhome_top_title_background ) ) :
		array_push( $myhome_top_title_class, 'mh-top-title--image-background lazyload' );
	endif;
elseif ( is_search() ) :
	$myhome_top_title_title = esc_html__( 'Search result for ', 'myhome' ) . get_search_query();
elseif ( is_archive() && is_tax() && ! is_author() ) :
	global $myhome_breadcrumbs;
	$myhome_breadcrumbs = new \MyHomeCore\Common\Breadcrumbs\Breadcrumbs();
	if ( $myhome_breadcrumbs->has_elements() ) {
		$myhome_term = $myhome_breadcrumbs->get_current_term();
	} else {
		$myhome_term = \MyHomeCore\Terms\Term::get_term();
	}
	$myhome_top_title_title = apply_filters( 'myhome_breadcrumbs_title', $myhome_term->get_name() );
	$myhome_top_title_text  = $myhome_term->get_description();
	if ( $myhome_term->has_image_wide() ) :
		array_push( $myhome_top_title_class, 'mh-top-title--wide-bg lazyload' );
		$myhome_top_title_background = $myhome_term->get_image_wide_id();
	endif;
elseif ( is_author() ) :
	array_push( $myhome_top_title_class, 'mh-top-title--author' );
endif;

if ( $myhome_top ) :
	?>
    <div
            class="<?php echo esc_attr( implode( ' ', $myhome_top_title_class ) ); ?>"
		<?php if ( ! empty( $myhome_top_title_background ) ) : ?>
			<?php
			$myhome_top_title_background_srcset = wp_get_attachment_image_srcset( $myhome_top_title_background, 'myhome-wide-xs' );
			if ( ! empty( $myhome_top_title_background_srcset ) ) :?>
                style="background-size:cover;"
                data-bgset="<?php echo esc_attr( $myhome_top_title_background_srcset ) ?>"
                data-sizes="auto"
                data-parent-fit="cover"
			<?php endif; ?>
		<?php endif; ?>
    >
		<?php if ( ! empty( $myhome_top_title_title ) ) : ?>
			<?php if ( is_singular( 'post' ) ) : ?>
                <div class="mh-top-title__heading"><?php echo wp_kses_post( $myhome_top_title_title ); ?></div>
			<?php else : ?>
                <h1 class="mh-top-title__heading"><?php echo wp_kses_post( $myhome_top_title_title ); ?></h1>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( ! empty( $myhome_top_title_text ) ) : ?>
            <div class="mh-top-title__subheading"><?php echo wp_kses_post( $myhome_top_title_text ); ?></div>
		<?php endif; ?>

		<?php if ( is_author() ):
			/* @var \MyHomeCore\Users\User $myhome_agent */
			global $myhome_agent;
			?>
            <div class="mh-layout">
                <div class="position-relative">
					<?php if ( $myhome_agent->has_image() ) : ?>
                        <div class="mh-top-title__avatar">
                            <img
                                    src="<?php echo esc_url( wp_get_attachment_image_url( $myhome_agent->get_image_id(), 'myhome-square-xs' ) ); ?>"
                                    alt="<?php echo esc_attr( $myhome_agent->get_name() ); ?>"
                            >
                        </div>
					<?php endif; ?>
                    <div class="mh-top-title__author-info">
                        <div class="mh-top-title__author-info__content">
                            <h1 class="mh-top-title__heading">
								<?php echo esc_html( $myhome_agent->get_name() ); ?>
                            </h1>

							<?php if ( $myhome_agent->has_description() ) : ?>
                                <div class="mh-top-title__user-description">
									<?php echo nl2br( wp_kses_post( $myhome_agent->get_description() ) ); ?>
                                </div>
							<?php endif; ?>

                            <div class="mh-agent__additional-fields">
								<?php foreach ( $myhome_agent->get_fields() as $myhome_agent_field ) : ?>
									<?php if ( $myhome_agent_field->get_value() == '' ) {
										continue;
									}
									?>
                                    <div class="mh-agent__additional-fields__item">
                                        <strong>
											<?php echo esc_html( $myhome_agent_field->get_name() ); ?>:
                                        </strong>
										<?php if ( $myhome_agent_field->is_link() ) : ?>
                                            <a href="<?php echo esc_url( $myhome_agent_field->get_link() ); ?>">
												<?php echo esc_html( $myhome_agent_field->get_value() ); ?>
                                            </a>
										<?php else :
											echo esc_html( $myhome_agent_field->get_value() );
										endif; ?>
                                    </div>
								<?php endforeach; ?>
                            </div>

							<?php if ( $myhome_agent->has_phone() || $myhome_agent->has_email() ) : ?>
                                <div class="mh-agent-contact">
									<?php if ( $myhome_agent->has_email() ) : ?>
                                        <div class="mh-agent-contact__element">
                                            <a href="mailto:<?php echo esc_attr( $myhome_agent->get_email() ); ?>">
                                                <i class="flaticon-mail-2"></i>
												<?php echo esc_html( $myhome_agent->get_email() ); ?>
                                            </a>
                                        </div>
									<?php endif; ?>

									<?php if ( $myhome_agent->has_phone() ) : ?>
                                        <div class="mh-agent-contact__element">
                                            <a href="tel:<?php echo esc_attr( $myhome_agent->get_phone_href() ); ?>">
                                                <i class="flaticon-phone"></i>
                                                <span>
													<?php echo esc_html( $myhome_agent->get_phone() ); ?>
												</span>
                                            </a>
                                        </div>
									<?php endif; ?>
                                </div>
							<?php endif; ?>

							<?php if ( $myhome_agent->has_social_icons() ) : ?>
                                <div class="mh-top-title__social-icons">
									<?php foreach ( $myhome_agent->get_social_icons() as $myhome_agent_social_icon ) : ?>
                                        <a href="<?php echo esc_url( $myhome_agent_social_icon->get_link() ); ?>"
                                           target="_blank">
											<?php
											$mh_class = $myhome_agent_social_icon->get_css_class();
											if ( $mh_class === 'fa-twitter' ) : ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                    <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/>
                                                </svg>
											<?php elseif ( $mh_class === 'fa-facebook' ) : ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                    <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                                                </svg>
											<?php elseif ( $mh_class === 'fa-instagram' ) : ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                    <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                                                </svg>
											<?php elseif ( $mh_class === 'fa-linkedin' ) : ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                    <path d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z"/>
                                                </svg>
											<?php endif; ?>
                                        </a>
									<?php endforeach; ?>
                                </div>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
		<?php
		endif;
		?>
    </div>
<?php
endif;