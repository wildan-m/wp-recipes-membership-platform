<?php
/**
 * Search page template. The InstantSearch.js bundle mounts to a plain
 * container that lives outside any page-builder DOM, which keeps the
 * search UI free of theme builder re-render cost.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="rmp-search-page">
    <header class="rmp-search-header">
        <h1>Recipe library</h1>
        <div id="recipe-stats"></div>
    </header>

    <div id="recipe-search">
        <div id="recipe-searchbox"></div>

        <aside class="rmp-search-filters">
            <div id="filter-cuisine"></div>
            <div id="filter-difficulty"></div>
            <div id="filter-technique"></div>
            <div id="filter-time"></div>
        </aside>

        <section class="rmp-search-results">
            <div id="recipe-hits"></div>
            <div id="recipe-pagination"></div>
        </section>
    </div>
</main>

<?php
wp_enqueue_script('algoliasearch', 'https://cdn.jsdelivr.net/npm/algoliasearch@4/dist/algoliasearch-lite.umd.js', [], '4', true);
wp_enqueue_script('instantsearch', 'https://cdn.jsdelivr.net/npm/instantsearch.js@4/dist/instantsearch.production.min.js', ['algoliasearch'], '4', true);
wp_enqueue_script('rmp-instantsearch', RMP_PLUGIN_URL . 'assets/js/instantsearch.js', ['instantsearch'], RMP_VERSION, true);
wp_localize_script('rmp-instantsearch', 'RMP_SEARCH', [
    'app_id'     => defined('ALGOLIA_APPLICATION_ID') ? ALGOLIA_APPLICATION_ID : '',
    'search_key' => defined('ALGOLIA_SEARCH_API_KEY') ? ALGOLIA_SEARCH_API_KEY : '',
    'index_name' => defined('ALGOLIA_INDEX_NAME') ? ALGOLIA_INDEX_NAME : '',
]);

get_footer();
