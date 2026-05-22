<?php
namespace local_tenantentry\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Remember active tenant during logout and set post-logout redirect.
 */
final class logout_redirect {
    /** @var int|null */
    private static $pendingtenantid = null;

    public static function capture_current_tenant(): void {
        global $USER;

        if (!function_exists('mutenancy_is_active') || !mutenancy_is_active()) {
            return;
        }
        if (!isloggedin() || isguestuser()) {
            return;
        }

        global $CFG;
        require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');

        $tenantid = \tool_mutenancy\local\tenancy::get_current_tenantid();
        if (!$tenantid) {
            $tenantid = \tool_mutenancy\local\tenancy::get_user_tenantid((int)$USER->id);
        }
        self::$pendingtenantid = $tenantid ? (int)$tenantid : null;
    }

    public static function apply_redirect(): void {
        global $redirect, $CFG;

        $tenantid = self::$pendingtenantid;
        self::$pendingtenantid = null;

        if (!$tenantid || !get_config('local_tenantentry', 'logoutredirect')) {
            return;
        }

        global $CFG;
        require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');

        $tenant = \tool_mutenancy\local\tenant::fetch($tenantid);
        if (!$tenant || $tenant->archived || $tenant->idnumber === '') {
            return;
        }

        $idnumber = clean_param($tenant->idnumber, PARAM_ALPHANUM);
        if ($idnumber === '') {
            return;
        }

        $GLOBALS['redirect'] = rtrim($CFG->wwwroot, '/') . '/' . $idnumber . '/';
    }
}
