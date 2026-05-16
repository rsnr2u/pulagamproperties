<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\EnquiryModel;
use CodeIgniter\Controller;

class Enquiries extends BaseController
{
    protected $enquiryModel;

    public function __construct()
    {
        $this->enquiryModel = new EnquiryModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $fromDate = $this->request->getGet('from_date');
        $toDate = $this->request->getGet('to_date');

        $builder = $this->enquiryModel->orderBy('id', 'DESC');

        if ($search) {
            $builder->groupStart()
                  ->like('name', $search)
                  ->orLike('email', $search)
                  ->orLike('phone', $search)
                  ->orLike('subject', $search)
                  ->groupEnd();
        }

        if ($fromDate) $builder->where('created_at >=', $fromDate . ' 00:00:00');
        if ($toDate) $builder->where('created_at <=', $toDate . ' 23:59:59');

        $data = [
            'title' => 'Customer Enquiries',
            'enquiries' => $builder->findAll(),
            'search' => $search,
            'fromDate' => $fromDate,
            'toDate' => $toDate
        ];

        return view('admin/enquiries/index', $data);
    }

    public function export($format = 'csv')
    {
        $search = $this->request->getGet('search');
        $fromDate = $this->request->getGet('from_date');
        $toDate = $this->request->getGet('to_date');

        $builder = $this->enquiryModel->orderBy('id', 'DESC');
        if ($search) {
            $builder->groupStart()
                   ->like('name', $search)
                   ->orLike('email', $search)
                   ->orLike('phone', $search)
                   ->orLike('subject', $search)
                   ->groupEnd();
        }
        if ($fromDate) $builder->where('created_at >=', $fromDate . ' 00:00:00');
        if ($toDate) $builder->where('created_at <=', $toDate . ' 23:59:59');

        $enquiries = $builder->findAll();
        $filename = "Enquiries_" . date('Y-m-d_Hi');

        if ($format === 'vcf') {
            header('Content-Type: text/x-vcard');
            header('Content-Disposition: attachment; filename="' . $filename . '.vcf"');
            $output = "";
            foreach ($enquiries as $e) {
                $output .= "BEGIN:VCARD\nVERSION:3.0\n";
                $output .= "FN:" . $e['name'] . "\n";
                $output .= "TEL;TYPE=CELL:" . $e['phone'] . "\n";
                $output .= "EMAIL:" . $e['email'] . "\n";
                $output .= "NOTE:Subject: " . $e['subject'] . " | Message: " . $e['message'] . "\n";
                $output .= "END:VCARD\n";
            }
            echo $output;
            exit;
        }

        if ($format === 'xlsx' || $format === 'csv') {
            if ($format === 'xlsx') {
                header('Content-Type: application/vnd.ms-excel');
                header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
            } else {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
            }

            $fp = fopen('php://output', 'w');
            fputcsv($fp, ['ID', 'Name', 'Phone', 'Email', 'Subject', 'Lead Type', 'Source', 'Message', 'Date']);
            foreach ($enquiries as $e) {
                fputcsv($fp, [
                    $e['id'],
                    $e['name'],
                    $e['phone'],
                    $e['email'],
                    $e['subject'],
                    strtoupper($e['lead_type'] ?? 'COLD'),
                    strtoupper($e['lead_source'] ?? 'WEBSITE'),
                    str_replace(["\r", "\n"], ' ', $e['message']),
                    $e['created_at']
                ]);
            }
            fclose($fp);
            exit;
        }
    }

    public function store()
    {
        $rules = [
            'name'    => 'required|min_length[3]',
            'phone'   => 'required|min_length[10]|max_length[15]',
            'message' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'email'       => $this->request->getPost('email'),
            'phone'       => $this->request->getPost('phone'),
            'subject'     => $this->request->getPost('subject') ?: 'Manual Entry',
            'message'     => $this->request->getPost('message'),
            'lead_type'   => $this->request->getPost('lead_type') ?: 'cold',
            'lead_source' => $this->request->getPost('lead_source') ?: 'manual',
            'status'      => 'new'
        ];

        $this->enquiryModel->insert($data);
        return redirect()->to('admin/enquiries')->with('success', 'Enquiry added manually successfully');
    }

    public function delete($id)
    {
        $this->enquiryModel->delete($id);
        return redirect()->to('admin/enquiries')->with('success', 'Enquiry deleted successfully');
    }
}
