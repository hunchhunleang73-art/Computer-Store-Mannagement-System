<?php

namespace App\Http\Controllers;

use App\Models\InvoiceDetails;
use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * ============================================================
     * ADMIN DASHBOARD
     * ============================================================
     */
    public function adminDashboard(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | SALES PERIOD
        |--------------------------------------------------------------------------
        */

        $salesPeriod = $request->get(
            'sales_period',
            'month'
        );

        if (
            !in_array(
                $salesPeriod,
                [
                    'today',
                    'month',
                    'year',
                ]
            )
        ) {
            $salesPeriod = 'month';
        }


        /*
        |--------------------------------------------------------------------------
        | CURRENT TIME
        |--------------------------------------------------------------------------
        |
        | now() uses Laravel's configured timezone.
        |
        | Make sure .env contains:
        |
        | APP_TIMEZONE=Asia/Phnom_Penh
        |
        */

        $now = now();


        /*
        |--------------------------------------------------------------------------
        | DATE RANGES
        |--------------------------------------------------------------------------
        */

        $startOfDay =
            $now->copy()->startOfDay();

        $endOfDay =
            $now->copy()->endOfDay();

        $startOfMonth =
            $now->copy()->startOfMonth();

        $endOfMonth =
            $now->copy()->endOfMonth();

        $startOfYear =
            $now->copy()->startOfYear();

        $endOfYear =
            $now->copy()->endOfYear();


        /*
        |--------------------------------------------------------------------------
        | BASIC COUNTS
        |--------------------------------------------------------------------------
        */

        $users =
            User::count();

        $products =
            Product::count();

        $customers =
            Customer::count();

        $invoices =
            Invoice::count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL SALES
        |--------------------------------------------------------------------------
        |
        | Business reporting uses invoice_date.
        |
        | Paid invoices only count as sales.
        |
        */

        $totalSales =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->sum(
                'total_amount'
            );


        /*
        |--------------------------------------------------------------------------
        | TODAY SALES
        |--------------------------------------------------------------------------
        */

        $todaySales =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->sum(
                'total_amount'
            );


        /*
        |--------------------------------------------------------------------------
        | MONTHLY SALES
        |--------------------------------------------------------------------------
        */

        $monthlySales =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfMonth,
                    $endOfMonth,
                ]
            )
            ->sum(
                'total_amount'
            );


        /*
        |--------------------------------------------------------------------------
        | TODAY INVOICES
        |--------------------------------------------------------------------------
        |
        | Includes:
        |
        | Paid
        | Pending
        |
        | Does NOT include Cancelled.
        |
        */

        $todayInvoices =
            Invoice::whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->whereIn(
                'status',
                [
                    'Paid',
                    'Pending',
                ]
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | PAID INVOICES
        |--------------------------------------------------------------------------
        */

        $paidInvoices =
            Invoice::where(
                'status',
                'Paid'
            )->count();


        /*
        |--------------------------------------------------------------------------
        | PENDING INVOICES
        |--------------------------------------------------------------------------
        */

        $pendingInvoices =
            Invoice::where(
                'status',
                'Pending'
            )->count();


        /*
        |--------------------------------------------------------------------------
        | LOW STOCK
        |--------------------------------------------------------------------------
        |
        | Qty 1 - 5 = Low Stock
        |
        */

        $lowStockProducts =
            ProductSpecification::where(
                'qty',
                '>',
                0
            )
            ->where(
                'qty',
                '<=',
                5
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | OUT OF STOCK
        |--------------------------------------------------------------------------
        |
        | Qty <= 0
        |
        */

        $outOfStockProducts =
            ProductSpecification::where(
                'qty',
                '<=',
                0
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | SALES CHART
        |--------------------------------------------------------------------------
        */

        $salesChart = [];


        /*
        |--------------------------------------------------------------------------
        | TODAY - HOURLY
        |--------------------------------------------------------------------------
        */

        if (
            $salesPeriod === 'today'
        ) {

            $hourlySales =
                Invoice::where(
                    'status',
                    'Paid'
                )
                ->whereNotNull(
                    'invoice_date'
                )
                ->whereBetween(
                    'invoice_date',
                    [
                        $startOfDay,
                        $endOfDay,
                    ]
                )
                ->selectRaw(
                    'HOUR(invoice_date) as sale_hour'
                )
                ->selectRaw(
                    'SUM(total_amount) as total'
                )
                ->groupByRaw(
                    'HOUR(invoice_date)'
                )
                ->orderByRaw(
                    'HOUR(invoice_date)'
                )
                ->get()
                ->keyBy(
                    'sale_hour'
                );


            /*
            |--------------------------------------------------------------------------
            | CREATE 24 HOURS
            |--------------------------------------------------------------------------
            */

            for (
                $hour = 0;
                $hour < 24;
                $hour++
            ) {

                $date =
                    $startOfDay
                        ->copy()
                        ->addHours(
                            $hour
                        );


                $total =
                    isset(
                        $hourlySales[$hour]
                    )
                        ? (float)
                            $hourlySales[$hour]->total
                        : 0;


                $salesChart[] = [

                    'date' =>
                        $date->format(
                            'Y-m-d H:00:00'
                        ),

                    'day' =>
                        $date->format(
                            'H:00'
                        ),

                    'label' =>
                        $date->format(
                            'H:00'
                        ),

                    'total' =>
                        round(
                            $total,
                            2
                        ),
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | YEAR - MONTHLY
        |--------------------------------------------------------------------------
        */

        elseif (
            $salesPeriod === 'year'
        ) {

            $yearlySalesData =
                Invoice::query()
                ->where(
                    'status',
                    'Paid'
                )
                ->whereNotNull(
                    'invoice_date'
                )
                ->whereBetween(
                    'invoice_date',
                    [
                        $startOfYear,
                        $endOfYear,
                    ]
                )
                ->selectRaw(
                    'MONTH(invoice_date) as sale_month'
                )
                ->selectRaw(
                    'SUM(total_amount) as total'
                )
                ->groupByRaw(
                    'MONTH(invoice_date)'
                )
                ->orderByRaw(
                    'MONTH(invoice_date)'
                )
                ->get();


            $yearlySalesMap = [];


            foreach (
                $yearlySalesData as $row
            ) {

                $yearlySalesMap[
                    (int) $row->sale_month
                ] =
                    (float) $row->total;
            }


            /*
            |--------------------------------------------------------------------------
            | CREATE 12 MONTHS
            |--------------------------------------------------------------------------
            */

            for (
                $month = 1;
                $month <= 12;
                $month++
            ) {

                $date =
                    Carbon::create(
                        $now->year,
                        $month,
                        1
                    );


                $total =
                    $yearlySalesMap[
                        $month
                    ] ?? 0;


                $salesChart[] = [

                    'date' =>
                        $date->format(
                            'Y-m-d'
                        ),

                    'day' =>
                        $date->format(
                            'M'
                        ),

                    'label' =>
                        $date->format(
                            'M'
                        ),

                    'total' =>
                        round(
                            (float) $total,
                            2
                        ),
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | MONTH - DAILY
        |--------------------------------------------------------------------------
        */

        else {

            $dailySales =
                Invoice::where(
                    'status',
                    'Paid'
                )
                ->whereNotNull(
                    'invoice_date'
                )
                ->whereBetween(
                    'invoice_date',
                    [
                        $startOfMonth,
                        $endOfMonth,
                    ]
                )
                ->selectRaw(
                    'DATE(invoice_date) as sale_date'
                )
                ->selectRaw(
                    'SUM(total_amount) as total'
                )
                ->groupByRaw(
                    'DATE(invoice_date)'
                )
                ->orderByRaw(
                    'DATE(invoice_date)'
                )
                ->get()
                ->keyBy(
                    'sale_date'
                );


            $currentDate =
                $startOfMonth->copy();

            $todayDate =
                $now->copy()->startOfDay();


            /*
            |--------------------------------------------------------------------------
            | SHOW MONTH UP TO TODAY
            |--------------------------------------------------------------------------
            */

            while (
                $currentDate->lte(
                    $todayDate
                )
            ) {

                $dateKey =
                    $currentDate->format(
                        'Y-m-d'
                    );


                $total =
                    isset(
                        $dailySales[$dateKey]
                    )
                        ? (float)
                            $dailySales[$dateKey]->total
                        : 0;


                $salesChart[] = [

                    'date' =>
                        $dateKey,

                    'day' =>
                        $currentDate->format(
                            'd'
                        ),

                    'label' =>
                        $currentDate->format(
                            'd'
                        ),

                    'total' =>
                        round(
                            $total,
                            2
                        ),
                ];


                $currentDate->addDay();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TOP SELLING PRODUCTS
        |--------------------------------------------------------------------------
        */

        $topSellingProducts =
            InvoiceDetails::query()
            ->whereHas(
                'invoice',
                function ($query) {

                    $query->where(
                        'status',
                        'Paid'
                    );
                }
            )
            ->select(
                'product_specification_id'
            )
            ->selectRaw(
                'SUM(qty) as quantity_sold'
            )
            ->selectRaw(
                'SUM(subtotal) as total_sales'
            )
            ->groupBy(
                'product_specification_id'
            )
            ->orderByDesc(
                'quantity_sold'
            )
            ->with([
                'productSpecification.product',
            ])
            ->limit(5)
            ->get()
            ->map(
                function ($item) {

                    $productSpecification =
                        $item->productSpecification;

                    $product =
                        optional(
                            $productSpecification
                        )->product;


                    $productName =
                        optional(
                            $product
                        )->name;


                    $quantitySold =
                        (int) (
                            $item->quantity_sold
                            ?? 0
                        );


                    $totalSales =
                        (float) (
                            $item->total_sales
                            ?? 0
                        );


                    return [

                        'product_specification_id' =>
                            $item->product_specification_id,

                        'product_id' =>
                            optional(
                                $product
                            )->id,

                        'product_name' =>
                            $productName
                            ?? 'Unknown Product',

                        'total_qty' =>
                            $quantitySold,

                        'quantity_sold' =>
                            $quantitySold,

                        'total_sales' =>
                            round(
                                $totalSales,
                                2
                            ),
                    ];
                }
            )
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RECENT INVOICES
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | Recent invoice list is sorted by created_at.
        |
        | CREATED column = created_at
        | PAID column    = paid_at
        |
        | invoice_date is returned separately for reference.
        |
        */

        $recentInvoices =
            Invoice::with([
                'customer',
                'user',
            ])
            ->latest(
                'created_at'
            )
            ->limit(8)
            ->get()
            ->map(
                function ($invoice) {

                    return [

                        'id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,


                        /*
                        |--------------------------------------------------------------------------
                        | CUSTOMER
                        |--------------------------------------------------------------------------
                        */

                        'customer' =>
                            $invoice->customer,

                        'customer_name' =>
                            optional(
                                $invoice->customer
                            )->name
                            ?? 'Walk-in Customer',


                        /*
                        |--------------------------------------------------------------------------
                        | USER
                        |--------------------------------------------------------------------------
                        */

                        'user' =>
                            $invoice->user,


                        /*
                        |--------------------------------------------------------------------------
                        | CREATED
                        |--------------------------------------------------------------------------
                        |
                        | This is ONLY created_at.
                        |
                        */

                        'created_at' =>
                            $invoice->created_at
                                ? Carbon::parse(
                                    $invoice->created_at
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | BUSINESS INVOICE DATE
                        |--------------------------------------------------------------------------
                        */

                        'invoice_date' =>
                            $invoice->invoice_date
                                ? Carbon::parse(
                                    $invoice->invoice_date
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | PAID DATE
                        |--------------------------------------------------------------------------
                        |
                        | Only paid_at.
                        |
                        */

                        'paid_at' =>
                            $invoice->paid_at
                                ? Carbon::parse(
                                    $invoice->paid_at
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | AMOUNTS
                        |--------------------------------------------------------------------------
                        */

                        'subtotal' =>
                            round(
                                (float)
                                    $invoice->subtotal,
                                2
                            ),

                        'discount_percent' =>
                            round(
                                (float)
                                    $invoice->discount_percent,
                                2
                            ),

                        'discount_amount' =>
                            round(
                                (float)
                                    $invoice->discount_amount,
                                2
                            ),

                        'total_amount' =>
                            round(
                                (float)
                                    $invoice->total_amount,
                                2
                            ),


                        /*
                        |--------------------------------------------------------------------------
                        | STATUS
                        |--------------------------------------------------------------------------
                        */

                        'status' =>
                            $invoice->status,
                    ];
                }
            )
            ->values();


        /*
        |--------------------------------------------------------------------------
        | ADMIN RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' =>
                true,

            'message' =>
                'Admin dashboard data retrieved successfully.',

            'data' => [

                /*
                |--------------------------------------------------------------------------
                | BASIC
                |--------------------------------------------------------------------------
                */

                'users' =>
                    $users,

                'products' =>
                    $products,

                'customers' =>
                    $customers,

                'invoices' =>
                    $invoices,


                /*
                |--------------------------------------------------------------------------
                | SALES
                |--------------------------------------------------------------------------
                */

                'total_sales' =>
                    round(
                        (float)
                            $totalSales,
                        2
                    ),

                'today_sales' =>
                    round(
                        (float)
                            $todaySales,
                        2
                    ),

                'monthly_sales' =>
                    round(
                        (float)
                            $monthlySales,
                        2
                    ),


                /*
                |--------------------------------------------------------------------------
                | INVOICE STATUS
                |--------------------------------------------------------------------------
                */

                'today_invoices' =>
                    $todayInvoices,

                'paid_invoices' =>
                    $paidInvoices,

                'pending_invoices' =>
                    $pendingInvoices,


                /*
                |--------------------------------------------------------------------------
                | STOCK
                |--------------------------------------------------------------------------
                */

                'low_stock_products' =>
                    $lowStockProducts,

                'out_of_stock_products' =>
                    $outOfStockProducts,


                /*
                |--------------------------------------------------------------------------
                | TABLE
                |--------------------------------------------------------------------------
                */

                'recent_invoices' =>
                    $recentInvoices,


                /*
                |--------------------------------------------------------------------------
                | CHARTS
                |--------------------------------------------------------------------------
                */

                'sales_chart' =>
                    $salesChart,

                'top_selling_products' =>
                    $topSellingProducts,
            ],

        ], 200);
    }


    /**
     * ============================================================
     * CASHIER DASHBOARD
     * ============================================================
     */
    public function cashierDashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | CURRENT TIME
        |--------------------------------------------------------------------------
        */

        $now = now();


        /*
        |--------------------------------------------------------------------------
        | TODAY
        |--------------------------------------------------------------------------
        */

        $startOfDay =
            $now->copy()->startOfDay();

        $endOfDay =
            $now->copy()->endOfDay();


        /*
        |--------------------------------------------------------------------------
        | TODAY INVOICES
        |--------------------------------------------------------------------------
        |
        | Paid + Pending
        |
        */

        $todayInvoices =
            Invoice::whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->whereIn(
                'status',
                [
                    'Paid',
                    'Pending',
                ]
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TODAY SALES
        |--------------------------------------------------------------------------
        */

        $todaySales =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->sum(
                'total_amount'
            );


        /*
        |--------------------------------------------------------------------------
        | TODAY PAID INVOICES
        |--------------------------------------------------------------------------
        */

        $todayPaidInvoices =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TODAY PENDING INVOICES
        |--------------------------------------------------------------------------
        */

        $todayPendingInvoices =
            Invoice::where(
                'status',
                'Pending'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL SALES
        |--------------------------------------------------------------------------
        */

        $totalSales =
            Invoice::where(
                'status',
                'Paid'
            )
            ->whereNotNull(
                'invoice_date'
            )
            ->sum(
                'total_amount'
            );


        /*
        |--------------------------------------------------------------------------
        | TOTAL PAID INVOICES
        |--------------------------------------------------------------------------
        */

        $paidInvoices =
            Invoice::where(
                'status',
                'Paid'
            )->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PENDING INVOICES
        |--------------------------------------------------------------------------
        */

        $pendingInvoices =
            Invoice::where(
                'status',
                'Pending'
            )->count();


        /*
        |--------------------------------------------------------------------------
        | TODAY CUSTOMERS
        |--------------------------------------------------------------------------
        |
        | Unique customers who have invoices today.
        |
        */

        $todayCustomers =
            Invoice::whereNotNull(
                'invoice_date'
            )
            ->whereBetween(
                'invoice_date',
                [
                    $startOfDay,
                    $endOfDay,
                ]
            )
            ->whereNotNull(
                'customer_id'
            )
            ->distinct(
                'customer_id'
            )
            ->count(
                'customer_id'
            );


        /*
        |--------------------------------------------------------------------------
        | AVERAGE INVOICE
        |--------------------------------------------------------------------------
        */

        $averageInvoice =
            $todayPaidInvoices > 0
                ? (
                    (float) $todaySales
                    /
                    $todayPaidInvoices
                )
                : 0;


        /*
        |--------------------------------------------------------------------------
        | BASIC COUNTS
        |--------------------------------------------------------------------------
        */

        $products =
            Product::count();

        $customers =
            Customer::count();


        /*
        |--------------------------------------------------------------------------
        | LOW STOCK
        |--------------------------------------------------------------------------
        */

        $lowStockProducts =
            ProductSpecification::where(
                'qty',
                '>',
                0
            )
            ->where(
                'qty',
                '<=',
                5
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | OUT OF STOCK
        |--------------------------------------------------------------------------
        */

        $outOfStockProducts =
            ProductSpecification::where(
                'qty',
                '<=',
                0
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | RECENT INVOICES
        |--------------------------------------------------------------------------
        |
        | Sorted by created_at.
        |
        */

        $recentInvoices =
            Invoice::with([
                'customer',
                'user',
            ])
            ->latest(
                'created_at'
            )
            ->limit(8)
            ->get()
            ->map(
                function ($invoice) {

                    return [

                        'id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,


                        /*
                        |--------------------------------------------------------------------------
                        | CUSTOMER
                        |--------------------------------------------------------------------------
                        */

                        'customer_name' =>
                            optional(
                                $invoice->customer
                            )->name
                            ?? 'Walk-in Customer',


                        /*
                        |--------------------------------------------------------------------------
                        | CREATED
                        |--------------------------------------------------------------------------
                        */

                        'created_at' =>
                            $invoice->created_at
                                ? Carbon::parse(
                                    $invoice->created_at
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | BUSINESS INVOICE DATE
                        |--------------------------------------------------------------------------
                        */

                        'invoice_date' =>
                            $invoice->invoice_date
                                ? Carbon::parse(
                                    $invoice->invoice_date
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | PAID
                        |--------------------------------------------------------------------------
                        */

                        'paid_at' =>
                            $invoice->paid_at
                                ? Carbon::parse(
                                    $invoice->paid_at
                                )->format(
                                    'Y-m-d H:i:s'
                                )
                                : null,


                        /*
                        |--------------------------------------------------------------------------
                        | TOTAL
                        |--------------------------------------------------------------------------
                        */

                        'total_amount' =>
                            round(
                                (float)
                                    $invoice->total_amount,
                                2
                            ),


                        /*
                        |--------------------------------------------------------------------------
                        | STATUS
                        |--------------------------------------------------------------------------
                        */

                        'status' =>
                            $invoice->status,
                    ];
                }
            )
            ->values();


        /*
        |--------------------------------------------------------------------------
        | CASHIER 7-DAY SALES CHART
        |--------------------------------------------------------------------------
        |
        | Uses invoice_date.
        |
        */

        $salesChart = [];


        for (
            $i = 6;
            $i >= 0;
            $i--
        ) {

            $date =
                $now->copy()->subDays(
                    $i
                );


            $start =
                $date->copy()->startOfDay();

            $end =
                $date->copy()->endOfDay();


            $total =
                Invoice::where(
                    'status',
                    'Paid'
                )
                ->whereNotNull(
                    'invoice_date'
                )
                ->whereBetween(
                    'invoice_date',
                    [
                        $start,
                        $end,
                    ]
                )
                ->sum(
                    'total_amount'
                );


            $salesChart[] = [

                'date' =>
                    $date->format(
                        'Y-m-d'
                    ),

                'day' =>
                    $date->format(
                        'D'
                    ),

                'label' =>
                    $date->format(
                        'D'
                    ),

                'total' =>
                    round(
                        (float) $total,
                        2
                    ),
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | CASHIER RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' =>
                true,

            'message' =>
                'Cashier dashboard data retrieved successfully.',

            'data' => [

                /*
                |--------------------------------------------------------------------------
                | BASIC
                |--------------------------------------------------------------------------
                */

                'customers' =>
                    $customers,

                'products' =>
                    $products,


                /*
                |--------------------------------------------------------------------------
                | TODAY
                |--------------------------------------------------------------------------
                */

                'today_sales' =>
                    round(
                        (float)
                            $todaySales,
                        2
                    ),

                'today_invoices' =>
                    $todayInvoices,

                'today_paid_invoices' =>
                    $todayPaidInvoices,

                'today_pending_invoices' =>
                    $todayPendingInvoices,

                'today_customers' =>
                    $todayCustomers,

                'average_invoice' =>
                    round(
                        (float)
                            $averageInvoice,
                        2
                    ),


                /*
                |--------------------------------------------------------------------------
                | TOTAL
                |--------------------------------------------------------------------------
                */

                'total_sales' =>
                    round(
                        (float)
                            $totalSales,
                        2
                    ),

                'paid_invoices' =>
                    $paidInvoices,

                'pending_invoices' =>
                    $pendingInvoices,


                /*
                |--------------------------------------------------------------------------
                | STOCK
                |--------------------------------------------------------------------------
                */

                'low_stock_products' =>
                    $lowStockProducts,

                'out_of_stock_products' =>
                    $outOfStockProducts,


                /*
                |--------------------------------------------------------------------------
                | RECENT INVOICES
                |--------------------------------------------------------------------------
                */

                'recent_invoices' =>
                    $recentInvoices,


                /*
                |--------------------------------------------------------------------------
                | CHART
                |--------------------------------------------------------------------------
                */

                'sales_chart' =>
                    $salesChart,
            ],

        ], 200);
    }
}