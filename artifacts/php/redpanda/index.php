<?php
require(__DIR__ . '/../config.php');

require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');
require_once($CFG->dirroot . '/admin/tool/muhome/lib.php');
require_once($CFG->dirroot . '/admin/tool/mutenancy/classes/local/appearance.php');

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

// Guests: custom landing at /redpanda/ (muhome HTML blocks do not render for guests in category context).
require(__DIR__ . '/guest_landing.php');

$catcontext = context_coursecat::instance($tenant->categoryid);
$PAGE->set_context($catcontext);
$PAGE->set_url(new moodle_url('/redpanda/'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(format_string($tenant->sitefullname ?? $tenant->name));
$PAGE->set_heading(format_string($tenant->sitefullname ?? $tenant->name));
$PAGE->add_body_class('redpanda-guest-landing');

$sitename = $tenant->sitefullname ?? $tenant->name;
$logourl = \tool_mutenancy\local\appearance::get_logo_url(280, 80, (int)$tenant->id);
$signinurl = (new moodle_url('/redpanda/login/'))->out(false);

echo $OUTPUT->header();
echo '<div class="container-lg pb-4">';
redpanda_render_guest_landing($tenant, $signinurl, $logourl ? $logourl->out(false) : null, $sitename);
echo '</div>';
echo $OUTPUT->footer();
