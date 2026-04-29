<?php
namespace RMP;

if (!defined('ABSPATH')) {
    exit;
}

class Recipe_PDF
{
    public function register(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
        add_action('wp_footer', [$this, 'render_export_button']);
    }

    public function enqueue(): void
    {
        if (!is_singular(Recipe_CPT::POST_TYPE) || !is_user_logged_in()) {
            return;
        }

        wp_enqueue_script(
            'html2pdf',
            'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js',
            [],
            '0.10.2',
            true
        );

        wp_enqueue_script(
            'rmp-pdf-export',
            RMP_PLUGIN_URL . 'assets/js/pdf-export.js',
            ['html2pdf'],
            RMP_VERSION,
            true
        );

        wp_localize_script('rmp-pdf-export', 'RMP_PDF', [
            'recipe_id'    => get_the_ID(),
            'site_name'    => get_bloginfo('name'),
            'subscriber'   => wp_get_current_user()->display_name,
        ]);
    }

    public function render_export_button(): void
    {
        if (!is_singular(Recipe_CPT::POST_TYPE) || !is_user_logged_in()) {
            return;
        }
        echo '<button type="button" class="rmp-pdf-export" id="rmp-pdf-export">Save as PDF</button>';
    }
}
