// src/services/ReportService.js

import api from "./axios";


const ReportService = {

    // ============================================================
    // 1. SALES REPORT
    // ============================================================

    getSales() {
        return api.get("/reports/sales");
    },

    // ============================================================
    // 2. PURCHASE REPORT
    // ============================================================

    getPurchases() {
        return api.get("/reports/purchases");
    },

    // ============================================================
    // 3. INVENTORY REPORT
    // ============================================================

    getInventory() {
        return api.get("/reports/inventory");
    },

    // ============================================================
    // 4. PROFIT REPORT
    // period = today | month | year | all
    // ============================================================

    getProfit(period = "all") {
        return api.get("/reports/profit", {
            params: {
                period
            }
        });
    },

    // ============================================================
    // 5. LOW STOCK REPORT
    // ============================================================

    getLowStock() {
        return api.get("/reports/low-stock");
    },

    // ============================================================
    // 6. TOP SELLING PRODUCTS
    // ============================================================

    getTopSelling() {
        return api.get("/reports/top-selling");
    },

    // ============================================================
    // 7. DAILY SALES
    // ============================================================

    getDailySales() {
        return api.get("/reports/daily-sales");
    },

    // ============================================================
    // 8. MONTHLY SALES
    // ============================================================

    getMonthlySales() {
        return api.get("/reports/monthly-sales");
    },

    // ============================================================
    // 9. CUSTOMER PURCHASES
    // ============================================================

    getCustomerPurchases() {
        return api.get("/reports/customer-purchases");
    },

    // ============================================================
    // 10. SUPPLIER PURCHASES
    // ============================================================

    getSupplierPurchases() {
        return api.get("/reports/supplier-purchases");
    },

    // ============================================================
    // 11. OUT OF STOCK
    // ============================================================

    getOutOfStock() {
        return api.get("/reports/out-of-stock");
    },

    // ============================================================
    // 12. CASHIER PERFORMANCE
    // ============================================================

    getCashierPerformance() {
        return api.get("/reports/cashier-performance");
    },

    // ============================================================
    // 13. DISCOUNTS
    // ============================================================

    getDiscounts() {
        return api.get("/reports/discounts");
    },

    // ============================================================
    // 14. CUSTOMER LOYALTY
    // ============================================================

    getCustomerLoyalty() {
        return api.get("/reports/customer-loyalty");
    },

    // ============================================================
    // 15. SALES TREND
    // ============================================================

    getSalesTrend() {
        return api.get("/reports/sales-trend");
    },

    // ============================================================
    // 16. INVENTORY VALUATION
    // ============================================================

    getInventoryValuation() {
        return api.get("/reports/inventory-valuation");
    },

    // ============================================================
    // 17. INVENTORY SUMMARY
    // ============================================================

    getInventorySummary() {
        return api.get("/reports/inventory-summary");
    }
};

export default ReportService;