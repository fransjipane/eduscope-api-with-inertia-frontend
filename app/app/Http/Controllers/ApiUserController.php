<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class ApiUserController extends Controller
{
    public function getWriters()
    {
        return UserResource::collection(User::where('role', '=', 'writer')->get());
    }
    public function getAdmins()
    {
        return UserResource::collection(User::where('role', '=', 'admin')->get());
    }
    public function promoteWriter($id)
    {
        $writer = User::findOrFail($id);

        if ($writer->role == 'admin') {
            return ['message' => 'The writer ' . $writer->first_name . ' ' . $writer->last_name .  ' is already an admin'];
        }

        $writer->role = 'admin';
        $writer->save();

        return ['message' => 'The writer ' . $writer->first_name . ' ' . $writer->last_name . ' has been promoted'];
    }

    public function demoteAdmin($id)
    {
        $admin = User::findOrFail($id);

        if ($admin->role == 'writer') {
            return ['message' => 'The admin ' . $admin->first_name . ' ' . $admin->last_name .  ' is already a writer'];
        }

        $admin->role = 'writer';
        $admin->save();

        return ['message' => 'The admin ' . $admin->first_name . ' ' . $admin->last_name . ' has been demoted'];
    }
}
