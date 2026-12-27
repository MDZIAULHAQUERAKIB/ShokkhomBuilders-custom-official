<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingEmbedFieldWidget $mhCurrentWidget */
global $mhCurrentWidget, $mhCurrentListing;
$mhEmbedCode = $mhCurrentWidget->getEmbedCode();
if ( empty( $mhEmbedCode ) ) {
	return;
}

if ( function_exists( 'shokkhom_myhome_enforce_youtube_rel0' ) ) {
	$mhEmbedCode = shokkhom_myhome_enforce_youtube_rel0( $mhEmbedCode );
}

$listingId = 0;
if ( isset( $mhCurrentListing ) && method_exists( $mhCurrentListing, 'getId' ) ) {
	$listingId = (int) $mhCurrentListing->getId();
} elseif ( get_the_ID() ) {
	$listingId = (int) get_the_ID();
}

$shokkhomYtVideos = function_exists( 'shokkhom_myhome_get_youtube_videos' ) ? shokkhom_myhome_get_youtube_videos() : array();
$allFbReels       = function_exists( 'shokkhom_myhome_get_fb_reels' ) ? shokkhom_myhome_get_fb_reels() : array();

$reelIdsMeta  = $listingId ? get_post_meta( $listingId, 'shokkhom_fb_reels', true ) : array();
$listingReels = array();
if ( is_array( $reelIdsMeta ) && ! empty( $reelIdsMeta ) ) {
	foreach ( $reelIdsMeta as $rid ) {
		if ( isset( $allFbReels[ $rid ] ) ) {
			$listingReels[ $rid ] = $allFbReels[ $rid ];
		}
	}
}
if ( empty( $listingReels ) ) {
	$listingReels = array_slice( array_values( $allFbReels ), 0, 3 );
}

$allVideos   = array_merge( $shokkhomYtVideos, array_values( $listingReels ) );
$playerBoxId = 'shokkhom-listing-video-' . uniqid();
?>
<div class="myhome-listing-section">
	<?php if ( $mhCurrentWidget->hasLabel() ) : ?>
		<h3 class="myhome-listing-section__label">
			<?php echo esc_html( $mhCurrentWidget->getLabel() ); ?>
		</h3>
	<?php endif; ?>

	<div
		id="<?php echo esc_attr( $playerBoxId ); ?>"
		<?php if ( str_contains( $mhEmbedCode, 'tiktok-embed' ) ) : ?>
			class="myhome-listing-section__embed myhome-listing-section__embed--tiktok"
		<?php else : ?>
			class="myhome-listing-section__embed"
		<?php endif; ?>
	>
		<?php echo tdf_filter( $mhEmbedCode ); ?>
	</div>

	<?php
	if ( function_exists( 'shokkhom_myhome_render_video_playlist' ) && ! empty( $allVideos ) ) {
		echo shokkhom_myhome_render_video_playlist( $playerBoxId, $allVideos, false );
	}
	?>
</div>
