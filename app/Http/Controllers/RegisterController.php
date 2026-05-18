<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccessLinkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(Request $request, AccessLinkService $service)
    {
        $data = $request->validate([
            'name' => ['required','string', 'max:25'],
            'phone_number' => ['required', 'string', 'max:13'],
            'password' => ['required', 'string', 'min:6', 'max:25', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone_number' => $data['phone_number'],
            'email' => fake()->unique()->safeEmail(),
            'password' => bcrypt($data['password']),
        ]);

        Auth::login($user);

        $link = $service->create($user);

        return redirect(route('page.show',$link));
    }
}
