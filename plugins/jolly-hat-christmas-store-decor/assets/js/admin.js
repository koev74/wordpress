(function () {
    'use strict';
    var form = document.querySelector('.csd-admin-page form');
    var preview = document.getElementById('csd-live-preview');
    if (!form || !preview) { return; }
    var presets = { classic: ['#a71930', '#17633a'], elegant: ['#7a531b', '#1e293b'], snowy: ['#245b75', '#526777'], newyear: ['#8a651c', '#101b31'], berry: ['#851c3b', '#263f36'], premium: ['#c49a46', '#101010'] };
    function field(name) { return form.querySelector('[name="jollyhat_settings[' + name + ']"]'); }
    function updateLogoPreview() {
        var image = document.getElementById('csd-logo-preview-image');
        var hat = document.getElementById('csd-logo-preview-hat');
        if (!image || !hat) { return; }
        var style = field('logo_hat').value;
        var logo = image.getBoundingClientRect();
        var host = image.parentElement.getBoundingClientRect();
        function value(name, fallback, min, max) {
            var raw = field(name).value;
            var number = raw === '' ? fallback : Number(raw);
            return Math.max(min, Math.min(max, isFinite(number) ? number : fallback));
        }
        var width = logo.width * value('logo_hat_size', 40, 15, 100) / 100;
        var mirror = field('logo_hat_mirror').checked;
        hat.className = 'csd-logo-preview-hat csd-logo-preview-hat--' + style;
        hat.hidden = style === 'none' || !field('enabled').checked;
        hat.style.width = width + 'px';
        hat.style.left = (logo.left - host.left + (style === 'grinch' ? logo.width / 2 - width * .5 : 0) + logo.width * value('logo_hat_x', 0, -100, 100) / 100) + 'px';
        hat.style.top = (logo.top - host.top + (style === 'grinch' ? logo.height / 2 - width * .5 : -width * .84) + logo.height * value('logo_hat_y', 0, -100, 100) / 100) + 'px';
        hat.style.opacity = value('logo_hat_opacity', 100, 0, 100) / 100;
        hat.style.transform = 'rotate(' + value('logo_hat_rotation', 0, -90, 90) + 'deg) scaleX(' + (mirror ? -1 : 1) + ')';
    }
    function update() {
        var on = field('enabled').checked;
        preview.style.setProperty('--preview-primary', field('primary_color').value);
        preview.style.setProperty('--preview-secondary', field('secondary_color').value);
        preview.style.setProperty('--preview-ribbon-text', field('ribbon_text_color').value);
        var ribbon = preview.querySelector('.csd-preview-ribbon');
        ribbon.hidden = !on || !field('ribbon_enabled').checked;
        ribbon.textContent = field('ribbon_text').value;
        ribbon.classList.toggle('csd-preview-ribbon--premium', field('theme').value === 'premium');
        var banner = preview.querySelector('.csd-preview-banner');
        banner.hidden = !on || !field('banner_enabled').checked;
        banner.textContent = field('banner_text').value;
        var lights = preview.querySelector('.csd-preview-lights');
        lights.hidden = !on || !field('lights').checked;
        lights.dataset.style = field('lights_style').value;
        lights.classList.toggle('twinkle', field('lights_motion').checked && !field('reduced_motion').checked);
        var snow = preview.querySelector('.csd-preview-snow');
        snow.hidden = !on || !field('snowfall').checked;
        snow.dataset.density = field('snow_density').value;
        snow.dataset.speed = field('snow_speed').value;
        snow.classList.toggle('reduced', field('reduced_motion').checked);
        preview.classList.toggle('frost', on && field('product_snowfall').checked);
        updateLogoPreview();
    }
    field('theme').addEventListener('change', function () {
        var colors = presets[this.value];
        if (colors) { field('primary_color').value = colors[0]; field('secondary_color').value = colors[1]; }
        update();
    });
    form.addEventListener('input', update);
    form.addEventListener('change', update);
    var logoImage = document.getElementById('csd-logo-preview-image');
    if (logoImage) {
        logoImage.addEventListener('load', updateLogoPreview);
        window.addEventListener('resize', updateLogoPreview, { passive: true });
        if (window.ResizeObserver) { new ResizeObserver(updateLogoPreview).observe(logoImage); }
    }
    update();
}());
