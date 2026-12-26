/* Registrasi service worker dan prompt pasang aplikasi (PWA). */
(function () {
  'use strict';

  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {
        /* PWA bersifat peningkatan; aplikasi tetap jalan tanpanya. */
      });
    });
  }

  var DISMISS_KEY = 'rental-pwa-install-dismissed';
  var banner = document.getElementById('pwa-install-banner');
  if (!banner) return;

  var installButton = document.getElementById('pwa-install-button');
  var closeButton = document.getElementById('pwa-install-close');
  var iosHint = document.getElementById('pwa-ios-hint');
  var deferredPrompt = null;

  function dismissed() {
    try { return localStorage.getItem(DISMISS_KEY) === '1'; } catch (e) { return false; }
  }

  function rememberDismissed() {
    try { localStorage.setItem(DISMISS_KEY, '1'); } catch (e) { /* abaikan */ }
  }

  function isStandalone() {
    return window.matchMedia('(display-mode: standalone)').matches
      || window.navigator.standalone === true;
  }

  function show() {
    if (!dismissed() && !isStandalone()) banner.hidden = false;
  }

  function hide(remember) {
    banner.hidden = true;
    if (remember) rememberDismissed();
  }

  window.addEventListener('beforeinstallprompt', function (event) {
    event.preventDefault();
    deferredPrompt = event;
    if (installButton) installButton.hidden = false;
    if (iosHint) iosHint.hidden = true;
    show();
  });

  window.addEventListener('appinstalled', function () {
    deferredPrompt = null;
    hide(true);
  });

  if (installButton) {
    installButton.addEventListener('click', function () {
      if (!deferredPrompt) return;
      deferredPrompt.prompt();
      deferredPrompt.userChoice.then(function (choice) {
        if (choice.outcome === 'accepted') hide(true);
        deferredPrompt = null;
      });
    });
  }

  if (closeButton) {
    closeButton.addEventListener('click', function () { hide(true); });
  }

  // iPhone/iPad Safari tidak punya beforeinstallprompt: tampilkan petunjuk manual.
  var ua = window.navigator.userAgent || '';
  var isIos = /iphone|ipad|ipod/i.test(ua);
  var isSafari = /safari/i.test(ua) && !/crios|fxios|edgios/i.test(ua);
  if (isIos && isSafari && !isStandalone()) {
    if (installButton) installButton.hidden = true;
    if (iosHint) iosHint.hidden = false;
    show();
  }
})();
