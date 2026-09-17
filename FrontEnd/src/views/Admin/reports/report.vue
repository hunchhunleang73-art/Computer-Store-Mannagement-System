<!-- src/views/reports/Report.vue -->

<template>
  <AdminLayout>
    <div class="reports-page">
      <!-- =====================================================
                 HEADER
            ====================================================== -->

      <div class="page-header">
        <div>
          <h1>Store reports</h1>

          <p>
            Sales, purchases, inventory, profit, customers, suppliers, and
            cashier performance, in one sheet.
          </p>
        </div>

        <div class="header-actions">
          <select
            v-model="selectedPeriod"
            class="filter-select"
            @change="loadProfit"
          >
            <option value="all">All time</option>
            <option value="today">Today</option>
            <option value="month">This month</option>
            <option value="year">This year</option>
          </select>

          <button
            type="button"
            class="btn-refresh"
            :disabled="loading"
            @click="refreshReports"
          >
            <i class="bi bi-arrow-clockwise" :class="{ spin: loading }"></i>
            Refresh
          </button>
        </div>
      </div>

      <!-- =====================================================
                 ALERTS
            ====================================================== -->

      <div v-if="success" class="alert-box alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <div class="alert-content">{{ success }}</div>
        <button
          type="button"
          class="alert-close"
          @click="reportStore.clearSuccess()"
        >
          <i class="bi bi-x"></i>
        </button>
      </div>

      <div v-if="error" class="alert-box alert-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div class="alert-content">{{ error }}</div>
        <button
          type="button"
          class="alert-close"
          @click="reportStore.clearError()"
        >
          <i class="bi bi-x"></i>
        </button>
      </div>

      <!-- =====================================================
                 LOADING
            ====================================================== -->

      <div v-if="loading && !hasReportData" class="loading-panel">
        <div class="spinner"></div>
        <p>Loading reports</p>
      </div>

      <template v-else>
        <!-- =============================================
                     STATS STRIP
                ============================================== -->

        <div class="stats-strip">
          <div class="stat-cell stat-cell-sales">
            <span>Total sales</span>
            <strong>{{ formatMoney(sales?.total_sales) }}</strong>
            <small
              >{{ formatNumber(sales?.total_invoices) }} paid invoices</small
            >
          </div>

          <div class="stat-cell stat-cell-purchase">
            <span>Total purchases</span>
            <strong>{{ formatMoney(purchases?.total_purchase_amount) }}</strong>
            <small
              >{{ formatNumber(purchases?.total_purchases) }} received
              purchases</small
            >
          </div>

          <div class="stat-cell stat-cell-profit">
            <span>Profit</span>
            <strong>{{ formatMoney(profit?.profit) }}</strong>
            <small>{{ capitalize(profit?.period) }}</small>
          </div>

          <div class="stat-cell stat-cell-inventory">
            <span>Inventory cost value</span>
            <strong>{{
              formatMoney(inventoryValuation?.total_inventory_value)
            }}</strong>
            <small
              >{{ formatNumber(inventorySummary?.total_quantity) }} units at
              average received cost</small
            >
          </div>
        </div>

        <!-- =============================================
                     MINI STRIP
                ============================================== -->

        <div class="mini-strip">
          <div class="mini-cell">
            <span><span class="status-dot normal"></span>Products</span>
            <strong>{{
              formatNumber(inventorySummary?.total_products)
            }}</strong>
          </div>

          <div class="mini-cell">
            <span><span class="status-dot normal"></span>In stock</span>
            <strong>{{ formatNumber(inventorySummary?.in_stock) }}</strong>
          </div>

          <div class="mini-cell">
            <span><span class="status-dot warning"></span>Low stock</span>
            <strong>{{ formatNumber(inventorySummary?.low_stock) }}</strong>
          </div>

          <div class="mini-cell">
            <span><span class="status-dot danger"></span>Out of stock</span>
            <strong>{{ formatNumber(inventorySummary?.out_of_stock) }}</strong>
          </div>

          <div class="mini-cell">
            <span><span class="status-dot normal"></span>Discounts</span>
            <strong>{{ formatMoney(discounts?.total_discount_amount) }}</strong>
          </div>
        </div>

        <!-- =============================================
                     DAILY / MONTHLY / PROFIT
                ============================================== -->

        <div class="reports-grid">
          <div class="report-card">
            <div class="card-header">
              <h2>Today's sales</h2>
              <span>{{ formatDate(dailySales?.date) }}</span>
            </div>
            <div class="metric-large">
              {{ formatMoney(dailySales?.total_sales) }}
            </div>
            <div class="metric-footer">
              <span>Invoices</span>
              <strong>{{ formatNumber(dailySales?.total_invoices) }}</strong>
            </div>
          </div>

          <div class="report-card">
            <div class="card-header">
              <h2>Monthly sales</h2>
              <span>{{ monthlySales?.month || "Current month" }}</span>
            </div>
            <div class="metric-large">
              {{ formatMoney(monthlySales?.total_sales) }}
            </div>
            <div class="metric-footer">
              <span>Invoices</span>
              <strong>{{ formatNumber(monthlySales?.total_invoices) }}</strong>
            </div>
          </div>

          <div class="report-card">
            <div class="card-header">
              <h2>Profit breakdown</h2>
              <span>{{ capitalize(profit?.period) }}</span>
            </div>
            <div class="profit-row">
              <span>Sales</span>
              <strong>{{ formatMoney(profit?.total_sales) }}</strong>
            </div>
            <div class="profit-row">
              <span>Cost</span>
              <strong>{{ formatMoney(profit?.total_cost) }}</strong>
            </div>
            <div class="profit-row total">
              <span>Profit</span>
              <strong>{{ formatMoney(profit?.profit) }}</strong>
            </div>
          </div>
        </div>

        <!-- =============================================
                     TOP SELLING PRODUCTS
                ============================================== -->

        <div class="report-card table-card">
          <div class="card-header">
            <h2>Top selling products</h2>
            <span>Best performing products</span>
          </div>

          <div v-if="!topSelling?.data?.length" class="empty-state">
            <p>No sales data available.</p>
          </div>

          <div v-else class="table-wrapper">
            <table class="report-table">
              <thead>
                <tr>
                  <th class="th-rank">#</th>
                  <th>Product</th>
                  <th>Specification</th>
                  <th class="text-end">Qty sold</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(item, index) in topSelling.data.slice(0, 10)"
                  :key="item.product_specification_id"
                >
                  <td class="cell-rank">{{ index + 1 }}</td>
                  <td>
                    <strong>{{
                      item.product_specification?.product?.name ||
                      "Unknown product"
                    }}</strong>
                  </td>
                  <td class="text-muted">
                    {{ specificationName(item.product_specification) }}
                  </td>
                  <td class="text-end">{{ formatNumber(item.total_sold) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- =============================================
                     LOW STOCK + OUT OF STOCK
                ============================================== -->

        <div class="reports-grid reports-grid-2">
          <div class="report-card table-card">
            <div class="card-header">
              <h2>Low stock</h2>
              <span>Quantity 5 or fewer</span>
            </div>

            <div
              v-if="!lowStock?.data?.length"
              class="empty-state empty-state-ok"
            >
              <p>No low stock products.</p>
            </div>

            <div v-else class="stock-list">
              <div
                v-for="item in lowStock.data.slice(0, 8)"
                :key="item.id"
                class="stock-item"
              >
                <div>
                  <strong>{{ item.product?.name || "Unknown product" }}</strong>
                  <small>Specification #{{ item.id }}</small>
                </div>
                <span class="tag tag-warning">{{ item.qty }}</span>
              </div>
            </div>
          </div>

          <div class="report-card table-card">
            <div class="card-header">
              <h2>Out of stock</h2>
              <span>Products with zero quantity</span>
            </div>

            <div
              v-if="!outOfStock?.data?.length"
              class="empty-state empty-state-ok"
            >
              <p>No out-of-stock products.</p>
            </div>

            <div v-else class="stock-list">
              <div
                v-for="item in outOfStock.data.slice(0, 8)"
                :key="item.id"
                class="stock-item"
              >
                <div>
                  <strong>{{ item.product?.name || "Unknown product" }}</strong>
                  <small>Specification #{{ item.id }}</small>
                </div>
                <span class="tag tag-danger">Out</span>
              </div>
            </div>
          </div>
        </div>

        <!-- =============================================
                     CUSTOMER + SUPPLIER
                ============================================== -->

        <div class="reports-grid reports-grid-2">
          <div class="report-card table-card">
            <div class="card-header">
              <h2>Top customers</h2>
              <span>Highest spending customers</span>
            </div>

            <div v-if="!customerPurchases?.data?.length" class="empty-state">
              <p>No customer purchase data.</p>
            </div>

            <div v-else class="table-wrapper">
              <table class="report-table">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Orders</th>
                    <th class="text-end">Spent</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="customer in customerPurchases.data.slice(0, 8)"
                    :key="customer.customer_id"
                  >
                    <td>
                      <strong>{{
                        customer.customer?.name || "Walk-in customer"
                      }}</strong>
                    </td>
                    <td>{{ formatNumber(customer.total_orders) }}</td>
                    <td class="text-end">
                      <strong>{{ formatMoney(customer.total_spent) }}</strong>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="report-card table-card">
            <div class="card-header">
              <h2>Top suppliers</h2>
              <span>Highest purchase amounts</span>
            </div>

            <div v-if="!supplierPurchases?.data?.length" class="empty-state">
              <p>No supplier purchase data.</p>
            </div>

            <div v-else class="table-wrapper">
              <table class="report-table">
                <thead>
                  <tr>
                    <th>Supplier</th>
                    <th>Orders</th>
                    <th class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="supplier in supplierPurchases.data.slice(0, 8)"
                    :key="supplier.supplier_id"
                  >
                    <td>
                      <strong>{{
                        supplier.supplier?.name || "Unknown supplier"
                      }}</strong>
                    </td>
                    <td>{{ formatNumber(supplier.total_orders) }}</td>
                    <td class="text-end">
                      <strong>{{ formatMoney(supplier.total_amount) }}</strong>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- =============================================
                     CASHIER PERFORMANCE
                ============================================== -->

        <div class="report-card table-card">
          <div class="card-header">
            <h2>Cashier performance</h2>
            <span>Sales performance by cashier</span>
          </div>

          <div v-if="!cashierPerformance?.data?.length" class="empty-state">
            <p>No cashier performance data.</p>
          </div>

          <div v-else class="table-wrapper">
            <table class="report-table">
              <thead>
                <tr>
                  <th class="th-rank">#</th>
                  <th>Cashier</th>
                  <th>Invoices</th>
                  <th class="text-end">Sales</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(cashier, index) in cashierPerformance.data"
                  :key="cashier.user_id"
                >
                  <td class="cell-rank">{{ index + 1 }}</td>
                  <td>
                    <strong>{{ cashier.user?.name || "Unknown user" }}</strong>
                  </td>
                  <td>{{ formatNumber(cashier.total_invoices) }}</td>
                  <td class="text-end">
                    <strong>{{ formatMoney(cashier.total_sales) }}</strong>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- =============================================
                     DISCOUNT + INVENTORY SUMMARY
                ============================================== -->

        <div class="reports-grid reports-grid-2">
          <div class="report-card">
            <div class="card-header">
              <h2>Discount report</h2>
              <span>Discounts given to customers</span>
            </div>
            <div class="metric-large">
              {{ formatMoney(discounts?.total_discount_amount) }}
            </div>
            <div class="metric-footer">
              <span>Discounted invoices</span>
              <strong>{{
                formatNumber(discounts?.total_discounted_invoices)
              }}</strong>
            </div>
          </div>

          <div class="report-card">
            <div class="card-header">
              <h2>Inventory summary</h2>
              <span>Current stock status</span>
            </div>
            <div class="inventory-summary">
              <div>
                <span><span class="status-dot normal"></span>In stock</span>
                <strong>{{ inventorySummary?.in_stock ?? 0 }}</strong>
              </div>
              <div>
                <span><span class="status-dot warning"></span>Low stock</span>
                <strong>{{ inventorySummary?.low_stock ?? 0 }}</strong>
              </div>
              <div>
                <span><span class="status-dot danger"></span>Out</span>
                <strong>{{ inventorySummary?.out_of_stock ?? 0 }}</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- =============================================
                     SALES TREND
                ============================================== -->

        <div class="report-card table-card">
          <div class="card-header">
            <h2>Sales trend</h2>
            <span>Daily paid sales</span>
          </div>

          <div v-if="!salesTrend?.data?.length" class="empty-state">
            <p>No sales trend data available.</p>
          </div>

          <div v-else class="table-wrapper">
            <table class="report-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Invoices</th>
                  <th class="text-end">Sales</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="item in salesTrend.data.slice(-15).reverse()"
                  :key="item.sale_date"
                >
                  <td class="cell-date">{{ formatDate(item.sale_date) }}</td>
                  <td>{{ formatNumber(item.total_invoices) }}</td>
                  <td class="text-end">
                    <strong>{{ formatMoney(item.total_sales) }}</strong>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- =============================================
                     CUSTOMER LOYALTY
                ============================================== -->

        <div class="report-card table-card">
          <div class="card-header">
            <h2>Customer loyalty</h2>
            <span>Customers ranked by total spending</span>
          </div>

          <div v-if="!customerLoyalty?.data?.length" class="empty-state">
            <p>No customer loyalty data.</p>
          </div>

          <div v-else class="table-wrapper">
            <table class="report-table">
              <thead>
                <tr>
                  <th class="th-rank">#</th>
                  <th>Customer</th>
                  <th>Orders</th>
                  <th class="text-end">Total spent</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(customer, index) in customerLoyalty.data.slice(0, 10)"
                  :key="customer.customer_id"
                >
                  <td class="cell-rank">{{ index + 1 }}</td>
                  <td>
                    <strong>{{
                      customer.customer?.name || "Walk-in customer"
                    }}</strong>
                  </td>
                  <td>{{ formatNumber(customer.total_orders) }}</td>
                  <td class="text-end">
                    <strong>{{ formatMoney(customer.total_spent) }}</strong>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </template>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { storeToRefs } from "pinia";

import AdminLayout from "@/layouts/AdminLayout.vue";

import { useReportStore } from "@/stores/reportStore";

// ================================================================
// STORE
// ================================================================

const reportStore = useReportStore();

const {
  sales,
  purchases,
  inventory,
  profit,
  lowStock,
  topSelling,
  dailySales,
  monthlySales,
  customerPurchases,
  supplierPurchases,
  outOfStock,
  cashierPerformance,
  discounts,
  customerLoyalty,
  salesTrend,
  inventoryValuation,
  inventorySummary,
  loading,
  error,
  success,
} = storeToRefs(reportStore);

// ================================================================
// LOCAL STATE
// ================================================================

const selectedPeriod = ref("all");

// ================================================================
// COMPUTED
// ================================================================

// sales/purchases are used elsewhere as flat totals (sales.total_sales,
// purchases.total_purchase_amount), not { data: [] } collections, so reading
// sales.value.data.length threw the moment the store populated. Checking the
// fields that actually exist, with optional chaining as a guard either way.
const hasReportData = computed(() => {
  return (
    (sales.value?.total_invoices ?? 0) > 0 ||
    (purchases.value?.total_purchases ?? 0) > 0 ||
    (inventory.value?.data?.length ?? 0) > 0 ||
    (topSelling.value?.data?.length ?? 0) > 0
  );
});

// ================================================================
// FETCH PROFIT
// ================================================================

const loadProfit = async () => {
  try {
    await reportStore.fetchProfit(selectedPeriod.value);
  } catch (err) {
    console.error("Profit report error:", err);
  }
};

// ================================================================
// FETCH ALL REPORTS
// ================================================================

const loadReports = async () => {
  try {
    await reportStore.fetchAllReports(selectedPeriod.value);
  } catch (err) {
    console.error("Report loading error:", err);
  }
};

// ================================================================
// REFRESH
// ================================================================

const refreshReports = async () => {
  await loadReports();
};

// ================================================================
// FORMATTING
// ================================================================

const formatMoney = (value) => {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(Number(value || 0));
};

const formatNumber = (value) => {
  return new Intl.NumberFormat("en-US").format(Number(value || 0));
};

const formatDate = (value) => {
  if (!value) return "—";

  const date = new Date(value);

  if (Number.isNaN(date.getTime())) return "—";

  return new Intl.DateTimeFormat("en-US", {
    year: "numeric",
    month: "short",
    day: "2-digit",
  }).format(date);
};

const capitalize = (value) => {
  if (!value) return "";
  return String(value).charAt(0).toUpperCase() + String(value).slice(1);
};

const specificationName = (specification) => {
  if (!specification) return "N/A";

  const parts = [];

  if (specification.cpu?.name) parts.push(specification.cpu.name);
  if (specification.ram?.name) parts.push(specification.ram.name);
  if (specification.storage?.name) parts.push(specification.storage.name);

  if (parts.length > 0) return parts.join(" / ");

  return `Specification #${specification.id}`;
};

// ================================================================
// INITIAL LOAD
// ================================================================

onMounted(async () => {
  await loadReports();
});
</script>

<style scoped>
/* ================================================================
   TOKENS — matches src/views/activity/ActivityLogs.vue
================================================================ */

.reports-page {
  --ink: #16181d;
  --muted: #6b7078;
  --faint: #9a9fa6;
  --line: #e3e4e2;
  --surface: #ffffff;
  --canvas: #f8f8f6;
  --mono:
    "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  --sans: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

  --c-create: #0d7a4f;
  --c-update: #b3660a;
  --c-delete: #c0332a;
  --c-login: #1d5fbf;
  --c-logout: #6b7078;
  --c-register: #7440c9;
  --c-accent: #0d7a6e;

  max-width: 1360px;
  margin: 0 auto;
  padding: 40px 24px 56px;
  font-family: var(--sans);
  color: var(--ink);
}

/* ================================================================
   HEADER
================================================================ */

.page-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 26px;
}

.page-header h1 {
  margin: 0;
  font-size: 26px;
  font-weight: 600;
  letter-spacing: -0.01em;
}

.page-header p {
  margin: 6px 0 0;
  max-width: 520px;
  color: var(--muted);
  font-size: 14px;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
}

.filter-select {
  height: 36px;
  min-width: 130px;
  padding: 0 30px 0 10px;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: var(--canvas);
  color: var(--ink);
  font-size: 13px;
  cursor: pointer;
}
.filter-select:focus {
  border-color: var(--c-accent);
  outline: none;
}

.btn-refresh {
  height: 36px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 0 14px;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: var(--surface);
  color: var(--ink);
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
}
.btn-refresh:hover:not(:disabled) {
  border-color: var(--ink);
}
.btn-refresh:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.spin {
  animation: spin 0.8s linear infinite;
}
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* ================================================================
   ALERTS
================================================================ */

.alert-box {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
  border: 1px solid transparent;
  font-size: 13px;
}

.alert-success {
  background: #f0f9f4;
  color: #0d7a4f;
  border-color: #cdeadb;
}
.alert-error {
  background: #fdf2f1;
  color: #c0332a;
  border-color: #f5d4d1;
}

.alert-content {
  flex: 1;
  font-weight: 500;
}

.alert-close {
  border: 0;
  background: transparent;
  color: inherit;
  font-size: 18px;
  cursor: pointer;
  opacity: 0.6;
}
.alert-close:hover {
  opacity: 1;
}

/* ================================================================
   LOADING
================================================================ */

.loading-panel {
  min-height: 280px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  border: 1px solid var(--line);
  border-radius: 10px;
  background: var(--surface);
  color: var(--muted);
}

.loading-panel p {
  margin: 0;
  font-size: 13px;
}

.spinner {
  width: 26px;
  height: 26px;
  border: 3px solid var(--line);
  border-top-color: var(--ink);
  border-radius: 50%;
  animation: spin 0.75s linear infinite;
}

/* ================================================================
   STATS STRIP
================================================================ */

.stats-strip {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  border: 1px solid var(--line);
  border-radius: 10px;
  background: var(--surface);
  margin-bottom: 12px;
  overflow: hidden;
}

.stat-cell {
  position: relative;
  padding: 16px 18px;
  border-left: 1px solid var(--line);
}
.stat-cell:first-child {
  border-left: 0;
}

.stat-cell::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 2px;
}

.stat-cell-sales::before {
  background: var(--c-accent);
}
.stat-cell-purchase::before {
  background: var(--c-update);
}
.stat-cell-profit::before {
  background: var(--c-create);
}
.stat-cell-inventory::before {
  background: var(--c-login);
}

.stat-cell span {
  display: block;
  color: var(--muted);
  font-size: 12px;
  margin-bottom: 6px;
}

.stat-cell strong {
  display: block;
  font-size: 21px;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
}

.stat-cell small {
  display: block;
  margin-top: 4px;
  color: var(--faint);
  font-size: 11.5px;
}

/* ================================================================
   MINI STRIP
================================================================ */

.mini-strip {
  display: flex;
  flex-wrap: wrap;
  gap: 26px;
  padding: 14px 20px;
  border: 1px solid var(--line);
  border-radius: 10px;
  background: var(--surface);
  margin-bottom: 20px;
}

.mini-cell {
  display: flex;
  align-items: baseline;
  gap: 8px;
}

.mini-cell span {
  display: flex;
  align-items: center;
  color: var(--muted);
  font-size: 12.5px;
  white-space: nowrap;
}

.mini-cell strong {
  font-size: 14.5px;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
}

.status-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  display: inline-block;
  margin-right: 7px;
  flex-shrink: 0;
}

.status-dot.normal {
  background: var(--faint);
}
.status-dot.warning {
  background: var(--c-update);
}
.status-dot.danger {
  background: var(--c-delete);
}

/* ================================================================
   REPORT GRID
================================================================ */

.reports-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin-bottom: 12px;
}

.reports-grid-2 {
  grid-template-columns: repeat(2, 1fr);
}

/* ================================================================
   REPORT CARD
================================================================ */

.report-card {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: 10px;
  padding: 18px;
  min-width: 0;
}

.table-card {
  margin-bottom: 12px;
}

.card-header {
  margin-bottom: 16px;
}

.card-header h2 {
  margin: 0;
  font-size: 14.5px;
  font-weight: 600;
}

.card-header span {
  display: block;
  margin-top: 3px;
  color: var(--muted);
  font-size: 12.5px;
}

/* ================================================================
   METRICS
================================================================ */

.metric-large {
  font-size: 24px;
  font-weight: 600;
  margin: 12px 0 16px;
  font-variant-numeric: tabular-nums;
}

.metric-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 12px;
  border-top: 1px solid var(--line);
  color: var(--muted);
  font-size: 13px;
}

.metric-footer strong {
  color: var(--ink);
}

/* ================================================================
   PROFIT
================================================================ */

.profit-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 0;
  font-size: 13.5px;
}

.profit-row span {
  color: var(--muted);
}

.profit-row.total {
  margin-top: 6px;
  padding-top: 12px;
  border-top: 1px solid var(--line);
}

.profit-row.total strong {
  font-size: 18px;
}

/* ================================================================
   TABLE
================================================================ */

.table-wrapper {
  overflow-x: auto;
}

.report-table {
  width: 100%;
  border-collapse: collapse;
}

.report-table th {
  padding: 8px 10px;
  text-align: left;
  color: var(--muted);
  font-size: 11px;
  font-weight: 600;
  border-bottom: 1px solid var(--line);
  white-space: nowrap;
}

.report-table td {
  padding: 10px;
  border-bottom: 1px solid var(--line);
  font-size: 13px;
  vertical-align: middle;
}

.report-table tbody tr:last-child td {
  border-bottom: 0;
}
.report-table tbody tr:hover {
  background: var(--canvas);
}

.th-rank {
  width: 32px;
}

.cell-rank {
  font-family: var(--mono);
  color: var(--faint);
  font-size: 12px;
}

.cell-date {
  font-family: var(--mono);
  font-size: 12.5px;
}

.text-end {
  text-align: right;
}
.text-muted {
  color: var(--muted);
}

/* ================================================================
   STOCK LIST
================================================================ */

.stock-list {
  display: flex;
  flex-direction: column;
}

.stock-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding: 11px 0;
  border-bottom: 1px solid var(--line);
}
.stock-item:last-child {
  border-bottom: 0;
}

.stock-item strong {
  display: block;
  font-size: 13.5px;
  font-weight: 600;
}

.stock-item small {
  display: block;
  margin-top: 2px;
  color: var(--faint);
  font-family: var(--mono);
  font-size: 11px;
}

.tag {
  display: inline-block;
  padding: 3px 8px;
  border-radius: 5px;
  font-size: 11.5px;
  font-weight: 600;
}

.tag-warning {
  background: #fdf3e5;
  color: var(--c-update);
}
.tag-danger {
  background: #fbebe9;
  color: var(--c-delete);
}

/* ================================================================
   INVENTORY SUMMARY
================================================================ */

.inventory-summary {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.inventory-summary > div {
  padding: 12px;
  border: 1px solid var(--line);
  border-radius: 8px;
}

.inventory-summary span {
  display: flex;
  align-items: center;
  color: var(--muted);
  font-size: 11.5px;
}

.inventory-summary strong {
  display: block;
  margin-top: 6px;
  font-size: 18px;
}

/* ================================================================
   EMPTY
================================================================ */

.empty-state {
  min-height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--muted);
  font-size: 13px;
  text-align: center;
}

.empty-state-ok {
  color: var(--c-create);
}

/* ================================================================
   RESPONSIVE
================================================================ */

@media (max-width: 1200px) {
  .stats-strip {
    grid-template-columns: repeat(2, 1fr);
  }
  .stat-cell:nth-child(3) {
    border-left: 0;
  }
  .reports-grid,
  .reports-grid-2 {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .reports-page {
    padding: 28px 16px 44px;
  }
  .page-header {
    flex-direction: column;
  }
  .header-actions {
    width: 100%;
  }
  .filter-select {
    flex: 1;
  }
  .stats-strip {
    grid-template-columns: 1fr;
  }
  .stat-cell {
    border-left: 0;
    border-top: 1px solid var(--line);
  }
  .stat-cell:first-child {
    border-top: 0;
  }
  .mini-strip {
    gap: 16px;
  }
  .reports-grid,
  .reports-grid-2 {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {
  .inventory-summary {
    grid-template-columns: 1fr;
  }
}
</style>
