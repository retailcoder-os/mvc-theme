(function () {
    'use strict';

    var toggle = document.getElementById('mvcLanguageToggle');
    var disclaimer = document.getElementById('mvcTranslationDisclaimer');
    var status = document.getElementById('mvcLanguageStatus');
    var language = 'en';
    var googleWidgetReady = false;
    var googleWidgetInitialized = false;
    var googleScriptLoading = false;

    if (!toggle || !disclaimer || !status) {
        return;
    }

    function updateLanguage(nextLanguage) {
        language = nextLanguage;
        toggle.textContent = language === 'hi' ? 'English' : 'हिन्दी';
        toggle.setAttribute(
            'aria-label',
            language === 'hi' ? 'Switch to English' : 'Switch to Hindi'
        );
        disclaimer.hidden = language !== 'hi';
    }

    function setStatus(message) {
        status.textContent = message;
        status.hidden = !message;
        status.classList.toggle('is-visible', Boolean(message));
    }

    function hasHindiPreference() {
        var cookies = document.cookie.split(';');

        for (var i = 0; i < cookies.length; i += 1) {
            var cookie = cookies[i].trim();
            if (cookie.indexOf('googtrans=') === 0) {
                var value = cookie.substring('googtrans='.length);
                if (
                    value.indexOf('/en/hi') !== -1 ||
                    value.indexOf('/auto/hi') !== -1 ||
                    value.indexOf('%2Fen%2Fhi') !== -1
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    function applyLanguage(attempt) {
        var selector = document.querySelector('#google_translate_element select.goog-te-combo');

        if (!selector) {
            if (attempt < 30) {
                window.setTimeout(function () {
                    applyLanguage(attempt + 1);
                }, 100);
            } else if (language === 'hi') {
                failTranslation();
            }
            return;
        }

        selector.value = language === 'hi' ? 'hi' : '';
        var changeEvent = document.createEvent('HTMLEvents');
        changeEvent.initEvent('change', true, false);
        selector.dispatchEvent(changeEvent);
        googleWidgetReady = true;
        setStatus('');
    }

    function failTranslation() {
        googleScriptLoading = false;
        if (language === 'hi') {
            updateLanguage('en');
            setStatus('Hindi translation could not be loaded. Please try again. / हिंदी अनुवाद लोड नहीं हो सका। कृपया फिर प्रयास करें।');
        } else {
            setStatus('');
        }
    }

    function initializeGoogleTranslate() {
        if (googleWidgetInitialized) {
            applyLanguage(0);
            return;
        }
        if (!window.google || !window.google.translate || !window.google.translate.TranslateElement) {
            failTranslation();
            return;
        }

        try {
            new window.google.translate.TranslateElement(
                {
                    pageLanguage: 'en',
                    includedLanguages: 'hi',
                    autoDisplay: false
                },
                'google_translate_element'
            );
        } catch (error) {
            console.error('Could not initialize Hindi translation.', error);
            failTranslation();
            return;
        }
        googleWidgetInitialized = true;
        googleScriptLoading = false;
        applyLanguage(0);
    }

    function loadGoogleTranslate() {
        if (googleWidgetReady) {
            applyLanguage(0);
            return;
        }
        if (googleWidgetInitialized) {
            applyLanguage(0);
            return;
        }
        if (googleScriptLoading) {
            return;
        }

        googleScriptLoading = true;
        setStatus('Loading Hindi translation…');
        window.mvcGoogleTranslateElementInit = initializeGoogleTranslate;

        var script = document.createElement('script');
        script.src = 'https://translate.google.com/translate_a/element.js?cb=mvcGoogleTranslateElementInit';
        script.async = true;
        script.onerror = failTranslation;
        document.head.appendChild(script);
    }

    toggle.addEventListener('click', function () {
        if (language === 'hi') {
            updateLanguage('en');
            setStatus('');
            applyLanguage(0);
            return;
        }

        updateLanguage('hi');
        loadGoogleTranslate();
    });

    if (hasHindiPreference()) {
        updateLanguage('hi');
        loadGoogleTranslate();
    }
})();
