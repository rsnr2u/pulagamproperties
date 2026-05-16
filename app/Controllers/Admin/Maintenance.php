<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Maintenance extends BaseController
{
    public function forceFixDbWebp()
    {
        $db = \Config\Database::connect();
        $uploadsPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR;
        
        $tables = [
            'media'                => ['file_path'],
            'projects'             => ['featured_image', 'brochure', 'project_layout', 'homepage_banner', 'og_image'],
            'project_images'       => ['image'],
            'blog_posts'           => ['featured_image', 'image'],
            'latest_updates'       => ['featured_image'],
            'latest_update_images' => ['image_path'],
            'home_banners'         => ['image'],
            'settings'             => ['value']
        ];

        $dbUpdates = 0;

        foreach ($tables as $table => $columns) {
            foreach ($columns as $column) {
                $builder = $db->table($table);
                $rows = $builder->get()->getResultArray();
                
                foreach ($rows as $row) {
                    $oldValue = $row[$column];
                    if ($oldValue && preg_match('/\.(jpg|jpeg|png)$/i', $oldValue)) {
                        $newValue = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $oldValue);
                        
                        // Search for the .webp file in any subfolder of uploads
                        if ($this->findFileRecursive($uploadsPath, $newValue)) {
                            $updateBuilder = $db->table($table);
                            
                            $where = [];
                            if (isset($row['id'])) {
                                $where['id'] = $row['id'];
                            } else if (isset($row['key'])) {
                                $where['key'] = $row['key'];
                            } else {
                                $where[$column] = $oldValue;
                            }
                            
                            $updateBuilder->where($where)->update([$column => $newValue]);
                            $dbUpdates += $db->affectedRows();
                        }
                    }
                }
            }
        }

        return "DB Sync Complete!<br>Records Updated: $dbUpdates";
    }

    private function findFileRecursive($dir, $filename) {
        if (!is_dir($dir)) return false;
        
        $it = new \RecursiveDirectoryIterator($dir);
        foreach (new \RecursiveIteratorIterator($it) as $file) {
            if ($file->isFile() && $file->getFilename() === $filename) {
                return true;
            }
        }
        return false;
    }

    public function convertExistingToWebp()
    {
        // ... (This can also be updated to be recursive if needed)
    }
}
