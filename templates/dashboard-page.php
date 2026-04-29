<?php
/**
 * Subscriber dashboard template. Rendered by Membership_Dashboard::render().
 * Mobile-first; deliberately avoids page-builder shortcodes.
 *
 * Available context: $context['user'], $context['subscriptions'],
 * $context['saved_recipes'], $context['recent_views'].
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="rmp-dashboard">
    <h1>Welcome back, <?php echo esc_html($context['user']->display_name); ?></h1>

    <?php if (!empty($context['subscriptions'])) : ?>
        <section class="rmp-status is-active">
            <strong>Active subscription</strong>
            <p>You have full access to premium recipes and technique videos.</p>
        </section>
    <?php else : ?>
        <section class="rmp-status">
            <strong>No active subscription</strong>
            <p>Free recipes are still yours. Subscribe to unlock the premium catalog.</p>
        </section>
    <?php endif; ?>

    <section class="rmp-section">
        <h2>Saved recipes</h2>
        <?php if (empty($context['saved_recipes'])) : ?>
            <p>You have not saved any recipes yet.</p>
        <?php else : ?>
            <div class="rmp-grid">
                <?php foreach ($context['saved_recipes'] as $recipe) : ?>
                    <article class="rmp-card">
                        <div class="rmp-card-body">
                            <h3><a href="<?php echo esc_url(get_permalink($recipe)); ?>"><?php echo esc_html(get_the_title($recipe)); ?></a></h3>
                            <p><?php echo esc_html(get_the_excerpt($recipe)); ?></p>
                        </div>
                        <div class="rmp-card-actions">
                            <button data-action="watch-video" data-recipe="<?php echo (int) $recipe->ID; ?>">Watch</button>
                            <button data-action="download-pdf" data-recipe="<?php echo (int) $recipe->ID; ?>">PDF</button>
                            <button data-action="toggle-save" data-recipe="<?php echo (int) $recipe->ID; ?>" class="is-saved">Saved</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="rmp-section">
        <h2>Recently viewed</h2>
        <?php if (empty($context['recent_views'])) : ?>
            <p>Nothing yet. Browse the catalog to see your history here.</p>
        <?php else : ?>
            <div class="rmp-grid">
                <?php foreach ($context['recent_views'] as $recipe) : ?>
                    <article class="rmp-card">
                        <div class="rmp-card-body">
                            <h3><a href="<?php echo esc_url(get_permalink($recipe)); ?>"><?php echo esc_html(get_the_title($recipe)); ?></a></h3>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php
get_footer();
