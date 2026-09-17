<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    /**
     * ============================================================
     * SUPPLIER LOG DATA
     * ============================================================
     */
    private function supplierLogData(Supplier $supplier): array
    {
        return [
            'id' => $supplier->id,
            'name' => $supplier->name,
            'phone' => $supplier->phone,
            'email' => $supplier->email,
            'address' => $supplier->address,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $supplier = Supplier::latest()->get();

            if ($supplier->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Supplier Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "All Supplier Get Successfully",
                'data' => $supplier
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
                'name' => [
                    'required',
                    'string',
                    'min:3',
                    'unique:suppliers,name'
                ],
                'phone' => [
                    'required',
                    'string',
                    'max:20'
                ],
                'email' => [
                    'required',
                    'email',
                    'unique:suppliers,email'
                ],
                'address' => [
                    'nullable',
                    'string'
                ],
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $supplier = Supplier::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'SUPPLIER',
                'Created supplier: ' . $supplier->name,
                null,
                $this->supplierLogData($supplier)
            );

            return response()->json([
                'status' => true,
                'message' => 'Supplier Created Successfully',
                'data' => $supplier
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
            $supplier = Supplier::find($id);

            if (!$supplier) {
                return response()->json([
                    'status' => false,
                    'message' => "Supplier Not Found To Show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Supplier Get By Id Sucessfully",
                'data' => $supplier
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
            $supplier = Supplier::find($id);

            if (!$supplier) {
                return response()->json([
                    'status' => false,
                    'messsage' => "Supplier Not Found Update"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->supplierLogData($supplier);

            $validated = Validator::make($request->all(), [
                'name' => [
                    'required',
                    'string',
                    'min:3',
                    Rule::unique('suppliers', 'name')
                        ->ignore($supplier->id)
                ],
                'phone' => [
                    'required',
                    'string',
                    'max:20'
                ],
                'email' => [
                    'required',
                    'email',
                    Rule::unique('suppliers', 'email')
                        ->ignore($supplier->id)
                ],
                'address' => [
                    'nullable',
                    'string'
                ],
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $supplier->update($data);

            // Get the latest values after update
            $supplier->refresh();

            $newValues = $this->supplierLogData($supplier);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'SUPPLIER',
                'Updated supplier: ' . $supplier->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => 'Supplier Updated Successfully',
                'data' => $supplier
            ], 201);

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
            $supplier = Supplier::find($id);

            if (!$supplier) {
                return response()->json([
                    'status' => false,
                    'message' => "Supplier Not Found To Delete"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->supplierLogData($supplier);

            $supplier->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'SUPPLIER',
                'Deleted supplier: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Supplier Deleted Sucessfully",
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}