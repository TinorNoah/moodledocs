<?php
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/authlib.php');

/**
 * Auth plugin used only for post-logout redirect to tenant public entry URLs.
 */
class auth_plugin_tenantlogout extends auth_plugin_base {
    public function __construct() {
        $this->authtype = 'tenantlogout';
        $this->config = get_config('auth_tenantlogout');
    }

    public function user_login($username, $password) {
        return false;
    }

    public function is_internal() {
        return true;
    }

    public function can_change_password() {
        return false;
    }

    public function prevent_local_passwords() {
        return true;
    }

    /**
     * Redirect guests to the tenant public page after logout.
     */
    public function logoutpage_hook() {
        global $redirect, $CFG, $USER;

        if (!get_config('local_tenantentry', 'logoutredirect')) {
            return;
        }
        if (!function_exists('mutenancy_is_active') || !mutenancy_is_active()) {
            return;
        }

        require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');

        $tenantid = \tool_mutenancy\local\tenancy::get_current_tenantid();
        if (!$tenantid) {
            $tenantid = \tool_mutenancy\local\tenancy::get_user_tenantid((int)$USER->id);
        }
        if (!$tenantid) {
            return;
        }

        $tenant = \tool_mutenancy\local\tenant::fetch((int)$tenantid);
        if (!$tenant || $tenant->archived || $tenant->idnumber === '') {
            return;
        }

        $idnumber = clean_param($tenant->idnumber, PARAM_ALPHANUM);
        if ($idnumber === '') {
            return;
        }

        $redirect = rtrim($CFG->wwwroot, '/') . '/' . $idnumber . '/';
    }
}
