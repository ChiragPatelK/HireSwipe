<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
tp_redirect_for_user(tp_require_auth());
