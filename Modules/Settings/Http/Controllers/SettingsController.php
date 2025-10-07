<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Rawilk\Settings\Facades\Settings;

class SettingsController extends Controller
{
    /**
     * Display a listing of the system settings page.
     *
     * @return \Illuminate\View\View The view showing the system settings page.
     *
     * @note:
     * - This method is responsible for returning the "settings::index" view, which is likely the main page for system settings.
     * - It passes a title (`'System Setting'`) to the view, which may be used for the page header or navigation.
     */
    public function index()
    {
        return view('settings::index', [
            'title' => 'System Setting',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * This method handles the storage of system settings. It validates the incoming request data, processes any file uploads,
     * and stores the settings in the application.
     *
     * @param Request $request The incoming request containing the settings data.
     * @return \Illuminate\Http\RedirectResponse Redirects the user back with a success message.
     *
     * @note:
     * - The method validates the incoming data to ensure that the required fields meet certain criteria (e.g., image file types, URL format, string length).
     * - It handles optional file uploads (logo, favicon, footer logo, and slider images) and stores them in the 'settings' directory within the public disk.
     * - Once the validation and file uploads are complete, the settings are saved using `Settings::set()`.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'website_name'       => 'required|string|max:255',
            'logo'               => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
            'favicon'            => 'nullable|image|mimes:ico,png|max:1024',
            'footer_logo'        => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
            'footer_description' => 'nullable|string',
            'facebook_link'      => 'nullable|url',
            'x_link'             => 'nullable|url',
            'instagram_link'     => 'nullable|url',
            'youtube_link'       => 'nullable|url',
            'pinterest_link'     => 'nullable|url',
            'mobile'             => 'nullable|string|max:20',
            'slider_images.*'    => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }
        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('settings', 'public');
        }
        if ($request->hasFile('footer_logo')) {
            $data['footer_logo'] = $request->file('footer_logo')->store('settings', 'public');
        }

        foreach ($data as $key => $value) {
            Settings::set($key, $value);
        }

        return redirect()->back()->with('success', 'Settings saved successfully!');
    }
}
