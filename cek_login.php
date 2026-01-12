<?php
session_start();

echo (isset($_SESSION['login']) && $_SESSION['login'] === true)
     ? 'login'
     : 'guest';
