<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    /**
     * Display a listing of clients or return AJAX data for DataTables.
     *
     * This method serves two purposes:
     * 1. When accessed normally (non-AJAX), it renders the main clients list view.
     * 2. When accessed via AJAX (from DataTables), it fetches client records,
     *    formats them, and returns a JSON response for DataTables rendering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = User::getClient(); // Assuming this scopes to is_admin users

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('clients.edit', $row->id);
                        return '
                            <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to load clients data.'], 500);
            }
        }

        return view('client.list.index', [
            'title' => 'Clients List',
        ]);
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        return view('client.list.create', [
            'title' => 'Add New Client',
        ]);
    }

    /**
     * Store a newly created client in the database.
     *
     * This method handles the creation of a new client user.
     * It validates the request data, hashes the password, and inserts
     * a new record into the `users` table with `is_admin = false`.
     *
     * On success: redirects to the clients list page with a success message.
     * On failure: redirects back with an error flash message.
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
                'is_admin' => false,
                'active'   => $request->has('active'),
            ]);

            return redirect()->route('clients.index')->with('success', 'Client created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create client. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);

            return view('client.list.edit', [
                'title' => 'Edit Client',
                'user'  => $user,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('clients.index')->withErrors(['error' => 'Client not found.']);
        }
    }

    /**
     * Update the specified client in storage.
     *
     * This method handles updating an existing client user's data.
     * It validates the input, hashes the password if provided, and updates
     * the client record in the database.
     *
     * On success: redirects to the clients list page with a success message.
     * On failure: redirects back with an error message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the client to update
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

            return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update client.']);
        }
    }

     /**
     * Soft delete the specified client.
     *
     * This method performs a soft delete on a client user record — meaning
     * the record is not permanently removed from the database (requires
     * the `SoftDeletes` trait in the `User` model).
     *
     * The method returns a JSON response, making it ideal for use with
     * AJAX-based DataTable delete actions.
     *
     * On success: returns JSON { success: true, message: '...' }
     * On failure: returns JSON { error: '...' } with status code 500.
     *
     * @param  int  $id  The ID of the client to delete
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete client.'], 500);
        }
    }
}
