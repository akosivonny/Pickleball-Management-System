<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        return response()->json([
            'customers' => User::where('is_admin', false)
                ->latest()
                ->get(['id', 'name', 'email', 'created_at']),
        ]);
    }
}
