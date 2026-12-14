<?php
require_once 'koneksi.php';
session_start();
session_unset();
session_destroy();
header("Location: auth.php");
exit;
