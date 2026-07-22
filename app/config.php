<?php
// Database connection parameters
$db_hostname = getenv("DB_HOST") ?: "localhost";
$db_port     = getenv("DB_PORT") ?: 3306;
$db_database = getenv("DB_NAME") ?: "simple_lamp";
$db_username = getenv("DB_USER") ?: "lampuser";
$db_password = getenv("DB_PASSWORD") ?: "StrongPassword123";

// Image upload options
$storage_option = "hd";
$hd_folder  = "uploads";

// Simulate latency, in seconds
$latency = 0;

// Cache configuration
$enable_cache = false;
$cache_server = "dns-or-ip-of-memcached-server";
?>
