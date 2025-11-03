<?php
session_start();
function is_logged() { return !empty($_SESSION['user_id']); }
function require_login(){ if(!is_logged()){ header('Location: /online-voting/login.php'); exit; } }
