<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;
use App\Helpers\ActivityLogger;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    public function index(Request $request)
{
    // Auto-expire IDs past their expiration date
    Driver::where('status', 'active')
          ->whereNotNull('id_expiration_date')
          ->whereDate('id_expiration_date', '<', today())
          ->update(['status' => 'expired']);

    $query = Driver::query();

    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('first_name',    'like', '%' . $request->search . '%')
              ->orWhere('last_name',   'like', '%' . $request->search . '%')
              ->orWhere('body_number', 'like', '%' . $request->search . '%')
              ->orWhere('plate_number','like', '%' . $request->search . '%');
        });
    }

    if ($request->barangay)      $query->where('barangay',      $request->barangay);
    if ($request->toda)          $query->where('toda',          $request->toda);
    if ($request->vehicle_model) $query->where('vehicle_model', $request->vehicle_model);
    if ($request->status)        $query->where('status',        $request->status);

    // Sorting
    $sortable = ['last_name', 'barangay', 'toda', 'vehicle_model', 'created_at'];
    $sort     = in_array($request->sort, $sortable) ? $request->sort : null;
    $dir      = $request->dir === 'asc' ? 'asc' : 'desc';

    if ($sort) {
        $query->orderBy($sort, $dir);
    } else {
        $query->latest();
    }

    $drivers   = $query->paginate(10)->withQueryString();
    $barangays = Driver::select('barangay')->distinct()->pluck('barangay');
    $todas     = Driver::select('toda')->distinct()->pluck('toda');
    $models    = Driver::select('vehicle_model')->distinct()->pluck('vehicle_model');

    return view('drivers.index', compact('drivers', 'barangays', 'todas', 'models'));
}

    public function create()
    {
        if (!auth()->user()->hasPermission('create_drivers')) {
            return redirect()->back()->with('permission_error', "You don't have permission to register drivers.");
        }
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasPermission('create_drivers')) {
            return redirect()->back()->with('permission_error', "You don't have permission to register drivers.");
        }

        $request->validate([
            'first_name'                 => 'required|string|max:255',
            'last_name'                  => 'required|string|max:255',
            'middle_name'                => 'nullable|string|max:255',
            'birth_date'                 => 'required|date',
            'sex'                        => 'required|in:Male,Female',
            'civil_status'               => 'required|in:Single,Married,Widowed',
            'contact_number'             => 'required|string|max:20',
            'barangay'                   => 'required|string|max:255',
            'address'                    => 'required|string|max:255',
            'license_number'             => 'required|string|max:255',
            'license_expiration'         => 'required|date',
            'toda'                       => 'required|string|max:255',
            'body_number'                => 'required|string|max:255',
            'plate_number'               => 'required|string|max:255',
            'franchise_number'           => 'required|string|max:255',
            'vehicle_model'              => 'required|string|max:255',
            'id_issue_date'              => 'required|date',
            'id_expiration_date'         => 'required|date',
            'emergency_contact_name'     => 'required|string|max:255',
            'emergency_contact_number'   => 'required|string|max:20',
            'photo'                      => 'nullable|image|max:2048',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('drivers', 'public')
            : null;

        $driver = Driver::create([
            'id_number'                  => $this->generateID(),
            'first_name'                 => $request->first_name,
            'middle_name'                => $request->middle_name,
            'last_name'                  => $request->last_name,
            'birth_date'                 => $request->birth_date,
            'sex'                        => $request->sex,
            'civil_status'               => $request->civil_status,
            'contact_number'             => $request->contact_number,
            'emergency_contact_name'     => $request->emergency_contact_name,
            'emergency_contact_number'   => $request->emergency_contact_number,
            'address'                    => $request->address,
            'barangay'                   => $request->barangay,
            'license_number'             => $request->license_number,
            'license_expiration'         => $request->license_expiration,
            'toda'                       => $request->toda,
            'body_number'                => $request->body_number,
            'plate_number'               => $request->plate_number,
            'franchise_number'           => $request->franchise_number,
            'vehicle_model'              => $request->vehicle_model,
            'id_issue_date'              => $request->id_issue_date,
            'id_expiration_date'         => $request->id_expiration_date,
            'photo'                      => $photoPath,
            'status'                     => 'active',
        ]);

        $this->generateQR($driver);

        ActivityLogger::log(
            'created',
            "Registered driver {$driver->first_name} {$driver->last_name}",
            'Driver',
            $driver->id
        );

        return redirect()->route('drivers.show', $driver->id)
                         ->with('success', 'Driver registered successfully.');
    }

    public function show(Driver $driver)
    {
        return view('drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        if (!auth()->user()->hasPermission('edit_drivers')) {
            return redirect()->back()->with('permission_error', "You don't have permission to edit drivers.");
        }
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        if (!auth()->user()->hasPermission('edit_drivers')) {
            return redirect()->back()->with('permission_error', "You don't have permission to edit drivers.");
        }

        $request->validate([
            'first_name'                 => 'required|string|max:255',
            'last_name'                  => 'required|string|max:255',
            'middle_name'                => 'nullable|string|max:255',
            'birth_date'                 => 'required|date',
            'sex'                        => 'required|in:Male,Female',
            'civil_status'               => 'required|in:Single,Married,Widowed',
            'contact_number'             => 'required|string|max:20',
            'barangay'                   => 'required|string|max:255',
            'address'                    => 'required|string|max:255',
            'license_number'             => 'required|string|max:255',
            'license_expiration'         => 'required|date',
            'toda'                       => 'required|string|max:255',
            'body_number'                => 'required|string|max:255',
            'plate_number'               => 'required|string|max:255',
            'franchise_number'           => 'required|string|max:255',
            'vehicle_model'              => 'required|string|max:255',
            'id_issue_date'              => 'required|date',
            'id_expiration_date'         => 'required|date',
            'emergency_contact_name'     => 'required|string|max:255',
            'emergency_contact_number'   => 'required|string|max:20',
            'photo'                      => 'nullable|image|max:2048',
        ]);

        $photoPath = $driver->photo;

        if ($request->hasFile('photo')) {
            if ($driver->photo && File::exists(storage_path('app/public/' . $driver->photo))) {
                File::delete(storage_path('app/public/' . $driver->photo));
            }
            $photoPath = $request->file('photo')->store('drivers', 'public');
        }

        $driver->update([
            'first_name'                 => $request->first_name,
            'middle_name'                => $request->middle_name,
            'last_name'                  => $request->last_name,
            'birth_date'                 => $request->birth_date,
            'sex'                        => $request->sex,
            'civil_status'               => $request->civil_status,
            'contact_number'             => $request->contact_number,
            'emergency_contact_name'     => $request->emergency_contact_name,
            'emergency_contact_number'   => $request->emergency_contact_number,                         
            'address'                    => $request->address,
            'barangay'                   => $request->barangay,
            'license_number'             => $request->license_number,
            'license_expiration'         => $request->license_expiration,
            'toda'                       => $request->toda,
            'body_number'                => $request->body_number,
            'plate_number'               => $request->plate_number,
            'franchise_number'           => $request->franchise_number,
            'vehicle_model'              => $request->vehicle_model,
            'id_issue_date'              => $request->id_issue_date,
            'id_expiration_date'         => $request->id_expiration_date,
            'status'                     => $request->status,
            'photo'                      => $photoPath,
        ]);

        ActivityLogger::log(
            'updated',
            "Updated driver {$driver->first_name} {$driver->last_name}",
            'Driver',
            $driver->id
        );

        return redirect()->route('drivers.show', $driver->id)
                         ->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        if (!auth()->user()->hasPermission('delete_drivers')) {
            return redirect()->back()->with('permission_error', "You don't have permission to delete drivers.");
        }

        $name = "{$driver->first_name} {$driver->last_name}";

        if ($driver->photo && File::exists(storage_path('app/public/' . $driver->photo))) {
            File::delete(storage_path('app/public/' . $driver->photo));
        }
        if ($driver->qr_code && File::exists(storage_path('app/public/' . $driver->qr_code))) {
            File::delete(storage_path('app/public/' . $driver->qr_code));
        }

        $driver->delete();

        ActivityLogger::log('deleted', "Deleted driver {$name}", 'Driver');

        return redirect()->route('drivers.index')
                         ->with('success', 'Driver deleted successfully.');
    }

    public function forceDelete(Request $request, Driver $driver)
    {
        $request->validate(['pin' => 'required']);

        $superAdmin = \App\Models\User::where('role', 'super_admin')->first();

        if (!$superAdmin || !Hash::check($request->pin, $superAdmin->password)) {
            return back()->with('pin_error', 'Incorrect PIN. Deletion cancelled.');
        }

        $name = "{$driver->first_name} {$driver->last_name}";

        if ($driver->photo && File::exists(storage_path('app/public/' . $driver->photo))) {
            File::delete(storage_path('app/public/' . $driver->photo));
        }
        if ($driver->qr_code && File::exists(storage_path('app/public/' . $driver->qr_code))) {
            File::delete(storage_path('app/public/' . $driver->qr_code));
        }

        $driver->delete();

        ActivityLogger::log(
            'force_deleted',
            "Force-deleted driver {$name} using super admin PIN",
            'Driver'
        );

        return redirect()->route('drivers.index')
                         ->with('success', "Driver {$name} deleted.");
    }

    public function activate(Driver $driver)
    {
        if (!auth()->user()->hasPermission('change_status')) {
            return back()->with('permission_error', "You don't have permission to change driver status.");
        }
        $driver->update(['status' => 'active']);
        ActivityLogger::log('status_changed', "Activated driver {$driver->first_name} {$driver->last_name}", 'Driver', $driver->id);
        return back()->with('success', "{$driver->first_name} {$driver->last_name} has been activated.");
    }

    public function suspend(Driver $driver)
    {
        if (!auth()->user()->hasPermission('change_status')) {
            return back()->with('permission_error', "You don't have permission to change driver status.");
        }
        $driver->update(['status' => 'suspended']);
        ActivityLogger::log('status_changed', "Suspended driver {$driver->first_name} {$driver->last_name}", 'Driver', $driver->id);
        return back()->with('success', "{$driver->first_name} {$driver->last_name} has been suspended.");
    }

    public function expire(Driver $driver)
    {
        if (!auth()->user()->hasPermission('change_status')) {
            return back()->with('permission_error', "You don't have permission to change driver status.");
        }
        $driver->update(['status' => 'expired']);
        ActivityLogger::log('status_changed', "Expired driver {$driver->first_name} {$driver->last_name}", 'Driver', $driver->id);
        return back()->with('success', "{$driver->first_name} {$driver->last_name} has been marked as expired.");
    }

    public function verify($id)
    {
        $driver = Driver::where('id_number', $id)->firstOrFail();
        return view('verify', compact('driver'));
    }

    public function printID(Driver $driver)
    {
        if (!auth()->user()->hasPermission('print_ids')) {
            return back()->with('permission_error', "You don't have permission to print IDs.");
        }

        $folder = storage_path('app/public/qrcodes');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }
        if (!$driver->qr_code || !file_exists(storage_path('app/public/' . $driver->qr_code))) {
            $file = $folder . '/' . $driver->id_number . '.png';
            QrCode::format('png')->size(300)->generate(url('/verify/' . $driver->id_number), $file);
            $driver->update(['qr_code' => 'qrcodes/' . $driver->id_number . '.png']);
        }

        ActivityLogger::log('printed', "Printed ID for {$driver->first_name} {$driver->last_name}", 'Driver', $driver->id);

        $drivers = collect([$driver]);
        return view('drivers.idcard', compact('drivers'));
    }

    public function printBatch(Request $request)
    {
        if (!auth()->user()->hasPermission('print_ids')) {
            return back()->with('permission_error', "You don't have permission to print IDs.");
        }

        $ids     = explode(',', $request->query('ids', ''));
        $drivers = Driver::whereIn('id', $ids)->get();

        foreach ($drivers as $driver) {
            $folder = storage_path('app/public/qrcodes');
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }
            if (!$driver->qr_code || !file_exists(storage_path('app/public/' . $driver->qr_code))) {
                $file = $folder . '/' . $driver->id_number . '.png';
                QrCode::format('png')->size(300)->generate(url('/verify/' . $driver->id_number), $file);
                $driver->update(['qr_code' => 'qrcodes/' . $driver->id_number . '.png']);
            }
        }

        ActivityLogger::log('printed', "Batch printed IDs for " . $drivers->count() . " driver(s)");

        return view('drivers.idcard', compact('drivers'));
    }

    private function generateID(): string
    {
        $latest = Driver::latest()->first();
        $number = $latest ? intval(substr($latest->id_number, -4)) + 1 : 1;
        return 'MAB-TRI-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function generateQR(Driver $driver): void
    {
        $folder = storage_path('app/public/qrcodes');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $file = $folder . '/' . $driver->id_number . '.png';
        QrCode::format('png')->size(300)->generate(url('/verify/' . $driver->id_number), $file);

        $driver->update([
            'qr_code' => 'qrcodes/' . $driver->id_number . '.png',
        ]);
    }
}