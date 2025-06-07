<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\InviteWriter;
use App\Models\InvitedWriter;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ApiUserController extends Controller
{
    public function getWriters(): AnonymousResourceCollection
    {
        return UserResource::collection(User::where('role', '=', 'writer')->get());
    }
    public function getAdmins(): AnonymousResourceCollection
    {
        return UserResource::collection(User::where('role', '=', 'admin')->get());
    }
    public function promoteWriter($id): array
    {
        $writer = User::findOrFail($id);

        if ($writer->role == 'admin') {
            return ['message' => 'The writer ' . $writer->first_name . ' ' . $writer->last_name .  ' is already an admin'];
        }

        $writer->role = 'admin';
        $writer->save();

        return ['message' => 'The writer ' . $writer->first_name . ' ' . $writer->last_name . ' has been promoted'];
    }
    public function inviteWriter(Request $request): array
    {
        $request->validate([
            'email' => 'required|email:rfc,dns|unique:invited_writers,email',
        ]);

        $token = Str::uuid();

        InvitedWriter::create(['email' => $request->email, 'token' => $token]);
        Mail::to($request->email)->send(new \App\Mail\InviteWriter($token));

        return ['message' => 'The writer has been invited'];
    }
}
