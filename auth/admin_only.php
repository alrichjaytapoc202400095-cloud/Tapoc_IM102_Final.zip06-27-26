<?php
require_once __DIR__ . "/admin.php";
if (!isAdmin()) {
    echo "<h2>ACCESS DENIED</h2><p>Only Admin allowed.</p>";
    exit();
}