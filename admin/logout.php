<?php

require 'config/config.php';

logoutsession();
$response = 200;
redirect('../admin.php', 'Log out Success!', $response)

    ?>