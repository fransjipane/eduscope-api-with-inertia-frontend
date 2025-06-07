<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\InvitedWriter;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class UserController extends Controller
{
    private $categories;

    public function __construct()
    {
        $this->categories = Category::all();
    }

    public function index(string $token)
    {
        $categories = Category::all();

        return Inertia::render('Register', [
            'categories' => $categories,
            'token' => $token,
        ]);
    }

    public function  store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'email' => 'required|string|email|unique:users,email|exists:invited_writers,email',
                'token' => 'required|exists:invited_writers,token',
                'password' => 'required|string',
            ],
            [
                'first_name.required' => 'Voornaam is verplicht.',
                'last_name.required' => 'Achternaam is verplicht.',
                'email.required' => 'E-mailadres is verplicht.',
                'token.exists' => 'Ongeldige registratietoken.',
                'email.exists' => 'Het opgegeven e-mailadres is niet uigenodigd.',
                'email.email' => 'Voer een geldig e-mailadres in.',
                'email.unique' => 'Dit e-mailadres is al in gebruik.',
                'password.required' => 'Wachtwoord is verplicht.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator);
        }

        $invitedWriter = InvitedWriter::where('token', $request->token)->first();
        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'writer'
        ]);
        $invitedWriter->delete();


        return to_route('register', ['token' => $request->token])
            ->with('success', 'We hebben je registratie goed ontvangen. Je kan nu aan de slag als redacteur.');

    }
}
