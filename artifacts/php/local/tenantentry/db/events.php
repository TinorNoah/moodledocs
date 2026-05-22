<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => \core\event\user_loggedout::class,
        'callback' => [\local_tenantentry\observer::class, 'user_loggedout'],
    ],
];
