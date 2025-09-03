<?php

require_once dirname(__FILE__) . '/../vendor/autoload.php';

use Todo\User;

$user = new User();
echo $user->getData();