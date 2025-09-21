<?php

if (isset($_SESSION['log'])) {
    # code...
} else {
    header('Location:login.php');
}