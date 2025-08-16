<?php
session_start();
session_unset();
session_destroy();
header("Location: login-donor.html");
exit();
?>