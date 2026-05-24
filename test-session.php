<?php
session_name("SMARTGRAM_SESSION");
session_start();

if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 1;
} else {
    $_SESSION['counter']++;
}

echo "<h2>Session Test</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Counter: " . $_SESSION['counter'] . "<br>";
echo "<pre>";
print_r($_SESSION);