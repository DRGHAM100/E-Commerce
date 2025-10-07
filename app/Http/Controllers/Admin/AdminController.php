<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    /**
     * Display a listing of admin users.
     *
     * This method serves two purposes:
     * 1. If the request is a standard HTTP request, it returns the 'admin.list.index' view.
     * 2. If the request is an AJAX call (typically from DataTables), it fetches admin users
     *    and returns them in a JSON response formatted for DataTables.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = User::getAdmin(); // Assuming this scopes to is_admin users

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('list.edit', $row->id);
                        return '
                            <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to load admin data.'], 500);
            }
        }

        return view('admin.list.index', [
            'title' => 'Admin List',
        ]);
    }

    /**
     * Show the form for creating a new admin.
     */
    public function create()
    {
        return view('admin.list.create', [
            'title' => 'Add New Admin',
        ]);
    }

    /**
     * Store a newly created admin in the database.
     *
     * This method handles form submissions for creating a new admin user.
     * It validates the incoming request, hashes the password, and inserts
     * a new admin record into the `users` table.
     *
     * On success: redirects to the admin list page with a success message.
     * On failure: returns back with an error flash message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'active'   => 'nullable',
        ]);

        try {
            User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_admin' => true,
                'active'   => $request->has('active'),
            ]);

            return redirect()->route('list.index')->with('success', 'Admin created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create admin. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified admin.
     */
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);

            return view('admin.list.edit', [
                'title' => 'Edit Admin',
                'user'  => $user,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('list.index')->withErrors(['error' => 'Admin not found.']);
        }
    }

    /**
     * Update the specified admin in storage.
     *
     * This method handles updating an existing admin user's information.
     * It performs validation, conditionally hashes a new password if provided,
     * and updates the admin record in the database.
     *
     * On success: redirects to the admin list page with a success message.
     * On failure: returns back with an error flash message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the admin to update
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        try {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->active = $request->has('active') ? 1 : 0;

            $user->save();

            return redirect()->route('list.index')->with('success', 'Admin updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update admin.']);
        }
    }

    /**
     * Soft delete the specified admin.
     *
     * This method performs a soft delete on an admin user, ensuring that
     * the record is not permanently removed from the database (assuming
     * the User model uses the SoftDeletes trait).
     *
     * The response is JSON-formatted, making it suitable for AJAX-based
     * delete operations in a DataTable or similar UI.
     *
     * On success: returns JSON with success status and message.
     * On failure: returns a 500 JSON error response.
     *
     * @param  int  $id  The ID of the admin to delete
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return response()->json(['success' => true, 'message' => 'Admin deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete admin.'], 500);
        }
    }
}
