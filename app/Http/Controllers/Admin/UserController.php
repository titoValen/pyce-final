<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

/** Gestiona las consultas administrativas de cuentas y sus contratos de servicios. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::withCount('serviceContracts')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function show(User $user): View
    {
        $user->load('serviceContracts.service');

        return view('admin.users.show', ['user' => $user]);
    }
}