<?php

namespace App\Http\Controllers;

use App\Models\CustomerType;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomertypeController extends Controller
{
    /**
     * ============================================================
     * CUSTOMER TYPE LOG DATA
     * ============================================================
     */
    private function customerTypeLogData(CustomerType $customerType): array
    {
        return [
            'id' => $customerType->id,
            'name' => $customerType->name,
            'discount' => $customerType->discount,
            'description' => $customerType->description,
        ];
    }

    /**
     * ============================================================
     * DISPLAY ALL CUSTOMER TYPES
     * ============================================================
     */
    public function index()
    {
        try {
            $customertype = CustomerType::latest()->get();

            if ($customertype->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "CustomerTye Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => " All CutomerTpye Get Sucessfully",
                'data' => $customertype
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
     * STORE CUSTOMER TYPE
     * ============================================================
     */
    public function store(Request $request)
    {
        try {
            $validated = Validator::make($request->all(), [
                'name' => 'required|string|min:3',
                'discount' => 'nullable|numeric|min:0|max:100',
                'description' => 'nullable|string'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $customerType = CustomerType::create($data);

            /**
             * ====================================================
             * ACTIVITY LOG - CREATE
             * ====================================================
             */
            ActivityLog::log(
                'CREATE',
                'CUSTOMER_TYPE',
                'Created customer type: ' . $customerType->name,
                null,
                $this->customerTypeLogData($customerType)
            );

            return response()->json([
                'status' => true,
                'message' => "CustomerType Created Sucessfully",
                'data' => $customerType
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
     * DISPLAY CUSTOMER TYPE BY ID
     * ============================================================
     */
    public function show(string $id)
    {
        try {
            $customerType = CustomerType::find($id);

            if (!$customerType) {
                return response()->json([
                    'status' => false,
                    'message' => "CustomerType Not Found To Show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "CustomerType Get Bty Id Sucessfully",
                'data' => $customerType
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
     * UPDATE CUSTOMER TYPE
     * ============================================================
     */
    public function update(Request $request, string $id)
    {
        try {
            $customerType = CustomerType::find($id);

            if (!$customerType) {
                return response()->json([
                    'status' => false,
                    'message' => "Customertype Not Found To Update"
                ], 404);
            }

            /**
             * ====================================================
             * SAVE OLD VALUES BEFORE UPDATE
             * ====================================================
             */
            $oldValues = $this->customerTypeLogData($customerType);

            $validated = Validator::make($request->all(), [
                'name' => 'required|string|min:3',
                'discount' => 'nullable|numeric|min:0|max:100',
                'description' => 'nullable|string'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $customerType->update($data);

            /**
             * ====================================================
             * REFRESH MODEL
             * ====================================================
             */
            $customerType->refresh();

            /**
             * ====================================================
             * SAVE NEW VALUES AFTER UPDATE
             * ====================================================
             */
            $newValues = $this->customerTypeLogData($customerType);

            /**
             * ====================================================
             * ACTIVITY LOG - UPDATE
             * ====================================================
             */
            ActivityLog::log(
                'UPDATE',
                'CUSTOMER_TYPE',
                'Updated customer type: ' . $customerType->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Customertype Updated Sucessfully",
                'data' => $customerType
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
     * DELETE CUSTOMER TYPE
     * ============================================================
     */
    public function destroy(string $id)
    {
        try {
            $customerType = CustomerType::find($id);

            if (!$customerType) {
                return response()->json([
                    'status' => false,
                    'message' => "CustomerType Not Found To Delete"
                ], 404);
            }

            /**
             * ====================================================
             * SAVE OLD VALUES BEFORE DELETE
             * ====================================================
             */
            $oldValues = $this->customerTypeLogData($customerType);

            $customerType->delete();

            /**
             * ====================================================
             * ACTIVITY LOG - DELETE
             * ====================================================
             */
            ActivityLog::log(
                'DELETE',
                'CUSTOMER_TYPE',
                'Deleted customer type: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "CustomerType Deleted Sucessfully",
                'data' => $customerType
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}