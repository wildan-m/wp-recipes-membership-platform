/* Subscriber dashboard interactions: pin/unpin recipes, fetch signed media URLs, refresh subscription status panel. */

(function () {
    'use strict';

    if (!window.RMP_DASHBOARD) {
        return;
    }

    function api(path, options) {
        options = options || {};
        return fetch(RMP_DASHBOARD.rest_url + path, {
            method: options.method || 'GET',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': RMP_DASHBOARD.nonce,
            },
            body: options.body ? JSON.stringify(options.body) : null,
        }).then(function (r) {
            if (!r.ok) {
                throw new Error('Request failed: ' + r.status);
            }
            return r.json();
        });
    }

    document.querySelectorAll('[data-action="watch-video"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var recipeId = btn.getAttribute('data-recipe');
            api('media/' + recipeId + '/video').then(function (res) {
                window.location.href = res.url;
            }).catch(function () {
                btn.textContent = 'Unable to load video';
            });
        });
    });

    document.querySelectorAll('[data-action="download-pdf"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var recipeId = btn.getAttribute('data-recipe');
            api('media/' + recipeId + '/pdf').then(function (res) {
                var a = document.createElement('a');
                a.href = res.url;
                a.download = '';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            });
        });
    });

    document.querySelectorAll('[data-action="toggle-save"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var recipeId = btn.getAttribute('data-recipe');
            api('saved/' + recipeId, { method: 'POST' }).then(function (res) {
                btn.textContent = res.saved ? 'Saved' : 'Save';
                btn.classList.toggle('is-saved', res.saved);
            });
        });
    });
})();
