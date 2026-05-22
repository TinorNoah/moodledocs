<?php
require(__DIR__ . '/../config.php');

require_once($CFG->dirroot . '/admin/tool/mutenancy/lib.php');

$tenant = \tool_mutenancy\local\tenant::fetch_by_idnumber('redpanda');
if (!$tenant || $tenant->archived) {
    throw new moodle_exception('invalidtenant', 'error');
}

if (\tool_mutenancy\local\tenancy::is_active()) {
    \tool_mutenancy\local\tenancy::switch((int)$tenant->id);
}

$homepage = $DB->get_record('tool_muhome_page', ['name' => 'Redpanda Home'], 'id', IGNORE_MISSING);

if (isloggedin() && !isguestuser()) {
    $pageid = $homepage ? (int)$homepage->id : 0;
    redirect(new moodle_url('/admin/tool/muhome/', $pageid ? ['pageid' => $pageid] : []));
}

$loginurl = \tool_mutenancy\local\tenant::get_login_url((int)$tenant->id);
$signinurl = (new moodle_url('/redpanda/login/'))->out(false);
$sitename = format_string($tenant->sitefullname ?? $tenant->name);
$logourl = \tool_mutenancy\local\appearance::get_logo_url(200, 60, (int)$tenant->id);
$logohtml = $logourl ? '<img src="' . $logourl->out(false) . '" alt="" style="max-height:56px;margin-bottom:1rem;" />' : '';

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/redpanda/');
$PAGE->set_pagelayout('base');
$PAGE->set_title($sitename);
$PAGE->set_heading('');
$PAGE->add_body_class('redpanda-landing-page');

echo $OUTPUT->header();
echo '<div style="max-width:760px;margin:0 auto;padding:2.5rem 1.25rem;text-align:center;">';
echo $logohtml;
echo '<h1 style="color:#E65235;font-size:2.1rem;margin:0 0 0.75rem;">' . $sitename . '</h1>';
echo '<p style="font-size:1.15rem;color:#444;margin-bottom:2rem;">Your dedicated space for courses, certifications, and team training.</p>';
echo '<p style="margin-bottom:2.5rem;"><a class="btn btn-primary" style="background:#E65235;border-color:#E65235;padding:0.65rem 2.2rem;font-size:1.05rem;" href="' . s($signinurl) . '">Sign in to Redpanda</a></p>';
echo '<div style="text-align:left;background:#f8f9fa;border-radius:10px;padding:1.5rem 1.75rem;">';
echo '<p style="margin:0 0 0.75rem;font-weight:600;">What you can do here</p>';
echo '<ul style="margin:0;padding-left:1.25rem;color:#333;line-height:1.6;">';
echo '<li>Access Redpanda-only courses and programs</li>';
echo '<li>Track progress and certifications</li>';
echo '<li>Work in an isolated environment separate from other organisations</li>';
echo '</ul></div>';
echo '<p style="margin-top:1.75rem;font-size:0.9rem;color:#666;">Bookmark this page — it is your organisation\'s private entry point.</p>';
echo '</div>';
echo $OUTPUT->footer();
