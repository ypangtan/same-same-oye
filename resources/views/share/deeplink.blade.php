<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>{{ $meta['title'] }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="{{ $meta['description'] }}" />
  <meta name="author" content="Sama Sama Oye!" />
  <meta name="keywords" content="Sama Sama Oye!,Sama Sama Bollywood,Radio,Music,Podcast" />
  <meta name="creator" content="Sama Sama Oye!" />
  <meta name="robots" content="index, follow" />

  <meta property="og:title" content="{{ $meta['title'] }}" />
  <meta property="og:description" content="{{ $meta['description'] }}" />
  <meta property="og:site_name" content="Sama Sama Oye!" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:url" content="{{ $pageUrl }}" />
  <meta property="og:image" content="{{ $meta['image'] }}" />
@if ( $meta['image_width'] )
  <meta property="og:image:width" content="{{ $meta['image_width'] }}" />
  <meta property="og:image:height" content="{{ $meta['image_height'] }}" />
@endif
  <meta property="og:image:alt" content="{{ $meta['title'] }}" />
  <meta property="og:type" content="website" />

  <meta name="twitter:card" content="{{ $meta['card'] }}" />
  <meta name="twitter:title" content="{{ $meta['title'] }}" />
  <meta name="twitter:description" content="{{ $meta['description'] }}" />
  <meta name="twitter:image" content="{{ $meta['image'] }}" />
  <meta name="twitter:image:alt" content="{{ $meta['title'] }}" />

  <link rel="icon" href="{{ $webUrl }}/appicon/sso/appicon192.png" type="image/png" sizes="192x192" />
  <link rel="icon" href="{{ $webUrl }}/appicon/sso/appicon512.png" type="image/png" sizes="512x512" />
  <link rel="apple-touch-icon" href="{{ $webUrl }}/appicon/sso/appicon192.png" type="image/png" sizes="192x192" />

  {{-- Facebook / Instagram App Links (was done by nginx sub_filter on the static page) --}}
  <meta property="al:android:url" content="{{ $pageUrl }}">
  <meta property="al:android:package" content="com.sama2oye.android">
  <meta property="al:android:app_name" content="Sama Sama Oye">

  <meta property="al:ios:url" content="{{ $iosAppUrl }}">
  <meta property="al:ios:app_store_id" content="6757687329">
  <meta property="al:ios:app_name" content="Sama Sama Oye">
  <meta property="al:web:should_fallback" content="false">
</head>
<body>
<style>
  body { margin: 0; font-family: sans-serif; display: flex; align-items: center;
         justify-content: center; height: 100vh; background: #f5f5f5; }
  .card { text-align: center; padding: 32px; background: #fff; border-radius: 16px;
          box-shadow: 0 2px 16px rgba(0,0,0,.08); max-width: 320px; }
  .btn { display: inline-block; margin-top: 20px; padding: 12px 28px;
         background: #1a1a1a; color: #fff; border-radius: 8px;
         text-decoration: none; font-size: 15px; }
</style>
<div class="card">
  <p>Opening Sama Sama Oye...</p>
  <a class="btn" href="{{ $webUrl }}/download">Download the App</a>
</div>
<script>
  const ua = navigator.userAgent;
  const isAndroid = /Android/i.test(ua);
  // Facebook / Messenger / Instagram in-app browsers
  const isInApp = /FBAN|FBAV|FB_IAB|FBIOS|FB4A|Messenger|Instagram/i.test(ua);

  const urlObj = new URL(window.location.href);
  // Drop the tracking params FB/IG add; keep id, token, etc.
  ['fbclid', 'igshid', 'igsh'].forEach(function (k) { urlObj.searchParams.delete(k); });
  const path = urlObj.pathname.replace(/^\//, '') || 'open';
  const query = urlObj.search;
  const fallbackUrl = @json($webUrl . '/download');

  let appScheme;
  if (isAndroid) {
    // Hand the app the same https link WhatsApp/Telegram open, pinned to our package
    appScheme = 'intent://' + urlObj.host + urlObj.pathname + query +
      '#Intent;scheme=https;package=com.sama2oye.android;' +
      'S.browser_fallback_url=' + encodeURIComponent(fallbackUrl) + ';end';
  } else {
    appScheme = 'samasamaoye://' + path + query;
  }

  let didOpenApp = false;
  let timer = null;

  function startFallback() {
    clearTimeout(timer);
    timer = setTimeout(function () {
      if (!didOpenApp) window.location.href = fallbackUrl;
    }, isInApp ? 3000 : 2500);
  }

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) didOpenApp = true;
  });
  window.addEventListener('pagehide', function () {
    didOpenApp = true;
  });
  // iOS "Open in Sama Sama Oye?" prompt means the app is installed: stop the timer
  // (if the user taps Cancel they stay here and can tap Download)
  window.addEventListener('blur', function () {
    clearTimeout(timer);
  });

  window.location.href = appScheme;
  startFallback();
</script>
</body>
</html>
