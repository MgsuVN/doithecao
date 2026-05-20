<?php
setcookie('token', null, 0, '/');
session_destroy();
header('location: /');