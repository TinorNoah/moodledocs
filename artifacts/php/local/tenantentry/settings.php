<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_tenantentry',
        get_string('pluginname', 'local_tenantentry')
    );

    $settings->add(new admin_setting_configcheckbox(
        'local_tenantentry/logoutredirect',
        get_string('logoutredirect', 'local_tenantentry'),
        get_string('logoutredirect_desc', 'local_tenantentry'),
        1
    ));

    $ADMIN->add('localplugins', $settings);
}
