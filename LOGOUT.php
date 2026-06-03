<?php
session_start(); //START OR RESUME SESSION
session_unset(); //UNSET ALL SESSION VARIABLES
session_destroy(); //DESTROY THE SESSION

header("location: LOGIN.php"); //REDIRECT TO LOGIN PAGE
exit(); //STOPS SCRIPT EXECUTION IMMEDIATELY
?>