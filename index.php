<?php
require_once 'config.php';
if (!logged_in()) redirect('login.php');
redirect('dashboard.php');
