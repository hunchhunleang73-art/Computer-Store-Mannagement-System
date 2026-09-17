<?php

namespace App\Http\Controllers;

use App\Models\Cpu;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CpuController extends Controller
{
    /**
     * ============================================================
     * CPU LOG DATA
     * ============================================================
     */
    private function cpuLogData(Cpu $cpu): array
    {
        return [
            'id' => $cpu->id,
            'name' => $cpu->name,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $cpu = Cpu::latest()->get();

            if ($cpu->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Cpu Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "All Cpu Get Successfully",
                'data' => $cpu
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
                'name' => 'required|string|max:255|unique:cpus,name'
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $cpu = Cpu::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'CPU',
                'Created CPU: ' . $cpu->name,
                null,
                $this->cpuLogData($cpu)
            );

            return response()->json([
                'status' => true,
                'message' => "Cpu Created Successfully",
                'data' => $cpu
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
            $cpu = Cpu::find($id);

            if (!$cpu) {
                return response()->json([
                    'status' => false,
                    'message' => "Cpu Not Found To show"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "Cpu Get Successfully",
                'data' => $cpu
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
            $cpu = Cpu::find($id);

            if (!$cpu) {
                return response()->json([
                    'status' => false,
                    'message' => "Cpu Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->cpuLogData($cpu);

            $validated = Validator::make($request->all(), [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('cpus', 'name')
                        ->ignore($cpu->id)
                ]
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validated->errors()
                ], 422);
            }

            $data = $validated->validated();

            $cpu->update($data);

            // Make sure latest values are loaded
            $cpu->refresh();

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues = $this->cpuLogData($cpu);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'CPU',
                'Updated CPU: ' . $cpu->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Cpu Updated Successfully",
                'data' => $cpu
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
            $cpu = Cpu::find($id);

            if (!$cpu) {
                return response()->json([
                    'status' => false,
                    'message' => "Cpu Not Found To show"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->cpuLogData($cpu);

            $cpu->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'CPU',
                'Deleted CPU: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Cpu Deleted Successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}