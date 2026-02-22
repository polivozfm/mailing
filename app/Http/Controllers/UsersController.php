<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

final class UsersController extends Controller
{
    public function index(Request $request)
    {
        $q = User::query()->orderByDesc('last_login_at');

        if ($email = $request->string('email')->toString()) {
            $q->where('email', 'ilike', '%' . $email . '%');
        }

        if ($active = $request->get('is_active')) {
            if ($active === '1' || $active === '0') {
                $q->where('is_active', $active === '1');
            }
        }

        $users = $q->paginate(20)->withQueryString();

        return view('users.index', compact('users'));
    }
}


