<?php
/**
 * Cookie Consent Banner & Re-accept Interface
 * Compliant with COMP1841 "sessions and state.pptx" & Reference Mockup
 */
$bannerHandled = !empty($_COOKIE['tu_banner_session']);
?>
<!-- COOKIE CONSENT BANNER (Shown on new visit / browser restart; stays hidden across pages once chosen) -->
<aside id="cookieNoticeBanner" class="cookie-banner-wrap<?= $bannerHandled ? ' cookie-banner-init-hidden' : '' ?>" role="dialog" aria-live="polite" aria-label="Cookie Consent">
    <div class="cookie-banner-card">
        <div class="cookie-banner-left">
            <!-- Shield with Chocolate Chip Cookie Icon (Exact match to reference mockup) -->
            <div class="cookie-shield-icon" aria-label="Cookie Icon">
                <svg viewBox="0 0 72 72" width="56" height="56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M36 6C23 6 14 11 14 11V36C14 50 24 60 36 66C48 60 58 50 58 36V11C58 11 49 6 36 6Z" fill="#E26D46" stroke="#C85632" stroke-width="2.2" stroke-linejoin="round"/>
                    <circle cx="36" cy="36" r="16.5" fill="#D49A58" stroke="#B87D3B" stroke-width="1.8"/>
                    <!-- Chocolate chips -->
                    <circle cx="31" cy="30" r="2.2" fill="#5A341B"/>
                    <circle cx="41" cy="32" r="2.1" fill="#5A341B"/>
                    <circle cx="33" cy="40" r="2.1" fill="#5A341B"/>
                    <circle cx="41" cy="41" r="1.9" fill="#5A341B"/>
                    <circle cx="36" cy="35" r="1.6" fill="#5A341B"/>
                </svg>
            </div>
            <div class="cookie-banner-text">
                <p class="cookie-banner-title">This website uses cookies</p>
                <p class="cookie-banner-desc">We use cookies to ensure you get the best experience on our website.</p>
            </div>
        </div>
        <div class="cookie-banner-actions">
            <button type="button" class="cookie-btn cookie-btn-accept" id="btnAcceptCookie">Accept All</button>
            <button type="button" class="cookie-btn cookie-btn-reject" id="btnRejectCookie">Reject</button>
        </div>
    </div>
</aside>

<!-- FLOATING RE-ACCEPT BADGE (Always available at bottom-left to re-open or re-accept cookies) -->
<button type="button" id="btnReacceptCookies" class="cookie-reaccept-trigger" aria-label="Cookie Preferences & Re-accept" title="Cookie Preferences & Re-accept">
    <span class="cookie-reaccept-icon" aria-hidden="true">🍪</span>
    <span class="cookie-reaccept-label">Cookies</span>
</button>

<script>
(function() {
    var banner = document.getElementById('cookieNoticeBanner');
    var reacceptBtn = document.getElementById('btnReacceptCookies');
    var footerLinks = document.querySelectorAll('.trigger-cookie-banner');

    function showBanner() {
        if (!banner) return;
        banner.classList.remove('cookie-banner-init-hidden');
        banner.classList.remove('cookie-banner-hiding');
        banner.style.display = 'block';
    }

    function dismissBanner() {
        if (!banner) return;
        banner.classList.add('cookie-banner-hiding');
        setTimeout(function() {
            banner.style.display = 'none';
        }, 320);
    }

    window.tuShowCookieBanner = showBanner;

    // Attach to floating Re-accept button
    if (reacceptBtn) {
        reacceptBtn.addEventListener('click', showBanner);
    }

    // Attach to any footer link with class .trigger-cookie-banner
    footerLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            showBanner();
        });
    });

    var btnAccept = document.getElementById('btnAcceptCookie');
    var btnReject = document.getElementById('btnRejectCookie');

    if (btnAccept) {
        btnAccept.addEventListener('click', function() {
            var maxAge = 30 * 24 * 60 * 60; // 30 days (Slide 5: setcookie)
            document.cookie = "user_cookie_consent=accepted;path=/COMP1841/cw/;max-age=" + maxAge + ";SameSite=Lax";
            document.cookie = "tu_cookie_consent=all;path=/COMP1841/cw/;max-age=" + maxAge + ";SameSite=Lax";
            document.cookie = "tu_banner_session=1;path=/COMP1841/cw/;SameSite=Lax"; // Session cookie: clears on browser restart
            dismissBanner();
        });
    }

    if (btnReject) {
        btnReject.addEventListener('click', function() {
            var maxAge = 30 * 24 * 60 * 60;
            document.cookie = "user_cookie_consent=rejected;path=/COMP1841/cw/;max-age=" + maxAge + ";SameSite=Lax";
            document.cookie = "tu_cookie_consent=essential;path=/COMP1841/cw/;max-age=" + maxAge + ";SameSite=Lax";
            document.cookie = "tu_banner_session=1;path=/COMP1841/cw/;SameSite=Lax"; // Session cookie: clears on browser restart
            // Slide 7: Expiration in the past to delete cookies
            document.cookie = "tu_recent_movies=;path=/COMP1841/cw/;expires=Thu, 01 Jan 1970 00:00:00 GMT;SameSite=Lax";
            document.cookie = "tu_remember_contact=;path=/COMP1841/cw/;expires=Thu, 01 Jan 1970 00:00:00 GMT;SameSite=Lax";
            dismissBanner();
        });
    }
})();
</script>
