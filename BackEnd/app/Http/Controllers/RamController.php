<?php

namespace App\Http\Controllers;

use App\Models\Ram;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RamController extends Controller
{
    /**
     * ============================================================
     * RAM LOG DATA
     * ============================================================
     */
    private function ramLogData(Ram $ram): array
    {
        return [
            'id' => $ram->id,
            'name' => $ram->name,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $ram = Ram::latest()->get();

            if ($ram->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Ram Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "All Ram Get Successfully",
                'data' => $ram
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
                'name' => 'required|string|max:255|unique:rams,name'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $ram = Ram::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'RAM',
                'Created RAM: ' . $ram->name,
                null,
                $this->ramLogData($ram)
            );

            return response()->json([
                'status' => true,
                'message' => "Ram Created Successfully",
                'data' => $ram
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
            $ram = Ram::find($id);

            if (!$ram) {
                return response()->json([
                    'status' => false,
                    'message' => "Ram Not Found To show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Ram Get Successfully",
                'data' => $ram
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
            $ram = Ram::find($id);

            if (!$ram) {
                return response()->json([
                    'status' => false,
                    'message' => "Ram Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->ramLogData($ram);

            $validated = Validator::make($request->all(), [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('rams', 'name')
                        ->ignore($ram->id)
                ]
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $ram->update($data);

            // Make sure latest values are loaded
            $ram->refresh();

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues = $this->ramLogData($ram);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'RAM',
                'Updated RAM: ' . $ram->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Ram Updated Successfully",
                'data' => $ram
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
            $ram = Ram::find($id);

            if (!$ram) {
                return response()->json([
                    'status' => false,
                    'message' => "Ram Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->ramLogData($ram);

            $ram->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'RAM',
                'Deleted RAM: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Ram Deleted Successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}