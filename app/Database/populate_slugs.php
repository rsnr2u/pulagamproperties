<?php

require 'public/index.php';

$db = \Config\Database::connect();

foreach (['property_types', 'cities', 'approval_types'] as $table) {
    $rows = $db->table($table)->where('slug IS NULL')->orWhere('slug', '')->get()->getResultArray();
    foreach ($rows as $row) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $row['name'])));
        $db->table($table)->where('id', $row['id'])->update(['slug' => $slug]);
        echo "Updated $table ID {$row['id']} to slug $slug\n";
    }
}

echo "Slug population complete.\n";
