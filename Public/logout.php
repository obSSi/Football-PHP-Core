<?php
session_start();
session_destroy();
header('Location: ../public/?action=login');
exit;
?>