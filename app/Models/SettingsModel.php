<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['setting_key', 'setting_value', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = ''; // No created_at column
    protected $updatedField  = 'updated_at';

    /**
     * Get all settings as an associative array: [key => value]
     */
    public function getSettings(): array
    {
        $settings = $this->findAll();
        $formatted = [];
        
        foreach ($settings as $row) {
            $formatted[$row['setting_key']] = $row['setting_value'];
        }
        
        return $formatted;
    }

    /**
     * Update or Insert a single setting key-value pair.
     */
    public function setSetting(string $key, $value): bool
    {
        $existing = $this->where('setting_key', $key)->first();
        
        if ($existing) {
            return $this->update($existing['id'], ['setting_value' => $value]);
        }
        
        return $this->insert([
            'setting_key'   => $key,
            'setting_value' => $value
        ]);
    }
}
