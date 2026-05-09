<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Personnel;

class StaffController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('staff.dashboard', compact('user'));
    }

    public function dashboardData()
    {
        $personnel = Personnel::all([
            'itemNumber', 'rank', 'lastName', 'firstName', 'middleName',
            'afpSerialNumber', 'afosMos', 'branch', 'unit',
            'dateOfValidity', 'dateOfBirth',
            'pistolNomenclature', 'pistolSerialNumber', 'qtyAmmo',
            'approvedStatus', 'email'
        ]);

    $today         = now();
    $totalNew      = 0;  // ← ADD
    $totalRenewed  = 0;
    $withinRenewal = 0;
    $expired       = 0;
    $pending       = 0;

        foreach ($personnel as $p) {
        // Count new and pending by approvedStatus first
        if ($p->approvedStatus === 'new') { $totalNew++; continue; }      // ← ADD
        if ($p->approvedStatus === 'pending') { $pending++; continue; }   // ← ADD

        if (!$p->dateOfValidity) continue;
        $validity = \Carbon\Carbon::parse($p->dateOfValidity);
        $diffDays = $today->diffInDays($validity, false);
        if ($diffDays < 0) {
            $expired++;
        } elseif ($diffDays <= 90) {
            $withinRenewal++;
        } else {
            $totalRenewed++;
        }
    }

    return response()->json([
        'success' => true,
        'metrics' => [
            'totalNew'      => $totalNew,       // ← ADD
            'totalRenewed'  => $totalRenewed,
            'withinRenewal' => $withinRenewal,
            'expired'       => $expired,
            'pending'       => $pending,        // ← ADD
        ],
        'personnel' => $personnel->map(function ($p) {
            return [
                'itemNumber'         => $p->itemNumber,
                'rank'               => $p->rank,
                'lastName'           => $p->lastName,
                'firstName'          => $p->firstName,
                'middleName'         => $p->middleName,
                'afpSerialNumber'    => $p->afpSerialNumber,
                'afosMos'            => $p->afosMos,
                'branch'             => $p->branch,
                'unit'               => $p->unit,
                'dateOfValidity'     => $p->dateOfValidity,
                'dateOfBirth'        => $p->dateOfBirth,
                'pistolNomenclature' => $p->pistolNomenclature,
                'pistolSerialNumber' => $p->pistolSerialNumber,
                'qtyAmmo'            => $p->qtyAmmo,
                'approvedStatus'     => $p->approvedStatus ?? 'pending',
                'email'              => $p->email,  // ← ADD THIS
            ];
        }),
    ]);
}
    public function notifications()
    {
        return response()->json([
            'success'       => true,
            'unreadCount'   => 0,
            'notifications' => [],
        ]);
    }

    public function markNotificationsRead()
    {
        return response()->json(['success' => true]);
    }

    public function approvePersonnel(Request $request, $id)
    {
        $request->validate([
            'approvedStatus' => 'required|in:pending,renewed,within,expired',
        ]);

        $personnel = Personnel::where('itemNumber', $id)->firstOrFail();
        $personnel->approvedStatus = $request->approvedStatus;
        $personnel->save();

        return response()->json(['success' => true]);
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'lastName'           => 'required|string|max:255',
        'firstName'          => 'required|string|max:255',
        'middleName'         => 'nullable|string|max:255',
        'rank'               => 'required|string|max:50',
        'dateOfBirth'        => 'required|date',
        'afpSerialNumber'    => 'required|string|max:100',
        'afosMos'            => 'nullable|string|max:100',
        'branch'             => 'nullable|string|max:100',
        'unit'               => 'required|string|max:255',
        'dateOfValidity'     => 'required|date',
        'pistolNomenclature' => 'required|string|max:255',
        'pistolSerialNumber' => 'required|string|max:100',
        'qtyAmmo'            => 'nullable|integer|min:0',
        'email'              => 'required|email|max:255',
    ]);

    $validated['approvedStatus'] = 'new';

    $record = \App\Models\Personnel::create($validated);

    return response()->json(['success' => true, 'data' => $record]);
}
}
