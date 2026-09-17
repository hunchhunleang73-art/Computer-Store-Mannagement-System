// src/stores/reportStore.js

import { defineStore } from "pinia";
import ReportService from "@/services/reportService";

export const useReportStore = defineStore("report", {
  // ============================================================
  // STATE
  // ============================================================

  state: () => ({
    // --------------------------------------------------------
    // 1. SALES
    // --------------------------------------------------------

    sales: {
      total_sales: 0,
      total_invoices: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 2. PURCHASES
    // --------------------------------------------------------

    purchases: {
      total_purchase_amount: 0,
      total_purchases: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 3. INVENTORY
    // --------------------------------------------------------

    inventory: {
      total_products: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 4. PROFIT
    // --------------------------------------------------------

    profit: {
      period: "all",
      total_sales: 0,
      total_cost: 0,
      profit: 0,
      total_invoices: 0,
    },

    // --------------------------------------------------------
    // 5. LOW STOCK
    // --------------------------------------------------------

    lowStock: {
      data: [],
    },

    // --------------------------------------------------------
    // 6. TOP SELLING
    // --------------------------------------------------------

    topSelling: {
      data: [],
    },

    // --------------------------------------------------------
    // 7. DAILY SALES
    // --------------------------------------------------------

    dailySales: {
      date: null,
      total_sales: 0,
      total_invoices: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 8. MONTHLY SALES
    // --------------------------------------------------------

    monthlySales: {
      month: null,
      total_sales: 0,
      total_invoices: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 9. CUSTOMER PURCHASES
    // --------------------------------------------------------

    customerPurchases: {
      data: [],
    },

    // --------------------------------------------------------
    // 10. SUPPLIER PURCHASES
    // --------------------------------------------------------

    supplierPurchases: {
      data: [],
    },

    // --------------------------------------------------------
    // 11. OUT OF STOCK
    // --------------------------------------------------------

    outOfStock: {
      total_products: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 12. CASHIER PERFORMANCE
    // --------------------------------------------------------

    cashierPerformance: {
      data: [],
    },

    // --------------------------------------------------------
    // 13. DISCOUNTS
    // --------------------------------------------------------

    discounts: {
      total_discount_amount: 0,
      total_discounted_invoices: 0,
      data: [],
    },

    // --------------------------------------------------------
    // 14. CUSTOMER LOYALTY
    // --------------------------------------------------------

    customerLoyalty: {
      data: [],
    },

    // --------------------------------------------------------
    // 15. SALES TREND
    // --------------------------------------------------------

    salesTrend: {
      data: [],
    },

    // --------------------------------------------------------
    // 16. INVENTORY VALUATION
    // --------------------------------------------------------

    inventoryValuation: {
      total_inventory_value: 0,
    },

    // --------------------------------------------------------
    // 17. INVENTORY SUMMARY
    // --------------------------------------------------------

    inventorySummary: {
      total_products: 0,
      in_stock: 0,
      low_stock: 0,
      out_of_stock: 0,
      total_quantity: 0,
    },

    // --------------------------------------------------------
    // GENERAL
    // --------------------------------------------------------

    loading: false,

    error: null,

    success: null,
  }),

  // ============================================================
  // GETTERS
  // ============================================================

  getters: {
    // Sales
    totalSales: (state) => Number(state.sales.total_sales || 0),

    totalInvoices: (state) => Number(state.sales.total_invoices || 0),

    // Purchases
    totalPurchaseAmount: (state) =>
      Number(state.purchases.total_purchase_amount || 0),

    totalPurchases: (state) => Number(state.purchases.total_purchases || 0),

    // Profit
    totalProfit: (state) => Number(state.profit.profit || 0),

    totalCost: (state) => Number(state.profit.total_cost || 0),

    // Inventory
    totalProducts: (state) => Number(state.inventory.total_products || 0),

    // Stock
    lowStockCount: (state) => state.lowStock.data.length,

    outOfStockCount: (state) => state.outOfStock.data.length,

    // Inventory Summary
    totalStockQuantity: (state) =>
      Number(state.inventorySummary.total_quantity || 0),

    inStockCount: (state) => Number(state.inventorySummary.in_stock || 0),

    // Discounts
    totalDiscountAmount: (state) =>
      Number(state.discounts.total_discount_amount || 0),

    // Inventory valuation
    inventoryValue: (state) =>
      Number(state.inventoryValuation.total_inventory_value || 0),
  },

  // ============================================================
  // ACTIONS
  // ============================================================

  actions: {
    // ========================================================
    // RESET ERROR
    // ========================================================

    clearError() {
      this.error = null;
    },

    // ========================================================
    // RESET SUCCESS
    // ========================================================

    clearSuccess() {
      this.success = null;
    },

    // ========================================================
    // HANDLE ERROR
    // ========================================================

    handleError(error) {
      this.error =
        error?.response?.data?.message ||
        error?.response?.data?.error ||
        error?.message ||
        "Failed to load report.";

      console.error("Report error:", error);
    },

    // ========================================================
    // 1. FETCH SALES
    // ========================================================

    async fetchSales() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getSales();

        if (response.data?.status) {
          this.sales = {
            total_sales: Number(response.data.total_sales || 0),

            total_invoices: Number(response.data.total_invoices || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 2. FETCH PURCHASES
    // ========================================================

    async fetchPurchases() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getPurchases();

        if (response.data?.status) {
          this.purchases = {
            total_purchase_amount: Number(
              response.data.total_purchase_amount || 0,
            ),

            total_purchases: Number(response.data.total_purchases || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 3. FETCH INVENTORY
    // ========================================================

    async fetchInventory() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getInventory();

        if (response.data?.status) {
          this.inventory = {
            total_products: Number(response.data.total_products || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 4. FETCH PROFIT
    // ========================================================

    async fetchProfit(period = "all") {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getProfit(period);

        if (response.data?.status) {
          this.profit = {
            period: response.data.data?.period || period,

            total_sales: Number(response.data.data?.total_sales || 0),

            total_cost: Number(response.data.data?.total_cost || 0),

            profit: Number(response.data.data?.profit || 0),

            total_invoices: Number(response.data.data?.total_invoices || 0),
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 5. FETCH LOW STOCK
    // ========================================================

    async fetchLowStock() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getLowStock();

        if (response.data?.status) {
          this.lowStock = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 6. FETCH TOP SELLING
    // ========================================================

    async fetchTopSelling() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getTopSelling();

        if (response.data?.status) {
          this.topSelling = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 7. FETCH DAILY SALES
    // ========================================================

    async fetchDailySales() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getDailySales();

        if (response.data?.status) {
          this.dailySales = {
            date: response.data.date || null,

            total_sales: Number(response.data.total_sales || 0),

            total_invoices: Number(response.data.total_invoices || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 8. FETCH MONTHLY SALES
    // ========================================================

    async fetchMonthlySales() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getMonthlySales();

        if (response.data?.status) {
          this.monthlySales = {
            month: response.data.month || null,

            total_sales: Number(response.data.total_sales || 0),

            total_invoices: Number(response.data.total_invoices || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 9. FETCH CUSTOMER PURCHASES
    // ========================================================

    async fetchCustomerPurchases() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getCustomerPurchases();

        if (response.data?.status) {
          this.customerPurchases = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 10. FETCH SUPPLIER PURCHASES
    // ========================================================

    async fetchSupplierPurchases() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getSupplierPurchases();

        if (response.data?.status) {
          this.supplierPurchases = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 11. FETCH OUT OF STOCK
    // ========================================================

    async fetchOutOfStock() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getOutOfStock();

        if (response.data?.status) {
          this.outOfStock = {
            total_products: Number(response.data.total_products || 0),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 12. FETCH CASHIER PERFORMANCE
    // ========================================================

    async fetchCashierPerformance() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getCashierPerformance();

        if (response.data?.status) {
          this.cashierPerformance = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 13. FETCH DISCOUNTS
    // ========================================================

    async fetchDiscounts() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getDiscounts();

        if (response.data?.status) {
          this.discounts = {
            total_discount_amount: Number(
              response.data.total_discount_amount || 0,
            ),

            total_discounted_invoices: Number(
              response.data.total_discounted_invoices || 0,
            ),

            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 14. FETCH CUSTOMER LOYALTY
    // ========================================================

    async fetchCustomerLoyalty() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getCustomerLoyalty();

        if (response.data?.status) {
          this.customerLoyalty = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 15. FETCH SALES TREND
    // ========================================================

    async fetchSalesTrend() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getSalesTrend();

        if (response.data?.status) {
          this.salesTrend = {
            data: response.data.data || [],
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 16. FETCH INVENTORY VALUATION
    // ========================================================

    async fetchInventoryValuation() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getInventoryValuation();

        if (response.data?.status) {
          this.inventoryValuation = {
            total_inventory_value: Number(
              response.data.total_inventory_value || 0,
            ),
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // 17. FETCH INVENTORY SUMMARY
    // ========================================================

    async fetchInventorySummary() {
      try {
        this.loading = true;
        this.error = null;

        const response = await ReportService.getInventorySummary();

        if (response.data?.status) {
          const data = response.data.data || {};

          this.inventorySummary = {
            total_products: Number(data.total_products || 0),

            in_stock: Number(data.in_stock || 0),

            low_stock: Number(data.low_stock || 0),

            out_of_stock: Number(data.out_of_stock || 0),

            total_quantity: Number(data.total_quantity || 0),
          };
        }

        return response.data;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },

    // ========================================================
    // FETCH ALL REPORTS
    // ========================================================

    async fetchAllReports(period = "all") {
      try {
        this.loading = true;
        this.error = null;
        this.success = null;

        const results = await Promise.allSettled([
          this.fetchSales(),

          this.fetchPurchases(),

          this.fetchInventory(),

          this.fetchProfit(period),

          this.fetchLowStock(),

          this.fetchTopSelling(),

          this.fetchDailySales(),

          this.fetchMonthlySales(),

          this.fetchCustomerPurchases(),

          this.fetchSupplierPurchases(),

          this.fetchOutOfStock(),

          this.fetchCashierPerformance(),

          this.fetchDiscounts(),

          this.fetchCustomerLoyalty(),

          this.fetchSalesTrend(),

          this.fetchInventoryValuation(),

          this.fetchInventorySummary(),
        ]);

        const fulfilledResults = results
          .filter((result) => result.status === "fulfilled")
          .map((result) => result.value);

        const rejectedResults = results.filter(
          (result) => result.status === "rejected",
        );

        if (rejectedResults.length > 0) {
          const firstError = rejectedResults[0]?.reason;

          this.handleError(
            firstError || new Error("One or more reports failed to load."),
          );
        } else {
          this.success = "All reports loaded successfully.";
        }

        return fulfilledResults;
      } catch (error) {
        this.handleError(error);

        throw error;
      } finally {
        this.loading = false;
      }
    },
  },
});
