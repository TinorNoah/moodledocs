<?php
namespace local_tenantentry\callback;

defined('MOODLE_INTERNAL') || die();

final class after_config {
    public static function reset_main_site_tenant(\core\hook\after_config $hook): void {
        global $CFG;

        if (!function_exists('mutenancy_is_active') || !mutenancy_is_active()) {
            return;
        }

        $script = $_SERVER['SCRIPT_NAME'] ?? '';

        if (str_ends_with($script, '/logout.php')) {
            \local_tenantentry\local\logout_redirect::capture_current_tenant();
            return;
        }

        // Only the main site front page — not /redpanda/index.php, muhome, login, etc.
        if ($script !== '/index.php') {
            return;
        }

        $tenant = optional_param('tenant', null, PARAM_ALPHANUM);
        if ($tenant !== null) {
            return;
        }

        require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');
        if (\tool_mutenancy\local\tenancy::get_current_tenantid()) {
            \tool_mutenancy\local\tenancy::switch(0);
        }
    }
}
