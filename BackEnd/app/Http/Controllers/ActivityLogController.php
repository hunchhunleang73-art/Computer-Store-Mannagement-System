<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Exception;

class ActivityLogController extends Controller
{
    /**
     * ============================================================
     * GET ALL ACTIVITY LOGS
     * ============================================================
     */
    public function index(Request $request)
    {
        try {

            $query = ActivityLog::with('user')
                ->latest();

            /*
             * ----------------------------------------------------
             * Filter by action
             * Example:
             * ?action=CREATE
             * ?action=UPDATE
             * ?action=DELETE
             * ----------------------------------------------------
             */
            if ($request->filled('action')) {
                $query->where(
                    'action',
                    strtoupper($request->action)
                );
            }

            /*
             * ----------------------------------------------------
             * Filter by module
             * Example:
             * ?module=INVOICE
             * ?module=PRODUCT
             * ----------------------------------------------------
             */
            if ($request->filled('module')) {
                $query->where(
                    'module',
                    strtoupper($request->module)
                );
            }

            /*
             * ----------------------------------------------------
             * Filter by user
             * Example:
             * ?user_id=2
             * ----------------------------------------------------
             */
            if ($request->filled('user_id')) {
                $query->where(
                    'user_id',
                    $request->user_id
                );
            }

            /*
             * ----------------------------------------------------
             * Search description
             * Example:
             * ?search=invoice
             * ----------------------------------------------------
             */
            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where(
                        'description',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'module',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'action',
                        'like',
                        '%' . $search . '%'
                    );
                });
            }

            /*
             * ----------------------------------------------------
             * Pagination
             * Default = 20 records
             * ----------------------------------------------------
             */
            $perPage = $request->get('per_page', 20);

            $activityLogs = $query
                ->paginate($perPage);

            return response()->json([
                'status' => true,
                'message' => 'Activity Logs Retrieved Successfully',
                'data' => $activityLogs
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed To Retrieve Activity Logs',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * GET ONE ACTIVITY LOG
     * ============================================================
     */
    public function show($id)
    {
        try {

            $activityLog = ActivityLog::with('user')
                ->find($id);

            if (!$activityLog) {

                return response()->json([
                    'status' => false,
                    'message' => 'Activity Log Not Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Activity Log Retrieved Successfully',
                'data' => $activityLog
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed To Retrieve Activity Log',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * ============================================================
     * GET ACTIVITY LOG STATISTICS
     * ============================================================
     */
    public function statistics()
    {
        try {

            $today = now()->startOfDay();

            $total = ActivityLog::count();

            $todayLogs = ActivityLog::where(
                'created_at',
                '>=',
                $today
            )->count();

            $createLogs = ActivityLog::where(
                'action',
                'CREATE'
            )->count();

            $updateLogs = ActivityLog::where(
                'action',
                'UPDATE'
            )->count();

            $deleteLogs = ActivityLog::where(
                'action',
                'DELETE'
            )->count();

            $loginLogs = ActivityLog::where(
                'action',
                'LOGIN'
            )->count();

            $logoutLogs = ActivityLog::where(
                'action',
                'LOGOUT'
            )->count();

            return response()->json([
                'status' => true,
                'message' => 'Activity Log Statistics Retrieved Successfully',
                'data' => [
                    'total' => $total,
                    'today' => $todayLogs,
                    'create' => $createLogs,
                    'update' => $updateLogs,
                    'delete' => $deleteLogs,
                    'login' => $loginLogs,
                    'logout' => $logoutLogs,
                ]
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed To Retrieve Activity Log Statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}