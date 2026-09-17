<?php

namespace App\Http\Controllers;

use App\Models\ProductSpecification;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductSpecificationController extends Controller
{
    /**
     * ============================================================
     * PRODUCT SPECIFICATION LOG DATA
     * ============================================================
     */
    private function productSpecificationLogData(
        ProductSpecification $productSpecification
    ): array {
        return [
            'id' => $productSpecification->id,
            'product_id' => $productSpecification->product_id,
            'cpu_id' => $productSpecification->cpu_id,
            'ram_id' => $productSpecification->ram_id,
            'storage_id' => $productSpecification->storage_id,
            'price' => $productSpecification->price,
            'qty' => $productSpecification->qty,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            $productSpecifications = ProductSpecification::with([
                'product',
                'cpu',
                'ram',
                'storage'
            ])->latest()->get();

            if ($productSpecifications->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No Product Specifications Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'All Product Specifications Retrieved Successfully',
                'data' => $productSpecifications
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $validated = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'cpu_id' => 'required|exists:cpus,id',
                'ram_id' => 'required|exists:rams,id',
                'storage_id' => 'required|exists:storages,id',
                'price' => 'required|numeric|min:0',
                'qty' => 'required|integer|min:0',
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $productSpecificaion = ProductSpecification::create($data);

            $productSpecificaion->load([
                'product',
                'cpu',
                'ram',
                'storage'
            ]);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'PRODUCT SPECIFICATION',
                'Created product specification ID: ' .
                    $productSpecificaion->id,
                null,
                $this->productSpecificationLogData(
                    $productSpecificaion
                )
            );

            return response()->json([
                'status' => true,
                'message' => "Product Specification Created Successfully",
                'data' => $productSpecificaion
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {

            $productspecification = ProductSpecification::with([
                'product',
                'cpu',
                'ram',
                'storage'
            ])->find($id);

            if (!$productspecification) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        "Product Specification Not Found To Show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Peodcut Specification Get Successfully",
                'data' => $productspecification
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $productspecification =
                ProductSpecification::find($id);

            if (!$productspecification) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        "Product Specification Not Found To Show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues =
                $this->productSpecificationLogData(
                    $productspecification
                );

            $validated = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'cpu_id' => 'required|exists:cpus,id',
                'ram_id' => 'required|exists:rams,id',
                'storage_id' => 'required|exists:storages,id',
                'price' => 'required|numeric|min:0',
                'qty' => 'required|integer|min:0',
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $productspecification->update($data);

            $productspecification->refresh();

            $productspecification->load([
                'product',
                'cpu',
                'ram',
                'storage'
            ]);

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues =
                $this->productSpecificationLogData(
                    $productspecification
                );

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'PRODUCT SPECIFICATION',
                'Updated product specification ID: ' .
                    $productspecification->id,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' =>
                    "Product Specification Updated Succeessfylly",
                'data' => $productspecification
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $productspecification =
                ProductSpecification::find($id);

            if (!$productspecification) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        "Product Specification Not Found To Show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues =
                $this->productSpecificationLogData(
                    $productspecification
                );

            $productspecification->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'PRODUCT SPECIFICATION',
                'Deleted product specification ID: ' .
                    $oldValues['id'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' =>
                    "Product Specification Deleted Successfully"
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}