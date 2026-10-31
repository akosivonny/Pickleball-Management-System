<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function index()
    {
        // Allow administrators only
        abort_unless(auth()->user()->is_admin, 403);

        // Retrieve registered customer accounts, excluding administrators
        $customers = User::where('is_admin', false)
            ->latest()
            ->get(['id', 'name', 'email', 'created_at']);

        return Inertia::render('Admin/Customers/Index', [
            'customers' => $customers,
        ]);
    }
}