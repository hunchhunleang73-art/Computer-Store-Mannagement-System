<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * ============================================================
     * CATEGORY LOG DATA
     * ============================================================
     */
    private function categoryLogData(Category $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'description' => $category->description,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $category = Category::latest()->get();

            if ($category->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => "Category Not Found"
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => "All Category Get Suucessfully",
                'data' => $category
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

            $category = Category::create($data);

            // ====================================================
            // ACTIVITY LOG - CREATE
            // ====================================================
            ActivityLog::log(
                'CREATE',
                'CATEGORY',
                'Created category: ' . $category->name,
                null,
                $this->categoryLogData($category)
            );

            return response()->json([
                'status' => true,
                'message' => "Category Creared Successfully",
                'data' => $category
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
            $category = Category::find($id);

            if (!$category) {
                return response()->json([
                    'status' => false,
                    'message' => "Category Not Found"
                ], 404);
            }

            return response()->json([
                'ststus' => true,
                'message' => "Category Get By Id Successfully",
                'data' => $category
            ]);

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
            $category = Category::find($id);

            if (!$category) {
                return response()->json([
                    'status' => false,
                    'message' => "Category Not Found To Update"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE UPDATE
            // ====================================================
            $oldValues = $this->categoryLogData($category);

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

            $category->update($data);

            // Make sure the latest values are loaded
            $category->refresh();

            // ====================================================
            // SAVE NEW VALUES AFTER UPDATE
            // ====================================================
            $newValues = $this->categoryLogData($category);

            // ====================================================
            // ACTIVITY LOG - UPDATE
            // ====================================================
            ActivityLog::log(
                'UPDATE',
                'CATEGORY',
                'Updated category: ' . $category->name,
                $oldValues,
                $newValues
            );

            return response()->json([
                'status' => true,
                'message' => "Categoty Updated Sucessfully",
                'data' => $category
            ]);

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
            $category = Category::find($id);

            if (!$category) {
                return response()->json([
                    'status' => false,
                    'message' => "Category Not Found To delete"
                ], 404);
            }

            // ====================================================
            // SAVE OLD VALUES BEFORE DELETE
            // ====================================================
            $oldValues = $this->categoryLogData($category);

            $category->delete();

            // ====================================================
            // ACTIVITY LOG - DELETE
            // ====================================================
            ActivityLog::log(
                'DELETE',
                'CATEGORY',
                'Deleted category: ' . $oldValues['name'],
                $oldValues,
                null
            );

            return response()->json([
                'status' => true,
                'message' => "Category deleted Sucessfully",
                'data' => $category
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}