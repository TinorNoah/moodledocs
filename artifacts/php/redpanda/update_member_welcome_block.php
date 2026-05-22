<?php
// CLI: update HTML welcome block on Redpanda Home for logged-in users.
define('CLI_SCRIPT', true);
require(__DIR__ . '/../../config.php');

$block = $DB->get_record('block_instances', [
    'pagetypepattern' => 'tool-muhome-index',
    'subpagepattern' => '2',
    'blockname' => 'html',
], '*', IGNORE_MULTIPLE);

if (!$block) {
    mtrace('HTML block not found on page 2');
    exit(1);
}

$signin = (new moodle_url('/redpanda/login/'))->out(false);
$mycourses = (new moodle_url('/my/courses.php'))->out(false);
$dashboard = (new moodle_url('/my/'))->out(false);

$html = <<<HTML
<div class="redpanda-welcome" style="margin-bottom:1.5rem;">
  <div style="background:linear-gradient(90deg,#E65235 0%,#f07a5f 100%);color:#fff;border-radius:12px;padding:1.25rem 1.5rem;margin-bottom:1.25rem;">
    <h2 style="margin:0 0 0.35rem;font-size:1.35rem;font-weight:600;color:#fff;">Welcome back</h2>
    <p style="margin:0;opacity:0.95;font-size:0.98rem;">Pick up where you left off — your courses and timeline are below.</p>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:0.65rem;">
    <a href="{$mycourses}" class="btn btn-primary" style="background:#E65235;border-color:#E65235;">My courses</a>
    <a href="{$dashboard}" class="btn btn-outline-secondary">Dashboard</a>
    <a href="https://learn.datacouch.io/redpanda/" class="btn btn-outline-secondary">Redpanda home</a>
  </div>
</div>
HTML;

$config = new stdClass();
$config->text = $html;
$config->format = FORMAT_HTML;
$config->title = '';

$block->configdata = serialize($config);
$DB->update_record('block_instances', $block);

\cache_helper::purge_by_event('configchanged');
mtrace('Updated HTML block id ' . $block->id);
