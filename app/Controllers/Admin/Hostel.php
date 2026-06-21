<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HostelRoomModel;
use App\Models\HostelAllocationModel;
use App\Models\UserModel;

class Hostel extends BaseController
{
    public function rooms()
    {
        $rooms = (new HostelRoomModel())->orderBy('floor', 'ASC')->orderBy('room_number', 'ASC')->findAll();

        $allocationModel = new HostelAllocationModel();
        $occupancyMap = [];
        foreach ($rooms as $r) {
            $occupancyMap[$r['id']] = $allocationModel->where('room_id', $r['id'])->where('status', 'active')->countAllResults();
        }

        return view('admin/hostel/rooms', [
            'rooms'        => $rooms,
            'occupancyMap' => $occupancyMap,
            'title'        => 'Hostel Rooms',
        ]);
    }

    public function roomCreate()
    {
        $data['title'] = 'Add Room';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'room_number'   => 'required|max_length[20]',
                'floor'         => 'required|integer',
                'capacity'      => 'required|integer|greater_than[0]',
                'rent_per_month' => 'required|numeric',
                'description'   => 'permit_empty',
            ];

            if ($this->validate($rules)) {
                (new HostelRoomModel())->save([
                    'room_number'   => $this->request->getPost('room_number'),
                    'floor'         => $this->request->getPost('floor'),
                    'capacity'      => $this->request->getPost('capacity'),
                    'rent_per_month' => $this->request->getPost('rent_per_month'),
                    'description'   => $this->request->getPost('description'),
                ]);

                return redirect()->to('/admin/hostel/rooms')->with('success', 'Room added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/hostel/room_form', $data);
    }

    public function roomEdit($id)
    {
        $model = new HostelRoomModel();
        $room = $model->find($id);
        if (!$room) {
            return redirect()->to('/admin/hostel/rooms')->with('error', 'Room not found');
        }

        $data['room'] = $room;
        $data['title'] = 'Edit Room';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'room_number'   => 'required|max_length[20]',
                'floor'         => 'required|integer',
                'capacity'      => 'required|integer|greater_than[0]',
                'rent_per_month' => 'required|numeric',
                'description'   => 'permit_empty',
            ];

            if ($this->validate($rules)) {
                $model->update($id, [
                    'room_number'   => $this->request->getPost('room_number'),
                    'floor'         => $this->request->getPost('floor'),
                    'capacity'      => $this->request->getPost('capacity'),
                    'rent_per_month' => $this->request->getPost('rent_per_month'),
                    'description'   => $this->request->getPost('description'),
                ]);

                return redirect()->to('/admin/hostel/rooms')->with('success', 'Room updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/hostel/room_form', $data);
    }

    public function roomDelete($id)
    {
        $model = new HostelRoomModel();
        $room = $model->find($id);
        if (!$room) {
            return redirect()->to('/admin/hostel/rooms')->with('error', 'Room not found');
        }

        (new HostelAllocationModel())->where('room_id', $id)->delete();
        $model->delete($id);

        return redirect()->to('/admin/hostel/rooms')->with('success', 'Room deleted successfully');
    }

    public function allocations()
    {
        $allocations = (new HostelAllocationModel())
            ->select('hostel_allocations.*, hostel_rooms.room_number, hostel_rooms.floor, hostel_rooms.rent_per_month, users.first_name, users.last_name, users.username')
            ->join('hostel_rooms', 'hostel_rooms.id = hostel_allocations.room_id')
            ->join('users', 'users.id = hostel_allocations.student_id')
            ->orderBy('hostel_allocations.created_at', 'DESC')
            ->findAll();

        return view('admin/hostel/allocations', [
            'allocations' => $allocations,
            'title'       => 'Hostel Allocations',
        ]);
    }

    public function allocationCreate()
    {
        $data['title'] = 'Allocate Room';
        $data['rooms'] = (new HostelRoomModel())->where('status', 'available')->orderBy('room_number', 'ASC')->findAll();
        $data['students'] = (new UserModel())->where('role', 'student')->orderBy('first_name', 'ASC')->findAll();

        $allocationModel = new HostelAllocationModel();
        $allocatedStudents = $allocationModel->select('student_id')->where('status', 'active')->findAll();
        $allocatedIds = array_column($allocatedStudents, 'student_id');

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'student_id' => 'required|integer',
                'room_id'    => 'required|integer',
                'start_date' => 'required|valid_date',
                'end_date'   => 'permit_empty|valid_date',
                'fee_amount' => 'required|numeric',
            ];

            if ($this->validate($rules)) {
                $roomModel = new HostelRoomModel();
                $room = $roomModel->find($this->request->getPost('room_id'));
                $currentOccupancy = $allocationModel->where('room_id', $this->request->getPost('room_id'))->where('status', 'active')->countAllResults();

                if ($room && $currentOccupancy < $room['capacity']) {
                    $allocationModel->save([
                        'student_id' => $this->request->getPost('student_id'),
                        'room_id'    => $this->request->getPost('room_id'),
                        'start_date' => $this->request->getPost('start_date'),
                        'end_date'   => $this->request->getPost('end_date'),
                        'status'     => 'active',
                        'fee_amount' => $this->request->getPost('fee_amount'),
                    ]);

                    return redirect()->to('/admin/hostel/allocations')->with('success', 'Room allocated successfully');
                }

                return redirect()->back()->withInput()->with('error', 'Room is full');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/hostel/allocation_form', array_merge($data, [
            'allocatedIds' => $allocatedIds,
        ]));
    }

    public function allocationEnd($id)
    {
        $model = new HostelAllocationModel();
        $allocation = $model->find($id);
        if (!$allocation) {
            return redirect()->to('/admin/hostel/allocations')->with('error', 'Allocation not found');
        }

        $model->update($id, [
            'end_date' => date('Y-m-d'),
            'status'   => 'ended',
        ]);

        return redirect()->to('/admin/hostel/allocations')->with('success', 'Allocation ended successfully');
    }

    public function allocationDelete($id)
    {
        $model = new HostelAllocationModel();
        $allocation = $model->find($id);
        if (!$allocation) {
            return redirect()->to('/admin/hostel/allocations')->with('error', 'Allocation not found');
        }

        $model->delete($id);
        return redirect()->to('/admin/hostel/allocations')->with('success', 'Allocation deleted');
    }
}
