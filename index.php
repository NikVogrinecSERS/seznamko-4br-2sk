<?php

require_once __DIR__ . '/includes/auth.php';
redirect(current_user_id() !== null ? 'groups.php' : 'login.php');
