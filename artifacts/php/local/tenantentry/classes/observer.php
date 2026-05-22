<?php
namespace local_tenantentry;

defined('MOODLE_INTERNAL') || die();

use local_tenantentry\local\logout_redirect;

final class observer {
    public static function user_loggedout(\core\event\user_loggedout $event): void {
        logout_redirect::apply_redirect();
    }
}
