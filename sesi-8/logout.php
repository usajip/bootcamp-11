<?php
require __DIR__ . '/transaction-common.php';
checkPost();
$_SESSION = [];
session_regenerate_id(true);
redirect('index.php');
