<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\PermissionModel;

class Roles extends BaseController
{
    public function index()
    {
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->findAll();
        return view('admin/roles/index', $data);
    }

    public function create()
    {
        $permissionModel = new PermissionModel();
        $data['permissions'] = $permissionModel->orderBy('module', 'ASC')->findAll();
        return view('admin/roles/create', $data);
    }

    public function store()
    {
        $roleModel = new RoleModel();
        $db = \Config\Database::connect();

        $roleName = $this->request->getPost('name');
        $permissions = $this->request->getPost('permissions'); // Array of permission IDs

        $roleId = $roleModel->insert([
            'name' => $roleName,
            'description' => $this->request->getPost('description')
        ]);

        if ($roleId && !empty($permissions)) {
            foreach ($permissions as $pId) {
                $db->table('role_permissions')->insert([
                    'role_id' => $roleId,
                    'permission_id' => $pId
                ]);
            }
        }

        return redirect()->to(base_url('admin/roles'))->with('success', 'Role and permissions created successfully.');
    }

    public function edit($id)
    {
        $roleModel = new RoleModel();
        $permissionModel = new PermissionModel();
        $db = \Config\Database::connect();

        $data['role'] = $roleModel->find($id);
        $data['permissions'] = $permissionModel->orderBy('module', 'ASC')->findAll();
        
        // Get current permissions
        $currentPerms = $db->table('role_permissions')->where('role_id', $id)->get()->getResultArray();
        $data['rolePermissions'] = array_column($currentPerms, 'permission_id');

        return view('admin/roles/edit', $data);
    }

    public function update($id)
    {
        $roleModel = new RoleModel();
        $db = \Config\Database::connect();

        $roleModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        // Sync permissions
        $db->table('role_permissions')->where('role_id', $id)->delete();
        $permissions = $this->request->getPost('permissions');
        if (!empty($permissions)) {
            foreach ($permissions as $pId) {
                $db->table('role_permissions')->insert([
                    'role_id' => $id,
                    'permission_id' => $pId
                ]);
            }
        }

        return redirect()->to(base_url('admin/roles'))->with('success', 'Role and permissions updated successfully.');
    }

    public function delete($id)
    {
        $roleModel = new RoleModel();
        $db = \Config\Database::connect();
        
        $roleModel->delete($id);
        $db->table('role_permissions')->where('role_id', $id)->delete();
        
        return redirect()->back()->with('success', 'Role deleted successfully.');
    }
}
