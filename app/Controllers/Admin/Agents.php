<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AgentModel;

class Agents extends BaseController
{
    public function index()
    {
        $agentModel = new AgentModel();
        $data['agents'] = $agentModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/agents/index', $data);
    }

    public function updateStatus($id)
    {
        $agentModel = new AgentModel();
        $status = $this->request->getPost('status');
        
        $agentModel->update($id, ['status' => $status]);

        return redirect()->back()->with('success', 'Channel Partner status updated successfully.');
    }

    public function delete($id)
    {
        $agentModel = new AgentModel();
        $agentModel->delete($id);
        return redirect()->back()->with('success', 'Channel Partner removed successfully.');
    }
}
