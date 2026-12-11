<?php
/*
	MODULE Migration: 052425092643
	- get_option() keys
	- update_option() keys
	- get_transient() keys
	- integration: 052125092856
	
	- custom notice conditions to be revised/removed:
 	- 	'image_url'     => $tmip_plugin_dir_url
     	'min_fe_req'  	=> 0,	// Require at least X site front end requests to show notice
      	'min_trk_loads' => 500,	// Require at least X TMIP tracker code site front end requests to show notice
*/
defined('ABSPATH') || exit;
class TMIPSystemNotices {
    private $notices;
    private $current_notice_key;
    private $settings;
    private $debug_usr_notices = 0;
    private static $view_count_incremented = false;
	
    public function __construct() {
		global $tmip_plugin_dir_url;

		$this->settings = get_option(tmip_user_notice_views, [
			'days_after' => 0,
			'min_fe_req' => 0,
			'min_trk_loads' => 0,
			'probability' => 0,
			'snooze_days' => 0
		]);

		// Load notices from notices.php
		$file_notices = include(tmip_plugin_path . 'includes/notices.php');

		// Get saved notices with view counts
		$saved_notices = get_option(tmip_user_notice_views, []);
		if (!is_array($saved_notices)) $saved_notices=array();

		// Merge file notices with saved data, preserving view counts and first_view
		$this->notices = $file_notices;
		foreach ($saved_notices as $key => $saved_notice) {
			if (isset($this->notices[$key])) {
				if (isset($saved_notice['views'])) {
					$this->notices[$key]['views'] = $saved_notice['views'];
				}
				if (isset($saved_notice['first_view'])) {
                    $this->notices[$key]['first_view'] = $saved_notice['first_view'];
                }
                if (isset($saved_notice['last_view'])) {
                    $this->notices[$key]['last_view'] = $saved_notice['last_view'];
                }
			}
		}
		
		$this->debug_usr_notices = ($tmip_notices_debug ?? 0);

		add_action('admin_notices', [$this, 'maybe_show_notice']);
		add_action('wp_ajax_tmip_dismiss_notice', [$this, 'handle_dismissal']);
	}

	public function maybe_show_notice() {
        // Don't show if user is not admin
        if (!tmip_user_executed or !current_user_can('manage_options')) {
            return;
        }
		// Don't show notices if plugin was just upgraded
		if (isset($_GET['action']) && $_GET['action'] === 'upgrade-plugin' ||  // Plugin upgrade via WordPress
			isset($_GET['action']) && $_GET['action'] === 'upload-plugin' ||   // Plugin upload
			isset($_GET['updated']) ||                                         // Plugin was just updated
			isset($_GET['activated']) ||                                       // Plugin was just activated
			(isset($_GET['action']) && $_GET['action'] === 'activate-plugin')  // Plugin activation in progress
		) {
			return; // Don't show notices during plugin upgrade/upload screens
		}
        
        // Only count views on actual user requests (not WordPress preloads)
        if (defined('DOING_AJAX') || defined('DOING_CRON') || 
            (defined('WP_INSTALLING') && WP_INSTALLING) || 
            (function_exists('wp_doing_ajax') && wp_doing_ajax())) {
            return;
        }

        // Only render on the site dashboard or an explicit TraceMyIP admin page.
        if (self::$view_count_incremented || !$this->is_notice_screen()) return;

        // Check if we should show a notice
        $notice_to_show = $this->get_notice_to_show();
        if (!$notice_to_show) {
            return;
        }

        $this->current_notice_key = $notice_to_show['key'];
        
        // Now safely increment
        $this->notices[$this->current_notice_key]['views'] = $this->get_notice_views($this->current_notice_key) + 1;
        
        // Set first view time if not set
        if (!isset($this->notices[$this->current_notice_key]['first_view'])) {
            $this->notices[$this->current_notice_key]['first_view'] = time();
        }
        $this->notices[$this->current_notice_key]['last_view'] = time();
        $saved = get_option(tmip_user_notice_views, array());
        if (!is_array($saved)) $saved = array();
        $key = $this->current_notice_key;
        if (!isset($saved[$key]) || !is_array($saved[$key])) $saved[$key] = array();
        foreach (array('views', 'first_view', 'last_view') as $field) {
            $saved[$key][$field] = $this->notices[$key][$field];
        }
        update_option(tmip_user_notice_views, $saved);
        self::$view_count_incremented = true;
        $this->display_notice();
    }
	
	
	
	private function get_notice_date_format($unix) {
		if ($unix) return date("m-d-Y H:i:s",$unix);
	}

    private function is_notice_screen($setup_only = false) {
        $screen = get_current_screen();
        if (!$screen || is_network_admin() || is_user_admin()) return false;
        $page = isset($_GET['page']) && is_string($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
        if ($setup_only) return $page === 'tmip_lnk_wp_settings' && substr($screen->id, -strlen('_page_tmip_lnk_wp_settings')) === '_page_tmip_lnk_wp_settings';
        if ($screen->id === 'dashboard') return true;
        return in_array($page, array('tmip_local_stats', 'tmip_lnk_wp_settings'), true) && substr($screen->id, -strlen('_page_' . $page)) === '_page_' . $page;
    }

    private function get_notice_to_show() {
        $now = time();
        $dismissed_notices = get_option(tmip_user_notice_dismissed, []);
        $snoozed_notices = get_transient(tmip_user_notice_snoozed) ?: [];
		
        $notice_arr = (!empty($this->notices)) ? $this->notices : [];
		
        foreach ( $notice_arr as $notice_key_name => $notice) {
			
			$tr_action=array();
            if (!empty($notice['setup_screen_only']) && !$this->is_notice_screen(true)) continue;
            if (!empty($notice['interval_days']) && !empty($notice['last_view']) && $now < (int)$notice['last_view'] + $notice['interval_days'] * DAY_IN_SECONDS) continue;
			
            // Check if option is set, not or equals
            if (isset($notice['if_option_is'])) {
				$if_option_is=(isset($notice[$a='if_option_is'])) ? $notice[$a] : array();
				
				$_option_name=	(isset($if_option_is[$a=0])) ? $if_option_is[$a] : NULL;
				$_if_value=		(isset($if_option_is[$a=1])) ? $if_option_is[$a] : NULL;
				$_option_value=	(!empty(get_option($a=$_option_name))) ? get_option($a) : NULL;

				if ($_if_value=='option_is_set' and $_option_value!==NULL) {
				} elseif ($_if_value=='option_not_set' and empty($_option_value)) {
				} elseif ($_option_value==$_if_value) {
				} else {
                	$tr_action[]='No match for [if_option_is='.$_if_value.'] > get_option('.$_option_name.')';
				}
            }
			
            // Skip if permanently dismissed
            if (isset($dismissed_notices[$notice_key_name])) {
                $tr_action[]='Skip if permanently dismissed: ';
            }

            // Skip if snoozed
            if (!empty($notice['snooze_days']) and isset($snoozed_notices[$notice_key_name]) && $snoozed_notices[$notice_key_name] > $now) {
                $tr_action[]='Skip if snoozed: '.$this->get_notice_date_format($snoozed_notices[$notice_key_name]);
            }

            // Check views limit
            $views = $this->get_notice_views($notice_key_name);
            if (isset($notice['views_limit']) && $views >= $notice['views_limit']) {
                $tr_action[]='Check views limit: '.$views;
            }

            // Check if expired
            $first_view = $this->get_notice_first_view($notice_key_name);
            if ($first_view && isset($notice['expires_after']) && ($first_view + $notice['expires_after']) < $now) {
                $tr_action[]='Check if expired: '.($notice['expires_after']) .' seconds after first view: ' . $this->get_notice_date_format($first_view);
            }

            // Check start date
            if (isset($notice['start_date']) && $notice['start_date'] > $now) {
                $tr_action[]='Starting on: '.$this->get_notice_date_format($notice['start_date']);
            }

            // Check end date
            if (isset($notice['end_date']) && $notice['end_date'] < $now) {
                $tr_action[]='Expired per end date: '.$this->get_notice_date_format($notice['end_date']);
            }

            // Check probability
            if (isset($notice['probability']) && ($pRhalt=rand(1, 100)) > $notice['probability']) {
                $tr_action[]='Probability halt: '.$pRhalt.'>'.$notice['probability'].'';
            }

            // Check installation date
            $days_after = isset($notice['days_after']) ? $notice['days_after'] : $this->settings['days_after'];
			$install_date = get_option(tmip_user_notice_install_date); // If not present, plugin was installed before user notices implementation
            if ($days_after > 0) {
                $required_date = strtotime('-'.$days_after.' days');
                if (empty($install_date) || $install_date > $required_date) {
                    $tr_action[]='Show '.$days_after.' day(s) after installation date: '.$this->get_notice_date_format($install_date);
                }
            }

            $min_fe_req = (int)($notice['min_fe_req'] ?? 0);
            $min_trk_loads = (int)($notice['min_trk_loads'] ?? 0);
            $local_ok = $min_fe_req <= 0 || $this->has_min_unfiltered_stats_view_req($min_fe_req);
            $hosted_ok = $min_trk_loads <= 0 || $this->has_min_tracker_loads($min_trk_loads);
            if (!empty($notice['either_activity']) ? (!$local_ok && !$hosted_ok) : (!$local_ok || !$hosted_ok)) {
                $tr_action[] = 'Minimum activity not reached';
            }

			// Debug action preview
			if (!empty($this->debug_usr_notices)) {
				$debugArr=array();
				if (!empty($tr_action)) {
					if ($this->debug_usr_notices==1) $debugArr=$tr_action;
				} elseif (!empty($notice)) {
					if ($this->debug_usr_notices==2) $debugArr=$notice;
				}
				$debug_print=array_merge(array('notice_key_name'=>$notice_key_name),$debugArr);
				$debug_print=array_merge($debug_print,array(
					'curr_notice_install_date'=>$this->get_notice_date_format($install_date),
					'curr_front_end_requests'=>$this->has_min_unfiltered_stats_view_req(0,1),
					'curr_tracker_code_loads'=>$this->has_min_tracker_loads(0,1),
					'curr_notice_vdate_time'=>$this->get_notice_date_format(time()),
					'curr_notice_first_view'=>$this->get_notice_date_format($first_view),
					'curr_notice_views'=>$views
				));
				if (!empty($debugArr)) 	tmip_show_array_notice($debug_print);
			}
			if (!empty($tr_action)) continue;
				
            return ['key' => $notice_key_name, 'notice' => $notice];
        }

        return false;
    }

    private function get_notice_views($key) {
        return isset($this->notices[$key]['views']) ? $this->notices[$key]['views'] : 0;
    }

    private function get_notice_first_view($key) {
        return isset($this->notices[$key]['first_view']) ? $this->notices[$key]['first_view'] : 0;
    }
	
	// Lifetime UnFiltered Stats views logged
    private function has_min_unfiltered_stats_view_req($min_count,$output_count=0) {
		$tmip_lc_total_logged_views_const='tmip_lc_total_logged_views';
		$count_now = (int)get_option($tmip_lc_total_logged_views_const); 
		if ($output_count) return $count_now;
        return $count_now >= $min_count;
    }
	// Visitor tracker code requests
    private function has_min_tracker_loads($min_count,$output_count=0) {
        $count_now = (int)get_option(tmip_pag_trk_ploads_curr_opt);
 		if ($output_count) return $count_now;
		return $count_now >= $min_count;
    }

	public function display_notice() {
        if (!isset($this->current_notice_key)) {
            return;
        }

        $notice = $this->notices[$this->current_notice_key];
		
        ?>
        <div class="notice notice-info tmip-notice-<?php echo esc_attr($this->current_notice_key); ?>" style="padding:12px; display:flex; align-items:flex-start; gap:12px;">
            <?php if (!empty($notice['image_url'])) : ?>
                <img src="<?php echo esc_url($notice['image_url']); ?>" width="48" height="48" alt="" style="margin-top:4px; flex-shrink:0;">
            <?php endif; ?>
            <div style="min-width:0;">
                <?php echo wp_kses_post($notice['message']); ?>
                <p style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                    <a href="<?php echo esc_url($notice['action_url']); ?>" target="<?php echo !empty($notice['action_popup']) ? '_blank' : '_self'; ?>" rel="noopener noreferrer" class="button button-primary"><?php echo esc_html($notice['action_text']); ?></a>
                    <button type="button" class="button tmip-notice-dismiss" data-dismiss="snooze"><?php echo esc_html($notice['snooze_text']); ?></button>
                    <button type="button" class="button-link tmip-notice-dismiss" data-dismiss="forever"><?php echo esc_html($notice['dismiss_text']); ?></button>
                </p>
                <p class="tmip-notice-error" role="alert" hidden></p>
            </div>
        </div>
        <script>
        (function() {
            var notice = document.querySelector(<?php echo wp_json_encode('.tmip-notice-' . $this->current_notice_key); ?>);
            if (!notice) return;
            var buttons = notice.querySelectorAll('.tmip-notice-dismiss');
            Array.prototype.forEach.call(buttons, function(button) {
                button.addEventListener('click', function() {
                    Array.prototype.forEach.call(buttons, function(b) { b.disabled = true; });
                    var request = new XMLHttpRequest();
                    request.open('POST', <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>);
                    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    function fail() {
                        Array.prototype.forEach.call(buttons, function(b) { b.disabled = false; });
                        var error = notice.querySelector('.tmip-notice-error');
                        error.textContent = <?php echo wp_json_encode(__('Could not save your preference. Please try again.', 'tracemyip-local-stats')); ?>;
                        error.hidden = false;
                    }
                    request.onload = function() {
                        try {
                            if (request.status >= 200 && request.status < 300 && JSON.parse(request.responseText).success) {
                                notice.parentNode.removeChild(notice);
                            } else { fail(); }
                        } catch (e) { fail(); }
                    };
                    request.onerror = fail;
                    request.ontimeout = fail;
                    request.timeout = 15000;
                    request.send('action=tmip_dismiss_notice&dismiss=' + encodeURIComponent(button.getAttribute('data-dismiss')) + '&notice_key=' + encodeURIComponent(<?php echo wp_json_encode($this->current_notice_key); ?>) + '&_wpnonce=' + encodeURIComponent(<?php echo wp_json_encode(wp_create_nonce('tmip-notice-nonce')); ?>));
                });
            });
        })();
        </script>
        <?php
    }

    public function handle_dismissal() {
        check_ajax_referer('tmip-notice-nonce', '_wpnonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Permission denied', 'tracemyip-visitor-analytics-ip-tracking-control'), 403);
        }

        $action = isset($_POST['dismiss']) && is_string($_POST['dismiss']) ? sanitize_key(wp_unslash($_POST['dismiss'])) : '';
        $notice_key = isset($_POST['notice_key']) && is_string($_POST['notice_key']) ? sanitize_key(wp_unslash($_POST['notice_key'])) : '';

        if (empty($notice_key) || !isset($this->notices[$notice_key])) {
            wp_send_json_error(__('Invalid notice', 'tracemyip-visitor-analytics-ip-tracking-control'), 400);
        }

        $snooze_days = isset($this->notices[$notice_key]['snooze_days']) ? 
                      $this->notices[$notice_key]['snooze_days'] : 
                      $this->settings['snooze_days'];

        switch ($action) {
            case 'forever':
                $dismissed = get_option(tmip_user_notice_dismissed) ?: [];
                $dismissed[$notice_key] = time();
                update_option(tmip_user_notice_dismissed, $dismissed);
                wp_send_json_success();
                break;
                
            case 'snooze':
                $days = absint($snooze_days);
                $snoozed = get_transient(tmip_user_notice_snoozed) ?: [];
                $snoozed[$notice_key] = max((int)($snoozed[$notice_key] ?? 0), time() + ($days * DAY_IN_SECONDS));
                set_transient(tmip_user_notice_snoozed, $snoozed, max(1, max($snoozed) - time()));
                wp_send_json_success();
                break;
                
            default:
                wp_send_json_error(__('Invalid action', 'tracemyip-visitor-analytics-ip-tracking-control'), 400);
        }
    }
}