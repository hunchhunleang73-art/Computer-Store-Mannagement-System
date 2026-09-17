<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ActivityLog;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * ============================================================
     * Display a listing of the resource.
     * ============================================================
     */
    public function index()
    {
        try {

            $products = Product::with([
                'brand',
                'category',
                'productSpecifications.cpu',
                'productSpecifications.ram',
                'productSpecifications.storage'
            ])->latest()->get();

            if ($products->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product Not Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'All Products Get Successfully',
                'data' => $products
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * Store a newly created resource in storage.
     * ============================================================
     */
    public function store(Request $request)
    {
        try {

            $validated = Validator::make($request->all(), [
                'brand_id' => 'required|exists:brands,id',
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|min:3|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }


            // ====================================================
            // Default image values
            // ====================================================

            $image = null;
            $image_public_id = null;


            // ====================================================
            // Upload image to Cloudinary
            // ====================================================

            if ($request->hasFile('image')) {

                $upload = Cloudinary::upload(
                    $request->file('image')->getRealPath(),
                    [
                        'folder' => 'laravel_ImageFinal'
                    ]
                );

                $image = $upload->getSecurePath();
                $image_public_id = $upload->getPublicId();
            }


            // ====================================================
            // Create product
            // ====================================================

            $product = Product::create([
                'brand_id' => $request->brand_id,
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'image' => $image,
                'image_public_id' => $image_public_id,
            ]);


            // ====================================================
            // Activity Log - CREATE
            // ====================================================

            ActivityLog::log(
                'CREATE',
                'PRODUCT',
                'Created product: ' . $product->name,
                null,
                [
                    'id' => $product->id,
                    'brand_id' => $product->brand_id,
                    'category_id' => $product->category_id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'image' => $product->image,
                    'image_public_id' => $product->image_public_id,
                ]
            );


            return response()->json([
                'status' => true,
                'message' => 'Product Created Successfully',
                'data' => $product
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * Display the specified resource.
     * ============================================================
     */
    public function show(string $id)
    {
        try {

            $product = Product::with([
                'brand',
                'category',
                'productSpecifications.cpu',
                'productSpecifications.ram',
                'productSpecifications.storage'
            ])->find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product Not Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product Get Successfully',
                'data' => $product
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * Update the specified resource in storage.
     * ============================================================
     */
    public function update(Request $request, string $id)
    {
        try {

            // ====================================================
            // Find product
            // ====================================================

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product Not Found'
                ], 404);
            }


            // ====================================================
            // Save old values BEFORE updating
            // ====================================================

            $oldValues = [
                'id' => $product->id,
                'brand_id' => $product->brand_id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'description' => $product->description,
                'image' => $product->image,
                'image_public_id' => $product->image_public_id,
            ];


            // ====================================================
            // Validation
            // ====================================================

            $validated = Validator::make($request->all(), [
                'brand_id' => 'required|exists:brands,id',
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|min:3|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation Error',
                    'errors' => $validated->errors()
                ], 422);
            }


            // ====================================================
            // Update normal product information
            // ====================================================

            $product->brand_id = $request->brand_id;
            $product->category_id = $request->category_id;
            $product->name = $request->name;
            $product->description = $request->description;


            // ====================================================
            // If user uploads a new image
            // ====================================================

            if ($request->hasFile('image')) {

                // ------------------------------------------------
                // Delete old image from Cloudinary
                // ------------------------------------------------

                if ($product->image_public_id) {

                    Cloudinary::destroy(
                        $product->image_public_id
                    );
                }


                // ------------------------------------------------
                // Upload new image
                // ------------------------------------------------

                $upload = Cloudinary::upload(
                    $request->file('image')->getRealPath(),
                    [
                        'folder' => 'laravel_ImageFinal'
                    ]
                );


                // ------------------------------------------------
                // Save new Cloudinary information
                // ------------------------------------------------

                $product->image = $upload->getSecurePath();
                $product->image_public_id = $upload->getPublicId();
            }


            // ====================================================
            // Save changes
            // ====================================================

            $product->save();


            // ====================================================
            // Load relationships for frontend
            // ====================================================

            $product->load([
                'brand',
                'category',
                'productSpecifications.cpu',
                'productSpecifications.ram',
                'productSpecifications.storage'
            ]);


            // ====================================================
            // Activity Log - UPDATE
            // ====================================================

            $newValues = [
                'id' => $product->id,
                'brand_id' => $product->brand_id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'description' => $product->description,
                'image' => $product->image,
                'image_public_id' => $product->image_public_id,
            ];

            ActivityLog::log(
                'UPDATE',
                'PRODUCT',
                'Updated product: ' . $product->name,
                $oldValues,
                $newValues
            );


            return response()->json([
                'status' => true,
                'message' => 'Product Updated Successfully',
                'data' => $product
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * Remove the specified resource from storage.
     * ============================================================
     */
    public function destroy(string $id)
    {
        try {

            // ====================================================
            // Find product
            // ====================================================

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product Not Found'
                ], 404);
            }


            // ====================================================
            // Save old values BEFORE deleting
            // ====================================================

            $oldValues = [
                'id' => $product->id,
                'brand_id' => $product->brand_id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'description' => $product->description,
                'image' => $product->image,
                'image_public_id' => $product->image_public_id,
            ];


            // ====================================================
            // Delete image from Cloudinary
            // ====================================================

            if ($product->image) {

                $publicId = pathinfo(
                    parse_url($product->image, PHP_URL_PATH),
                    PATHINFO_FILENAME
                );

                cloudinary()->uploadApi()->destroy(
                    'laravel_ImageFinal/' . $publicId
                );
            }


            // ====================================================
            // Activity Log - DELETE
            // ====================================================

            ActivityLog::log(
                'DELETE',
                'PRODUCT',
                'Deleted product: ' . $product->name,
                $oldValues,
                null
            );


            // ====================================================
            // Delete product from database
            // ====================================================

            $product->delete();


            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully'
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed to delete product',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}