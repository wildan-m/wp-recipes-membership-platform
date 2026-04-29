/* Algolia InstantSearch.js initializer for the recipe search page.
 * Mounts to a plain container that lives outside any page-builder DOM
 * so the search UI does not pay re-render cost from theme builders. */

(function () {
    'use strict';

    var container = document.getElementById('recipe-search');
    if (!container) {
        return;
    }

    var settings = window.RMP_SEARCH || {};
    if (!settings.app_id || !settings.search_key || !settings.index_name) {
        console.warn('Recipe search is not configured');
        return;
    }

    var search = instantsearch({
        indexName: settings.index_name,
        searchClient: algoliasearch(settings.app_id, settings.search_key),
        routing: true,
    });

    search.addWidgets([
        instantsearch.widgets.searchBox({
            container: '#recipe-searchbox',
            placeholder: 'Find a recipe',
        }),

        instantsearch.widgets.refinementList({
            container: '#filter-cuisine',
            attribute: 'cuisine',
            limit: 12,
            sortBy: ['count:desc', 'name:asc'],
        }),

        instantsearch.widgets.refinementList({
            container: '#filter-difficulty',
            attribute: 'difficulty',
        }),

        instantsearch.widgets.refinementList({
            container: '#filter-technique',
            attribute: 'technique',
            limit: 20,
            searchable: true,
        }),

        instantsearch.widgets.numericMenu({
            container: '#filter-time',
            attribute: 'minutes',
            items: [
                { label: 'Any time', start: 0 },
                { label: 'Under 15 minutes', end: 15 },
                { label: '15 to 30 minutes', start: 15, end: 30 },
                { label: '30 to 60 minutes', start: 30, end: 60 },
                { label: 'Over 60 minutes', start: 60 },
            ],
        }),

        instantsearch.widgets.hits({
            container: '#recipe-hits',
            templates: {
                item: function (hit) {
                    var badge = hit.is_premium ? '<span class="hit-badge">Premium</span>' : '';
                    return (
                        '<a class="recipe-hit" href="' + hit.permalink + '">' +
                        '<h3>' + instantsearch.highlight({ attribute: 'title', hit: hit }) + '</h3>' +
                        '<p>' + (hit.excerpt || '') + '</p>' +
                        '<small>' + hit.minutes + ' min &middot; ' + (hit.difficulty || '') + '</small>' +
                        badge +
                        '</a>'
                    );
                },
                empty: 'No recipes match this search.',
            },
        }),

        instantsearch.widgets.pagination({
            container: '#recipe-pagination',
        }),

        instantsearch.widgets.stats({
            container: '#recipe-stats',
            templates: {
                text: '{{nbHits}} recipes in {{processingTimeMS}}ms',
            },
        }),
    ]);

    search.start();
})();
