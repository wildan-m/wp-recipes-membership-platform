<?php
namespace RMP;

if (!defined('ABSPATH')) {
    exit;
}

class Algolia_Sync
{
    private ?\Algolia\AlgoliaSearch\SearchClient $client = null;

    public function register(): void
    {
        add_action('save_post_' . Recipe_CPT::POST_TYPE, [$this, 'index_recipe'], 20, 3);
        add_action('before_delete_post', [$this, 'remove_recipe']);
        add_action('woocommerce_subscription_status_changed', [$this, 'recompute_access_for_subscription'], 10, 1);

        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('recipes:reindex', [$this, 'cli_reindex_all']);
        }
    }

    private function client(): ?\Algolia\AlgoliaSearch\SearchClient
    {
        if ($this->client !== null) {
            return $this->client;
        }

        if (!defined('ALGOLIA_APPLICATION_ID') || !defined('ALGOLIA_ADMIN_API_KEY')) {
            return null;
        }

        if (!class_exists('\\Algolia\\AlgoliaSearch\\SearchClient')) {
            return null;
        }

        $this->client = \Algolia\AlgoliaSearch\SearchClient::create(
            ALGOLIA_APPLICATION_ID,
            ALGOLIA_ADMIN_API_KEY
        );

        return $this->client;
    }

    private function index(): ?\Algolia\AlgoliaSearch\SearchIndex
    {
        $client = $this->client();
        if (!$client) {
            return null;
        }
        return $client->initIndex(ALGOLIA_INDEX_NAME);
    }

    public function index_recipe(int $post_id, \WP_Post $post, bool $update): void
    {
        if ($post->post_status !== 'publish' || wp_is_post_revision($post_id)) {
            return;
        }

        $index = $this->index();
        if (!$index) {
            return;
        }

        $cuisine_terms   = wp_get_post_terms($post_id, 'cuisine', ['fields' => 'names']);
        $technique_terms = wp_get_post_terms($post_id, 'technique', ['fields' => 'names']);

        $record = [
            'objectID'    => (string) $post_id,
            'title'       => get_the_title($post_id),
            'permalink'   => get_permalink($post_id),
            'excerpt'     => get_the_excerpt($post_id),
            'difficulty'  => function_exists('get_field') ? get_field('difficulty', $post_id) : null,
            'minutes'     => function_exists('get_field') ? (int) get_field('minutes', $post_id) : 0,
            'cuisine'     => $cuisine_terms,
            'technique'   => $technique_terms,
            'is_premium'  => $this->recipe_is_premium($post_id),
            'updated_at'  => (int) get_post_modified_time('U', true, $post_id),
        ];

        $index->saveObject($record);
    }

    public function remove_recipe(int $post_id): void
    {
        if (get_post_type($post_id) !== Recipe_CPT::POST_TYPE) {
            return;
        }
        $index = $this->index();
        $index?->deleteObject((string) $post_id);
    }

    public function recompute_access_for_subscription($subscription): void
    {
        // When a subscription transitions, the access flag on premium recipes
        // is unchanged (the recipe is still premium), but cached signed URLs
        // tied to the subscriber are invalidated by the dashboard layer.
        do_action('rmp/subscription_access_changed', $subscription);
    }

    private function recipe_is_premium(int $post_id): bool
    {
        return (bool) get_post_meta($post_id, '_rmp_is_premium', true);
    }

    public function cli_reindex_all(): void
    {
        $index = $this->index();
        if (!$index) {
            \WP_CLI::error('Algolia client not configured');
            return;
        }

        $paged = 1;
        $count = 0;
        while (true) {
            $batch = get_posts([
                'post_type'      => Recipe_CPT::POST_TYPE,
                'post_status'    => 'publish',
                'posts_per_page' => 100,
                'paged'          => $paged,
            ]);
            if (empty($batch)) {
                break;
            }
            foreach ($batch as $post) {
                $this->index_recipe($post->ID, $post, true);
                $count++;
            }
            $paged++;
        }

        \WP_CLI::success("Reindexed {$count} recipes");
    }
}
