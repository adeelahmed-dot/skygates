<?php
session_start();
session_unset();
session_destroy();
header("Location:http://localhost/airportResevationSystem/user/login.php?x=successfully-logout");
//exit();
