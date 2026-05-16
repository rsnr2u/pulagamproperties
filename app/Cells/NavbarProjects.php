<?php

namespace App\Cells;

use App\Models\PropertyTypeModel;
use App\Models\CityModel;
use App\Models\ApprovalTypeModel;

class NavbarProjects
{
    public function render()
    {
        $typeModel = new PropertyTypeModel();
        $cityModel = new CityModel();
        $approvalModel = new ApprovalTypeModel();

        $data = [
            'types'     => $typeModel->where('status', 'active')->orderBy('name', 'ASC')->findAll(),
            'cities'    => $cityModel->where('status', 'active')->orderBy('name', 'ASC')->findAll(),
            'approvals' => $approvalModel->where('status', 'active')->orderBy('name', 'ASC')->findAll(),
        ];

        return view('cells/navbar_projects', $data);
    }
}
