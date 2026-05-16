<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\EnquiryModel;
use App\Models\CustomerModel;

class Bookings extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $fromDate = $this->request->getGet('from_date');
        $toDate = $this->request->getGet('to_date');

        $builder = $db->table('bookings b')
            ->select('b.*, e.name as lead_name, e.phone as lead_phone, e.subject as project_name, u.full_name as assigned_name, c.id as linked_customer_id')
            ->join('enquiries e', 'e.id = b.enquiry_id')
            ->join('users u', 'u.id = e.assigned_user_id', 'left')
            ->join('customers c', 'c.enquiry_id = e.id', 'left');

        if ($search) {
            $builder->groupStart()
                    ->like('e.name', $search)
                    ->orLike('e.phone', $search)
                    ->groupEnd();
        }

        if ($status) {
            $builder->where('b.status', $status);
        }

        if ($fromDate) $builder->where('b.booking_date >=', $fromDate);
        if ($toDate) $builder->where('b.booking_date <=', $toDate);

        $data['bookings'] = $builder->orderBy('b.booking_date', 'DESC')->get()->getResultArray();

        // Summary Stats
        $today = date('Y-m-d');
        $data['total_count'] = $db->table('bookings')->countAllResults();
        $data['today_count'] = $db->table('bookings')->where('booking_date', $today)->countAllResults();
        $data['converted_count'] = $db->table('bookings')->where('status', 'converted')->countAllResults();
        $data['pending_count'] = $db->table('bookings')->where('status', 'pending')->countAllResults();

        $data['search'] = $search;
        $data['status_filter'] = $status;
        $data['fromDate'] = $fromDate;
        $data['toDate'] = $toDate;

        return view('admin/bookings/index', $data);
    }

    public function add($enquiryId)
    {
        $enquiryModel = new EnquiryModel();
        $data['enquiry'] = $enquiryModel->select('enquiries.*, users.full_name as assigned_name')
            ->join('users', 'users.id = enquiries.assigned_user_id', 'left')
            ->find($enquiryId);

        if (!$data['enquiry']) {
            return redirect()->to(base_url('admin/enquiries'))->with('error', 'Enquiry not found.');
        }

        $bookingModel = new BookingModel();
        $existing = $bookingModel->where('enquiry_id', $enquiryId)->first();
        if ($existing) {
            return redirect()->to(base_url('admin/bookings'))->with('warning', 'A booking already exists for this lead.');
        }

        return view('admin/bookings/create', $data);
    }

    public function store()
    {
        $enquiryId = $this->request->getPost('enquiry_id');
        $convert = $this->request->getPost('convert_to_customer');

        $bookingModel = new BookingModel();
        $enquiryModel = new EnquiryModel();
        $customerModel = new CustomerModel();

        $enquiry = $enquiryModel->find($enquiryId);
        
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Save Booking
        $bookingData = [
            'enquiry_id'     => $enquiryId,
            'booking_amount' => $this->request->getPost('booking_amount'),
            'booking_date'   => $this->request->getPost('booking_date'),
            'payment_mode'   => $this->request->getPost('payment_mode'),
            'reference_id'   => $this->request->getPost('reference_id'),
            'status'         => $convert ? 'converted' : 'pending',
            'notes'          => $this->request->getPost('notes'),
        ];
        $bookingModel->insert($bookingData);

        // 2. Update Enquiry Status
        $enquiryModel->update($enquiryId, ['status' => 'booked']);

        // 3. Convert to Customer
        if ($convert) {
            $customerData = [
                'company_id' => $enquiry['company_id'],
                'enquiry_id' => $enquiryId,
                'name'       => $enquiry['name'],
                'phone'      => $enquiry['phone'],
                'email'      => $enquiry['email'],
                'status'     => 'booked',
                'source'     => 'Enquiry'
            ];
            $customerModel->insert($customerData);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Something went wrong while saving the booking.');
        }

        return redirect()->to(base_url('admin/bookings'))->with('success', 'Booking recorded successfully' . ($convert ? ' and lead converted to customer.' : '.'));
    }

    public function convert($bookingId)
    {
        $bookingModel = new BookingModel();
        $enquiryModel = new EnquiryModel();
        $customerModel = new CustomerModel();

        $booking = $bookingModel->find($bookingId);
        $enquiry = $enquiryModel->find($booking['enquiry_id']);

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Create Customer
        $customerData = [
            'company_id' => $enquiry['company_id'],
            'enquiry_id' => $enquiry['id'],
            'name'       => $enquiry['name'],
            'phone'      => $enquiry['phone'],
            'email'      => $enquiry['email'],
            'status'     => 'booked',
            'source'     => 'Enquiry'
        ];
        $customerId = $customerModel->insert($customerData);

        // 2. Update Booking Status
        $bookingModel->update($bookingId, ['status' => 'converted', 'customer_id' => $customerId]);

        $db->transComplete();

        return redirect()->to(base_url('admin/bookings'))->with('success', 'Lead successfully converted to customer.');
    }

    public function cancel($id)
    {
        $bookingModel = new BookingModel();
        $bookingModel->update($id, ['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Booking has been cancelled.');
    }
}
