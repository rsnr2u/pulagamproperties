<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CustomerModel;
use App\Models\ProjectPlotModel;

class Documents extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $data['documents'] = $db->table('documents d')
            ->select('d.*, c.name as customer_name, pt.plot_number')
            ->join('customers c', 'c.id = d.customer_id')
            ->join('project_plots pt', 'pt.id = d.plot_id', 'left')
            ->orderBy('d.uploaded_at', 'DESC')
            ->get()->getResultArray();

        $data['customers'] = (new CustomerModel())->findAll();
        $data['plots'] = (new ProjectPlotModel())->where('status !=', 'available')->findAll();

        return view('admin/documents/index', $data);
    }

    public function upload()
    {
        $validationRule = [
            'document' => [
                'label' => 'Document File',
                'rules' => 'uploaded[document]|max_size[document,5120]|ext_in[document,pdf,doc,docx,jpg,png]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->with('error', $this->validator->getError('document'));
        }

        $file = $this->request->getFile('document');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/documents', $newName);

            $docModel = new DocumentModel();
            $docModel->insert([
                'customer_id'   => $this->request->getPost('customer_id'),
                'plot_id'       => $this->request->getPost('plot_id') ?: null,
                'file_name'     => $this->request->getPost('title') ?: $file->getClientName(),
                'file_path'     => 'uploads/documents/' . $newName,
                'document_type' => $this->request->getPost('document_type')
            ]);

            return redirect()->back()->with('success', 'Document uploaded successfully.');
        }

        return redirect()->back()->with('error', 'File upload failed.');
    }

    public function delete($id)
    {
        $docModel = new DocumentModel();
        $doc = $docModel->find($id);
        if ($doc) {
            @unlink(FCPATH . $doc['file_path']);
            $docModel->delete($id);
        }
        return redirect()->back()->with('success', 'Document deleted successfully.');
    }
}
