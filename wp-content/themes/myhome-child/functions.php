<?php
/**
 * MyHome Child Theme functions for Shokkhom Builders Ltd.
 *
 * @package MyHome_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent MyHome stylesheet first, then MyHome Child stylesheet.
 */
add_action( 'wp_enqueue_scripts', static function () {
	$deps = array();
	if ( class_exists( \Elementor\Plugin::class ) ) {
		$deps[] = 'elementor-frontend';
	}

	if ( ! is_rtl() ) {
		wp_dequeue_style( 'myhome' );
		wp_deregister_style( 'myhome' );

		wp_enqueue_style(
			'myhome-parent',
			get_template_directory_uri() . '/style.css',
			$deps,
			defined( 'MYHOME_VERSION' ) ? MYHOME_VERSION : '4.4.8'
		);

		$child_css = get_stylesheet_directory() . '/style.css';
		$child_ver = file_exists( $child_css ) ? (string) filemtime( $child_css ) : '1.0.0';
		wp_enqueue_style(
			'myhome',
			get_stylesheet_uri(),
			array( 'myhome-parent' ),
			$child_ver
		);
	}
}, 20 );

/**
 * Returns the base URL for Shokkhom child theme images.
 */
function shokkhom_myhome_image_url( string $relative = '' ): string {
	return trailingslashit( get_stylesheet_directory_uri() ) . 'img/' . ltrim( $relative, '/' );
}

/**
 * Returns the base URL for Shokkhom child theme videos.
 */
function shokkhom_myhome_video_url( string $relative = '' ): string {
	return trailingslashit( get_stylesheet_directory_uri() ) . 'video/' . ltrim( $relative, '/' );
}

/**
 * Maps WordPress core site icon URLs to the Shokkhom Builders favicon pack.
 */
add_filter( 'get_site_icon_url', static function ( $url, $size ) {
	$base = shokkhom_myhome_image_url( 'favicon/' );
	if ( (int) $size <= 16 ) {
		return $base . 'favicon-16x16.png';
	}
	if ( (int) $size <= 32 ) {
		return $base . 'favicon-32x32.png';
	}
	if ( (int) $size <= 180 ) {
		return $base . 'apple-touch-icon.png';
	}
	if ( (int) $size <= 192 ) {
		return $base . 'android-chrome-192x192.png';
	}

	return $base . 'shokkhom-icon-white-bg-512x512.png';
}, 20, 2 );

/**
 * Outputs complete Shokkhom favicon, touch icon, manifest, and tile tags everywhere.
 */
add_filter( 'site_icon_meta_tags', static function () {
	$base = shokkhom_myhome_image_url( 'favicon/' );

	return array(
		sprintf( '<link rel="icon" href="%s" sizes="any" />', esc_url( $base . 'favicon.ico' ) ),
		sprintf( '<link rel="icon" type="image/png" sizes="16x16" href="%s" />', esc_url( $base . 'favicon-16x16.png' ) ),
		sprintf( '<link rel="icon" type="image/png" sizes="32x32" href="%s" />', esc_url( $base . 'favicon-32x32.png' ) ),
		sprintf( '<link rel="icon" type="image/png" sizes="192x192" href="%s" />', esc_url( $base . 'android-chrome-192x192.png' ) ),
		sprintf( '<link rel="icon" type="image/png" sizes="512x512" href="%s" />', esc_url( $base . 'android-chrome-512x512.png' ) ),
		sprintf( '<link rel="apple-touch-icon" sizes="180x180" href="%s" />', esc_url( $base . 'apple-touch-icon.png' ) ),
		sprintf( '<link rel="manifest" href="%s" />', esc_url( $base . 'site.webmanifest' ) ),
		'<meta name="theme-color" content="#094975" />',
		'<meta name="msapplication-TileColor" content="#094975" />',
		sprintf( '<meta name="msapplication-TileImage" content="%s" />', esc_url( $base . 'shokkhom-icon-white-bg-512x512.png' ) ),
	);
}, 20 );

/**
 * Renders sticky bottom-right Call and WhatsApp floating action buttons on public pages.
 */
add_action( 'wp_footer', static function () {
	if ( is_admin() ) {
		return;
	}
	?>
	<div class="shokkhom-floating-actions" aria-label="Quick Contact">
		<a class="shokkhom-fab shokkhom-fab-call"
			href="tel:+8801351056060"
			aria-label="Call Shokkhom Builders at +880 1351-056060"
			title="Call: +880 1351-056060">
			<span class="shokkhom-fab-label">Call Now</span>
			<span class="shokkhom-fab-icon" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
					<path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/>
				</svg>
			</span>
		</a>
		<a class="shokkhom-fab shokkhom-fab-whatsapp"
			href="https://wa.me/8801351056060"
			target="_blank"
			rel="noopener noreferrer"
			aria-label="Chat on WhatsApp (+880 1351-056060)"
			title="WhatsApp: +880 1351-056060">
			<span class="shokkhom-fab-label">WhatsApp</span>
			<span class="shokkhom-fab-icon" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="currentColor">
					<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.76 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38Z"/>
				</svg>
			</span>
		</a>
	</div>
	<?php
}, 30 );

/**
 * Returns the curated list of official Shokkhom Builders YouTube videos & Shorts.
 */
function shokkhom_myhome_get_youtube_videos(): array {
	return array(
		array(
			'type'        => 'yt',
			'id'          => '3Ivzea3P_KQ',
			'is_short'    => false,
			'aspect'      => '16 / 9',
			'is_portrait' => false,
			'title'       => 'মাতুয়াইলে ৩ বেডরুমের ফ্ল্যাট — মাত্র 4,000 টাকা/Sqft',
			'badge'       => 'Full Tour',
			'thumb'       => shokkhom_myhome_image_url( 'shokkhom-featured-tour-poster.jpg' ),
		),
		array(
			'type'        => 'yt',
			'id'          => 'TtgvToDRaTg',
			'is_short'    => false,
			'aspect'      => '4 / 3',
			'is_portrait' => false,
			'title'       => 'মাতুয়াইল, সায়েদাবাদ, কোনাপাড়া ও রায়েরবাগে ফ্ল্যাট',
			'badge'       => 'YT Shorts',
			'thumb'       => shokkhom_myhome_image_url( 'yt-TtgvToDRaTg.jpg' ),
		),
		array(
			'type'        => 'yt',
			'id'          => 'GfPfuuGmQyM',
			'is_short'    => false,
			'aspect'      => '16 / 9',
			'is_portrait' => false,
			'title'       => 'মাত্র ৫ লক্ষ টাকায় ঢাকার প্রাইম লোকেশনে জমি সহ ফ্ল্যাটের মালিকানা',
			'badge'       => 'YT Shorts',
			'thumb'       => shokkhom_myhome_image_url( 'yt-GfPfuuGmQyM.jpg' ),
		),
	);
}

/**
 * Returns the 5 distinct Shokkhom Builders Facebook Reels with locally downloaded HD MP4s & posters.
 */
function shokkhom_myhome_get_fb_reels(): array {
	$reels = array(
		'1984832032498128' => array(
			'title' => 'Nurjahan Tower ৫ লাখ শেয়ার — ইসলামিয়া হাসপাতাল ও IFIC ব্যাংক সংলগ্ন',
		),
		'1857263342275451' => array(
			'title' => 'মাতুয়াইল প্রজেক্ট: ৬৫০ ও ১০০০ Sqft ফ্ল্যাট (৳4,000/Sqft)',
		),
		'1127373723639275' => array(
			'title' => 'মাতুয়াইল নিমতলা, সায়েদাবাদ, কোনাপাড়া ও রায়েরবাগ ফ্ল্যাট',
		),
		'1456245863261572' => array(
			'title' => 'মুগদা, সায়েদাবাদ ও যাত্রাবাড়ীতে ভুমিকম্প প্রতিরোধক ফ্ল্যাট',
		),
		'1161165530059604' => array(
			'title' => 'কর্পোরেট ও কমার্শিয়াল স্পেস — লিলিপন্ড সেন্টার, মতিঝিল',
		),
	);

	$out = array();
	foreach ( $reels as $rid => $meta ) {
		$mp4_rel   = 'fb-reels/reel-' . $rid . '.mp4';
		$thumb_rel = 'fb-reels/reel-' . $rid . '.jpg';
		$thumb_abs = trailingslashit( get_stylesheet_directory() ) . 'img/' . $thumb_rel;
		$has_mp4   = is_file( trailingslashit( get_stylesheet_directory() ) . 'video/' . $mp4_rel );
		$has_thumb = is_file( $thumb_abs );

		$aspect      = '9 / 16';
		$is_portrait = true;
		if ( $has_thumb ) {
			$img_info = @getimagesize( $thumb_abs );
			if ( is_array( $img_info ) && ! empty( $img_info[0] ) && ! empty( $img_info[1] ) ) {
				$aspect      = (int) $img_info[0] . ' / ' . (int) $img_info[1];
				$is_portrait = (int) $img_info[1] >= (int) $img_info[0];
			}
		}

		$out[ $rid ] = array(
			'type'        => 'fb',
			'id'          => $rid,
			'is_short'    => $is_portrait,
			'aspect'      => $aspect,
			'is_portrait' => $is_portrait,
			'url'         => 'https://www.facebook.com/reel/' . $rid,
			'mp4'         => $has_mp4 ? shokkhom_myhome_video_url( $mp4_rel ) : '',
			'title'       => $meta['title'],
			'badge'       => 'FB Reel',
			'thumb'       => $has_thumb ? shokkhom_myhome_image_url( $thumb_rel ) : shokkhom_myhome_image_url( 'shokkhom-building-visual.jpg' ),
		);
	}

	return $out;
}

/**
 * Renders the reusable video playlist card grid targeting a player box ID.
 */
function shokkhom_myhome_render_video_playlist( string $player_box_id, array $videos, bool $compact = false ): string {
	if ( empty( $videos ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="shokkhom-yt-playlist <?php echo $compact ? 'shokkhom-yt-playlist--compact' : ''; ?>" data-target-player="<?php echo esc_attr( $player_box_id ); ?>">
		<div class="shokkhom-yt-playlist__grid">
			<?php foreach ( $videos as $idx => $v ) : ?>
				<button type="button"
					class="shokkhom-yt-item <?php echo 0 === $idx ? 'is-active' : ''; ?>"
					data-video-type="<?php echo esc_attr( $v['type'] ); ?>"
					data-yt-id="<?php echo esc_attr( $v['id'] ); ?>"
					data-is-short="<?php echo ! empty( $v['is_short'] ) ? '1' : '0'; ?>"
					data-is-portrait="<?php echo ! empty( $v['is_portrait'] ) ? '1' : '0'; ?>"
					data-aspect="<?php echo esc_attr( $v['aspect'] ?? '16 / 9' ); ?>"
					data-mp4-url="<?php echo esc_url( $v['mp4'] ?? '' ); ?>"
					data-poster-url="<?php echo esc_url( $v['thumb'] ?? '' ); ?>"
					data-video-url="<?php echo esc_url( $v['url'] ?? ( 'https://youtu.be/' . $v['id'] ) ); ?>">
					<span class="shokkhom-yt-item__thumb">
						<img src="<?php echo esc_url( $v['thumb'] ); ?>" alt="<?php echo esc_attr( $v['title'] ); ?>" />
						<span class="shokkhom-yt-item__badge <?php echo 'fb' === $v['type'] ? 'is-fb' : ''; ?>"><?php echo esc_html( $v['badge'] ); ?></span>
					</span>
					<span class="shokkhom-yt-item__title"><?php echo esc_html( $v['title'] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Shared 1-click adaptive auto-fit player controller for Homepage and Single Listing pages.
 */
add_action( 'wp_footer', static function () {
	if ( is_admin() ) {
		return;
	}
	?>
	<script>
	(function(){
		if (window.shokkhomPlayInto) return;

		function pauseOtherVideos(exceptEl) {
			document.querySelectorAll('video').forEach(function(vid) {
				if (!exceptEl || !exceptEl.contains(vid)) {
					try { vid.pause(); } catch (e) {}
				}
			});
		}

		function ensureInView(box) {
			var rect = box.getBoundingClientRect();
			var hasAdminBar = document.body && document.body.classList.contains('admin-bar') && window.innerWidth > 600;
			var headerOffset = hasAdminBar ? 122 : 90;
			if (rect.top < headerOffset || rect.bottom > window.innerHeight - 16) {
				var targetY = Math.max(0, window.pageYOffset + rect.top - headerOffset);
				window.scrollTo({ top: targetY, behavior: 'smooth' });
			}
		}

		function applyAdaptiveMode(box, isFb, isPortrait, aspectRatio) {
			box.classList.remove('shokkhom-fb-reel-mode', 'shokkhom-fb-landscape-mode');
			box.style.setProperty('--shk-video-ar', aspectRatio || '16 / 9');
			if (isPortrait) {
				box.classList.add('shokkhom-fb-reel-mode');
			} else if (isFb) {
				box.classList.add('shokkhom-fb-landscape-mode');
			}
		}

		window.shokkhomPlayInto = function(box, opts) {
			if (!box) return;
			var type       = opts.type || 'yt';
			var id         = opts.id || '';
			var url        = opts.url || '';
			var mp4Url     = opts.mp4Url || '';
			var poster     = opts.poster || '';
			var aspect     = opts.aspect || (opts.isShort ? '9 / 16' : '16 / 9');
			var isPortrait = opts.isPortrait !== undefined ? !!opts.isPortrait : !!opts.isShort;

			pauseOtherVideos(null);

			if (type === 'fb') {
				applyAdaptiveMode(box, true, isPortrait, aspect);

				if (mp4Url) {
					box.innerHTML = '<video controls autoplay playsinline preload="auto"' +
						(poster ? ' poster="' + poster.replace(/"/g, '&quot;') + '"' : '') + '>' +
						'<source src="' + mp4Url.replace(/"/g, '&quot;') + '" type="video/mp4" /></video>' +
						'<div class="shokkhom-fb-fallback-bar"><a href="' + url.replace(/"/g, '&quot;') + '" target="_blank" rel="noopener noreferrer">Facebook-এ সরাসরি রিল দেখুন &rarr;</a></div>';
					var vidEl = box.querySelector('video');
					if (vidEl) {
						vidEl.addEventListener('loadedmetadata', function() {
							if (vidEl.videoWidth > 0 && vidEl.videoHeight > 0) {
								var portraitNow = vidEl.videoHeight >= vidEl.videoWidth;
								applyAdaptiveMode(box, true, portraitNow, vidEl.videoWidth + ' / ' + vidEl.videoHeight);
								requestAnimationFrame(function() { ensureInView(box); });
							}
						});
						if (vidEl.play) {
							var p = vidEl.play();
							if (p && p.catch) {
								p.catch(function() {
									vidEl.muted = true;
									vidEl.play().catch(function(){});
								});
							}
						}
					}
				} else {
					var fbW = isPortrait ? 300 : 480;
					var fbH = isPortrait ? 430 : 270;
					var fbSrc = 'https://www.facebook.com/plugins/video.php?href=' + encodeURIComponent(url) + '&show_text=false&width=' + fbW + '&height=' + fbH + '&autoplay=true';
					box.innerHTML = '<iframe src="' + fbSrc + '" title="Shokkhom Builders Facebook Video" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>' +
						'<div class="shokkhom-fb-fallback-bar"><a href="' + url.replace(/"/g, '&quot;') + '" target="_blank" rel="noopener noreferrer">Facebook-এ সরাসরি রিল দেখুন &rarr;</a></div>';
				}
				ensureInView(box);
				return;
			}

			applyAdaptiveMode(box, false, isPortrait, aspect);

			var ytOrigin = encodeURIComponent(window.location.origin);
			var ytSrc = 'https://www.youtube.com/embed/' + encodeURIComponent(id) + '?autoplay=1&mute=1&rel=0&modestbranding=1&playsinline=1&enablejsapi=1&origin=' + ytOrigin;
			box.innerHTML = '<iframe src="' + ytSrc + '" title="Shokkhom Builders Video Tour" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="width:100%;height:100%;border:0;display:block;"></iframe>';
			ensureInView(box);
		};

		var homeBox = document.getElementById('shokkhom-home-yt-player');
		if (homeBox && !homeBox.dataset.bound) {
			homeBox.dataset.bound = '1';
			homeBox.addEventListener('click', function() {
				if (homeBox.querySelector('iframe, video')) return;
				window.shokkhomPlayInto(homeBox, {
					type: 'yt',
					id: homeBox.getAttribute('data-yt-id') || '3Ivzea3P_KQ',
					isShort: false,
					isPortrait: false,
					aspect: '16 / 9'
				});
			});
		}

		document.querySelectorAll('.shokkhom-yt-playlist[data-target-player]').forEach(function(pl) {
			var targetId = pl.getAttribute('data-target-player');
			var targetBox = document.getElementById(targetId);
			if (!targetBox) return;
			pl.querySelectorAll('.shokkhom-yt-item').forEach(function(btn) {
				btn.addEventListener('click', function() {
					pl.querySelectorAll('.shokkhom-yt-item').forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var videoId = btn.getAttribute('data-yt-id') || '';
					targetBox.setAttribute('data-yt-id', videoId);
					window.shokkhomPlayInto(targetBox, {
						type: btn.getAttribute('data-video-type') || 'yt',
						id: videoId,
						isShort: btn.getAttribute('data-is-short') === '1',
						isPortrait: btn.getAttribute('data-is-portrait') === '1',
						aspect: btn.getAttribute('data-aspect') || '16 / 9',
						mp4Url: btn.getAttribute('data-mp4-url') || '',
						poster: btn.getAttribute('data-poster-url') || '',
						url: btn.getAttribute('data-video-url') || ''
					});
				});
			});
		});
	})();
	</script>
	<?php
}, 90 );

/**
 * Enforces rel=0, modestbranding=1, playsinline=1, enablejsapi=1, and referrer policy on YouTube iframes.
 */
function shokkhom_myhome_enforce_youtube_rel0( string $html ): string {
	if ( false === stripos( $html, 'youtube.com/embed/' ) && false === stripos( $html, 'youtube-nocookie.com/embed/' ) ) {
		return $html;
	}

	$html = preg_replace_callback(
		'#(<iframe\b[^>]*\bsrc=["\'])(https?:\/\/(?:www\.)?(?:youtube\.com|youtube-nocookie\.com)\/embed\/[^"\']+)(["\'])#i',
		static function ( $m ) {
			$url = add_query_arg(
				array(
					'rel'            => '0',
					'modestbranding' => '1',
					'playsinline'    => '1',
					'enablejsapi'    => '1',
				),
				html_entity_decode( $m[2], ENT_QUOTES )
			);
			return $m[1] . esc_url( $url ) . $m[3];
		},
		$html
	);

	if ( false === stripos( $html, 'referrerpolicy=' ) ) {
		$html = str_replace( '<iframe ', '<iframe referrerpolicy="strict-origin-when-cross-origin" ', $html );
	}

	return $html;
}

/**
 * Renders the Shokkhom Builders Video Tour, Walkthrough & Prime Dhaka Flat-Share Offer showcase.
 */
function shokkhom_myhome_render_showcase(): string {
	$walkthrough_url = shokkhom_myhome_video_url( 'shokkhom-property-walkthrough-mobile.mp4' ) . '#t=0.5';
	$intro_url       = shokkhom_myhome_video_url( 'shokkhom-brand-intro.mp4' );
	$poster_url      = shokkhom_myhome_image_url( 'shokkhom-featured-tour-poster.jpg' );
	$fb_post_url     = 'https://www.facebook.com/shokkhom/posts/%E0%A6%AE%E0%A6%BE%E0%A6%A4%E0%A7%8D%E0%A6%B0-%E0%A7%AB-%E0%A6%B2%E0%A6%95%E0%A7%8D%E0%A6%B7-%E0%A6%9F%E0%A6%BE%E0%A6%95%E0%A6%BE%E0%A7%8F-%E0%A6%A2%E0%A6%BE%E0%A6%95%E0%A6%BE%E0%A6%B0-%E0%A6%AA%E0%A7%8D%E0%A6%B0%E0%A6%BE%E0%A6%87%E0%A6%AE-%E0%A6%B2%E0%A7%8B%E0%A6%95%E0%A7%87%E0%A6%B6%E0%A6%A8%E0%A7%87-%E0%A6%9C%E0%A6%AE%E0%A6%BF-%E0%A6%B8%E0%A6%B9-%E0%A6%AB%E0%A7%8D%E0%A6%B2%E0%A6%BE%E0%A6%9F%E0%A7%87%E0%A%B0-%E0%A6%AE%E0%A6%BE%E0%A6%B2%E0%A6%BF%E0%A6%95%E0%A6%BE%E0%A6%A8%E0%A6%BE-%E0%A6%A2%E0%A6%BE%E0%A6%95%E0%A6%BE%E0%A6%B0-%E0%A6%AC%E0%A7%81%E0%A6%95%E0%A7%87-%E0%A6%A8%E0%A6%BF%E0%A6%9C%E0%A7%87/122110635279563018/';
	$wa_href         = 'https://wa.me/8801351056060?text=' . rawurlencode( 'Assalamu Alaikum, I would like floor plans, pricing, and site visit details for Shokkhom Builders Dhaka flat & land share projects.' );
	$yt_videos       = shokkhom_myhome_get_youtube_videos();
	$fb_reels        = array_slice( array_values( shokkhom_myhome_get_fb_reels() ), 0, 3 );
	$showcase_videos = array_merge( $yt_videos, $fb_reels );

	ob_start();
	?>
	<section id="shokkhom-video-showcase" class="shokkhom-showcase-section" aria-label="Shokkhom Builders Property Tours">
		<div class="shokkhom-showcase-wrap">
			<div>
				<div class="shokkhom-reel-frame">
					<video class="shokkhom-reel-video"
						controls
						playsinline
						preload="metadata"
						src="<?php echo esc_url( $walkthrough_url ); ?>">
					</video>
				</div>
			</div>
			<div>
				<span class="shokkhom-eyebrow">SHOKKHOM BUILDERS LTD. · DHAKA REAL ESTATE</span>
				<h2 class="shokkhom-showcase-title">নিজের জমির অংশসহ ঢাকার বুকে আধুনিক ফ্ল্যাটের মালিকানা</h2>
				<p class="shokkhom-showcase-desc">
					সরাসরি আমাদের চলমান প্রজেক্টের বাস্তব ভিডিও ওয়ার্কথ্রু দেখুন। শতভাগ নির্ভেজাল জমি, সহজ কিস্তি সুবিধা এবং সরাসরি ডেভেলপার মূল্যে নিজের স্বপ্নের ফ্ল্যাট বুকিং করুন।
				</p>

				<div class="shokkhom-offer-banner">
					<strong>বিশেষ অফার: মাত্র ৫ লক্ষ টাকায় ঢাকার প্রাইম লোকেশনে জমি সহ ফ্ল্যাটের মালিকানা</strong>
					<p>মাতুয়াইল, রায়েরবাগ, সাইনবোর্ড ও কোনাপাড়া প্রাইম লোকেশনে যৌথ জমি ও ফ্ল্যাট শেয়ার বুকিং চলছে।</p>
					<a href="<?php echo esc_url( $fb_post_url ); ?>" target="_blank" rel="noopener noreferrer">
						Facebook-এ বিস্তারিত পোস্ট দেখুন &rarr;
					</a>
				</div>

				<div class="shokkhom-media-grid">
					<div class="shokkhom-media-box">
						<video controls playsinline preload="metadata" poster="<?php echo esc_url( $poster_url ); ?>">
							<source src="<?php echo esc_url( $intro_url ); ?>" type="video/mp4" />
						</video>
					</div>
					<div id="shokkhom-home-yt-player" class="shokkhom-media-box shokkhom-yt-facade" data-yt-id="3Ivzea3P_KQ" style="cursor:pointer;">
						<img src="<?php echo esc_url( $poster_url ); ?>" alt="Shokkhom Builders Featured Video Tour" style="width:100%;height:100%;object-fit:cover;display:block;" />
						<button type="button" class="shokkhom-yt-play" aria-label="Play Shokkhom Builders YouTube Video Tour" style="position:absolute;inset:0;width:100%;height:100%;background:rgba(7,32,56,0.34);border:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;cursor:pointer;color:#fff;">
							<span style="width:58px;height:58px;border-radius:50%;background:#094975;border:2px solid #D1C292;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,0.35);">
								<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="#ffffff"><path d="M8 5v14l11-7z"/></svg>
							</span>
							<span style="font-size:12px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;background:rgba(7,32,56,0.85);padding:4px 10px;border-radius:999px;border:1px solid rgba(209,194,146,0.55);">Watch YouTube Tour</span>
						</button>
					</div>
				</div>

				<?php echo shokkhom_myhome_render_video_playlist( 'shokkhom-home-yt-player', $showcase_videos, true ); ?>

				<div class="shokkhom-cta-group">
					<a class="shokkhom-btn shokkhom-btn-primary" href="tel:+8801351056060">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
						<span>+880 1351-056060</span>
					</a>
					<a class="shokkhom-btn shokkhom-btn-whatsapp" href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.76 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.28 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38Z"/></svg>
						<span>WhatsApp</span>
					</a>
					<a class="shokkhom-btn shokkhom-btn-fb" href="https://www.facebook.com/ShokkhomBuilders" target="_blank" rel="noopener noreferrer">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.99 3.66 9.13 8.44 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99C18.34 21.13 22 16.99 22 12Z"/></svg>
						<span>Facebook</span>
					</a>
					<a class="shokkhom-btn shokkhom-btn-yt" href="https://www.youtube.com/@SokkhomBuilders" target="_blank" rel="noopener noreferrer">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46a2.75 2.75 0 0 0-1.94 1.95A28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 0 0 1.94-1.95A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15V9l5.2 3L10 15Z"/></svg>
						<span>YouTube</span>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'shokkhom_showcase', 'shokkhom_myhome_render_showcase' );

/**
 * Automatically injects the Shokkhom Builders video & offer showcase on the front page
 * before the footer if not already placed via shortcode.
 */
add_filter( 'the_content', static function ( $content ) {
	if ( is_admin() || ! is_front_page() || ! is_main_query() ) {
		return $content;
	}
	if ( false !== strpos( $content, 'shokkhom-showcase-section' ) ) {
		return $content;
	}
	return $content . "\n" . shokkhom_myhome_render_showcase();
}, 25 );

/**
 * Ensures YouTube oEmbed iframes enforce rel=0 (same channel only) and referrer policy.
 */
add_filter( 'oembed_result', static function ( $html ) {
	return is_string( $html ) ? shokkhom_myhome_enforce_youtube_rel0( $html ) : $html;
}, 10 );

add_filter( 'embed_oembed_html', static function ( $html ) {
	return is_string( $html ) ? shokkhom_myhome_enforce_youtube_rel0( $html ) : $html;
}, 10 );

/**
 * On local XAMPP (localhost / 127.0.0.1), prevents wp_mail() transport failure from
 * blocking Contact Form 7 success feedback while Flamingo still stores all submissions.
 */
add_filter( 'pre_wp_mail', static function ( $return ) {
	$host = strtolower( (string) ( $_SERVER['HTTP_HOST'] ?? '' ) );
	$host = preg_replace( '/:\d+$/', '', $host );
	if ( in_array( $host, array( 'localhost', '127.0.0.1' ), true ) ) {
		return true;
	}
	return $return;
}, 10 );

/**
 * Organizes Single Property Listing sections below Description (Overview, Features, Location, Video)
 * into a clean Beyot-inspired tabbed panel with navy (#0F172A) & gold (#D4AF37) Shokkhom branding.
 */
add_action( 'wp_footer', static function () {
	if ( is_admin() || ! is_singular( 'myhome_listing' ) ) {
		return;
	}
	?>
	<script>
	(function() {
		var descWidget = document.querySelector('.elementor-widget-mh_listing_description');
		if (!descWidget || !descWidget.parentElement) return;

		var parent = descWidget.parentElement;
		if (parent.querySelector('.shokkhom-listing-tabs-bar')) return;

		var tabSpecs = [
			{
				key: 'overview',
				label: 'Overview',
				selector: '.elementor-widget-mh_listing_attributes_v4',
				icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>'
			},
			{
				key: 'features',
				label: 'Features',
				selector: '.elementor-widget-mh_listing_features',
				icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>'
			},
			{
				key: 'location',
				label: 'Location',
				selector: '.elementor-widget-mh_listing_map',
				icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>'
			},
			{
				key: 'video',
				label: 'Video',
				selector: '.elementor-widget-mh_listing_embed_field',
				icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>'
			}
		];

		function hasWidgetContent(el) {
			if (!el) return false;
			if (el.querySelector('.myhome-listing-section, .myhome-single-map, mh-simple-map, video, iframe')) return true;
			return (el.textContent || '').trim().length > 0;
		}

		var tabs = [];
		tabSpecs.forEach(function(spec) {
			var panel = parent.querySelector(spec.selector);
			if (hasWidgetContent(panel)) {
				tabs.push({
					key: spec.key,
					label: spec.label,
					icon: spec.icon,
					panel: panel
				});
			}
		});

		if (tabs.length < 2) return;

		parent.classList.add('shokkhom-tabs-parent');

		// Ensure widgets that belong after the tabs stay neatly below the tab panel in flex layout.
		var afterSelectors = ['.elementor-widget-mh_mortgage_calculator', '.elementor-widget-mh_listing_reviews'];
		afterSelectors.forEach(function(sel) {
			var afterEl = parent.querySelector(sel);
			if (afterEl) afterEl.classList.add('shokkhom-tabs-after');
		});

		var tabBar = document.createElement('div');
		tabBar.className = 'shokkhom-listing-tabs-bar';
		tabBar.setAttribute('role', 'tablist');
		tabBar.setAttribute('aria-label', 'Property Details Sections');

		tabs.forEach(function(t, idx) {
			var btnId = 'shokkhom-tab-btn-' + t.key;
			var panelId = 'shokkhom-tab-panel-' + t.key;

			var btn = document.createElement('button');
			btn.type = 'button';
			btn.id = btnId;
			btn.className = 'shokkhom-listing-tab-btn';
			btn.setAttribute('role', 'tab');
			btn.setAttribute('aria-controls', panelId);
			btn.setAttribute('data-tab-key', t.key);
			btn.innerHTML = t.icon + '<span>' + t.label + '</span>';

			t.panel.id = t.panel.id || panelId;
			t.panel.classList.add('shokkhom-tab-panel');
			t.panel.setAttribute('role', 'tabpanel');
			t.panel.setAttribute('aria-labelledby', btnId);

			btn.addEventListener('click', function() {
				activateTab(t.key, true);
			});

			btn.addEventListener('keydown', function(e) {
				var nextIdx = -1;
				if (e.key === 'ArrowRight') nextIdx = (idx + 1) % tabs.length;
				else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + tabs.length) % tabs.length;
				else if (e.key === 'Home') nextIdx = 0;
				else if (e.key === 'End') nextIdx = tabs.length - 1;
				if (nextIdx >= 0) {
					e.preventDefault();
					tabs[nextIdx].btn.focus();
					activateTab(tabs[nextIdx].key, true);
				}
			});

			t.btn = btn;
			tabBar.appendChild(btn);
		});

		descWidget.insertAdjacentElement('afterend', tabBar);

		function resizeMapPanel(panel) {
			var triggerResize = function() {
				window.dispatchEvent(new Event('resize'));
				panel.querySelectorAll('.myhome-app').forEach(function(appEl) {
					if (appEl.__vue__ && appEl.__vue__.$children) {
						appEl.__vue__.$children.forEach(function(child) {
							if (child.adapter && typeof child.adapter.resize === 'function') {
								try { child.adapter.resize(); } catch (e) {}
							}
						});
					}
				});
			};
			requestAnimationFrame(triggerResize);
			setTimeout(triggerResize, 120);
			setTimeout(triggerResize, 360);
		}

		function activateTab(key, userAction) {
			tabs.forEach(function(t) {
				var active = (t.key === key);
				t.btn.classList.toggle('is-active', active);
				t.btn.setAttribute('aria-selected', active ? 'true' : 'false');
				t.btn.setAttribute('tabindex', active ? '0' : '-1');

				if (active) {
					t.panel.classList.remove('shokkhom-tab-panel--hidden');
					if (t.key === 'location') {
						resizeMapPanel(t.panel);
					}
				} else {
					t.panel.classList.add('shokkhom-tab-panel--hidden');
					if (t.key === 'video') {
						t.panel.querySelectorAll('video').forEach(function(v) {
							try { v.pause(); } catch (e) {}
						});
					}
				}
			});

			if (userAction && window.history && window.history.replaceState) {
				try {
					window.history.replaceState(null, '', '#tab-' + key);
				} catch (e) {}
			}
		}

		// Connect header "See on the Map" click to activate Location tab and resize map smoothly.
		document.addEventListener('click', function(e) {
			var mapTrigger = e.target.closest('.myhome-listing-address__link-to-map');
			if (!mapTrigger) return;
			var hasLocation = tabs.some(function(t) { return t.key === 'location'; });
			if (!hasLocation) return;
			e.preventDefault();
			e.stopPropagation();
			activateTab('location', true);
			var rect = tabBar.getBoundingClientRect();
			var offset = (document.body && document.body.classList.contains('admin-bar') && window.innerWidth > 600) ? 116 : 86;
			window.scrollTo({ top: Math.max(0, window.pageYOffset + rect.top - offset), behavior: 'smooth' });
		}, true);

		// Determine initial active tab (supports #tab-features / #tab-location / #tab-video deep links).
		var initialKey = tabs[0].key;
		var hash = (window.location.hash || '').replace('#tab-', '').toLowerCase();
		if (hash && tabs.some(function(t) { return t.key === hash; })) {
			initialKey = hash;
		}
		activateTab(initialKey, false);
	})();
	</script>
	<?php
}, 25 );
