<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetails;
use App\Models\Purchase;
use App\Models\ProductSpecification;
use App\Models\PurchaseDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * 1. Sales Report
     */
    public function sales()
    {
        return response()->json([
            'status' => true,
            'total_sales' => Invoice::where('status', 'Paid')
                ->sum('total_amount'),
            'total_invoices' => Invoice::where('status', 'Paid')
                ->count(),
            'data' => Invoice::with(['customer', 'user'])
                ->where('status', 'Paid')
                ->latest()
                ->get()
        ], 200);
    }

    /**
     * 2. Purchase Report
     */
    public function purchases()
    {
        return response()->json([
            'status' => true,
            'total_purchase_amount' => Purchase::where('status', 'Received')
                ->sum('total_amount'),
            'total_purchases' => Purchase::where('status', 'Received')
                ->count(),
            'data' => Purchase::with(['supplier', 'user'])
                ->where('status', 'Received')
                ->latest()
                ->get()
        ], 200);
    }

    /**
     * 3. Inventory Report
     */
    public function inventory()
    {
        return response()->json([
            'status' => true,
            'total_products' => ProductSpecification::count(),
            'data' => ProductSpecification::with([
                'product',
                'cpu',
                'ram',
                'storage'
            ])->get()
        ], 200);
    }

    /**
     * 4. Profit Report
     * 
     * Supported periods:
     * ?period=today
     * ?period=month
     * ?period=year
     * ?period=all
     */
    public function profit(Request $request)
    {
        $period = $request->query('period', 'all');

        if (!in_array($period, ['today', 'month', 'year', 'all'])) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid period. Use today, month, year, or all.'
            ], 422);
        }

        $invoiceQuery = Invoice::where('status', 'Paid');

        if ($period === 'today') {
            $invoiceQuery->whereDate('invoice_date', today());
        }

        if ($period === 'month') {
            $invoiceQuery->whereMonth('invoice_date', now()->month)
                ->whereYear('invoice_date', now()->year);
        }

        if ($period === 'year') {
            $invoiceQuery->whereYear('invoice_date', now()->year);
        }

        $invoices = $invoiceQuery->get();

        // Sales after discount
        $totalSales = $invoices->sum('total_amount');

        $invoiceIds = $invoices->pluck('id');

        $details = InvoiceDetails::whereIn('invoice_id', $invoiceIds)->get();

        $totalCost = 0;

        foreach ($details as $detail) {

            $purchaseDetails = PurchaseDetails::where(
                'product_specification_id',
                $detail->product_specification_id
            )
            ->whereHas('purchase', function ($query) {
                $query->where('status', 'Received');
            })
            ->get();

            $totalPurchaseQty = 0;
            $totalPurchaseCost = 0;

            foreach ($purchaseDetails as $purchaseDetail) {
                $totalPurchaseQty += $purchaseDetail->qty;
                $totalPurchaseCost += (
                    $purchaseDetail->price *
                    $purchaseDetail->qty
                );
            }

            $averageCost = $totalPurchaseQty > 0
                ? $totalPurchaseCost / $totalPurchaseQty
                : 0;

            $costOfGoodsSold = $averageCost * $detail->qty;

            $totalCost += $costOfGoodsSold;
        }

        $profit = $totalSales - $totalCost;

        return response()->json([
            'status' => true,
            'data' => [
                'period' => $period,
                'total_sales' => round($totalSales, 2),
                'total_cost' => round($totalCost, 2),
                'profit' => round($profit, 2),
                'total_invoices' => $invoices->count(),
            ]
        ], 200);
    }
        /**
         * 5. Low Stock Report
         */
        public function lowStock()
        {
            return response()->json([
                'status' => true,
                'data' => ProductSpecification::with('product')
                    ->where('qty', '<=', 5)
                    ->get()
            ], 200);
        }

    /**
     * 6. Top Selling Products Report
     */
    public function topSelling()
    {
        $products = InvoiceDetails::select(
                'product_specification_id',
                DB::raw('SUM(qty) as total_sold')
            )
            ->with(['productSpecification.product'])
            ->whereHas('invoice', function ($query) {
                $query->where('status', 'Paid');
            })
            ->groupBy('product_specification_id')
            ->orderByDesc('total_sold')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $products
        ], 200);
    }

    /**
     * 7. Daily Sales Report
     */
    public function dailySales()
    {
        $today = now()->toDateString();

        return response()->json([
            'status' => true,
            'date' => $today,
            'total_sales' => Invoice::where('status', 'Paid')
                ->whereDate('invoice_date', $today)
                ->sum('total_amount'),
            'total_invoices' => Invoice::where('status', 'Paid')
                ->whereDate('invoice_date', $today)
                ->count(),
            'data' => Invoice::with(['customer', 'user'])
                ->where('status', 'Paid')
                ->whereDate('invoice_date', $today)
                ->latest()
                ->get()
        ], 200);
    }

    /**
     * 8. Monthly Sales Report
     */
    public function monthlySales()
    {
        $month = now()->month;
        $year = now()->year;

        return response()->json([
            'status' => true,
            'month' => now()->format('F Y'),
            'total_sales' => Invoice::where('status', 'Paid')
                ->whereMonth('invoice_date', $month)
                ->whereYear('invoice_date', $year)
                ->sum('total_amount'),
            'total_invoices' => Invoice::where('status', 'Paid')
                ->whereMonth('invoice_date', $month)
                ->whereYear('invoice_date', $year)
                ->count(),
            'data' => Invoice::with(['customer', 'user'])
                ->where('status', 'Paid')
                ->whereMonth('invoice_date', $month)
                ->whereYear('invoice_date', $year)
                ->latest()
                ->get()
        ], 200);
    }

    /**
     * 9. Customer Purchase Report
     */
    public function customerPurchases()
    {
        $customers = Invoice::select(
                'customer_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_spent')
            )
            ->where('status', 'Paid')
            ->with('customer')
            ->groupBy('customer_id')
            ->orderByDesc('total_spent')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $customers
        ], 200);
    }

    /**
     * 10. Supplier Purchase Report
     */
    public function supplierPurchases()
    {
        $suppliers = Purchase::select(
                'supplier_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_amount')
            )
            ->where('status', 'Received')
            ->with('supplier')
            ->groupBy('supplier_id')
            ->orderByDesc('total_amount')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $suppliers
        ], 200);
    }
    public function outOfStock()
    {
        return response()->json([
            'status' => true,
            'total_products' => ProductSpecification::where('qty', 0)->count(),
            'data' => ProductSpecification::with([
                'product',
                'cpu',
                'ram',
                'storage'
            ])
            ->where('qty', 0)
            ->get()
        ]);
    }
    public function cashierPerformance()
    {
        $cashiers = Invoice::select(
                'user_id',
                DB::raw('COUNT(*) as total_invoices'),
                DB::raw('SUM(total_amount) as total_sales')
            )
            ->where('status', 'Paid')
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_sales')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $cashiers
        ]);
    }
    public function discounts()
    {
        return response()->json([
            'status' => true,
            'total_discount_amount' => Invoice::sum('discount_amount'),
            'total_discounted_invoices' => Invoice::where(
                'discount_amount',
                '>',
                0
            )->count(),
            'data' => Invoice::with([
                    'customer',
                    'user'
                ])
                ->where('discount_amount', '>', 0)
                ->latest()
                ->get()
        ]);
    }
    public function customerLoyalty()
    {
        $customers = Invoice::select(
                'customer_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_spent')
            )
            ->where('status', 'Paid')
            ->with('customer')
            ->groupBy('customer_id')
            ->orderByDesc('total_spent')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $customers
        ]);
    }
    public function salesTrend()
    {
        $sales = Invoice::select(
                DB::raw('DATE(invoice_date) as sale_date'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('COUNT(*) as total_invoices')
            )
            ->where('status', 'Paid')
            ->groupBy(DB::raw('DATE(invoice_date)'))
            ->orderBy('sale_date')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $sales
        ]);
    }
    public function inventoryValuation()
    {
        $products = ProductSpecification::select('id', 'price', 'qty')->get();

        $totalInventoryValue = 0;

        foreach ($products as $product) {
            $purchaseDetails = PurchaseDetails::where(
                'product_specification_id',
                $product->id
            )
            ->whereHas('purchase', function ($query) {
                $query->where('status', 'Received');
            })
            ->get(['qty', 'price']);

            $totalPurchaseQty = $purchaseDetails->sum('qty');
            $totalPurchaseCost = $purchaseDetails->sum(function ($detail) {
                return $detail->qty * $detail->price;
            });

            $averageCost = $totalPurchaseQty > 0
                ? $totalPurchaseCost / $totalPurchaseQty
                : $product->price;

            $totalInventoryValue += $averageCost * $product->qty;
        }

        return response()->json([
            'status' => true,
            'total_inventory_value' => round(
            $totalInventoryValue,
                2
            )
        ]);
    }
    public function inventorySummary()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'total_products' => ProductSpecification::count(),
                'in_stock' => ProductSpecification::where('qty', '>', 5)->count(),
                'low_stock' => ProductSpecification::whereBetween('qty', [1, 5])->count(),
                'out_of_stock' => ProductSpecification::where('qty', 0)->count(),
                'total_quantity' => ProductSpecification::sum('qty'),
            ]
        ]);
    }
    
}