<?php

namespace Modules\Product\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Color;
use App\Models\SubCategory;

class ProductController extends Controller
{
    /**
     * Display a listing of brands or return AJAX data for DataTables.
     */
    public function index($slug, $subslug=null)
    {
        try {
            if(empty($slug))
            {
                abort(404);
            }

            if(empty($subslug))
            {
                $category = Category::whereSlug($slug)->firstOrFail();
            }
            else
            {
                $category = SubCategory::whereSlug($subslug)->firstOrFail();
            }

            return view('product::client.products.index', [
                'category' => $category,
                'products' => $category->products()->where('active', true)->paginate(9),
                'colors' => Color::active()->get(),
                'brands' => Brand::active()->get(),
                'meta_title' => $category->meta_title,
                'meta_keywords' => $category->meta_keywords,
                'meta_description' => $category->meta_description,
            ]);
        } catch (\Throwable $th) {
            abort(404);
        }
    }

    /**
     * Display a product image stored in storage/private/public/products
     *
     * @param string $filename The image file name
     * @return \Illuminate\Http\Response
     */
    public function showImage($filename)
    {
        $path = storage_path('app/private/public/products/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $file = file_get_contents($path);
        $type = mime_content_type($path);

        return response($file, 200)->header('Content-Type', $type);
    }

    /**
     * Filter and paginate products based on user-selected criteria.
     *
     * This method allows dynamic filtering of products on the frontend.
     *
     * Steps:
     * 1. Retrieve filter inputs from the request:
     *      - 'categories': array of sub-category IDs.
     *      - 'colors': array of color IDs.
     *      - 'brands': array of brand IDs.
     *      - 'price_min' and 'price_max': numeric range for product price (default 1 to 10000).
     *      - 'sort': sorting option ('popularity', 'rating', 'date').
     * 2. Cast priceMin and priceMax to float to ensure numeric comparison.
     * 3. Build the product query:
     *      - Only include active products.
     *      - Apply filters conditionally using `when()`:
     *          • Filter by sub-category IDs.
     *          • Filter by associated colors using `whereHas`.
     *          • Filter by brand IDs.
     *          • Filter by price range using `whereBetween`.
     * 4. Apply sorting:
     *      - 'rating' -> order by id (placeholder, could be extended to actual rating).
     *      - 'date' -> order by descending creation date.
     *      - 'popularity' (default) -> order by descending id.
     * 5. Paginate the results (9 products per page).
     * 6. Render the filtered products grid and pagination partials to HTML.
     * 7. Return a JSON response containing:
     *      - 'html': the products grid HTML.
     *      - 'pagination': the pagination HTML.
     *      - 'from', 'to': indices of current page items.
     *      - 'total': total number of filtered products.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        $categories = $request->input('categories', []);
        $colors = $request->input('colors', []);
        $brands = $request->input('brands', []);
        $priceMin = $request->input('price_min', 1);
        $priceMax = $request->input('price_max', 10000);
        $sort = $request->input('sort', 'popularity');
        $priceMin = (float) $priceMin;
        $priceMax = (float) $priceMax;

        $products = Product::where('active', true)
            ->when($categories, fn($q) => $q->whereIn('sub_category_id', $categories))
            ->when($colors, fn($q) => $q->whereHas('colors', fn($q2) => $q2->whereIn('colors.id', $colors)))
            ->when($brands, fn($q) => $q->whereIn('brand_id', $brands))
            ->when($priceMin && $priceMax, fn($q) => $q->whereBetween('price', [$priceMin, $priceMax]));

        switch($sort) {
            case 'rating':
                $products = $products->orderBy('id');
                break;
            case 'date':
                $products = $products->orderByDesc('created_at');
                break;
            case 'popularity':
            default:
                $products = $products->orderByDesc('id');
                break;
        }

        $products = $products->paginate(9);

        $html = view('product::client.products.partials.products_grid', compact('products'))->render();
        $pagination = view('product::client.products.partials.pagination', compact('products'))->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
            'from'       => $products->firstItem(),
            'to'         => $products->lastItem(),
            'total'      => $products->total()
        ]);
    }

    /**
     * Display the details of a single product along with related products.
     *
     * Steps:
     * 1. Retrieve the product by its ID, ensuring it is active.
     * 2. Fetch related products if the product belongs to a sub-category:
     *      - Exclude the current product from the results.
     *      - Filter by the same sub-category ID.
     *      - Limit the results to 10 products.
     *      - If no sub-category exists, return an empty array.
     * 3. Pass the product and related products to the client view for rendering.
     *
     * @param int $id The ID of the product to display.
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $product = Product::active()->findOrFail($id);
        $related_products = ($product->sub_category_id != null) ? Product::active()->where('id', '!=' ,$id)
        ->where('sub_category_id', $product->sub_category_id)
        ->limit(10)
        ->get() : [];
        return view("product::client.products.show", compact('product', 'related_products'));
    }

    /**
     * Performs a search query on products based on the provided search string.
     *
     * @param Request $request The incoming HTTP request containing the search query.
     * @return \Illuminate\Http\JsonResponse Returns a JSON response with the filtered products.
     *
     * @note:
     * - The search query must have at least 2 characters to proceed.
     * - If the query length is 5 or more, a full-text search using MATCH is used.
     * - If the query is shorter than 5 characters, a LIKE search is performed.
     */
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $products = Product::query()
            ->with('primaryImage')
            ->select('id', 'title', 'price')
            ->when(strlen($q) >= 5, function($query) use ($q){
                $query->whereRaw("MATCH(title, sku, slug) AGAINST(? IN BOOLEAN MODE)", [$q]);
            }, function($query) use ($q){
                $like = "%{$q}%";
                $query->where('title', 'LIKE', $like)
                    ->orWhere('sku', 'LIKE', $like)
                    ->orWhere('slug', 'LIKE', $like);
            })
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    /**
     * Loads additional reviews for a given product, starting from a specified offset.
     *
     * @param Product $product The product whose reviews are being loaded.
     * @return \Illuminate\View\View The HTML for the newly loaded reviews.
     *
     * @note:
     * - The offset is passed via query parameters to implement pagination (defaults to 0).
     * - The latest reviews are fetched in descending order based on creation date.
     * - A maximum of 5 reviews are returned per request to avoid overloading the page.
     * - The result is returned as a rendered view, suitable for insertion into an existing page.
     */
    public function loadMoreReviews(Product $product)
    {
        $offset = request()->query('offset', 0);
        $reviews = $product->reviews()->latest()->skip($offset)->take(5)->get();

        return view('product::client.products.product-reviews-load', compact('reviews'))->render();
    }
}
