<?php
defined('ABSPATH') || exit;
global $tmip_notices_debug;
$tmip_notices_debug = 0;

return array(
    'visitor_tracker_setup_reminder' => array(
        'message' => '<h3>Set up advanced visitor tracking</h3><p>UnFiltered Stats works without an account. Connect a TraceMyIP.org Visitor Tracker if you need individual visitor history, email alerts or access controls.</p>',
        'image_url' => $tmip_plugin_dir_url . 'images/tmip_logo_60x60_sq.png',
        'action_url' => admin_url('admin.php?page=tmip_lnk_wp_settings'),
        'action_text' => __('Configure now', 'tracemyip-local-stats'),
        'dismiss_text' => __("Don't ask again", 'tracemyip-local-stats'),
        'snooze_text' => __('Remind me later', 'tracemyip-local-stats'),
        'action_popup' => 0,
        'if_option_is' => array(tmip_visit_tracker_opt, 'option_not_set'),
        'setup_screen_only' => true,
        'views_limit' => 1,
        'expires_after' => 40 * DAY_IN_SECONDS,
        'days_after' => 0,
        'min_fe_req' => 0,
        'min_trk_loads' => 0,
        'probability' => 100,
        'snooze_days' => 30,
        'interval_days' => 30,
    ),
    'plugin_review_prompt' => array(
        'message' => '<h3>' . esc_html__('Have you found TraceMyIP useful?', 'tracemyip-local-stats') . '</h3><p>' . esc_html__('If TraceMyIP has helped you understand your website traffic, please consider sharing your experience on WordPress.org. Your feedback helps us improve the plugin and lets other WordPress users know what to expect.', 'tracemyip-local-stats') . '</p>',
        'image_url' => $tmip_plugin_dir_url . 'images/tmip_logo_60x60_sq.png',
        'action_url' => tmip_wp_plugin_review,
        'action_text' => __('Leave a review', 'tracemyip-local-stats'),
        'dismiss_text' => __("Don't ask again", 'tracemyip-local-stats'),
        'snooze_text' => __('Remind me later', 'tracemyip-local-stats'),
        'action_popup' => 1,
        'views_limit' => 3,
        'days_after' => 30,
        'min_fe_req' => 300,
        'min_trk_loads' => 300,
        'either_activity' => true,
        'probability' => 100,
        'snooze_days' => 30,
        'interval_days' => 30,
    ),
);
