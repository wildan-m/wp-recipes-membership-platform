/* Client-side PDF export of the current recipe page. Renders a branded
 * letterhead and the recipe content into a PDF using html2pdf.js. */

(function () {
    'use strict';

    var btn = document.getElementById('rmp-pdf-export');
    if (!btn || !window.html2pdf || !window.RMP_PDF) {
        return;
    }

    btn.addEventListener('click', function () {
        var article = document.querySelector('article.recipe, article.type-recipe, .recipe-content');
        if (!article) {
            article = document.querySelector('main') || document.body;
        }

        var wrapper = document.createElement('div');
        wrapper.className = 'rmp-pdf-wrapper';
        wrapper.innerHTML =
            '<div class="rmp-pdf-letterhead">' +
            '<h1>' + RMP_PDF.site_name + '</h1>' +
            '<small>For ' + RMP_PDF.subscriber + '. Personal use only.</small>' +
            '</div>';
        wrapper.appendChild(article.cloneNode(true));

        var filename = 'recipe-' + RMP_PDF.recipe_id + '.pdf';

        html2pdf()
            .set({
                margin: [12, 12, 16, 12],
                filename: filename,
                image: { type: 'jpeg', quality: 0.95 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
            })
            .from(wrapper)
            .save();
    });
})();
