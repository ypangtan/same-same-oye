<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Playlist;
use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Public share / deeplink page for samasamaoye.com/{type}/share?id=...
 *
 * Social crawlers (WhatsApp, Telegram, Facebook...) do not run JS, they only read the
 * og:* tags in the HTML. This renders those tags per playlist / song so the link preview
 * shows its cover, and keeps the same "open the app or go to the store" JS as the
 * old static page (sso-live-deeplink.html).
 *
 * All URLs in the page are built from config('services.url.web') (the public site),
 * never from APP_URL / asset(), so the backoffice domain is never written into the page.
 */
class ShareController extends Controller
{
    private const ACTIVE = 10;

    private const TRACKING_PARAMS = [ 'fbclid', 'igshid', 'igsh' ];

    public function show( Request $request, string $type ) {

        $web = $this->webUrl();
        $hash = (string) $request->query( 'id', '' );

        $meta = [
            'title' => 'Sama Sama Oye!',
            'description' => 'Malaysia’s first dedicated digital radio station celebrating the infectious energy of Bollywood and Punjabi music, created for all Malaysians and lovers of this genre.',
            'image' => $web . '/og-image.png',
            'image_width' => 1200,
            'image_height' => 630,
            'card' => 'summary_large_image',
        ];

        $content = $this->findContent( $type, $hash );

        if ( $content ) {
            $meta['title'] = $content['title'] . ' | Sama Sama Oye!';
            if ( $content['description'] ) {
                $meta['description'] = $content['description'];
            }
            if ( $content['image'] ) {
                // Stable URL on the public domain; it redirects to a freshly signed R2 link.
                $meta['image'] = $web . '/share-image/' . $type . '/' . rawurlencode( $hash );
                // Covers are square and their size is unknown: let the crawler measure it.
                $meta['image_width'] = null;
                $meta['image_height'] = null;
                $meta['card'] = 'summary';
            }
        }

        // Same link the old nginx sub_filter produced: the request path + query on the public domain.
        $path = trim( $request->path(), '/' );
        $query = http_build_query( $request->except( self::TRACKING_PARAMS ), '', '&', PHP_QUERY_RFC3986 );
        $suffix = $path . ( $query ? '?' . $query : '' );

        return response()
            ->view( 'share.deeplink', [
                'meta' => $meta,
                'webUrl' => $web,
                'pageUrl' => $web . '/' . $suffix,
                'iosAppUrl' => 'samasamaoye://' . $suffix,
            ] )
            ->header( 'Cache-Control', 'public, max-age=300' );
    }

    /**
     * og:image target. Signed R2 links expire, so crawlers get this stable URL and
     * are redirected to a link signed at request time.
     */
    public function image( string $type, string $hash ) {

        $content = $this->findContent( $type, $hash );

        if ( !$content || !$content['image'] ) {
            return redirect( $this->webUrl() . '/og-image.png' );
        }

        $path = $content['image'];

        $localPath = storage_path( 'app/public/' . $path );
        if ( file_exists( $localPath ) ) {
            return response()->file( $localPath, [ 'Cache-Control' => 'public, max-age=86400' ] );
        }

        $signed = Storage::disk( 'r2' )->temporaryUrl( $path, now()->addDay() );

        return redirect( $signed )->header( 'Cache-Control', 'public, max-age=3600' );
    }

    /**
     * @return array{title: string, description: ?string, image: ?string}|null image is the raw storage path
     */
    private function findContent( string $type, string $hash ): ?array {

        $id = $this->decodeId( $hash );
        if ( !$id ) {
            return null;
        }

        if ( $type === 'playlist' ) {
            $playlist = Playlist::where( 'status', self::ACTIVE )->find( $id );
            if ( !$playlist || $this->notPublishedYet( $playlist->getRawOriginal( 'publishing_date' ) ) ) {
                return null;
            }

            $image = $playlist->getRawOriginal( 'image' );
            if ( !$image ) {
                // Same fallback as Playlist::image_url: the first active song's cover.
                $image = optional( $playlist->items()->whereNotNull( 'items.image' )->first() )->getRawOriginal( 'image' );
            }

            return [
                'title' => $playlist->getRawOriginal( 'en_name' ),
                'description' => $this->cleanText( $playlist->getRawOriginal( 'desc' ) ),
                'image' => $image ?: null,
            ];
        }

        if ( $type === 'item' ) {
            $item = Item::where( 'status', self::ACTIVE )->find( $id );
            if ( !$item ) {
                return null;
            }

            $author = $this->cleanText( $item->getRawOriginal( 'author' ) );

            return [
                'title' => $item->getRawOriginal( 'title' ),
                'description' => $author ? 'Listen to ' . $item->getRawOriginal( 'title' ) . ' by ' . $author . ' on Sama Sama Oye!' : null,
                'image' => $item->getRawOriginal( 'image' ) ?: null,
            ];
        }

        // radio and anything else: default preview.
        return null;
    }

    private function decodeId( string $hash ): ?int {

        if ( $hash === '' ) {
            return null;
        }

        // Helper::decode() throws on an invalid hash; links come from outside, so decode safely.
        $ids = ( new Hashids( config( 'app.key' ) ) )->decode( $hash );

        return $ids[0] ?? null;
    }

    private function notPublishedYet( ?string $publishingDate ): bool {
        return $publishingDate && Carbon::parse( $publishingDate )->isFuture();
    }

    private function cleanText( ?string $text ): ?string {

        $text = trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $text ) ) );

        return $text === '' ? null : Str::limit( $text, 200 );
    }

    private function webUrl(): string {
        return rtrim( config( 'services.url.web' ), '/' );
    }
}
