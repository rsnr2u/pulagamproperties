<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Media extends BaseController
{
    protected $mediaModel;

    public function __construct()
    {
        $this->mediaModel = new \App\Models\MediaModel();
        helper(['form', 'url', 'filesystem']);
    }

    public function index()
    {
        $activeFolder = $this->request->getGet('folder') ?: 'All';
        
        $query = $this->mediaModel->orderBy('created_at', 'DESC');
        if ($activeFolder !== 'All') {
            $query->where('folder', $activeFolder);
        }

        $data = [
            'title'         => 'Media Library',
            'media'         => $query->findAll(),
            'activeFolder'  => $activeFolder,
            'folders'       => $this->getFoldersList(),
        ];
        return view('admin/media/index', $data);
    }

    private function getFoldersList()
    {
        $db = \Config\Database::connect();
        $folders = $db->table('media_folders')->orderBy('name', 'ASC')->get()->getResultArray();
        return array_column($folders, 'name');
    }

    public function createFolder()
    {
        $name = $this->request->getPost('name');
        $isAjax = $this->request->isAJAX();

        if (empty($name)) {
            if ($isAjax) return $this->response->setJSON(['status' => 'error', 'message' => 'Folder name is required.']);
            return redirect()->back()->with('error', 'Folder name is required.');
        }

        $db = \Config\Database::connect();
        $exists = $db->table('media_folders')->where('name', $name)->get()->getRow();
        
        if (!$exists) {
            $db->table('media_folders')->insert([
                'name' => $name,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            if ($isAjax) return $this->response->setJSON(['status' => 'success', 'message' => 'Folder created.']);
            return redirect()->back()->with('success', 'Folder "' . $name . '" created successfully.');
        }

        if ($isAjax) return $this->response->setJSON(['status' => 'error', 'message' => 'Folder already exists.']);
        return redirect()->back()->with('error', 'Folder already exists.');
    }

    public function upload()
    {
        $files = $this->request->getFiles();
        $folder = $this->request->getPost('folder') ?: 'General';
        
        // Ensure folder exists in media_folders table
        $db = \Config\Database::connect();
        $folderExists = $db->table('media_folders')->where('name', $folder)->get()->getRow();
        if (!$folderExists) {
            $db->table('media_folders')->insert([
                'name' => $folder,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        $uploaded = [];
        $errors = [];

        if ($files && isset($files['images'])) {
            helper('image');
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads/media', $newName);

                    // Convert to WebP
                    $fullPath = FCPATH . 'uploads/media/' . $newName;
                    $webpName = convert_to_webp($fullPath);
                    
                    $finalName = $webpName ?: $newName;
                    $finalPath = FCPATH . 'uploads/media/' . $finalName;

                    $this->mediaModel->save([
                        'file_name' => $file->getClientName(),
                        'file_path' => $finalName,
                        'file_size' => file_exists($finalPath) ? filesize($finalPath) : $file->getSize(),
                        'file_type' => $webpName ? 'image/webp' : $file->getClientMimeType(),
                        'folder'    => $folder,
                    ]);
                    $uploaded[] = $file->getClientName();
                } else {
                    $errors[] = $file->getErrorString();
                }
            }
        }

        if (!empty($errors)) {
            if ($this->request->isAJAX()) return $this->response->setJSON(['status' => 'error', 'message' => implode(', ', $errors)]);
            return redirect()->back()->with('error', implode('<br>', $errors));
        }

        if ($this->request->isAJAX()) return $this->response->setJSON(['status' => 'success', 'message' => count($uploaded) . ' files uploaded.']);
        return redirect()->to('admin/media?folder=' . $folder)->with('success', count($uploaded) . ' images uploaded to ' . $folder . ' successfully.');
    }

    public function delete($id)
    {
        $item = $this->mediaModel->find($id);
        if ($item) {
            $path = FCPATH . 'uploads/media/' . $item['file_path'];
            if (file_exists($path)) {
                @unlink($path);
            }
            $this->mediaModel->delete($id);
            return redirect()->back()->with('success', 'File deleted successfully.');
        }
        return redirect()->back()->with('error', 'File not found.');
    }

    /**
     * API for the Media Selector Modal
     */
    public function apiList()
    {
        $search = $this->request->getGet('search');
        $folder = $this->request->getGet('folder');
        
        $query = $this->mediaModel->orderBy('created_at', 'DESC');
        
        if (!empty($search)) {
            $query->like('file_name', $search);
        }

        if (!empty($folder) && $folder !== 'All') {
            $query->where('folder', $folder);
        }

        $media = $query->findAll();
        
        // Add full URL to the response
        foreach ($media as &$item) {
            $item['url'] = base_url('uploads/media/' . $item['file_path']);
        }
        return $this->response->setJSON($media);
    }

    /**
     * API to get folders list
     */
    public function apiFolders()
    {
        $folders = ['All'];
        $dbFolders = $this->getFoldersList();
        return $this->response->setJSON(array_merge($folders, $dbFolders));
    }
}
