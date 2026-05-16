<?php
$configs = [
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root'],
];

foreach ($configs as $config) {
    echo "Testing {$config['user']}@{$config['host']} with pass '{$config['pass']}'...\n";
    try {
        $mysqli = @new mysqli($config['host'], $config['user'], $config['pass']);
        if (!$mysqli->connect_error) {
            echo "SUCCESS: Host: {$config['host']}, User: {$config['user']}, Pass: '{$config['pass']}'\n";
            $mysqli->close();
            exit(0);
        } else {
            echo "Failed: " . $mysqli->connect_error . "\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
exit(1);
