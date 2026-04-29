<?php
namespace RMP;

if (!defined('ABSPATH')) {
    exit;
}

class Membership_Dashboard
{
    public const ENDPOINT = 'my-kitchen';

    public function register(): void
    {
        add_action('init', [$this, 'add_rewrite']);
        add_filter('query_vars', [$this, 'register_query_var']);
        add_action('template_redirect', [$this, 'render']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function add_rewrite(): void
    {
        add_rewrite_rule('^' . self::ENDPOINT . '/?$', 'index.php?rmp_dashboard=1', 'top');
    }

    public function register_query_var(array $vars): array
    {
        $vars[] = 'rmp_dashboard';
        return $vars;
    }

    public function enqueue_assets(): void
    {
        if (!is_user_logged_in() || !get_query_var('rmp_dashboard')) {
            return;
        }

        wp_enqueue_style(
            'rmp-dashboard',
            RMP_PLUGIN_URL . 'assets/css/dashboard.css',
            [],
            RMP_VERSION
        );

        wp_enqueue_script(
            'rmp-dashboard',
            RMP_PLUGIN_URL . 'assets/js/dashboard.js',
            [],
            RMP_VERSION,
            true
        );

        wp_localize_script('rmp-dashboard', 'RMP_DASHBOARD', [
            'rest_url' => esc_url_raw(rest_url('rmp/v1/')),
            'nonce'    => wp_create_nonce('wp_rest'),
        ]);
    }

    public function render(): void
    {
        if (!get_query_var('rmp_dashboard')) {
            return;
        }

        if (!is_user_logged_in()) {
            wp_safe_redirect(wp_login_url(home_url('/' . self::ENDPOINT . '/')));
            exit;
        }

        $user_id = get_current_user_id();
        $context = [
            'user'           => wp_get_current_user(),
            'subscriptions' => $this->active_subscriptions($user_id),
            'saved_recipes' => $this->saved_recipes($user_id),
            'recent_views'  => $this->recent_views($user_id),
        ];

        include RMP_PLUGIN_DIR . 'templates/dashboard-page.php';
        exit;
    }

    private function active_subscriptions(int $user_id): array
    {
        if (!function_exists('wcs_get_users_subscriptions')) {
            return [];
        }
        $subs = wcs_get_users_subscriptions($user_id);
        return array_filter($subs, fn($s) => $s->has_status(['active', 'pending-cancel']));
    }

    private function saved_recipes(int $user_id): array
    {
        $ids = (array) get_user_meta($user_id, '_rmp_saved_recipes', true);
        if (empty($ids)) {
            return [];
        }
        return get_posts([
            'post_type'      => Recipe_CPT::POST_TYPE,
            'post__in'       => $ids,
            'orderby'        => 'post__in',
            'posts_per_page' => 50,
        ]);
    }

    private function recent_views(int $user_id): array
    {
        $entries = (array) get_user_meta($user_id, '_rmp_recent_views', true);
        if (empty($entries)) {
            return [];
        }
        $ids = array_slice(array_keys($entries), 0, 12);
        return get_posts([
            'post_type'      => Recipe_CPT::POST_TYPE,
            'post__in'       => $ids,
            'orderby'        => 'post__in',
            'posts_per_page' => 12,
        ]);
    }
}
