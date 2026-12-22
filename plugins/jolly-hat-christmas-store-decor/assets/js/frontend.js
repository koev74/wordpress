(function () {
    'use strict';

    var config = window.JollyHatSettings || {};
    var productLayers = [];
    var productOverlays = [];
    var viewportLayer = null;
    function snowCount() {
        var density = { light: 0.55, normal: 1, heavy: 1.65 }[config.snowDensity] || 1;
        return Math.min(220, Math.max(25, Math.round(window.innerWidth / 10 * density)));
    }

    function initCountdown() {
        var element = document.querySelector('[data-csd-countdown]');
        if (!element || !config.countdown) { return; }
        var target = config.countdownDate ? new Date(config.countdownDate + 'T00:00:00') : new Date(new Date().getFullYear(), 11, 25);
        if (!config.countdownDate && target.getTime() <= Date.now()) { target = new Date(target.getFullYear() + 1, 11, 25); }
        function update() {
            var remaining = Math.max(0, target.getTime() - Date.now());
            element.textContent = Math.floor(remaining / 86400000) + (config.daysLabel || 'd') + ' ' + Math.floor((remaining % 86400000) / 3600000) + (config.hoursLabel || 'h') + ' ' + Math.floor((remaining % 3600000) / 60000) + (config.minutesLabel || 'm') + ' ' + Math.floor((remaining % 60000) / 1000) + (config.secondsLabel || 's');
        }
        update();
        window.setInterval(update, 1000);
    }

    function createFlakes(width, height, count) {
        var flakes = [];
        for (var index = 0; index < count; index += 1) {
            flakes.push({ x: Math.random() * width, y: Math.random() * height, r: 1.15 + Math.random() * 1.45, v: .35 + Math.random() * .8, drift: (Math.random() - .5) * .35 });
        }
        return flakes;
    }

    function resizeLayer(layer, count) {
        var width = Math.max(1, layer.host ? layer.host.clientWidth : window.innerWidth);
        var height = Math.max(1, layer.host ? layer.host.clientHeight : window.innerHeight);
        if (layer.width === width && layer.height === height) { return; }
        layer.width = width;
        layer.height = height;
        layer.canvas.width = width;
        layer.canvas.height = height;
        layer.flakes = createFlakes(width, height, count);
    }

    function initViewportSnowfall() {
        if (config.reducedMotion || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) || !config.snowfall || !window.requestAnimationFrame) { return; }
        var canvas = document.createElement('canvas');
        canvas.className = 'csd-snowfall';
        canvas.setAttribute('aria-hidden', 'true');
        canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9996;';
        document.body.appendChild(canvas);
        var context = canvas.getContext('2d');
        if (context) {
            viewportLayer = { canvas: canvas, context: context, flakes: [], host: null };
            resizeLayer(viewportLayer, snowCount());
        }
    }

    function initProductSnowfall() {
        if (!config.productSnowfall) { return; }
        var images = document.querySelectorAll('ul.products li.product img, .woocommerce-product-gallery__image img, .woocommerce-product-gallery__wrapper img');
        Array.prototype.slice.call(images, 0, 24).forEach(function (image) {
            var host = image.parentElement;
            var galleryHost = image.closest('.woocommerce-product-gallery__image');
            if (galleryHost) { host = galleryHost; }
            if (!host || host.querySelector('.csd-product-image-overlay')) { return; }
            host.classList.add('csd-product-image-host');
            var overlay = document.createElement('span');
            overlay.className = 'csd-product-image-overlay';
            overlay.setAttribute('aria-hidden', 'true');
            host.appendChild(overlay);
            ['tl', 'tr', 'bl', 'br'].forEach(function (position) {
                var symbol = document.createElement('span');
                symbol.className = 'csd-frost-symbol csd-frost-symbol-' + position;
                symbol.textContent = '❄';
                overlay.appendChild(symbol);
            });
            var syncOverlay = function () {
                var imageRect = image.getBoundingClientRect();
                var hostRect = host.getBoundingClientRect();
                overlay.style.left = (imageRect.left - hostRect.left) + 'px';
                overlay.style.top = (imageRect.top - hostRect.top) + 'px';
                overlay.style.width = imageRect.width + 'px';
                overlay.style.height = imageRect.height + 'px';
            };
            productOverlays.push(syncOverlay);
            syncOverlay();
            image.addEventListener('load', syncOverlay, { passive: true });
            if (window.ResizeObserver) {
                new ResizeObserver(syncOverlay).observe(host);
            }
        });
    }

    function initLogoHat() {
        if (config.logoHat !== 'santa' && config.logoHat !== 'green' && config.logoHat !== 'grinch') { return; }
        var selectors = [
            '.custom-logo-link img.custom-logo',
            'a.brand img.custom-logo',
            '.site-branding img.custom-logo',
            '.site-logo img.custom-logo',
            'header img.custom-logo',
            'header .site-logo img'
        ];
        if (typeof config.logoSelector === 'string' && config.logoSelector.trim()) {
            selectors.unshift(config.logoSelector.trim());
        }
        var image = null;
        for (var index = 0; index < selectors.length; index += 1) {
            try {
                var candidate = document.querySelector(selectors[index]);
                if (candidate && candidate.tagName && candidate.tagName.toLowerCase() === 'img' && candidate.parentElement) {
                    image = candidate;
                    break;
                }
            } catch (error) {
                // An invalid custom selector must not prevent the built-in fallbacks.
            }
        }
        if (!image || !image.parentElement) { return; }
        var host = image.parentElement;
        host.classList.add('csd-logo-hat-host');
        var hat = document.createElement('span');
        hat.className = 'csd-logo-hat csd-logo-hat--' + config.logoHat;
        if (config.logoHatMirror) { hat.classList.add('csd-logo-hat--mirrored'); }
        var angle = Number(config.logoHatRotation);
        hat.style.setProperty('--csd-hat-angle', (isFinite(angle) ? Math.max(-90, Math.min(90, angle)) : 0) + 'deg');
        hat.setAttribute('aria-hidden', 'true');
        hat.style.opacity = Math.max(0, Math.min(100, Number(config.logoHatOpacity == null ? 100 : config.logoHatOpacity))) / 100;
        host.appendChild(hat);
        function position() {
            var logo = image.getBoundingClientRect();
            var parent = host.getBoundingClientRect();
            var size = Math.max(15, Math.min(100, Number(config.logoHatSize) || 40));
            var x = Math.max(-100, Math.min(100, Number(config.logoHatX) || 0));
            var y = Math.max(-100, Math.min(100, Number(config.logoHatY) || 0));
            var width = logo.width * size / 100;
            hat.style.width = width + 'px';
            hat.style.left = (logo.left - parent.left + (config.logoHat === 'grinch' ? logo.width / 2 - width * .5 : 0) + logo.width * x / 100) + 'px';
            hat.style.top = (logo.top - parent.top + (config.logoHat === 'grinch' ? logo.height / 2 - width * .5 : -width * .84) + logo.height * y / 100) + 'px';
        }
        position();
        image.addEventListener('load', position);
        window.addEventListener('resize', position, { passive: true });
        if (window.ResizeObserver) { new ResizeObserver(position).observe(image); }
    }

    function drawLayer(layer) {
        if (!layer || !layer.context) { return; }
        var context = layer.context;
        var canvas = layer.canvas;
        context.clearRect(0, 0, canvas.width, canvas.height);
        context.fillStyle = 'rgba(255,255,255,.82)';
        layer.flakes.forEach(function (flake) {
            context.beginPath();
            context.arc(flake.x, flake.y, flake.r, 0, Math.PI * 2);
            context.fill();
            flake.y += flake.v * ({ slow: 0.6, normal: 1, fast: 1.6 }[config.snowSpeed] || 1);
            flake.x += flake.drift;
            if (flake.y > canvas.height + 4) { flake.y = -4; }
            if (flake.x < -4) { flake.x = canvas.width + 4; }
            if (flake.x > canvas.width + 4) { flake.x = -4; }
        });
        if (layer.host) {
            resizeLayer(layer, layer.flakes.length || 16);
        }
    }

    function animate() {
        if (!document.hidden) {
            drawLayer(viewportLayer);
            productLayers.forEach(drawLayer);
        }
        window.requestAnimationFrame(animate);
    }

    initCountdown();
    initLogoHat();
    initViewportSnowfall();
    initProductSnowfall();
    if (viewportLayer || productOverlays.length) {
        window.addEventListener('resize', function () {
            if (viewportLayer) { resizeLayer(viewportLayer, snowCount()); }
            productLayers.forEach(function (layer) { resizeLayer(layer, layer.flakes.length); });
            productOverlays.forEach(function (syncOverlay) { syncOverlay(); });
        }, { passive: true });
        if (viewportLayer || productLayers.length) { window.requestAnimationFrame(animate); }
    }
}());
