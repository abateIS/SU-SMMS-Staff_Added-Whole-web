<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    /**
     * Store a newly registered staff (Admin only)
     */
    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|unique:staff,staff_id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required',
            'office_level' => 'required',
        ]);

        DB::transaction(function () use ($request) {

            $user = User::create([
                'name' => $request->full_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            Staff::create([
                'user_id' => $user->id,
                'staff_id' => $request->staff_id,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'office_level' => $request->office_level,
                'status' => 'active',
            ]);

        });

        return redirect()->back()->with('success', 'Staff registered successfully.');
    }
}
