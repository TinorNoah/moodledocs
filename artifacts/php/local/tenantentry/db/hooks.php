<?php
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core\hook\after_config::class,
        'callback' => [\local_tenantentry\callback\after_config::class, 'reset_main_site_tenant'],
        'priority' => 999999,
    ],
];
