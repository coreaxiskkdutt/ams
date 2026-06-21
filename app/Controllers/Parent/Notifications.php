<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class Notifications extends BaseController
{
    public function index(): string
    {
        $userId = session()->get('user')['id'];
        $model = new NotificationModel();
        $data['notifications'] = $model->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(50);
        $model->where('user_id', $userId)->set(['is_read' => 1])->update();
        return view('parent/notifications/index', $data);
    }
}
