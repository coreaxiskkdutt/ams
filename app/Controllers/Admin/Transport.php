<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransportRouteModel;
use App\Models\TransportStopModel;
use App\Models\TransportAssignmentModel;
use App\Models\UserModel;

class Transport extends BaseController
{
    public function routes()
    {
        $routes = (new TransportRouteModel())->orderBy('route_name', 'ASC')->findAll();

        $stopModel = new TransportStopModel();
        $assignmentModel = new TransportAssignmentModel();
        $stopCounts = [];
        $studentCounts = [];
        foreach ($routes as $r) {
            $stopCounts[$r['id']] = $stopModel->where('route_id', $r['id'])->countAllResults();
            $studentCounts[$r['id']] = $assignmentModel->where('route_id', $r['id'])->where('status', 'active')->countAllResults();
        }

        return view('admin/transport/routes', [
            'routes'        => $routes,
            'stopCounts'    => $stopCounts,
            'studentCounts' => $studentCounts,
            'title'         => 'Transport Routes',
        ]);
    }

    public function routeCreate()
    {
        $data['title'] = 'Add Route';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'route_name'    => 'required|max_length[100]',
                'description'   => 'permit_empty',
                'vehicle_number' => 'permit_empty|max_length[50]',
                'driver_name'   => 'permit_empty|max_length[100]',
                'driver_phone'  => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                (new TransportRouteModel())->save([
                    'route_name'    => $this->request->getPost('route_name'),
                    'description'   => $this->request->getPost('description'),
                    'vehicle_number' => $this->request->getPost('vehicle_number'),
                    'driver_name'   => $this->request->getPost('driver_name'),
                    'driver_phone'  => $this->request->getPost('driver_phone'),
                ]);

                return redirect()->to('/admin/transport/routes')->with('success', 'Route added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/transport/route_form', $data);
    }

    public function routeEdit($id)
    {
        $model = new TransportRouteModel();
        $route = $model->find($id);
        if (!$route) {
            return redirect()->to('/admin/transport/routes')->with('error', 'Route not found');
        }

        $data['route'] = $route;
        $data['title'] = 'Edit Route';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'route_name'    => 'required|max_length[100]',
                'description'   => 'permit_empty',
                'vehicle_number' => 'permit_empty|max_length[50]',
                'driver_name'   => 'permit_empty|max_length[100]',
                'driver_phone'  => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                $model->update($id, [
                    'route_name'    => $this->request->getPost('route_name'),
                    'description'   => $this->request->getPost('description'),
                    'vehicle_number' => $this->request->getPost('vehicle_number'),
                    'driver_name'   => $this->request->getPost('driver_name'),
                    'driver_phone'  => $this->request->getPost('driver_phone'),
                ]);

                return redirect()->to('/admin/transport/routes')->with('success', 'Route updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/transport/route_form', $data);
    }

    public function routeDelete($id)
    {
        $model = new TransportRouteModel();
        $route = $model->find($id);
        if (!$route) {
            return redirect()->to('/admin/transport/routes')->with('error', 'Route not found');
        }

        (new TransportStopModel())->where('route_id', $id)->delete();
        (new TransportAssignmentModel())->where('route_id', $id)->delete();
        $model->delete($id);

        return redirect()->to('/admin/transport/routes')->with('success', 'Route deleted successfully');
    }

    public function stops($routeId)
    {
        $routeModel = new TransportRouteModel();
        $route = $routeModel->find($routeId);
        if (!$route) {
            return redirect()->to('/admin/transport/routes')->with('error', 'Route not found');
        }

        $stops = (new TransportStopModel())->where('route_id', $routeId)->orderBy('stop_order', 'ASC')->findAll();

        $data = [
            'route' => $route,
            'stops' => $stops,
            'title' => 'Route Stops',
        ];

        if ($this->request->getMethod() === 'POST') {
            $action = $this->request->getPost('action');
            $stopModel = new TransportStopModel();

            if ($action === 'add') {
                $stopModel->save([
                    'route_id'   => $routeId,
                    'stop_name'  => $this->request->getPost('stop_name'),
                    'stop_order' => $this->request->getPost('stop_order') ?: 0,
                    'pickup_time' => $this->request->getPost('pickup_time'),
                    'drop_time'  => $this->request->getPost('drop_time'),
                    'fare'       => $this->request->getPost('fare') ?: 0,
                ]);
                return redirect()->to("/admin/transport/stops/{$routeId}")->with('success', 'Stop added');
            }

            if ($action === 'delete' && $this->request->getPost('stop_id')) {
                $stopModel->delete($this->request->getPost('stop_id'));
                return redirect()->to("/admin/transport/stops/{$routeId}")->with('success', 'Stop removed');
            }
        }

        return view('admin/transport/stops', $data);
    }

    public function assignments()
    {
        $assignments = (new TransportAssignmentModel())
            ->select('transport_assignments.*, transport_routes.route_name, transport_stops.stop_name, users.first_name, users.last_name')
            ->join('transport_routes', 'transport_routes.id = transport_assignments.route_id')
            ->join('transport_stops', 'transport_stops.id = transport_assignments.stop_id', 'left')
            ->join('users', 'users.id = transport_assignments.student_id')
            ->orderBy('transport_assignments.created_at', 'DESC')
            ->findAll();

        return view('admin/transport/assignments', [
            'assignments' => $assignments,
            'title'       => 'Transport Assignments',
        ]);
    }

    public function assignmentCreate()
    {
        $data['title'] = 'Assign Transport';
        $data['routes'] = (new TransportRouteModel())->where('status', 'active')->orderBy('route_name', 'ASC')->findAll();
        $data['students'] = (new UserModel())->where('role', 'student')->orderBy('first_name', 'ASC')->findAll();
        $data['stops'] = (new TransportStopModel())->orderBy('route_id', 'ASC')->orderBy('stop_order', 'ASC')->findAll();

        $existing = (new TransportAssignmentModel())->where('status', 'active')->findAll();
        $data['assignedStudentIds'] = array_column($existing, 'student_id');

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'student_id' => 'required|integer',
                'route_id'   => 'required|integer',
                'stop_id'    => 'required|integer',
            ];

            if ($this->validate($rules)) {
                (new TransportAssignmentModel())->save([
                    'student_id' => $this->request->getPost('student_id'),
                    'route_id'   => $this->request->getPost('route_id'),
                    'stop_id'    => $this->request->getPost('stop_id'),
                ]);

                return redirect()->to('/admin/transport/assignments')->with('success', 'Transport assigned successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/transport/assignment_form', $data);
    }

    public function assignmentDelete($id)
    {
        $model = new TransportAssignmentModel();
        $assignment = $model->find($id);
        if (!$assignment) {
            return redirect()->to('/admin/transport/assignments')->with('error', 'Assignment not found');
        }

        $model->delete($id);
        return redirect()->to('/admin/transport/assignments')->with('success', 'Assignment removed');
    }
}
