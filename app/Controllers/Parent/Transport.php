<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\TransportRouteModel;
use App\Models\TransportStopModel;
use App\Models\TransportAssignmentModel;
use App\Models\UserModel;

class Transport extends BaseController
{
    public function index()
    {
        $parentId = session()->get('user')['id'];

        $children = (new UserModel())
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->findAll();

        $assignmentModel = new TransportAssignmentModel();
        $assignments = [];
        foreach ($children as $c) {
            $a = $assignmentModel
                ->select('transport_assignments.*, transport_routes.route_name, transport_stops.stop_name, transport_stops.pickup_time, transport_stops.drop_time, transport_stops.fare')
                ->join('transport_routes', 'transport_routes.id = transport_assignments.route_id')
                ->join('transport_stops', 'transport_stops.id = transport_assignments.stop_id', 'left')
                ->where('transport_assignments.student_id', $c['id'])
                ->where('transport_assignments.status', 'active')
                ->orderBy('transport_assignments.created_at', 'DESC')
                ->first();
            if ($a) {
                $assignments[$c['id']] = $a;
            }
        }

        return view('parent/transport/index', [
            'children'    => $children,
            'assignments' => $assignments,
            'title'       => 'School Transport',
        ]);
    }

    public function select($childId)
    {
        $parentId = session()->get('user')['id'];
        $child = (new UserModel())
            ->where('id', $childId)
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->first();

        if (!$child) {
            return redirect()->to('/parent/transport')->with('error', 'Child not found');
        }

        $currentAssignment = (new TransportAssignmentModel())
            ->select('transport_assignments.*, transport_routes.route_name, transport_stops.stop_name, transport_stops.pickup_time, transport_stops.drop_time, transport_stops.fare')
            ->join('transport_routes', 'transport_routes.id = transport_assignments.route_id')
            ->join('transport_stops', 'transport_stops.id = transport_assignments.stop_id', 'left')
            ->where('transport_assignments.student_id', $childId)
            ->where('transport_assignments.status', 'active')
            ->first();

        $routes = (new TransportRouteModel())
            ->where('status', 'active')
            ->orderBy('route_name', 'ASC')
            ->findAll();

        $stops = (new TransportStopModel())
            ->orderBy('route_id', 'ASC')
            ->orderBy('stop_order', 'ASC')
            ->findAll();

        $stopsByRoute = [];
        foreach ($stops as $s) {
            $stopsByRoute[$s['route_id']][] = $s;
        }

        return view('parent/transport/select', [
            'child'             => $child,
            'currentAssignment' => $currentAssignment,
            'routes'            => $routes,
            'stopsByRoute'      => $stopsByRoute,
            'title'             => 'Select Transport Stop',
        ]);
    }

    public function save($childId)
    {
        $parentId = session()->get('user')['id'];
        $child = (new UserModel())
            ->where('id', $childId)
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->first();

        if (!$child) {
            return redirect()->to('/parent/transport')->with('error', 'Child not found');
        }

        $rules = [
            'route_id' => 'required|integer',
            'stop_id'  => 'required|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please select both a route and a stop');
        }

        $routeId = (int)$this->request->getPost('route_id');
        $stopId = (int)$this->request->getPost('stop_id');

        $route = (new TransportRouteModel())->find($routeId);
        if (!$route || $route['status'] !== 'active') {
            return redirect()->back()->with('error', 'Selected route is not available');
        }

        $stop = (new TransportStopModel())->find($stopId);
        if (!$stop || (int)$stop['route_id'] !== $routeId) {
            return redirect()->back()->with('error', 'Selected stop is not valid for this route');
        }

        $assignmentModel = new TransportAssignmentModel();

        $existing = $assignmentModel
            ->where('student_id', $childId)
            ->where('status', 'active')
            ->first();

        if ($existing) {
            if ((int)$existing['route_id'] === $routeId && (int)$existing['stop_id'] === $stopId) {
                return redirect()->to('/parent/transport')->with('info', 'This stop is already assigned to your child');
            }
            $assignmentModel->update($existing['id'], ['status' => 'inactive']);
        }

        $assignmentModel->save([
            'student_id' => $childId,
            'route_id'   => $routeId,
            'stop_id'    => $stopId,
            'status'     => 'active',
        ]);

        return redirect()->to('/parent/transport')->with('success', 'Transport stop updated successfully for ' . $child['first_name']);
    }
}
