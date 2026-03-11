<?php

session_start();
session_unset();
session_destroy();

header("location: Signup.php?error=deconnexion");



