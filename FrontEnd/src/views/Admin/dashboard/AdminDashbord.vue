<!-- src/views/admin/AdminDashboard.vue -->

<template>
    <AdminLayout>

        <div class="dashboard-container">

            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="dashboard-header">

                <div>

                    <h1>
                        Dashboard
                    </h1>

                    <p>
                        Overview of your computer management system.
                    </p>

                </div>

                <button
                    class="refresh-btn"
                    type="button"
                    :disabled="loading"
                    @click="fetchDashboard"
                >

                    <i
                        class="bi bi-arrow-clockwise"
                        :class="{ 'spin-icon': loading }"
                    ></i>

                    Refresh

                </button>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div
                v-if="loading && !hasDashboardData"
                class="dashboard-loading"
            >

                <div
                    class="spinner-border"
                    role="status"
                >

                    <span class="visually-hidden">
                        Loading...
                    </span>

                </div>

                <span>
                    Loading dashboard...
                </span>

            </div>


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-else-if="error"
                class="dashboard-error"
            >

                <div class="error-icon">

                    <i class="bi bi-exclamation-triangle"></i>

                </div>

                <div>

                    <strong>
                        Unable to load dashboard
                    </strong>

                    <p>
                        {{ error }}
                    </p>

                </div>

                <button
                    type="button"
                    class="retry-btn"
                    @click="fetchDashboard"
                >
                    Retry
                </button>

            </div>


            <!-- =====================================================
                 DASHBOARD
            ====================================================== -->

            <template v-else>

                <!-- =================================================
                     SUMMARY CARDS
                ================================================== -->

                <div class="summary-grid">

                    <!-- USERS -->

                   <RouterLink
                        to="/admin/users"
                        class="summary-card-link"
                    >
                        <div class="summary-card">

                            <div class="summary-card-content">

                                <span class="summary-label">
                                    USERS
                                </span>

                                <strong class="summary-value">
                                    {{ formatNumber(dashboard.users) }}
                                </strong>

                                <span class="summary-description">
                                    Registered users
                                </span>

                            </div>

                            <div class="summary-icon users-icon">
                                <i class="bi bi-people"></i>
                            </div>

                        </div>
                    </RouterLink>


                    <!-- PRODUCTS -->

                   <RouterLink to="/admin/products" class="summary-card-link">
                     <div class="summary-card">

                        <div class="summary-card-content">

                            <span class="summary-label">
                                PRODUCTS
                            </span>

                            <strong class="summary-value">
                                {{
                                    formatNumber(
                                        dashboard.products
                                    )
                                }}
                            </strong>

                            <span class="summary-description">
                                Products available
                            </span>

                        </div>

                        <div class="summary-icon products-icon">

                            <i class="bi bi-box-seam"></i>

                        </div>

                    </div>

                   </RouterLink>

                    <!-- CUSTOMERS -->
                    
                    <RouterLink to="/admin/customers" class="summary-card-link">
                        <div class="summary-card">

                        <div class="summary-card-content">

                            <span class="summary-label">
                                CUSTOMERS
                            </span>

                            <strong class="summary-value">
                                {{
                                    formatNumber(
                                        dashboard.customers
                                    )
                                }}
                            </strong>

                            <span class="summary-description">
                                Total customers
                            </span>

                        </div>

                        <div class="summary-icon customers-icon">

                            <i class="bi bi-person-check"></i>

                        </div>

                    </div>
                    </RouterLink>


                    <!-- INVOICES -->

                   <RouterLink to="/admin/invoices" class="summary-card-link">
                         <div class="summary-card">

                        <div class="summary-card-content">

                            <span class="summary-label">
                                INVOICES
                            </span>

                            <strong class="summary-value">
                                {{
                                    formatNumber(
                                        dashboard.invoices
                                    )
                                }}
                            </strong>

                            <span class="summary-description">
                                Total invoices
                            </span>

                        </div>

                        <div class="summary-icon invoices-icon">

                            <i class="bi bi-receipt"></i>

                        </div>

                    </div>

                   </RouterLink>
                </div>


                <!-- =================================================
                     SALES CARDS
                ================================================== -->

                <div class="sales-summary-grid">

                    <!-- TOTAL SALES -->

                    <div class="sales-summary-card">

                        <div class="sales-summary-top">

                            <span>
                                Total Sales
                            </span>

                            <div
                                class="sales-summary-icon total-sales-icon"
                            >

                                <i class="bi bi-cash-stack"></i>

                            </div>

                        </div>

                        <strong>
                            ${{ formatMoney(dashboard.total_sales) }}
                        </strong>

                        <small>
                            All-time paid sales
                        </small>

                    </div>


                    <!-- TODAY SALES -->

                    <div class="sales-summary-card">

                        <div class="sales-summary-top">

                            <span>
                                Today's Sales
                            </span>

                            <div
                                class="sales-summary-icon today-sales-icon"
                            >

                                <i class="bi bi-calendar-day"></i>

                            </div>

                        </div>

                        <strong>
                            ${{ formatMoney(dashboard.today_sales) }}
                        </strong>

                        <small>
                            Paid sales today
                        </small>

                    </div>


                    <!-- MONTHLY SALES -->

                    <div class="sales-summary-card">

                        <div class="sales-summary-top">

                            <span>
                                Monthly Sales
                            </span>

                            <div
                                class="sales-summary-icon monthly-sales-icon"
                            >

                                <i class="bi bi-bar-chart"></i>

                            </div>

                        </div>

                        <strong>
                            ${{ formatMoney(dashboard.monthly_sales) }}
                        </strong>

                        <small>
                            Paid sales this month
                        </small>

                    </div>

                </div>


                <!-- =================================================
                     MAIN DASHBOARD ROW
                ================================================== -->

                <div class="dashboard-main-grid">

                    <!-- =================================================
                         SALES / PAYMENT TIMELINE
                    ================================================== -->

                    <div class="dashboard-panel sales-overview-panel">

                        <div class="panel-header">

                            <div>

                                <span class="panel-eyebrow">
                                    PAYMENT PERFORMANCE
                                </span>

                                <h3>
                                    Invoice Payment Timeline
                                </h3>

                                <p>
                                    Sales are recorded when invoices become paid.
                                </p>

                            </div>

                            <select
                                v-model="salesPeriod"
                                class="sales-period-select"
                                @change="fetchDashboard"
                            >

                                <option value="today">
                                    Today
                                </option>

                                <option value="month">
                                    Month
                                </option>

                                <option value="year">
                                    Year
                                </option>

                            </select>

                        </div>


                        <!-- SALES STATS -->

                        <div class="sales-chart-summary">

                            <div>

                                <span>
                                    {{ salesPeriodLabel }}
                                </span>

                                <strong>
                                    ${{ formatMoney(salesPeriodTotal) }}
                                </strong>

                            </div>

                            <div class="sales-peak">

                                <span>
                                    Peak Paid
                                </span>

                                <strong>
                                    ${{ formatMoney(salesPeak) }}
                                </strong>

                            </div>

                        </div>


                        <!-- CHART -->

                        <div class="chart-wrapper">

                            <div class="chart-y-axis">

                                <span
                                    v-for="(
                                        label,
                                        index
                                    ) in chartYAxisLabels"
                                    :key="index"
                                >
                                    {{ formatCompactMoney(label) }}
                                </span>

                            </div>


                            <div class="chart-area">

                                <svg
                                    v-if="chartPoints.length"
                                    class="sales-chart"
                                    :viewBox="
                                        `0 0 ${CHART_WIDTH} ${CHART_HEIGHT}`
                                    "
                                    preserveAspectRatio="none"
                                >

                                    <!-- GRID -->

                                    <line
                                        v-for="(
                                            y,
                                            index
                                        ) in chartGridLines"
                                        :key="index"
                                        :x1="CHART_PADDING_LEFT"
                                        :x2="
                                            CHART_WIDTH -
                                            CHART_PADDING_RIGHT
                                        "
                                        :y1="y"
                                        :y2="y"
                                        class="chart-grid-line"
                                    />


                                    <!-- AREA -->

                                    <path
                                        :d="salesAreaPath"
                                        class="sales-area"
                                    />


                                    <!-- LINE -->

                                    <path
                                        :d="salesLinePath"
                                        class="sales-line"
                                    />


                                    <!-- POINTS -->

                                    <circle
                                        v-for="(
                                            point,
                                            index
                                        ) in chartPoints"
                                        :key="index"
                                        :cx="point.x"
                                        :cy="point.y"
                                        r="3.5"
                                        class="sales-point"
                                    />

                                </svg>


                                <div
                                    v-else
                                    class="chart-empty"
                                >

                                    <i class="bi bi-bar-chart"></i>

                                    <span>
                                        No paid invoice data available
                                    </span>

                                </div>


                                <!-- X LABELS -->

                                <div
                                    v-if="chartLabels.length"
                                    class="chart-x-labels"
                                >

                                    <span
                                        v-for="(
                                            label,
                                            index
                                        ) in chartLabels"
                                        :key="index"
                                    >
                                        {{ label }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         TOP SELLING PRODUCTS
                    ================================================== -->

                    <div
                        class="dashboard-panel top-selling-panel"
                    >

                        <div class="top-selling-header">

                            <div>

                                <span class="panel-eyebrow">
                                    PRODUCTS
                                </span>

                                <h3>
                                    Top Selling Products
                                </h3>

                                <p>
                                    Best performing products by quantity sold.
                                </p>

                            </div>

                        </div>


                        <div
                            v-if="
                                topProducts.length &&
                                totalTopSellingQty > 0
                            "
                            class="top-selling-content"
                        >

                            <div class="top-selling-chart">

                                <div
                                    class="donut-chart"
                                    :style="topSellingChartStyle"
                                >

                                    <div class="donut-hole">

                                        <strong>
                                            {{
                                                formatNumber(
                                                    totalTopSellingQty
                                                )
                                            }}
                                        </strong>

                                        <span>
                                            Total Sold
                                        </span>

                                    </div>

                                </div>

                            </div>


                            <div class="top-selling-legend">

                                <div
                                    v-for="(
                                        product,
                                        index
                                    ) in topProducts"
                                    :key="
                                        product.id ||
                                        index
                                    "
                                    class="top-selling-item"
                                >

                                    <div
                                        class="legend-dot"
                                        :style="{
                                            background:
                                                getProductColor(
                                                    index
                                                )
                                        }"
                                    ></div>


                                    <div class="legend-product">

                                        <span class="legend-name">

                                            {{
                                                product.name ||
                                                product.product_name ||
                                                "Unknown Product"
                                            }}

                                        </span>

                                        <span class="legend-qty">

                                            {{
                                                formatNumber(
                                                    getProductQty(
                                                        product
                                                    )
                                                )
                                            }}

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div
                            v-else
                            class="top-selling-empty"
                        >

                            <div class="top-selling-empty-icon">

                                <i class="bi bi-pie-chart"></i>

                            </div>

                            <strong>
                                No sales yet
                            </strong>

                            <span>
                                Top selling products will appear here.
                            </span>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     SECOND DASHBOARD ROW
                ================================================== -->

                <div class="dashboard-two-column">

                    <!-- =================================================
                         INVOICE STATUS
                    ================================================== -->

                    <div
                        class="dashboard-panel status-panel"
                    >

                        <div
                            class="panel-header simple-header"
                        >

                            <div>

                                <span class="panel-eyebrow">
                                    INVOICES
                                </span>

                                <h3>
                                    Invoice Status
                                </h3>

                            </div>

                            <i
                                class="bi bi-receipt-cutoff panel-header-icon"
                            ></i>

                        </div>


                        <div class="status-content">

                            <!-- PAID -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div class="status-icon paid">

                                        <i class="bi bi-check-lg"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Paid
                                        </strong>

                                        <span>
                                            Completed invoices
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.paid_invoices
                                        )
                                    }}

                                </strong>

                            </div>


                            <!-- PENDING -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div class="status-icon pending">

                                        <i class="bi bi-clock"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Pending
                                        </strong>

                                        <span>
                                            Waiting for payment
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.pending_invoices
                                        )
                                    }}

                                </strong>

                            </div>


                            <!-- TODAY -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div class="status-icon today">

                                        <i class="bi bi-calendar-check"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Today
                                        </strong>

                                        <span>
                                            Invoices created today
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.today_invoices
                                        )
                                    }}

                                </strong>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         INVENTORY STATUS
                    ================================================== -->

                    <div
                        class="dashboard-panel status-panel"
                    >

                        <div
                            class="panel-header simple-header"
                        >

                            <div>

                                <span class="panel-eyebrow">
                                    INVENTORY
                                </span>

                                <h3>
                                    Inventory Status
                                </h3>

                            </div>

                            <i
                                class="bi bi-boxes panel-header-icon"
                            ></i>

                        </div>


                        <div class="status-content">

                            <!-- LOW STOCK -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div
                                        class="status-icon low-stock"
                                    >

                                        <i class="bi bi-exclamation-lg"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Low Stock
                                        </strong>

                                        <span>
                                            Products need restocking
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.low_stock_products
                                        )
                                    }}

                                </strong>

                            </div>


                            <!-- OUT OF STOCK -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div
                                        class="status-icon out-stock"
                                    >

                                        <i class="bi bi-x-lg"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Out of Stock
                                        </strong>

                                        <span>
                                            Products unavailable
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.out_of_stock_products
                                        )
                                    }}

                                </strong>

                            </div>


                            <!-- PRODUCTS -->

                            <div class="status-item">

                                <div class="status-item-left">

                                    <div
                                        class="status-icon available"
                                    >

                                        <i class="bi bi-box-seam"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Products
                                        </strong>

                                        <span>
                                            Total products in system
                                        </span>

                                    </div>

                                </div>

                                <strong class="status-number">

                                    {{
                                        formatNumber(
                                            dashboard.products
                                        )
                                    }}

                                </strong>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     RECENT INVOICES
                ================================================== -->

                <div
                    class="dashboard-panel recent-invoices-panel"
                >

                    <div class="panel-header">

                        <div>

                            <span class="panel-eyebrow">
                                TRANSACTIONS
                            </span>

                            <h3>
                                Recent Invoices
                            </h3>

                            <p>
                                Latest invoices created in the system.
                            </p>

                        </div>

                    </div>


                    <!-- TABLE -->

                    <div
                        v-if="recentInvoices.length"
                        class="table-responsive"
                    >

                        <table class="dashboard-table">

                            <thead>

                                <tr>

                                    <th>
                                        INVOICE
                                    </th>

                                    <th>
                                        CUSTOMER
                                    </th>

                                    <th>
                                        CREATED
                                    </th>

                                    <th>
                                        PAID
                                    </th>

                                    <th>
                                        TOTAL
                                    </th>

                                    <th>
                                        STATUS
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <tr
                                    v-for="(
                                        invoice,
                                        index
                                    ) in recentInvoices"
                                    :key="
                                        invoice.id ||
                                        invoice.invoice_no ||
                                        index
                                    "
                                >

                                    <!-- INVOICE -->

                                    <td>

                                        <div class="invoice-cell">

                                            <div class="invoice-icon">

                                                <i class="bi bi-receipt"></i>

                                            </div>

                                            <strong>

                                                {{
                                                    invoice.invoice_no ||
                                                    invoice.invoice_number ||
                                                    `INV-${invoice.id || ""}`
                                                }}

                                            </strong>

                                        </div>

                                    </td>


                                    <!-- CUSTOMER -->

                                    <td>

                                        {{
                                            invoice.customer?.name ||
                                            invoice.customer_name ||
                                            invoice.customer?.customer_name ||
                                            "Walk-in Customer"
                                        }}

                                    </td>


                                    <!-- =================================
                                         CREATED

                                         IMPORTANT:
                                         ONLY created_at
                                         No invoice_date fallback.
                                    ================================== -->

                                    <td>

                                        {{
                                            formatDateTime(
                                              invoice.created_at
                                            )
                                        }}

                                    </td>


                                    <!-- =================================
                                         PAID

                                         IMPORTANT:
                                         ONLY paid_at
                                         No updated_at fallback.
                                    ================================== -->

                                    <td>

                                        <span
                                            v-if="
                                                isPaid(invoice)
                                            "
                                        >

                                            {{
                                                formatDateTime(
                                                    getPaidDate(
                                                        invoice
                                                    )
                                                )
                                            }}

                                        </span>

                                        <span
                                            v-else
                                            class="not-paid"
                                        >
                                            —
                                        </span>

                                    </td>


                                    <!-- TOTAL -->

                                    <td>

                                        <strong
                                            class="invoice-total"
                                        >

                                            ${{
                                                formatMoney(
                                                    invoice.total_amount ??
                                                    invoice.total ??
                                                    invoice.amount ??
                                                    0
                                                )
                                            }}

                                        </strong>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <span
                                            class="invoice-status"
                                            :class="
                                                getInvoiceStatusClass(
                                                    invoice.status
                                                )
                                            "
                                        >

                                            {{
                                                invoice.status ||
                                                "Pending"
                                            }}

                                        </span>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <!-- EMPTY -->

                    <div
                        v-else
                        class="recent-empty"
                    >

                        <div class="recent-empty-icon">

                            <i class="bi bi-receipt"></i>

                        </div>

                        <strong>
                            No recent invoices
                        </strong>

                        <span>
                            New invoices will appear here.
                        </span>

                    </div>

                </div>

            </template>

        </div>

    </AdminLayout>
</template>


<script setup>

import {
    ref,
    onMounted,
    onBeforeUnmount,
    computed,
} from "vue";

import api from "@/services/axios";

import AdminLayout from "@/layouts/AdminLayout.vue";


/* =====================================================
   DASHBOARD DATA
===================================================== */

const dashboard = ref({

    users: 0,

    products: 0,

    customers: 0,

    invoices: 0,

    total_sales: 0,

    today_sales: 0,

    monthly_sales: 0,

    today_invoices: 0,

    paid_invoices: 0,

    pending_invoices: 0,

    low_stock_products: 0,

    out_of_stock_products: 0,

    recent_invoices: [],

    sales_chart: [],

    top_selling_products: [],

    invoice_timeline: [],

});


/* =====================================================
   STATE
===================================================== */

const loading = ref(false);

const error = ref("");

const salesPeriod = ref("today");


/* =====================================================
   CHART CONSTANTS
===================================================== */

const CHART_WIDTH = 640;

const CHART_HEIGHT = 220;

const CHART_PADDING_LEFT = 8;

const CHART_PADDING_RIGHT = 8;

const CHART_PADDING_TOP = 18;

const CHART_PADDING_BOTTOM = 32;

const CHART_ROWS = 5;


/* =====================================================
   FETCH DASHBOARD
===================================================== */

const fetchDashboard = async () => {

    loading.value = true;

    error.value = "";


    try {

        const response = await api.get(
            `/admin/dashboard?sales_period=${salesPeriod.value}`
        );


        const data =
            response?.data?.data ||
            response?.data ||
            {};


        dashboard.value = {

            ...dashboard.value,

            ...data,


            recent_invoices:
                Array.isArray(
                    data.recent_invoices
                )
                    ? data.recent_invoices
                    : dashboard.value.recent_invoices,


            sales_chart:
                Array.isArray(
                    data.sales_chart
                )
                    ? data.sales_chart
                    : [],


            top_selling_products:
                Array.isArray(
                    data.top_selling_products
                )
                    ? data.top_selling_products
                    : [],


            invoice_timeline:
                Array.isArray(
                    data.invoice_timeline
                )
                    ? data.invoice_timeline
                    : [],

        };


        /* ================================================
           NORMALIZE NUMBERS
        ================================================= */

        dashboard.value.users =
            Number(
                dashboard.value.users || 0
            );


        dashboard.value.products =
            Number(
                dashboard.value.products || 0
            );


        dashboard.value.customers =
            Number(
                dashboard.value.customers || 0
            );


        dashboard.value.invoices =
            Number(
                dashboard.value.invoices || 0
            );


        dashboard.value.today_invoices =
            Number(
                dashboard.value.today_invoices || 0
            );


        dashboard.value.paid_invoices =
            Number(
                dashboard.value.paid_invoices || 0
            );


        dashboard.value.pending_invoices =
            Number(
                dashboard.value.pending_invoices || 0
            );


        dashboard.value.low_stock_products =
            Number(
                dashboard.value.low_stock_products || 0
            );


        dashboard.value.out_of_stock_products =
            Number(
                dashboard.value.out_of_stock_products || 0
            );


        dashboard.value.today_sales =
            Number(
                dashboard.value.today_sales || 0
            );


        dashboard.value.total_sales =
            Number(
                dashboard.value.total_sales || 0
            );


        dashboard.value.monthly_sales =
            Number(
                dashboard.value.monthly_sales || 0
            );

    } catch (err) {

        console.error(
            "Admin dashboard error:",
            err
        );


        error.value =
            err?.response?.data?.message ||
            "Unable to load dashboard data.";

    } finally {

        loading.value = false;

    }

};


/* =====================================================
   HAS DASHBOARD DATA
===================================================== */

const hasDashboardData = computed(() => {

    return (

        Number(
            dashboard.value.users
        ) > 0 ||

        Number(
            dashboard.value.products
        ) > 0 ||

        Number(
            dashboard.value.customers
        ) > 0 ||

        Number(
            dashboard.value.invoices
        ) > 0 ||

        Number(
            dashboard.value.total_sales
        ) > 0 ||

        Number(
            dashboard.value.today_sales
        ) > 0 ||

        Number(
            dashboard.value.monthly_sales
        ) > 0 ||

        (
            Array.isArray(
                dashboard.value.sales_chart
            ) &&
            dashboard.value.sales_chart.length > 0
        ) ||

        (
            Array.isArray(
                dashboard.value.recent_invoices
            ) &&
            dashboard.value.recent_invoices.length > 0
        ) ||

        (
            Array.isArray(
                dashboard.value.top_selling_products
            ) &&
            dashboard.value.top_selling_products.length > 0
        )

    );

});


/* =====================================================
   NUMBER FORMAT
===================================================== */

const formatNumber = (value) => {

    const number =
        Number(value || 0);

    return new Intl.NumberFormat(
        "en-US"
    ).format(number);

};


/* =====================================================
   MONEY FORMAT
===================================================== */

const formatMoney = (value) => {

    const number =
        Number(value || 0);

    return new Intl.NumberFormat(
        "en-US",
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }
    ).format(number);

};


/* =====================================================
   COMPACT MONEY
===================================================== */

const formatCompactMoney = (value) => {

    const number =
        Number(value || 0);


    if (number >= 1000000) {

        return `$${(
            number / 1000000
        ).toFixed(1)}M`;

    }


    if (number >= 1000) {

        return `$${(
            number / 1000
        ).toFixed(1)}K`;

    }


    return `$${Math.round(number)}`;

};


/* =====================================================
   DATE PARSER
===================================================== */

const parseDateValue = (value) => {

    if (!value) {
        return null;
    }


    if (value instanceof Date) {
        return value;
    }


    if (typeof value === "string") {


        /*
         * ISO datetime with timezone
         */

        if (
            value.includes("T") &&
            (
                value.includes("+") ||
                value.endsWith("Z") ||
                /T\d{2}:\d{2}:\d{2}-\d{2}:\d{2}$/.test(
                    value
                )
            )
        ) {

            return new Date(value);

        }


        /*
         * Laravel/MySQL datetime:
         *
         * 2026-09-07 14:30:00
         */

        if (
            /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(
                value
            )
        ) {

            return new Date(
                value.replace(
                    " ",
                    "T"
                )
            );

        }

    }


    return new Date(value);

};


/* =====================================================
   DATE FORMAT
===================================================== */

const formatDate = (value) => {

    if (!value) {
        return "-";
    }


    const date =
        parseDateValue(value);


    if (
        !date ||
        Number.isNaN(
            date.getTime()
        )
    ) {

        return value;

    }


    return new Intl.DateTimeFormat(
        "en-US",
        {
            day: "2-digit",
            month: "short",
            year: "numeric",
        }
    ).format(date);

};


/* =====================================================
   DATE + TIME FORMAT
===================================================== */

const formatDateTime = (value) => {

    if (!value) {
        return "—";
    }


    const date =
        parseDateValue(value);


    if (
        !date ||
        Number.isNaN(
            date.getTime()
        )
    ) {

        return String(value);

    }


    return new Intl.DateTimeFormat(
        "en-US",
        {
            day: "2-digit",
            month: "short",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
            hour12: false,
        }
    ).format(date);

};


/* =====================================================
   SALES PERIOD LABEL
===================================================== */

const salesPeriodLabel = computed(() => {

    if (
        salesPeriod.value === "today"
    ) {

        return "Today's Paid Sales";

    }


    if (
        salesPeriod.value === "year"
    ) {

        return "This Year's Paid Sales";

    }


    return "This Month's Paid Sales";

});


/* =====================================================
   CHART SOURCE
===================================================== */

const chartSource = computed(() => {

    return Array.isArray(
        dashboard.value.sales_chart
    )
        ? dashboard.value.sales_chart
        : [];

});


/* =====================================================
   CHART VALUES
===================================================== */

const chartValues = computed(() => {

    return chartSource.value.map(
        (item) => {

            return Number(

                item?.paid_total ??

                item?.total_paid ??

                item?.total ??

                item?.sales ??

                item?.amount ??

                item?.value ??

                0

            ) || 0;

        }
    );

});


/* =====================================================
   NICE CHART MAX
===================================================== */

const getNiceChartMax = (value) => {

    const number =
        Number(value || 0);


    if (number <= 0) {
        return 10;
    }


    const magnitude =
        Math.pow(
            10,
            Math.floor(
                Math.log10(number)
            )
        );


    const normalized =
        number / magnitude;


    let niceNumber;


    if (normalized <= 1) {

        niceNumber = 1;

    } else if (normalized <= 2) {

        niceNumber = 2;

    } else if (normalized <= 2.5) {

        niceNumber = 2.5;

    } else if (normalized <= 5) {

        niceNumber = 5;

    } else {

        niceNumber = 10;

    }


    return niceNumber * magnitude;

};


/* =====================================================
   CHART MAX
===================================================== */

const chartMax = computed(() => {

    const maxValue =
        Math.max(
            ...chartValues.value,
            0
        );


    return getNiceChartMax(
        maxValue
    );

});


/* =====================================================
   SALES PERIOD TOTAL
===================================================== */

const salesPeriodTotal = computed(() => {

    if (
        salesPeriod.value === "today"
    ) {

        return Number(
            dashboard.value.today_sales ||
            0
        );

    }


    if (
        salesPeriod.value === "month"
    ) {

        return Number(
            dashboard.value.monthly_sales ||
            0
        );

    }


    return Number(
        dashboard.value.total_sales ||
        0
    );

});


/* =====================================================
   SALES PEAK
===================================================== */

const salesPeak = computed(() => {

    if (
        !chartValues.value.length
    ) {

        return 0;

    }


    return Math.max(
        ...chartValues.value,
        0
    );

});


/* =====================================================
   Y AXIS LABELS
===================================================== */

const chartYAxisLabels = computed(() => {

    const max =
        chartMax.value;


    return Array.from(
        {
            length:
                CHART_ROWS + 1
        },
        (_, index) => {

            return (
                max -
                (
                    max /
                    CHART_ROWS
                ) *
                index
            );

        }
    );

});


/* =====================================================
   GRID LINES
===================================================== */

const chartGridLines = computed(() => {

    const chartHeight =
        CHART_HEIGHT -
        CHART_PADDING_TOP -
        CHART_PADDING_BOTTOM;


    return Array.from(
        {
            length:
                CHART_ROWS + 1
        },
        (_, index) => {

            return (
                CHART_PADDING_TOP +
                (
                    chartHeight /
                    CHART_ROWS
                ) *
                index
            );

        }
    );

});


/* =====================================================
   CHART LABELS
===================================================== */

const chartLabels = computed(() => {

    return chartSource.value.map(
        (item, index) => {

            if (item?.label) {

                return String(
                    item.label
                );

            }


            if (
                salesPeriod.value ===
                "today"
            ) {

                return `${String(
                    index
                ).padStart(
                    2,
                    "0"
                )}:00`;

            }


            return String(
                item?.day ?? ""
            );

        }
    );

});


/* =====================================================
   CHART TIME FORMAT
===================================================== */

const formatChartTime = (value) => {

    if (!value) {
        return "";
    }


    const date =
        parseDateValue(value);


    if (
        !date ||
        Number.isNaN(
            date.getTime()
        )
    ) {

        return String(value);

    }


    return new Intl.DateTimeFormat(
        "en-US",
        {
            hour: "2-digit",
            minute: "2-digit",
            hour12: false,
        }
    ).format(date);

};


/* =====================================================
   CHART POINTS
===================================================== */

const chartPoints = computed(() => {

    const values =
        chartValues.value;


    if (
        !Array.isArray(values) ||
        !values.length
    ) {

        return [];

    }


    const usableWidth =
        CHART_WIDTH -
        CHART_PADDING_LEFT -
        CHART_PADDING_RIGHT;


    const usableHeight =
        CHART_HEIGHT -
        CHART_PADDING_TOP -
        CHART_PADDING_BOTTOM;


    const max =
        chartMax.value || 1;


    return values.map(
        (value, index) => {

            let x;


            if (
                values.length === 1
            ) {

                x =
                    CHART_PADDING_LEFT +
                    usableWidth / 2;

            } else {

                x =
                    CHART_PADDING_LEFT +
                    (
                        index /
                        (
                            values.length -
                            1
                        )
                    ) *
                    usableWidth;

            }


            const safeValue =
                Math.max(
                    0,
                    Number(value) || 0
                );


            const y =
                CHART_PADDING_TOP +
                usableHeight -
                (
                    safeValue /
                    max
                ) *
                usableHeight;


            return {
                x,
                y,
                value: safeValue,
            };

        }
    );

});


/* =====================================================
   SALES LINE
===================================================== */

const salesLinePath = computed(() => {

    const points =
        chartPoints.value;


    if (!points.length) {
        return "";
    }


    if (
        points.length === 1
    ) {

        return `
            M ${points[0].x}
              ${points[0].y}
        `;

    }


    let path =
        `M ${points[0].x} ${points[0].y}`;


    for (
        let i = 0;
        i < points.length - 1;
        i++
    ) {

        const current =
            points[i];

        const next =
            points[i + 1];


        const controlX =
            (
                current.x +
                next.x
            ) / 2;


        path += `
            C
            ${controlX} ${current.y},
            ${controlX} ${next.y},
            ${next.x} ${next.y}
        `;

    }


    return path;

});


/* =====================================================
   SALES AREA
===================================================== */

const salesAreaPath = computed(() => {

    const points =
        chartPoints.value;


    if (!points.length) {
        return "";
    }


    const bottom =
        CHART_HEIGHT -
        CHART_PADDING_BOTTOM;


    const linePath =
        salesLinePath.value;


    return `
        ${linePath}
        L ${points[points.length - 1].x} ${bottom}
        L ${points[0].x} ${bottom}
        Z
    `;

});


/* =====================================================
   TOP PRODUCTS
===================================================== */

const topProducts = computed(() => {

    return (
        dashboard.value
            .top_selling_products ||
        []
    )
        .filter(
            (product) =>
                getProductQty(product) > 0
        )
        .slice(0, 5);

});


/* =====================================================
   PRODUCT QUANTITY
===================================================== */

const getProductQty = (product) => {

    return Number(

        product?.total_qty ??

        product?.total_sold ??

        product?.qty ??

        product?.total_quantity ??

        product?.quantity ??

        product?.sold_quantity ??

        0

    ) || 0;

};


/* =====================================================
   TOTAL TOP SELLING QUANTITY
===================================================== */

const totalTopSellingQty = computed(() => {

    return topProducts.value.reduce(
        (total, product) => {

            return (
                total +
                getProductQty(
                    product
                )
            );

        },
        0
    );

});


/* =====================================================
   DONUT COLORS
===================================================== */

const topProductColors = [

    "#2f6fed",

    "#25b66f",

    "#f4b51b",

    "#ef3e3e",

    "#5b35d5",

];


/* =====================================================
   PRODUCT COLOR
===================================================== */

const getProductColor = (index) => {

    return (
        topProductColors[
            index %
            topProductColors.length
        ] ||
        "#9ca3af"
    );

};


/* =====================================================
   DONUT CHART
===================================================== */

const topSellingChartStyle = computed(() => {

    const products =
        topProducts.value;


    const total =
        Number(
            totalTopSellingQty.value
        );


    if (
        !products.length ||
        total <= 0
    ) {

        return {
            background:
                "#f0f1f5",
        };

    }


    let current = 0;


    const segments =
        products.map(
            (
                product,
                index
            ) => {

                const qty =
                    getProductQty(
                        product
                    );


                const percentage =
                    (
                        qty /
                        total
                    ) *
                    100;


                const start =
                    current;


                const end =
                    index ===
                    products.length - 1
                        ? 100
                        : current +
                          percentage;


                current = end;


                return (
                    `${getProductColor(index)} ` +
                    `${start}% ${end}%`
                );

            }
        );


    return {

        background:
            `conic-gradient(${segments.join(
                ", "
            )})`,

    };

});


/* =====================================================
   RECENT INVOICES

   IMPORTANT:
   CREATED column and sorting use ONLY created_at.

   Do NOT use:
   - invoice_date
   - date

   for CREATED.
===================================================== */

const recentInvoices = computed(() => {

    const invoices =
        Array.isArray(
            dashboard.value.recent_invoices
        )
            ? dashboard.value.recent_invoices
            : [];


    return [...invoices].sort(
        (a, b) => {

            const dateA =
                parseDateValue(
                    a?.created_at
                );


            const dateB =
                parseDateValue(
                    b?.created_at
                );


            const timeA =
                dateA &&
                !Number.isNaN(
                    dateA.getTime()
                )
                    ? dateA.getTime()
                    : 0;


            const timeB =
                dateB &&
                !Number.isNaN(
                    dateB.getTime()
                )
                    ? dateB.getTime()
                    : 0;


            return timeB - timeA;

        }
    );

});


/* =====================================================
   PAID STATUS
===================================================== */

const isPaid = (invoice) => {

    const status =
        String(
            invoice?.status ||
            ""
        )
            .trim()
            .toLowerCase();


    return (

        status === "paid" ||

        status === "completed"

    );

};


/* =====================================================
   PAID DATE

   IMPORTANT:
   ONLY paid_at.

   Never use updated_at because an invoice can be
   updated without being paid.
===================================================== */

const getPaidDate = (invoice) => {

    if (!invoice) {
        return null;
    }


    return invoice.paid_at || null;

};


/* =====================================================
   INVOICE STATUS CLASS
===================================================== */

const getInvoiceStatusClass = (status) => {

    const normalized =
        String(
            status ||
            "pending"
        )
            .trim()
            .toLowerCase();


    if (
        normalized === "paid" ||
        normalized === "completed"
    ) {

        return "status-paid";

    }


    if (
        normalized === "cancelled" ||
        normalized === "canceled"
    ) {

        return "status-cancelled";

    }


    return "status-pending";

};


/* =====================================================
   INVOICE CHANGED
===================================================== */

const handleInvoiceChanged = () => {

    fetchDashboard();

};


/* =====================================================
   VISIBILITY CHANGE
===================================================== */

const handleVisibilityChange = () => {

    if (
        document.visibilityState ===
        "visible"
    ) {

        fetchDashboard();

    }

};


/* =====================================================
   MOUNT
===================================================== */

onMounted(() => {

    fetchDashboard();


    window.addEventListener(
        "invoice-created",
        handleInvoiceChanged
    );


    window.addEventListener(
        "invoice-paid",
        handleInvoiceChanged
    );


    window.addEventListener(
        "focus",
        handleInvoiceChanged
    );


    document.addEventListener(
        "visibilitychange",
        handleVisibilityChange
    );

});


/* =====================================================
   UNMOUNT
===================================================== */

onBeforeUnmount(() => {

    window.removeEventListener(
        "invoice-created",
        handleInvoiceChanged
    );


    window.removeEventListener(
        "invoice-paid",
        handleInvoiceChanged
    );


    window.removeEventListener(
        "focus",
        handleInvoiceChanged
    );


    document.removeEventListener(
        "visibilitychange",
        handleVisibilityChange
    );

});

</script>


<style scoped>

/* =====================================================
   DASHBOARD
===================================================== */

.dashboard-container {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 24px;
    color: #303541;
}


/* =====================================================
   HEADER
===================================================== */

.dashboard-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.dashboard-header h1 {
    margin: 0;
    color: #252a37;
    font-size: 25px;
    font-weight: 750;
    letter-spacing: -0.4px;
}

.dashboard-header p {
    margin: 5px 0 0;
    color: #969aa7;
    font-size: 12px;
}

.refresh-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 13px;
    border: 1px solid #7c3aed;
    border-radius: 8px;
    background: #7c3aed;
    color: #ffffff;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
    transition: 0.2s ease;
}

.refresh-btn:hover {
    background: #6d28d9;
    border-color: #6d28d9;
}

.refresh-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.spin-icon {
    animation: dashboard-spin 0.8s linear infinite;
}

@keyframes dashboard-spin {
    to {
        transform: rotate(360deg);
    }
}


/* =====================================================
   LOADING
===================================================== */

.dashboard-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    min-height: 350px;
    gap: 12px;
    color: #8f94a1;
    font-size: 11px;
}

.dashboard-loading .spinner-border {
    width: 28px;
    height: 28px;
}


/* =====================================================
   ERROR
===================================================== */

.dashboard-error {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px 18px;
    border: 1px solid #f1d8d8;
    border-radius: 10px;
    background: #fff8f8;
}

.error-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #fdeaea;
    color: #d9534f;
    font-size: 16px;
}

.dashboard-error strong {
    display: block;
    color: #5b3b3b;
    font-size: 11px;
}

.dashboard-error p {
    margin: 3px 0 0;
    color: #9a7777;
    font-size: 9px;
}

.retry-btn {
    margin-left: auto;
    padding: 7px 12px;
    border: 0;
    border-radius: 7px;
    background: #626bd8;
    color: #ffffff;
    font-size: 10px;
    font-weight: 650;
    cursor: pointer;
    transition: 0.2s ease;
}

.retry-btn:hover {
    background: #535cc7;
}


/* =====================================================
   SUMMARY GRID
===================================================== */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 14px;
}
.summary-card-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.summary-card-link:hover {
    text-decoration: none;
    color: inherit;
}
.summary-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 0;
    padding: 17px;
    border: 1px solid #eceef3;
    border-radius: 12px;
    background: #ffffff;
    box-shadow:
        0 2px 10px rgba(30, 35, 50, 0.025);
}

.summary-card-content {
    min-width: 0;
}

.summary-label {
    display: block;
    color: #a0a4af;
    font-size: 8px;
    font-weight: 750;
    letter-spacing: 0.8px;
}

.summary-value {
    display: block;
    margin-top: 6px;
    color: #303541;
    font-size: 22px;
    font-weight: 750;
    line-height: 1;
}

.summary-description {
    display: block;
    margin-top: 6px;
    color: #a1a5b0;
    font-size: 9px;
}

.summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
    border-radius: 11px;
    font-size: 17px;
}

.users-icon {
    background: #eef2ff;
    color: #6570d8;
}

.products-icon {
    background: #edf8f3;
    color: #38a977;
}

.customers-icon {
    background: #fff5e8;
    color: #df9939;
}

.invoices-icon {
    background: #f3efff;
    color: #7355d7;
}


/* =====================================================
   SALES SUMMARY
===================================================== */

.sales-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 14px;
}

.sales-summary-card {
    padding: 17px;
    border: 1px solid #eceef3;
    border-radius: 12px;
    background: #ffffff;
    box-shadow:
        0 2px 10px rgba(30, 35, 50, 0.025);
}

.sales-summary-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #969aa7;
    font-size: 10px;
    font-weight: 600;
}

.sales-summary-card > strong {
    display: block;
    margin-top: 8px;
    color: #303541;
    font-size: 20px;
    font-weight: 750;
}

.sales-summary-card > small {
    display: block;
    margin-top: 4px;
    color: #a1a5b0;
    font-size: 9px;
}

.sales-summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    font-size: 14px;
}

.total-sales-icon {
    background: #eef2ff;
    color: #626bd8;
}

.today-sales-icon {
    background: #edf8f3;
    color: #35a874;
}

.monthly-sales-icon {
    background: #fff5e8;
    color: #df9939;
}


/* =====================================================
   MAIN GRID
===================================================== */

.dashboard-main-grid {
    display: grid;
    grid-template-columns:
        minmax(0, 1.55fr)
        minmax(350px, 1fr);
    gap: 14px;
    margin-bottom: 14px;
}


/* =====================================================
   PANEL
===================================================== */

.dashboard-panel {
    border: 1px solid #eceef3;
    border-radius: 12px;
    background: #ffffff;
    box-shadow:
        0 2px 10px rgba(30, 35, 50, 0.025);
}


/* =====================================================
   PANEL HEADER
===================================================== */

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 20px 10px;
}

.panel-eyebrow {
    display: block;
    margin-bottom: 3px;
    color: #a0a4af;
    font-size: 7px;
    font-weight: 750;
    letter-spacing: 0.9px;
}

.panel-header h3 {
    margin: 0;
    color: #252a37;
    font-size: 17px;
    font-weight: 730;
}

.panel-header p {
    margin: 4px 0 0;
    color: #999daa;
    font-size: 9px;
}

.simple-header {
    padding-bottom: 16px;
}

.panel-header-icon {
    color: #b0b4bf;
    font-size: 16px;
}


/* =====================================================
   SALES OVERVIEW
===================================================== */

.sales-overview-panel {
    min-width: 0;
}

.sales-period-select {
    min-width: 90px;
    padding: 7px 27px 7px 9px;
    border: 1px solid #e7e8ee;
    border-radius: 7px;
    outline: none;
    background-color: #ffffff;
    color: #666b78;
    font-size: 9px;
    font-weight: 650;
    cursor: pointer;
}

.sales-chart-summary {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 3px 20px 7px;
}

.sales-chart-summary span {
    display: block;
    color: #a1a5b0;
    font-size: 8px;
}

.sales-chart-summary strong {
    display: block;
    margin-top: 3px;
    color: #343946;
    font-size: 17px;
    font-weight: 750;
}

.sales-peak {
    text-align: right;
}


/* =====================================================
   CHART
===================================================== */

.chart-wrapper {
    display: flex;
    padding: 8px 18px 16px 8px;
}

.chart-y-axis {
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    flex-direction: column;
    width: 38px;
    padding:
        14px 5px
        34px 0
        0 0;
    text-align: right;
}

.chart-y-axis span {
    color: #b0b3bd;
    font-size: 7px;
    line-height: 1;
}

.chart-area {
    position: relative;
    flex: 1;
    min-width: 0;
}

.sales-chart {
    display: block;
    width: 100%;
    height: 220px;
    overflow: visible;
}

.chart-grid-line {
    stroke: #f0f1f5;
    stroke-width: 1;
    vector-effect: non-scaling-stroke;
}

.sales-area {
    fill: rgba(98, 107, 216, 0.08);
}

.sales-line {
    fill: none;
    stroke: #626bd8;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    vector-effect: non-scaling-stroke;
}

.sales-point {
    fill: #ffffff;
    stroke: #626bd8;
    stroke-width: 2;
    vector-effect: non-scaling-stroke;
}

.chart-x-labels {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 25px;
    padding: 5px 2px 0;
}

.chart-x-labels span {
    max-width: 50px;
    overflow: hidden;
    color: #a6a9b3;
    font-size: 7px;
    text-align: center;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.chart-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    height: 220px;
    gap: 7px;
    color: #a7abb5;
}

.chart-empty i {
    font-size: 24px;
}

.chart-empty span {
    font-size: 9px;
}


/* =====================================================
   TOP SELLING PRODUCTS
===================================================== */

.top-selling-panel {
    overflow: hidden;
    min-height: 300px;
}

.top-selling-header {
    padding: 18px 20px 8px;
}

.top-selling-header h3 {
    margin: 0;
    color: #252a37;
    font-size: 17px;
    font-weight: 730;
}

.top-selling-header p {
    margin: 4px 0 0;
    color: #999daa;
    font-size: 9px;
}

.top-selling-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    padding: 10px 20px 20px;
    box-sizing: border-box;
}

.top-selling-chart {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 8px 0 4px;
}

.donut-chart {
    position: relative;
    width: 170px;
    height: 170px;
    flex: 0 0 170px;
    border-radius: 50%;
}

.donut-hole {
    position: absolute;
    top: 50%;
    left: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    width: 92px;
    height: 92px;
    border-radius: 50%;
    background: #ffffff;
    transform: translate(-50%, -50%);
    box-shadow: 0 0 0 1px #f1f2f5;
}

.donut-hole strong {
    color: #303541;
    font-size: 21px;
    font-weight: 750;
    line-height: 1;
}

.donut-hole span {
    margin-top: 5px;
    color: #a0a4af;
    font-size: 8px;
    font-weight: 600;
}

.top-selling-legend {
    display: flex;
    flex-direction: column;
    width: 100%;
    margin-top: 18px;
    gap: 0;
}

.top-selling-item {
    display: flex;
    align-items: center;
    width: 100%;
    min-width: 0;
    padding: 10px 0;
    border-top: 1px solid #f1f2f5;
}

.top-selling-item:first-child {
    border-top: 0;
}

.legend-dot {
    width: 9px;
    height: 9px;
    min-width: 9px;
    margin-right: 9px;
    border-radius: 50%;
}

.legend-product {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
    min-width: 0;
    gap: 12px;
}

.legend-name {
    display: block;
    flex: 1;
    min-width: 0;
    overflow: hidden;
    color: #343741;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.35;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.legend-qty {
    flex: 0 0 auto;
    min-width: 35px;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    text-align: right;
}

.top-selling-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    min-height: 225px;
    padding: 30px;
    text-align: center;
}

.top-selling-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    margin-bottom: 10px;
    border-radius: 13px;
    background: #f4f5f9;
    color: #9da2ae;
    font-size: 19px;
}

.top-selling-empty strong {
    color: #656a78;
    font-size: 11px;
}

.top-selling-empty span {
    margin-top: 4px;
    color: #a1a5af;
    font-size: 9px;
}


/* =====================================================
   SECOND ROW
===================================================== */

.dashboard-two-column {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 14px;
}


/* =====================================================
   STATUS
===================================================== */

.status-content {
    padding: 0 20px 12px;
}

.status-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    border-top: 1px solid #f1f2f5;
}

.status-item:first-child {
    border-top: 0;
}

.status-item-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.status-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    font-size: 12px;
}

.status-icon.paid {
    background: #edf8f3;
    color: #36a875;
}

.status-icon.pending {
    background: #fff6e9;
    color: #df9a39;
}

.status-icon.today {
    background: #eef2ff;
    color: #626bd8;
}

.status-icon.low-stock {
    background: #fff6e9;
    color: #df9a39;
}

.status-icon.out-stock {
    background: #fff0f0;
    color: #df5a5a;
}

.status-icon.available {
    background: #edf8f3;
    color: #36a875;
}

.status-item-left strong {
    display: block;
    color: #4b505d;
    font-size: 10px;
    font-weight: 680;
}

.status-item-left span {
    display: block;
    margin-top: 2px;
    color: #a1a5af;
    font-size: 8px;
}

.status-number {
    flex: 0 0 auto;
    color: #353a47;
    font-size: 15px;
    font-weight: 750;
}


/* =====================================================
   RECENT INVOICES
===================================================== */

.recent-invoices-panel {
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 780px;
}

.dashboard-table thead th {
    padding: 11px 20px;
    border-top: 1px solid #f0f1f5;
    border-bottom: 1px solid #f0f1f5;
    background: #fafbfc;
    color: #9da1ad;
    font-size: 7px;
    font-weight: 750;
    letter-spacing: 0.6px;
    white-space: nowrap;
}

.dashboard-table tbody td {
    padding: 12px 20px;
    border-bottom: 1px solid #f1f2f5;
    color: #737784;
    font-size: 9px;
    white-space: nowrap;
}

.dashboard-table tbody tr:last-child td {
    border-bottom: 0;
}

.invoice-cell {
    display: flex;
    align-items: center;
    gap: 8px;
}

.invoice-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #eef2ff;
    color: #626bd8;
    font-size: 11px;
}

.invoice-cell strong {
    color: #4c515e;
    font-size: 9px;
    font-weight: 680;
}

.invoice-total {
    color: #3c414e;
    font-size: 10px;
    font-weight: 700;
}

.invoice-status {
    display: inline-flex;
    align-items: center;
    padding: 5px 8px;
    border-radius: 20px;
    font-size: 7px;
    font-weight: 700;
    text-transform: capitalize;
}

.status-paid {
    background: #edf8f3;
    color: #329c6c;
}

.status-pending {
    background: #fff6e9;
    color: #d89535;
}

.status-cancelled {
    background: #fff0f0;
    color: #d75c5c;
}

.not-paid {
    color: #b4b7c0;
}


/* =====================================================
   EMPTY
===================================================== */

.recent-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    min-height: 200px;
    text-align: center;
}

.recent-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    margin-bottom: 10px;
    border-radius: 13px;
    background: #f4f5f9;
    color: #9da2ae;
    font-size: 18px;
}

.recent-empty strong {
    color: #656a78;
    font-size: 11px;
}

.recent-empty span {
    margin-top: 4px;
    color: #a1a5af;
    font-size: 9px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1200px) {

    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-main-grid {
        grid-template-columns: 1fr;
    }

    .top-selling-panel {
        min-height: auto;
    }

}


@media (max-width: 850px) {

    .dashboard-container {
        padding: 18px;
    }

    .sales-summary-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-two-column {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 650px) {

    .dashboard-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .refresh-btn {
        align-self: flex-start;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .top-selling-content {
        flex-direction: column;
        gap: 18px;
        padding-top: 10px;
    }

    .top-selling-chart {
        flex-basis: auto;
    }

    .top-selling-legend {
        width: 100%;
    }

    .donut-chart {
        width: 180px;
        height: 180px;
    }

    .donut-hole {
        width: 94px;
        height: 94px;
    }

}


@media (max-width: 480px) {

    .dashboard-container {
        padding: 14px;
    }

    .dashboard-header h1 {
        font-size: 22px;
    }

    .summary-card,
    .sales-summary-card {
        padding: 15px;
    }

    .panel-header {
        padding: 16px;
    }

    .sales-chart-summary {
        padding-right: 16px;
        padding-left: 16px;
    }

    .chart-wrapper {
        padding-right: 10px;
    }

    .top-selling-header {
        padding: 16px;
    }

    .top-selling-content {
        padding:
            10px
            16px
            20px;
    }

    .legend-name {
        max-width: 160px;
    }

    .dashboard-table thead th,
    .dashboard-table tbody td {
        padding-right: 14px;
        padding-left: 14px;
    }

}

</style>