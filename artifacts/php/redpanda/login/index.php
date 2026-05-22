<?php
// Redpanda tenant login at /redpanda/login/
require(__DIR__ . '/../../config.php');

require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');

$tenant = \tool_mutenancy\local\tenant::fetch_by_idnumber('redpanda');
if (!$tenant || $tenant->archived) {
    throw new moodle_exception('invalidtenant', 'error');
}

\tool_mutenancy\local\tenancy::switch((int)$tenant->id);

$homepage = $DB->get_record('tool_muhome_page', ['name' => 'Redpanda Home'], 'id', IGNORE_MISSING);
$defaultwantsurl = $homepage
    ? (new moodle_url('/admin/tool/muhome/', ['pageid' => (int)$homepage->id]))->out(false)
    : (new moodle_url('/admin/tool/muhome/'))->out(false);

if (isloggedin() && !isguestuser()) {
    redirect(new moodle_url($defaultwantsurl));
}

$_GET['tenant'] = 'redpanda';
$_REQUEST['tenant'] = 'redpanda';

if (empty(optional_param('wantsurl', '', PARAM_LOCALURL))) {
    $_GET['wantsurl'] = $defaultwantsurl;
    $_REQUEST['wantsurl'] = $defaultwantsurl;
}

// Dedicated tenant login: do not show MuTMS tenant/course selector.
$CFG->tool_mutenancy_hide_login_selector = true;

$logindir = realpath(__DIR__ . '/../../login');
if (!$logindir || !is_dir($logindir)) {
    throw new moodle_exception('generalexceptionmessage', 'error', '', 'Login directory not found');
}
chdir($logindir);
require($logindir . '/index.php');
