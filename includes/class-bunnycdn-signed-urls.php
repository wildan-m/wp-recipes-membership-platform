<?php
namespace RMP;

if (!defined('ABSPATH')) {
    exit;
}

class BunnyCDN_Signed_URLs
{
    public function register(): void
    {
        add_action('rest_api_init', function () {
            register_rest_route('rmp/v1', '/media/(?P<recipe_id>\d+)/(?P<kind>video|pdf)', [
                'methods'             => 'GET',
                'permission_callback' => [$this, 'authorize'],
                'callback'            => [$this, 'handle'],
            ]);
        });
    }

    public function authorize(\WP_REST_Request $req): bool
    {
        if (!is_user_logged_in()) {
            return false;
        }

        $recipe_id = (int) $req->get_param('recipe_id');
        $post      = get_post($recipe_id);
        if (!$post || $post->post_type !== Recipe_CPT::POST_TYPE) {
            return false;
        }

        if (!$this->recipe_is_premium($recipe_id)) {
            return true;
        }

        return $this->user_has_active_subscription(get_current_user_id());
    }

    public function handle(\WP_REST_Request $req): \WP_REST_Response
    {
        $recipe_id = (int) $req->get_param('recipe_id');
        $kind      = $req->get_param('kind');

        $object_path = function_exists('get_field')
            ? get_field($kind === 'video' ? 'video_path' : 'pdf_path', $recipe_id)
            : '';

        if (!$object_path) {
            return new \WP_REST_Response(['error' => 'media_not_found'], 404);
        }

        $signed = $this->sign($object_path, $this->ttl());
        return new \WP_REST_Response(['url' => $signed, 'expires_in' => $this->ttl()]);
    }

    private function sign(string $path, int $ttl): string
    {
        if (!defined('BUNNYCDN_PULL_ZONE') || !defined('BUNNYCDN_SIGNING_KEY')) {
            return '';
        }

        $expires = time() + $ttl;
        $path    = '/' . ltrim($path, '/');
        $hash    = base64_encode(hash_hmac('sha256', BUNNYCDN_SIGNING_KEY . $path . $expires, BUNNYCDN_SIGNING_KEY, true));
        $token   = strtr($hash, '+/', '-_');
        $token   = rtrim($token, '=');

        return sprintf(
            'https://%s%s?token=%s&expires=%d',
            BUNNYCDN_PULL_ZONE,
            $path,
            $token,
            $expires
        );
    }

    private function ttl(): int
    {
        return (int) (defined('BUNNYCDN_TOKEN_TTL') ? BUNNYCDN_TOKEN_TTL : 600);
    }

    private function recipe_is_premium(int $post_id): bool
    {
        return (bool) get_post_meta($post_id, '_rmp_is_premium', true);
    }

    private function user_has_active_subscription(int $user_id): bool
    {
        if (!function_exists('wcs_get_users_subscriptions')) {
            return false;
        }
        foreach (wcs_get_users_subscriptions($user_id) as $sub) {
            if ($sub->has_status(['active', 'pending-cancel'])) {
                return true;
            }
        }
        return false;
    }
}
