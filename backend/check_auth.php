<?php
session_start();

echo "Session ID: " . session_id() . "<br>";

if (isset($_SESSION['user_id'])) {
    echo "Logged in as user ID: " . $_SESSION['user_id'];
} else {
    echo "Not logged in";
}
?>