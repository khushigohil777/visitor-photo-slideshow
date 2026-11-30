<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['visitor_id']);
set_flash('success', 'You have switched visitor sessions.');
redirect('visitor/register.php');