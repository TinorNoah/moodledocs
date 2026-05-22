<?php
require(__DIR__ . '/../config.php');

require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');
require_once($CFG->dirroot . '/admin/tool/muhome/lib.php');

$tenant = \tool_mutenancy\local\tenant::fetch_by_idnumber('redpanda');
if (!$tenant || $tenant->archived) {
    throw new moodle_exception('invalidtenant', 'error');
}

\tool_mutenancy\local\tenancy::switch((int)$tenant->id);
\tool_mutenancy\local\tenancy::force_current_tenantid((int)$tenant->id);

$page = $DB->get_record('tool_muhome_page', ['name' => 'Redpanda Home'], 'id', IGNORE_MISSING);
if (!$page) {
    $page = $DB->get_record('tool_muhome_page', ['name' => 'Redpanda Landing'], 'id', IGNORE_MISSING);
}
if (!$page) {
    throw new moodle_exception('generalexceptionmessage', 'error', '', 'Redpanda home page not found in tool_muhome');
}

$muhomeurl = new moodle_url('/admin/tool/muhome/', ['pageid' => (int)$page->id]);

if (isloggedin() && !isguestuser()) {
    redirect($muhomeurl);
}

// Guests: render muhome in this request so tenant context is not lost on redirect.
$_GET['pageid'] = (int)$page->id;
$_REQUEST['pageid'] = (int)$page->id;

$muhomedir = realpath($CFG->dirroot . '/admin/tool/muhome');
if (!$muhomedir || !is_dir($muhomedir)) {
    throw new moodle_exception('generalexceptionmessage', 'error', '', 'Muhome directory not found');
}
chdir($muhomedir);
require($muhomedir . '/index.php');
