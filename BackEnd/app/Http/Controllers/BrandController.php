<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{
    /**
     * ============================================================
     * BRAND LOG DATA
     * ============================================================
     */
    private function brandLogData(Brand $brand): array
    {
        return [
            'id' => $brand->id,
            'name' => $brand->name,
            'description' => $brand->description,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $brand = Brand::latest()->get();

            if ($brand->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Brand Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Brand All Get Successfully",
                'data' => $brand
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
                'name' => 'required|string|min:3',
                'description' => 'nullable|string'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $brand = Brand::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'BRAND',
                'Created brand: ' . $brand->name,
                null,
                $this->brandLogData($brand)
            );

            return response()->json([
                'status' => true,
                'message' => "Create Brand Successfully",
                'data' => $brand
            ], 201);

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

            $brand = Brand::find($id);

            if (!$brand) {
                return response()->json([
                    'status' => false,
                    'message' => "Brand Not Found To Show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Brand Get By Id Successfully",
                'data' => $brand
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

            $brand = Brand::find($id);

            if (!$brand) {
                return response()->json([
                    'status' => false,
                    'message' => "Brand Not Found To Update"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->brandLogData($brand);

            $validated = Validator::make($request->all(), [
                'name' => 'required|string|min:3',
                'description' => 'nullable|string'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $brand->update($data);

            // Get latest values
            $brand->refresh();

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues = $this->brandLogData($brand);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'BRAND',
                'Updated brand: ' . $brand->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Brand Update Successfully",
                'data' => $brand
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

            $brand = Brand::find($id);

            if (!$brand) {
                return response()->json([
                    'status' => false,
                    'message' => "Brand Not Found To delete"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->brandLogData($brand);

            $brand->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'BRAND',
                'Deleted brand: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Brand Deleted Successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}