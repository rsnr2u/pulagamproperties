<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FollowupModel;
use App\Models\CustomerModel;
use App\Models\EnquiryModel;

class Followups extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Filters
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status') ?: 'pending';
        $priority = $this->request->getGet('priority');
        $assignedTo = $this->request->getGet('assigned_to');
        $dateRange = $this->request->getGet('date_range');

        $builder = $db->table('followups f')
            ->select('f.*, c.name as customer_name, c.phone as customer_phone, e.subject as project_name, e.priority as lead_priority, u.full_name as assigned_name')
            ->join('customers c', 'c.id = f.customer_id', 'left')
            ->join('enquiries e', 'e.id = f.enquiry_id', 'left')
            ->join('users u', 'u.id = f.created_by', 'left');

        if ($search) {
            $builder->groupStart()
                ->like('c.name', $search)
                ->orLike('c.phone', $search)
                ->orLike('e.name', $search)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('f.status', $status);
        }

        if ($priority) {
            $builder->where('e.priority', $priority);
        }

        if ($assignedTo) {
            $builder->where('f.created_by', $assignedTo);
        }

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $builder->where('f.follow_up_date >=', $dates[0]);
                $builder->where('f.follow_up_date <=', $dates[1]);
            } else {
                $builder->where('f.follow_up_date', $dateRange);
            }
        }

        $data['followups'] = $builder->orderBy('f.follow_up_date', 'ASC')->get()->getResultArray();

        // Card Counts
        $today = date('Y-m-d');
        $data['today_count'] = $db->table('followups')->where('follow_up_date', $today)->where('status', 'pending')->countAllResults();
        $data['overdue_count'] = $db->table('followups')->where('follow_up_date <', $today)->where('status', 'pending')->countAllResults();
        $data['upcoming_count'] = $db->table('followups')->where('follow_up_date >', $today)->where('status', 'pending')->countAllResults();
        $data['completed_today_count'] = $db->table('followups')->where('status', 'completed')->where('updated_at >=', $today . ' 00:00:00')->countAllResults();

        // Dropdowns
        $data['sales_users'] = $db->table('users')->where('role', 'staff')->get()->getResultArray();
        $data['search'] = $search;
        $data['status_filter'] = $status;
        $data['priority_filter'] = $priority;
        $data['assigned_filter'] = $assignedTo;
        $data['date_range'] = $dateRange;

        return view('admin/followups/index', $data);
    }

    public function store()
    {
        $followupModel = new FollowupModel();
        $followupModel->insert([
            'customer_id'    => $this->request->getPost('customer_id'),
            'enquiry_id'     => $this->request->getPost('enquiry_id'),
            'follow_up_date' => $this->request->getPost('follow_up_date'),
            'notes'          => $this->request->getPost('notes'),
            'status'         => 'pending',
            'created_by'     => session()->get('user_id') ?: 1 // Default to admin for now
        ]);

        return redirect()->back()->with('success', 'Follow-up scheduled successfully.');
    }

    public function complete($id)
    {
        $followupModel = new FollowupModel();
        $followupModel->update($id, ['status' => 'completed']);
        return redirect()->back()->with('success', 'Follow-up marked as completed.');
    }

    public function reschedule($id)
    {
        $followupModel = new FollowupModel();
        $followupModel->update($id, [
            'follow_up_date' => $this->request->getPost('follow_up_date'),
            'status'         => 'pending'
        ]);
        return redirect()->back()->with('success', 'Follow-up rescheduled successfully.');
    }

    public function addNote($id)
    {
        $followupModel = new FollowupModel();
        $existing = $followupModel->find($id);
        $newNote = $existing['notes'] . "\n[" . date('Y-m-d H:i') . "] " . $this->request->getPost('note');
        
        $followupModel->update($id, ['notes' => $newNote]);
        return redirect()->back()->with('success', 'Note added successfully.');
    }
}
