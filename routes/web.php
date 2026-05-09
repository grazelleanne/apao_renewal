<?php

use App\Http\Controllers\EmailsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\ForgotPasswordController;

// =====================================================
// ===== AUDIT LOG HELPER — must be first =============
// =====================================================
function auditLog(string $action, string $target = null, array $details = []): void
{
    try {
        $user = session('user');
        DB::table('audit_logs')->insert([
            'user_name'  => $user['name']  ?? 'System',
            'user_role'  => $user['role']  ?? 'unknown',
            'action'     => $action,
            'target'     => $target,
            'details'    => json_encode($details),
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } catch (\Exception $e) {
        // Silently fail — audit errors must never break the app
    }
}

// ===== PUBLIC =====
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',           fn() => view('login'))->name('login');
Route::get('/register',        fn() => view('register'))->name('register');
Route::get('/forgot-password', fn() => view('forgot_password'))->name('forgot.password');

// ===== REGISTER =====
Route::post('/register', function (Request $request) {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);
    DB::table('users')->insert([
        'name'       => $request->name,
        'email'      => $request->email,
        'password'   => bcrypt($request->password),
        'role'       => 'staff',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['success' => true, 'message' => 'Registration successful']);
})->name('register.post');

// ===== LOGIN — throttled: 5 attempts per minute per IP =====
Route::post('/login', function (Request $request) {
    $request->validate(['email' => 'required|email', 'password' => 'required']);
    $user = DB::table('users')->where('email', $request->email)->first();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'No account found with that email.'], 401);
    }
   if (!Hash::check($request->password, $user->password)) {
        return response()->json(['success' => false, 'message' => 'Incorrect password.'], 401);
    }
    if (($user->status ?? 'Active') !== 'Active') {
        return response()->json(['success' => false, 'message' => 'Your account is inactive. Please contact the administrator.'], 403);
    }
    session(['user' => (array) $user]);
    auditLog('login', $user->email, ['role' => $user->role]);
    $redirect = match($user->role ?? '') {
        'admin' => route('admin.dashboard'),
        'staff' => route('staff.dashboard'),
        default => null,
    };
    if (!$redirect) {
        return response()->json(['success' => false, 'message' => 'Role "' . ($user->role ?? 'none') . '" has no dashboard. Contact admin.'], 403);
    }
    return response()->json(['success' => true, 'redirect' => $redirect, 'message' => 'Welcome back, ' . $user->name . '!']);
})->middleware('throttle:login')->name('login.post');

// ===== LOGOUT =====
Route::post('/logout', function (Request $request) {
    auditLog('logout');
    session()->forget('user');
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// =====================================================
// ===== ADMIN ROUTES ==================================
// =====================================================
Route::middleware('check.session:admin')->prefix('admin')->group(function () {

    // ---- DASHBOARD ----
    Route::get('/dashboard', function () {
        $user = (object) session('user');
        return view('admin_dashboard', compact('user'));
    })->name('admin.dashboard');

    Route::get('/dashboard-data', function () {
        $all        = DB::table('personnel')->whereNull('archived_at')->get();
        $totalUsers = DB::table('users')->count();

$totalNew      = $all->filter(fn($p) => ($p->approved_status ?? '') === 'new')->count();
$totalRenewed  = $all->filter(fn($p) => ($p->approved_status ?? '') === 'renewed')->count();
$withinRenewal = $all->filter(fn($p) => ($p->approved_status ?? '') === 'within')->count();
$expired       = $all->filter(fn($p) => ($p->approved_status ?? '') === 'expired')->count();
$pending       = $all->filter(fn($p) => ($p->approved_status ?? '') === 'pending')->count();

        $personnel = $all->map(fn($p) => [
    'itemNumber'         => $p->item_number          ?? '',
    'dateOfValidity'     => $p->date_of_validity     ?? '',
    'rank'               => $p->rank                 ?? '',
    'lastName'           => $p->last_name            ?? '',
    'firstName'          => $p->first_name           ?? '',
    'middleName'         => $p->middle_name          ?? '',
    'afpSerialNumber'    => $p->afp_serial_number    ?? '',
    'afosMos'            => $p->afos_mos             ?? '',
    'branch'             => $p->branch               ?? '',
    'unit'               => $p->unit                 ?? '',
    'dateOfBirth'        => $p->date_of_birth        ?? '',
    'pistolNomenclature' => $p->pistol_nomenclature  ?? '',
    'pistolSerialNumber' => $p->pistol_serial_number ?? '',
    'qtyAmmo'            => $p->qty_ammo             ?? 0,
    'approvedStatus'     => $p->approved_status      ?? 'pending',
    'email'              => $p->email                ?? '',
]);
return response()->json([
    'success'    => true,
    'totalUsers' => $totalUsers,
    'metrics'    => compact('totalNew', 'totalRenewed', 'withinRenewal', 'expired', 'pending'),
    'personnel'  => $personnel,
]);

    })->name('admin.dashboard.data');

    // ---- PERSONNEL ----
    Route::get('/personnel', function () {
        $user = (object) session('user');
        return view('admin_personnel', compact('user'));
    })->name('admin.personnel');

    Route::get('/personnel-data', function () {
        $personnel = DB::table('personnel')
                        ->whereNull('archived_at')
                        ->get()
                        ->map(fn($p) => [
                            'itemNumber'         => $p->item_number          ?? '',
                            'dateOfValidity'     => $p->date_of_validity     ?? '',
                            'rank'               => $p->rank                 ?? '',
                            'lastName'           => $p->last_name            ?? '',
                            'firstName'          => $p->first_name           ?? '',
                            'middleName'         => $p->middle_name          ?? '',
                            'afpSerialNumber'    => $p->afp_serial_number    ?? '',
                            'afosMos'            => $p->afos_mos             ?? '',
                            'branch'             => $p->branch               ?? '',
                            'unit'               => $p->unit                 ?? '',
                            'dateOfBirth'        => $p->date_of_birth        ?? '',
                            'pistolNomenclature' => $p->pistol_nomenclature  ?? '',
                            'pistolSerialNumber' => $p->pistol_serial_number ?? '',
                            'qtyAmmo'            => $p->qty_ammo             ?? 0,
                            'status'             => $p->status               ?? '',
                            'approvedStatus'     => $p->approved_status      ?? 'pending',
                            'email'              => $p->email                ?? 'zelle.buster12@gmail.com',
                        ]);
        return response()->json(['success' => true, 'data' => $personnel]);
    })->name('admin.personnel.data');

    Route::post('/personnel-data', function (Request $request) {
        try {
            $lastItem = DB::table('personnel')->max('item_number') ?? 0;
            $id = DB::table('personnel')->insertGetId([
                'item_number'          => $lastItem + 1,
                'date_of_validity'     => $request->dateOfValidity     ?: null,
                'rank'                 => $request->rank               ?? '',
                'last_name'            => $request->lastName           ?? '',
                'first_name'           => $request->firstName          ?? '',
                'middle_name'          => $request->middleName         ?? '',
                'afp_serial_number'    => $request->afpSerialNumber    ?? '',
                'afos_mos'             => $request->afosMos            ?? '',
                'branch'               => $request->branch             ?? '',
                'unit'                 => $request->unit               ?? '',
                'date_of_birth'        => $request->dateOfBirth        ?: null,
                'pistol_nomenclature'  => $request->pistolNomenclature ?? '',
                'pistol_serial_number' => $request->pistolSerialNumber ?? '',
                'qty_ammo'             => (int) ($request->qtyAmmo     ?? 0),
                'email'                => $request->email              ?? null,
                'approved_status'      => 'pending',
                'status'               => 'active',
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);
            $newRow = DB::table('personnel')->where('id', $id)->first();
            $name   = trim(($newRow->rank ?? '') . ' ' . ($newRow->last_name ?? '') . ', ' . ($newRow->first_name ?? ''));

            auditLog('personnel_added', $name, ['item_number' => $newRow->item_number]);

            DB::table('notifications')->insert([
                'type'           => 'personnel_added',
                'title'          => 'New Personnel Added',
                'message'        => "Admin has added a new personnel record: {$name}.",
                'personnel_name' => $name,
                'personnel_id'   => $newRow->item_number,
                'read_by_admin'  => true,
                'read_by_staff'  => false,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return response()->json([
                'success' => true,
                'data'    => [
                    'itemNumber'         => $newRow->item_number,
                    'dateOfValidity'     => $newRow->date_of_validity     ?? '',
                    'rank'               => $newRow->rank                 ?? '',
                    'lastName'           => $newRow->last_name            ?? '',
                    'firstName'          => $newRow->first_name           ?? '',
                    'middleName'         => $newRow->middle_name          ?? '',
                    'afpSerialNumber'    => $newRow->afp_serial_number    ?? '',
                    'afosMos'            => $newRow->afos_mos             ?? '',
                    'branch'             => $newRow->branch               ?? '',
                    'unit'               => $newRow->unit                 ?? '',
                    'dateOfBirth'        => $newRow->date_of_birth        ?? '',
                    'pistolNomenclature' => $newRow->pistol_nomenclature  ?? '',
                    'pistolSerialNumber' => $newRow->pistol_serial_number ?? '',
                    'qtyAmmo'            => $newRow->qty_ammo             ?? 0,
                    'approvedStatus'     => $newRow->approved_status      ?? 'pending',
                    'email'              => $newRow->email                ?? '',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    })->name('admin.personnel.store');

    Route::put('/personnel-data/{id}', function (Request $request, $id) {
        DB::table('personnel')
            ->where('item_number', $id)
            ->update([
                'date_of_validity'     => $request->dateOfValidity     ?: null,
                'rank'                 => $request->rank               ?? '',
                'last_name'            => $request->lastName           ?? '',
                'first_name'           => $request->firstName          ?? '',
                'middle_name'          => $request->middleName         ?? '',
                'afp_serial_number'    => $request->afpSerialNumber    ?? '',
                'afos_mos'             => $request->afosMos            ?? '',
                'branch'               => $request->branch             ?? '',
                'unit'                 => $request->unit               ?? '',
                'date_of_birth'        => $request->dateOfBirth        ?: null,
                'pistol_nomenclature'  => $request->pistolNomenclature ?? '',
                'pistol_serial_number' => $request->pistolSerialNumber ?? '',
                'qty_ammo'             => (int) ($request->qtyAmmo     ?? 0),
                'email'                => $request->email              ?? null,
                'approved_status'      => $request->approvedStatus     ?? 'pending',
                'updated_at'           => now(),
            ]);
        $updated = DB::table('personnel')->where('item_number', $id)->first();
        $name    = trim(($updated->rank ?? '') . ' ' . ($updated->last_name ?? '') . ', ' . ($updated->first_name ?? ''));

        auditLog('personnel_updated', $name, ['item_number' => $id]);

        DB::table('notifications')->insert([
            'type'           => 'personnel_updated',
            'title'          => 'Personnel Record Updated',
            'message'        => "Admin has updated the record of {$name}.",
            'personnel_name' => $name,
            'personnel_id'   => $id,
            'read_by_admin'  => true,
            'read_by_staff'  => false,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'itemNumber'         => $updated->item_number,
                'dateOfValidity'     => $updated->date_of_validity     ?? '',
                'rank'               => $updated->rank                 ?? '',
                'lastName'           => $updated->last_name            ?? '',
                'firstName'          => $updated->first_name           ?? '',
                'middleName'         => $updated->middle_name          ?? '',
                'afpSerialNumber'    => $updated->afp_serial_number    ?? '',
                'afosMos'            => $updated->afos_mos             ?? '',
                'branch'             => $updated->branch               ?? '',
                'unit'               => $updated->unit                 ?? '',
                'dateOfBirth'        => $updated->date_of_birth        ?? '',
                'pistolNomenclature' => $updated->pistol_nomenclature  ?? '',
                'pistolSerialNumber' => $updated->pistol_serial_number ?? '',
                'qtyAmmo'            => $updated->qty_ammo             ?? 0,
                'approvedStatus'     => $updated->approved_status      ?? 'pending',
                'email'              => $updated->email                ?? '',
            ],
        ]);
    })->name('admin.personnel.update');

    Route::delete('/personnel-data/{id}', function ($id) {
        $p = DB::table('personnel')->where('item_number', $id)->first();

        DB::table('personnel')
            ->where('item_number', $id)
            ->update(['archived_at' => now(), 'updated_at' => now()]);

        if ($p) {
            $name = trim(($p->rank ?? '') . ' ' . ($p->last_name ?? '') . ', ' . ($p->first_name ?? ''));

            auditLog('personnel_archived', $name, ['item_number' => $id]);

            DB::table('notifications')->insert([
                'type'           => 'personnel_archived',
                'title'          => 'Personnel Archived',
                'message'        => "Admin has archived the record of {$name}.",
                'personnel_name' => $name,
                'personnel_id'   => $id,
                'read_by_admin'  => true,
                'read_by_staff'  => false,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        return response()->json(['success' => true]);
    })->name('admin.personnel.delete');

    // ---- NOTIFICATIONS (ADMIN) ----
    Route::get('/notifications', function () {
        $notifications = DB::table('notifications')
            ->orderBy('created_at', 'desc')->limit(20)->get()
            ->map(fn($n) => [
                'id'            => $n->id,
                'type'          => $n->type,
                'title'         => $n->title,
                'message'       => $n->message,
                'personnelName' => $n->personnel_name,
                'read'          => (bool) $n->read_by_admin,
                'createdAt'     => $n->created_at,
            ]);
        $unreadCount = DB::table('notifications')->where('read_by_admin', false)->count();
        return response()->json(['success' => true, 'notifications' => $notifications, 'unreadCount' => $unreadCount]);
    })->name('admin.notifications');

    Route::post('/notifications/read', function () {
        DB::table('notifications')->update(['read_by_admin' => true]);
        return response()->json(['success' => true]);
    })->name('admin.notifications.read');

    // ---- AUDIT LOG ----
    Route::get('/audit-log', function () {
        $user = (object) session('user');
        return view('admin_audit', compact('user'));
    })->name('admin.audit');

    Route::get('/audit-log-data', function (Request $request) {
        $query = DB::table('audit_logs')->orderBy('created_at', 'desc');

        if ($request->filled('action'))    { $query->where('action', $request->action); }
        if ($request->filled('user_name')) { $query->where('user_name', 'like', '%' . $request->user_name . '%'); }
        if ($request->filled('date_from')) { $query->whereDate('created_at', '>=', $request->date_from); }
        if ($request->filled('date_to'))   { $query->whereDate('created_at', '<=', $request->date_to); }

        $logs = $query->limit(200)->get()->map(fn($l) => [
            'id'        => $l->id,
            'userName'  => $l->user_name,
            'userRole'  => $l->user_role,
            'action'    => $l->action,
            'target'    => $l->target,
            'details'   => json_decode($l->details, true),
            'ipAddress' => $l->ip_address,
            'createdAt' => $l->created_at,
        ]);

        return response()->json(['success' => true, 'data' => $logs]);
    })->name('admin.audit.data');

    // ---- ICS ----
    Route::get('/ics', function () {
        $user = (object) session('user');
        return view('admin_ics', compact('user'));
    })->name('admin.ics');

    Route::get('/ics-data', function () {
        $data = DB::table('ics_settings')->first();
        return response()->json(['success' => true, 'data' => $data ? (array) $data : null]);
    })->name('admin.ics.data');

    Route::post('/ics-store', function (Request $request) {
        $data     = $request->except(['_token']);
        $existing = DB::table('ics_settings')->first();
        if ($existing) {
            DB::table('ics_settings')->update(array_merge($data, ['updated_at' => now()]));
        } else {
            DB::table('ics_settings')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));
        }
        return response()->json(['success' => true]);
    })->name('admin.ics.store');

    Route::get('/icsform', function () {
        $user = (object) session('user');
        return view('admin_icsform', compact('user'));
    })->name('admin.icsform');

    // ---- REPORTS ----
    Route::get('/reports', function () {
        $user = (object) session('user');
        return view('admin_reports', compact('user'));
    })->name('admin.reports');

    // ---- ARCHIVE ----
    Route::get('/archive', function () {
        $user = (object) session('user');
        return view('admin_archive', compact('user'));
    })->name('admin.archive');

    Route::get('/archive-data', function () {
        $archived = DB::table('personnel')->whereNotNull('archived_at')->get()
                        ->map(fn($p) => [
                            'itemNumber'   => $p->item_number ?? '',
                            'rank'         => $p->rank        ?? '',
                            'lastName'     => $p->last_name   ?? '',
                            'firstName'    => $p->first_name  ?? '',
                            'unit'         => $p->unit        ?? '',
                            'dateArchived' => $p->archived_at ?? '',
                        ]);
        return response()->json(['success' => true, 'data' => $archived]);
    })->name('admin.archive.data');

    Route::post('/archive-restore', function (Request $request) {
        DB::table('personnel')
            ->where('item_number', $request->input('id'))
            ->update(['archived_at' => null, 'updated_at' => now()]);

        auditLog('personnel_restored', null, ['item_number' => $request->input('id')]);

        return response()->json(['success' => true]);
    })->name('admin.archive.restore');

    Route::delete('/archive-data/{id}', function ($id) {
        $p = DB::table('personnel')->where('item_number', $id)->first();
        DB::table('personnel')->where('item_number', $id)->delete();

        if ($p) {
            $name = trim(($p->rank ?? '') . ' ' . ($p->last_name ?? '') . ', ' . ($p->first_name ?? ''));
            auditLog('personnel_deleted', $name, ['item_number' => $id]);
        }

        return response()->json(['success' => true]);
    })->name('admin.archive.delete');

    // ---- USERS ----
    Route::get('/users', function () {
        $user = (object) session('user');
        return view('admin_users', compact('user'));
    })->name('admin.users');

    Route::get('/users-data', function () {
       $users = DB::table('users')->select('id', 'name', 'email', 'role', 'status', 'created_at')->get()
            ->map(fn($u) => [
                'username' => $u->email,
                'fullName' => $u->name,
                'role'     => ucfirst($u->role ?? 'staff'),
                'status'   => ucfirst($u->status ?? 'Active'),
            ]);
        return response()->json(['success' => true, 'data' => $users]);
    })->name('admin.users.data');

    Route::post('/users-store', function (Request $request) {
        $request->validate([
            'username' => 'required|email|unique:users,email',
            'fullName' => 'required|string',
            'role'     => 'required|in:admin,staff',
            'password' => 'required|min:6',
        ]);
        DB::table('users')->insert([
            'name'       => $request->fullName,
            'email'      => $request->username,
            'password'   => bcrypt($request->password),
            'role'       => $request->role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        auditLog('user_created', $request->username, ['role' => $request->role]);

        return response()->json(['success' => true]);
    })->name('admin.users.store');

    Route::put('/users-update', function (Request $request) {
        DB::table('users')
            ->where('email', $request->username)
            ->update(['name' => $request->fullName, 'role' => strtolower($request->role), 'status' => $request->status ?? 'Active', 'updated_at' => now()]);

        auditLog('user_updated', $request->username, ['new_role' => $request->role]);

        return response()->json(['success' => true]);
    })->name('admin.users.update');

}); // END ADMIN GROUP

// =====================================================
// ===== STAFF ROUTES ==================================
// =====================================================
Route::middleware('check.session:staff')->prefix('staff')->group(function () {

    // ---- DASHBOARD ----
    Route::get('/dashboard', function () {
        $user = (object) session('user');
        return view('staff_dashboard', compact('user'));
    })->name('staff.dashboard');

    Route::get('/dashboard-data', function () {
        $all = DB::table('personnel')->whereNull('archived_at')->get();

        
$totalNew      = $all->filter(fn($p) => ($p->approved_status ?? '') === 'new')->count();
$totalRenewed  = $all->filter(fn($p) => ($p->approved_status ?? '') === 'renewed')->count();
$withinRenewal = $all->filter(fn($p) => ($p->approved_status ?? '') === 'within')->count();
$expired       = $all->filter(fn($p) => ($p->approved_status ?? '') === 'expired')->count();
$pending       = $all->filter(fn($p) => ($p->approved_status ?? '') === 'pending')->count();

        $personnel = $all->map(fn($p) => [
    'itemNumber'         => $p->item_number          ?? '',
    'dateOfValidity'     => $p->date_of_validity     ?? '',
    'rank'               => $p->rank                 ?? '',
    'lastName'           => $p->last_name            ?? '',
    'firstName'          => $p->first_name           ?? '',
    'middleName'         => $p->middle_name          ?? '',
    'afpSerialNumber'    => $p->afp_serial_number    ?? '',
    'afosMos'            => $p->afos_mos             ?? '',
    'branch'             => $p->branch               ?? '',
    'unit'               => $p->unit                 ?? '',
    'dateOfBirth'        => $p->date_of_birth        ?? '',
    'pistolNomenclature' => $p->pistol_nomenclature  ?? '',
    'pistolSerialNumber' => $p->pistol_serial_number ?? '',
    'qtyAmmo'            => $p->qty_ammo             ?? 0,
    'approvedStatus'     => $p->approved_status      ?? 'pending',
    'email'              => $p->email                ?? 'zelle.buster12@gmail.com',
]);
       return response()->json([
    'success'   => true,
    'metrics'   => compact('totalNew', 'totalRenewed', 'withinRenewal', 'expired', 'pending'),
    'personnel' => $personnel,
]);
    })->name('staff.dashboard.data');

    // ---- REGISTER PERSONNEL (STAFF) ----
    Route::post('/personnel', function (Request $request) {
        try {
           $body  = json_decode($request->getContent(), true) ?? [];
$email = $body['email'] ?? $request->input('email') ?? null;

$lastItem = DB::table('personnel')->max('item_number') ?? 0;
$id = DB::table('personnel')->insertGetId([
    'item_number'          => $lastItem + 1,
    'date_of_validity'     => $body['dateOfValidity']     ?? $request->dateOfValidity     ?: null,
    'rank'                 => $body['rank']               ?? $request->rank               ?? '',
    'last_name'            => $body['lastName']           ?? $request->lastName           ?? '',
    'first_name'           => $body['firstName']          ?? $request->firstName          ?? '',
    'middle_name'          => $body['middleName']         ?? $request->middleName         ?? '',
    'afp_serial_number'    => $body['afpSerialNumber']    ?? $request->afpSerialNumber    ?? '',
    'afos_mos'             => $body['afosMos']            ?? $request->afosMos            ?? '',
    'branch'               => $body['branch']             ?? $request->branch             ?? '',
    'unit'                 => $body['unit']               ?? $request->unit               ?? '',
    'date_of_birth'        => $body['dateOfBirth']        ?? $request->dateOfBirth        ?: null,
    'pistol_nomenclature'  => $body['pistolNomenclature'] ?? $request->pistolNomenclature ?? '',
    'pistol_serial_number' => $body['pistolSerialNumber'] ?? $request->pistolSerialNumber ?? '',
    'qty_ammo'             => (int) ($body['qtyAmmo']     ?? $request->qtyAmmo            ?? 0),
    'email'                => $email, // ← now uses correctly decoded email
    'approved_status'      => 'new',
    'status'               => 'active',
    'created_at'           => now(),
    'updated_at'           => now(),
]);
            $newRow = DB::table('personnel')->where('id', $id)->first();
            $name   = trim(($newRow->rank ?? '') . ' ' . ($newRow->last_name ?? '') . ', ' . ($newRow->first_name ?? ''));

            auditLog('personnel_added_by_staff', $name, ['item_number' => $newRow->item_number]);

            DB::table('notifications')->insert([
                'type'           => 'personnel_added',
                'title'          => 'New Personnel Added by Staff',
                'message'        => "Staff has registered a new personnel: {$name}. Awaiting admin inspection.",
                'personnel_name' => $name,
                'personnel_id'   => $newRow->item_number,
                'read_by_admin'  => false,
                'read_by_staff'  => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return response()->json([
                'success' => true,
                'data'    => [
                    'itemNumber'         => $newRow->item_number,
                    'dateOfValidity'     => $newRow->date_of_validity     ?? '',
                    'rank'               => $newRow->rank                 ?? '',
                    'lastName'           => $newRow->last_name            ?? '',
                    'firstName'          => $newRow->first_name           ?? '',
                    'middleName'         => $newRow->middle_name          ?? '',
                    'afpSerialNumber'    => $newRow->afp_serial_number    ?? '',
                    'afosMos'            => $newRow->afos_mos             ?? '',
                    'branch'             => $newRow->branch               ?? '',
                    'unit'               => $newRow->unit                 ?? '',
                    'dateOfBirth'        => $newRow->date_of_birth        ?? '',
                    'pistolNomenclature' => $newRow->pistol_nomenclature  ?? '',
                    'pistolSerialNumber' => $newRow->pistol_serial_number ?? '',
                    'qtyAmmo'            => $newRow->qty_ammo             ?? 0,
                    'approvedStatus'     => $newRow->approved_status      ?? 'new',
                    'email'              => $newRow->email                ?? '',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    })->name('staff.personnel.store');

    // ---- NOTIFICATIONS (STAFF) ----

    // ---- NOTIFICATIONS (STAFF) ----
    Route::get('/notifications', function () {
        $notifications = DB::table('notifications')
            ->orderBy('created_at', 'desc')->limit(20)->get()
            ->map(fn($n) => [
                'id'            => $n->id,
                'type'          => $n->type,
                'title'         => $n->title,
                'message'       => $n->message,
                'personnelName' => $n->personnel_name,
                'read'          => (bool) $n->read_by_staff,
                'createdAt'     => $n->created_at,
            ]);
        $unreadCount = DB::table('notifications')->where('read_by_staff', false)->count();
        return response()->json(['success' => true, 'notifications' => $notifications, 'unreadCount' => $unreadCount]);
    })->name('staff.notifications');

    Route::post('/notifications/read', function () {
        DB::table('notifications')->update(['read_by_staff' => true]);
        return response()->json(['success' => true]);
    })->name('staff.notifications.read');

    // ---- APPROVAL — throttled: 30 changes per minute per user ----
    Route::post('/personnel/{id}/approve', function (Request $request, $id) {
        $request->validate([
            'approvedStatus' => 'required|in:pending,renewed,within,expired',
        ]);

        DB::table('personnel')
            ->where('item_number', $id)
            ->update(['approved_status' => $request->approvedStatus, 'updated_at' => now()]);

        $p    = DB::table('personnel')->where('item_number', $id)->first();
        $name = trim(($p->rank ?? '') . ' ' . ($p->last_name ?? '') . ', ' . ($p->first_name ?? ''));

        $statusLabels = [
            'renewed' => 'Renewed',
            'within'  => 'Within Renewal Period',
            'expired' => 'Expired',
            'pending' => 'Pending',
        ];
        $statusLabel = $statusLabels[$request->approvedStatus] ?? $request->approvedStatus;

        auditLog('approval_changed', $name, [
            'item_number' => $id,
            'new_status'  => $request->approvedStatus,
        ]);

        DB::table('notifications')
            ->where('personnel_id', $id)
            ->where('type', 'approval_changed')
            ->delete();

        DB::table('notifications')->insert([
            'type'           => 'approval_changed',
            'title'          => 'Approval Status Updated',
            'message'        => "Staff has set {$name}'s approval status to {$statusLabel}.",
            'personnel_name' => $name,
            'personnel_id'   => $id,
            'read_by_admin'  => false,
            'read_by_staff'  => true,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json(['success' => true]);
    })->middleware('throttle:approve')->name('staff.personnel.approve');

    // ---- EMAIL NOTIFY — throttled: 10 sends per minute per user ----
    Route::post('/personnel/{id}/notify', function (Request $request, $id) {
    $request->validate([
        'email'   => 'required|email',
        'message' => 'required|string|max:2000',
    ]);

    $personnel = DB::table('personnel')->where('item_number', $id)->first();
    if (!$personnel) {
        return response()->json(['success' => false, 'error' => 'Personnel not found.'], 404);
    }

    if (empty($personnel->email)) {
        DB::table('personnel')
            ->where('item_number', $id)
            ->update(['email' => $request->email, 'updated_at' => now()]);
    }

    $name = trim(($personnel->rank ?? '') . ' ' . ($personnel->last_name ?? '') . ', ' . ($personnel->first_name ?? ''));

    try {
        $testEmail = 'zelle.buster12@gmail.com'; // ← PUT YOUR GMAIL HERE

        \Illuminate\Support\Facades\Mail::to($testEmail) // ← sends to your Gmail always
            ->send(new \App\Mail\PersonnelNotifyMail($name, $request->message));

            auditLog('email_sent', $name, [
                'item_number' => $id,
                'email'       => $request->email,
            ]);

            DB::table('notifications')->insert([
                'type'           => 'email_sent',
                'title'          => 'Notification Email Sent',
                'message'        => "Staff has sent a renewal notification email to {$name}.",
                'personnel_name' => $name,
                'personnel_id'   => $id,
                'read_by_admin'  => false,
                'read_by_staff'  => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Email sent successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    })->middleware('throttle:notify')->name('staff.personnel.notify');

}); // END STAFF GROUP

// ===== FORGOT PASSWORD =====
Route::post('/forgot-password/send-otp',   [ForgotPasswordController::class, 'sendOtp']);
Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
Route::post('/forgot-password/reset',      [ForgotPasswordController::class, 'resetPassword']);
Route::get('send-mail', [EmailsController::class, 'renewalMail']);

