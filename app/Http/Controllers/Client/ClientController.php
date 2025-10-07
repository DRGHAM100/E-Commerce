<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Rawilk\Settings\Facades\Settings;

class ClientController extends Controller
{
    /**
     * Display the home page with featured categories and recent arrivals.
     *
     * This method prepares the data needed for the client-side homepage:
     * - SEO meta tags (title, keywords, description)
     * - Featured categories for the home screen
     * - Recent arrivals: latest active products grouped by unique categories
     *
     * The recent arrivals section shows up to 5 categories, each with their latest 8 products.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $data['title'] = 'Home';
        $data['meta_title'] = Settings::get('website_name') ?: 'Drgham Dakhol- eCommerce';
        $data['meta_keywords'] = '';
        $data['meta_description'] = '';
        $data['home_categories'] = Category::where('home_screen', true)->get();
        $latestProductCategories = Product::where('active', 1)
            ->with('category')
            ->latest()
            ->get()
            ->pluck('category')
            ->unique('id')
            ->take(5);

        $data['recent_arrivals'] = $latestProductCategories->map(function ($category) {
            $category->setRelation('products', $category->products()
                ->where('active', 1)
                ->latest()
                ->take(8)
                ->get());
            return $category;
        });
        return view('client.welcome',$data);
    }

    /**
     * Display the About Us page.
     *
     * This method prepares the necessary data for the client-side About Us page:
     * - Page title
     * - SEO meta tags (title, keywords, description)
     *
     * @return \Illuminate\View\View
     */
    public function aboutUs()
    {
        $data['title'] = 'About Us';
        $data['meta_title'] = Settings::get('website_name') ?: 'Drgham Dakhol- eCommerce';
        $data['meta_keywords'] = '';
        $data['meta_description'] = '';
        return view('client.about_us',$data);
    }

    /**
     * Display the Contact Us page.
     *
     * This method prepares the necessary data for the client-side Contact Us page:
     * - Page title
     * - SEO meta tags (title, keywords, description)
     *
     * @return \Illuminate\View\View
     */
    public function contactUs()
    {
        $data['title'] = 'Contact Us';
        $data['meta_title'] = Settings::get('website_name') ?: 'Drgham Dakhol- eCommerce';
        $data['meta_keywords'] = '';
        $data['meta_description'] = '';
        return view('client.contact_us',$data);
    }

    /**
     * Display the Terms and Conditions page.
     *
     * This method prepares the necessary data for the client-side Terms and Conditions page:
     * - Page title
     * - SEO meta tags (title, keywords, description)
     *
     * @return \Illuminate\View\View
     */
    public function termsAndConditions()
    {
        $data['title'] = 'Terms and conditions';
        $data['meta_title'] = Settings::get('website_name') ?: 'Drgham Dakhol- eCommerce';
        $data['meta_keywords'] = '';
        $data['meta_description'] = '';
        return view('client.terms_conditions',$data);
    }

    /**
     * Display the Privacy Policy page.
     *
     * This method prepares the necessary data for the client-side Privacy Policy page:
     * - Page title
     * - SEO meta tags (title, keywords, description)
     *
     * @return \Illuminate\View\View
     */
    public function privacyPolicy()
    {
        $data['title'] = 'Privacy Policy';
        $data['meta_title'] = Settings::get('website_name') ?: 'Drgham Dakhol- eCommerce';
        $data['meta_keywords'] = '';
        $data['meta_description'] = '';
        return view('client.privacy_policy',$data);
    }

    /**
     * Display the authenticated client's account page with their orders.
     *
     * This method retrieves all orders created by the currently logged-in client,
     * sorted by the most recent first, and passes them to the account view.
     *
     * @return \Illuminate\View\View
     */
    public function myAccount()
    {
        $data['orders'] = Order::where('created_by', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

        return view('client.account',$data);
    }

    /**
     * Update the authenticated client's account information.
     *
     * This method allows the logged-in user to update their name, email, and password.
     * Password changes require confirmation and verification of the current password.
     *
     * Validation rules:
     * - 'name' is required, string, max 191 chars
     * - 'email' is required, unique except for the current user
     * - 'password' is optional, must be confirmed, min 6 chars
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'       => 'required|string|max:191',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'password'   => 'nullable|confirmed|min:6',
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
            $user->password = bcrypt($request->password);
        }

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
