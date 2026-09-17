<?php

namespace App\Http\Controllers;

use App\Models\Storage;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StorageController extends Controller
{
    /**
     * ============================================================
     * STORAGE LOG DATA
     * ============================================================
     */
    private function storageLogData(Storage $storage): array
    {
        return [
            'id' => $storage->id,
            'name' => $storage->name,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $storage = Storage::latest()->get();

            if ($storage->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Storage Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "All Storage Get Successfully",
                'data' => $storage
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
                'name' => 'required|string|max:255|unique:storages,name'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $storage = Storage::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'STORAGE',
                'Created storage: ' . $storage->name,
                null,
                $this->storageLogData($storage)
            );

            return response()->json([
                'status' => true,
                'message' => "Storage Created Successfully",
                'data' => $storage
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
            $storage = Storage::find($id);

            if (!$storage) {
                return response()->json([
                    'status' => false,
                    'message' => "Storage Not Found To show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Storage Get Successfully",
                'data' => $storage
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
            $storage = Storage::find($id);

            if (!$storage) {
                return response()->json([
                    'status' => false,
                    'message' => "Storage Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->storageLogData($storage);

            $validated = Validator::make($request->all(), [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('storages', 'name')
                        ->ignore($storage->id)
                ]
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $storage->update($data);

            // Make sure latest values are loaded
            $storage->refresh();

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues = $this->storageLogData($storage);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'STORAGE',
                'Updated storage: ' . $storage->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Storage Updated Successfully",
                'data' => $storage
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
            $storage = Storage::find($id);

            if (!$storage) {
                return response()->json([
                    'status' => false,
                    'message' => "Storage Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->storageLogData($storage);

            $storage->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'STORAGE',
                'Deleted storage: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Storage Deleted Successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}