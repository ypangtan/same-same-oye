<?php

use App\Http\Controllers\Admin\ApiController;
use App\Http\Controllers\Admin\AppStoreWebhookController;
use App\Http\Controllers\Admin\WebhookController;
use App\Http\Controllers\ShareController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Calculation\Web;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get( '/', function () {
//     return view( 'welcome' );
// } );

Route::get('.well-known/apple-app-site-association', function () {
    $data = [
        "applinks" => [
            "details" => [
                [
                    "appIDs" => [
                        "2NT4CMN626.com.sama2oye.ios"
                    ],
                    "components" => [
                        [
                            "#" => "no_universal_links",
                            "exclude" => true,
                            "comment" => "Matches any URL with a fragment that equals no_universal_links and instructs the system not to open it as a universal link."
                        ],
                        [
                            "/" => "/subscription-groups/invite",
                            "comment" => "Matches any URL with path /subscription-groups/invite."
                        ],
                        [
                            "/" => "/playlist/share",
                            "comment" => "Matches any URL with path /playlist/share."
                        ],
                        [
                            "/" => "/item/share",
                            "comment" => "Matches any URL with path /item/share."
                        ],
                        [
                            "/" => "/radio/share",
                            "comment" => "Matches any URL with path /radio/share."
                        ]
                    ]
                ]
            ]
        ],
        "webcredentials" => [
            "apps" => [
                "2NT4CMN626.com.sama2oye.ios"
            ]
        ]
    ];
    
    return Response::make(
        json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        200,
        ['Content-Type' => 'application/json']
    );
});
Route::get('apple-app-site-association', function () {
    $data = [
        "applinks" => [
            "details" => [
                [
                    "appIDs" => [
                        "2NT4CMN626.com.sama2oye.ios"
                    ],
                    "components" => [
                        [
                            "#" => "no_universal_links",
                            "exclude" => true,
                            "comment" => "Matches any URL with a fragment that equals no_universal_links and instructs the system not to open it as a universal link."
                        ],
                        [
                            "/" => "/subscription-groups/invite",
                            "comment" => "Matches any URL with path /subscription-groups/invite."
                        ],
                        [
                            "/" => "/playlist/share",
                            "comment" => "Matches any URL with path /playlist/share."
                        ],
                        [
                            "/" => "/item/share",
                            "comment" => "Matches any URL with path /item/share."
                        ],
                        [
                            "/" => "/radio/share",
                            "comment" => "Matches any URL with path /radio/share."
                        ]
                    ]
                ]
            ]
        ],
        "webcredentials" => [
            "apps" => [
                "2NT4CMN626.com.sama2oye.ios"
            ]
        ]
    ];
    
    return Response::make(
        json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        200,
        ['Content-Type' => 'application/json']
    );
});

// Share page with per-playlist / per-song link preview (served on samasamaoye.com via nginx)
Route::get( 'share-image/{type}/{hash}', [ ShareController::class, 'image' ] )
    ->where( 'type', 'playlist|item' )
    ->name( 'share.image' );

Route::get( '{type}/share', [ ShareController::class, 'show' ] )
    ->where( 'type', '[a-z0-9\-]+' )
    ->name( 'share.show' );

Route::get('{any}/share', function (Request $request, $any) {
    return redirect(config('app.url') . '/download');
})->where('any', '.*');

Route::post( '/ios/notification', [ WebhookController::class, 'ios']  )->withoutMiddleware( [\App\Http\Middleware\VerifyCsrfToken::class] );
Route::post( '/android/notification', [ WebhookController::class, 'android' ] )->withoutMiddleware( [\App\Http\Middleware\VerifyCsrfToken::class] );


// Route::get('/register', function (Request $request) {
//     $userAgent = $request->header('User-Agent');

//     if (preg_match('/Android/i', $userAgent)) {
//         return redirect('https://play.google.com/store/apps/details?id=com.ifei.android');
//     } elseif (preg_match('/iPhone/i', $userAgent)) {
//         return redirect('https://apps.apple.com/my/app/ifei/id6740760943');
//     }
    
//     $code = $request->query('code');

//     return response()->json([
//         'code' => $code,
//         'all_parameters' => $request->all(),
//         'agent' => $userAgent,
//     ]);

// });


// This is admin route
require __DIR__ . '/admin.php';
