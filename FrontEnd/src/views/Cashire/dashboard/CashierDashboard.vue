<!-- src/views/cashier/CashierDashboard.vue -->

<template>
    <UserLayout>

        <div class="cashier-dashboard">

            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div class="dashboard-header">

                <div>

                    <span class="page-eyebrow">
                        CASHIER
                    </span>

                    <h1>
                        Dashboard
                    </h1>

                    <p>
                        Welcome back. Here's today's sales overview.
                    </p>

                </div>


                <div class="header-actions">

                    <button
                        type="button"
                        class="refresh-btn"
                        :disabled="loading"
                        @click="fetchDashboard"
                    >

                        <i
                            class="bi"
                            :class="
                                loading
                                    ? 'bi-arrow-repeat spin'
                                    : 'bi-arrow-clockwise'
                            "
                        ></i>

                        {{
                            loading
                                ? 'Refreshing...'
                                : 'Refresh'
                        }}

                    </button>


                    <button
                        type="button"
                        class="new-sale-btn"
                        @click="goToNewSale"
                    >

                        <i class="bi bi-plus-lg"></i>

                        New Sale

                    </button>

                </div>

            </div>


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-if="error"
                class="error-alert"
            >

                <div class="error-icon">

                    <i class="bi bi-exclamation-triangle"></i>

                </div>


                <div class="error-content">

                    <strong>
                        Unable to load dashboard
                    </strong>

                    <p>
                        {{ error }}
                    </p>

                </div>


                <button
                    type="button"
                    @click="fetchDashboard"
                >
                    Retry
                </button>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div
                v-if="loading && !hasDashboardData"
                class="loading-state"
            >

                <div class="loading-spinner"></div>

                <span>
                    Loading dashboard...
                </span>

            </div>


            <template v-else>

                <!-- =================================================
                     STAT CARDS
                ================================================== -->

                <div class="stats-grid">


                    <!-- TODAY SALES -->

                    <div class="stat-card">

                        <div class="stat-top">

                            <div>

                                <span class="stat-label">
                                    TODAY'S SALES
                                </span>

                                <h2>
                                    {{
                                        formatCurrency(
                                            dashboard.today_sales
                                        )
                                    }}
                                </h2>

                            </div>


                            <div class="stat-icon sales-icon">

                                <i class="bi bi-cash-stack"></i>

                            </div>

                        </div>


                        <div class="stat-bottom">

                            <span class="stat-positive">

                                <i class="bi bi-graph-up-arrow"></i>

                                Today's revenue

                            </span>

                        </div>

                    </div>


                    <!-- TODAY INVOICES -->

                    <div class="stat-card">

                        <div class="stat-top">

                            <div>

                                <span class="stat-label">
                                    TODAY'S INVOICES
                                </span>

                                <h2>
                                    {{
                                        dashboard.today_invoices
                                    }}
                                </h2>

                            </div>


                            <div class="stat-icon invoice-icon">

                                <i class="bi bi-receipt"></i>

                            </div>

                        </div>


                        <div class="stat-bottom">

                            <span class="stat-muted">

                                {{ dashboard.today_paid_invoices }}
                                paid

                                <span class="separator">
                                    •
                                </span>

                                {{ dashboard.today_pending_invoices }}
                                pending

                            </span>

                        </div>

                    </div>


                    <!-- TODAY CUSTOMERS -->

                    <div class="stat-card">

                        <div class="stat-top">

                            <div>

                                <span class="stat-label">
                                    TODAY'S CUSTOMERS
                                </span>

                                <h2>
                                    {{
                                        dashboard.today_customers
                                    }}
                                </h2>

                            </div>


                            <div class="stat-icon customer-icon">

                                <i class="bi bi-people"></i>

                            </div>

                        </div>


                        <div class="stat-bottom">

                            <span class="stat-muted">
                                Customers served
                            </span>

                        </div>

                    </div>


                    <!-- AVERAGE INVOICE -->

                    <div class="stat-card">

                        <div class="stat-top">

                            <div>

                                <span class="stat-label">
                                    AVERAGE INVOICE
                                </span>

                                <h2>
                                    {{
                                        formatCurrency(
                                            dashboard.average_invoice
                                        )
                                    }}
                                </h2>

                            </div>


                            <div class="stat-icon average-icon">

                                <i class="bi bi-bar-chart-line"></i>

                            </div>

                        </div>


                        <div class="stat-bottom">

                            <span class="stat-muted">
                                Average per paid sale
                            </span>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     MAIN GRID
                ================================================== -->

                <div class="main-grid">


                    <!-- SALES CHART -->

                    <section class="dashboard-panel sales-panel">

                        <div class="panel-header">

                            <div>

                                <span class="panel-eyebrow">
                                    PERFORMANCE
                                </span>

                                <h3>
                                    Sales Overview
                                </h3>

                                <p>
                                    Sales performance over the last 7 days.
                                </p>

                            </div>


                            <div class="chart-total">

                                <span>
                                    7 DAY SALES
                                </span>

                                <strong>
                                    {{
                                        formatCurrency(
                                            sevenDaySales
                                        )
                                    }}
                                </strong>

                            </div>

                        </div>


                        <div class="chart-wrapper">

                            <canvas
                                ref="salesChartCanvas"
                            ></canvas>


                            <div
                                v-if="
                                    !dashboard.sales_chart?.length
                                "
                                class="empty-chart"
                            >

                                <i class="bi bi-bar-chart"></i>

                                <span>
                                    No sales data available
                                </span>

                            </div>

                        </div>

                    </section>


                    <!-- QUICK ACTIONS -->

                    <section class="dashboard-panel quick-panel">

                        <div class="panel-header">

                            <div>

                                <span class="panel-eyebrow">
                                    ACTIONS
                                </span>

                                <h3>
                                    Quick Actions
                                </h3>

                                <p>
                                    Frequently used cashier actions.
                                </p>

                            </div>

                        </div>


                        <div class="quick-actions">


                            <button
                                type="button"
                                class="quick-action primary"
                                @click="goToNewSale"
                            >

                                <div class="quick-icon">

                                    <i class="bi bi-cart-plus"></i>

                                </div>


                                <div class="quick-content">

                                    <strong>
                                        New Sale
                                    </strong>

                                    <span>
                                        Create a new invoice
                                    </span>

                                </div>


                                <i class="bi bi-chevron-right"></i>

                            </button>


                            <button
                                type="button"
                                class="quick-action"
                                @click="goToInvoices"
                            >

                                <div class="quick-icon">

                                    <i class="bi bi-receipt"></i>

                                </div>


                                <div class="quick-content">

                                    <strong>
                                        Invoices
                                    </strong>

                                    <span>
                                        View recent invoices
                                    </span>

                                </div>


                                <i class="bi bi-chevron-right"></i>

                            </button>


                            <button
                                type="button"
                                class="quick-action"
                                @click="goToCustomers"
                            >

                                <div class="quick-icon">

                                    <i class="bi bi-person-plus"></i>

                                </div>


                                <div class="quick-content">

                                    <strong>
                                        Customers
                                    </strong>

                                    <span>
                                        Manage customers
                                    </span>

                                </div>


                                <i class="bi bi-chevron-right"></i>

                            </button>


                            <button
                                type="button"
                                class="quick-action"
                                @click="goToProducts"
                            >

                                <div class="quick-icon">

                                    <i class="bi bi-box-seam"></i>

                                </div>


                                <div class="quick-content">

                                    <strong>
                                        Products
                                    </strong>

                                    <span>
                                        Check product stock
                                    </span>

                                </div>


                                <i class="bi bi-chevron-right"></i>

                            </button>

                        </div>

                    </section>

                </div>


                <!-- =================================================
                     LOWER GRID
                ================================================== -->

                <div class="lower-grid">


                    <!-- RECENT INVOICES -->

                    <section class="dashboard-panel recent-panel">

                        <div class="panel-header">

                            <div>

                                <span class="panel-eyebrow">
                                    TRANSACTIONS
                                </span>

                                <h3>
                                    Recent Invoices
                                </h3>

                                <p>
                                    Latest transactions from the store.
                                </p>

                            </div>


                            <button
                                type="button"
                                class="view-all-btn"
                                @click="goToInvoices"
                            >

                                View All

                                <i class="bi bi-arrow-right"></i>

                            </button>

                        </div>


                        <div
                            v-if="
                                dashboard.recent_invoices?.length
                            "
                            class="invoice-list"
                        >

                            <div
                                v-for="
                                    invoice in dashboard.recent_invoices
                                "
                                :key="invoice.id"
                                class="invoice-row"
                            >

                                <div class="invoice-main">

                                    <div class="invoice-icon-small">

                                        <i class="bi bi-receipt"></i>

                                    </div>


                                    <div class="invoice-info">

                                        <strong>
                                            {{ invoice.invoice_no }}
                                        </strong>

                                        <span>
                                            {{ invoice.customer_name }}
                                        </span>

                                    </div>

                                </div>


                                <div class="invoice-date">

                                    {{
                                        formatDate(
                                            invoice.created_at
                                        )
                                    }}

                                </div>


                                <div class="invoice-amount">

                                    {{
                                        formatCurrency(
                                            invoice.total_amount
                                        )
                                    }}

                                </div>


                                <div>

                                    <span
                                        class="status-badge"
                                        :class="
                                            getStatusClass(
                                                invoice.status
                                            )
                                        "
                                    >

                                        <span
                                            class="status-dot"
                                        ></span>

                                        {{ invoice.status }}

                                    </span>

                                </div>

                            </div>

                        </div>


                        <div
                            v-else
                            class="empty-state"
                        >

                            <div class="empty-icon">

                                <i class="bi bi-receipt"></i>

                            </div>

                            <strong>
                                No invoices yet
                            </strong>

                            <span>
                                Recent transactions will appear here.
                            </span>

                        </div>

                    </section>


                    <!-- STOCK -->

                    <section class="dashboard-panel inventory-panel">

                        <div class="panel-header">

                            <div>

                                <span class="panel-eyebrow">
                                    INVENTORY
                                </span>

                                <h3>
                                    Stock Alerts
                                </h3>

                                <p>
                                    Products requiring attention.
                                </p>

                            </div>

                        </div>


                        <div class="stock-alerts">


                            <!-- LOW -->

                            <div class="stock-card low-stock">

                                <div class="stock-card-left">

                                    <div class="stock-alert-icon">

                                        <i
                                            class="bi bi-exclamation-triangle"
                                        ></i>

                                    </div>


                                    <div>

                                        <strong>
                                            Low Stock
                                        </strong>

                                        <span>
                                            Products with 5 or fewer units
                                        </span>

                                    </div>

                                </div>


                                <div class="stock-number">

                                    {{
                                        dashboard.low_stock_products
                                    }}

                                </div>

                            </div>


                            <!-- OUT -->

                            <div class="stock-card out-stock">

                                <div class="stock-card-left">

                                    <div class="stock-alert-icon">

                                        <i class="bi bi-x-circle"></i>

                                    </div>


                                    <div>

                                        <strong>
                                            Out of Stock
                                        </strong>

                                        <span>
                                            Products unavailable for sale
                                        </span>

                                    </div>

                                </div>


                                <div class="stock-number">

                                    {{
                                        dashboard.out_of_stock_products
                                    }}

                                </div>

                            </div>

                        </div>


                        <!-- SUMMARY -->

                        <div class="inventory-summary">


                            <div class="summary-item">

                                <div class="summary-icon">

                                    <i class="bi bi-box"></i>

                                </div>


                                <div>

                                    <span>
                                        Total Products
                                    </span>

                                    <strong>
                                        {{ dashboard.products }}
                                    </strong>

                                </div>

                            </div>


                            <div class="summary-item">

                                <div class="summary-icon">

                                    <i class="bi bi-people"></i>

                                </div>


                                <div>

                                    <span>
                                        Total Customers
                                    </span>

                                    <strong>
                                        {{ dashboard.customers }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </section>

                </div>


                <!-- =================================================
                     STATUS
                ================================================== -->

               <section class="dashboard-panel status-panel">

                    <div class="panel-header">

                        <div>

                            <span class="panel-eyebrow">
                                INVOICE STATUS
                            </span>

                            <h3>
                                Invoice Status
                            </h3>

                            <p>
                                Overview of invoice payment status.
                            </p>

                        </div>

                    </div>


                    <div class="status-summary">

                        <!-- PAID -->

                        <div class="status-stat">

                            <div class="status-stat-icon paid">

                                <i class="bi bi-check-lg"></i>

                            </div>


                            <div class="status-stat-content">

                                <span>
                                    Paid Invoices
                                </span>

                                <strong>
                                    {{ dashboard.paid_invoices }}
                                </strong>

                            </div>

                        </div>


                        <!-- PENDING -->

                        <div class="status-stat">

                            <div class="status-stat-icon pending">

                                <i class="bi bi-clock"></i>

                            </div>


                            <div class="status-stat-content">

                                <span>
                                    Pending Invoices
                                </span>

                                <strong>
                                    {{ dashboard.pending_invoices }}
                                </strong>

                            </div>

                        </div>


                        <!-- TODAY PENDING -->

                        <div class="status-stat">

                            <div class="status-stat-icon today-pending">

                                <i class="bi bi-hourglass-split"></i>

                            </div>


                            <div class="status-stat-content">

                                <span>
                                    Pending Today
                                </span>

                                <strong>
                                    {{ dashboard.today_pending_invoices }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </section>

            </template>

        </div>

    </UserLayout>
</template>


<script setup>

import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount,
    nextTick
} from 'vue'

import {
    useRouter
} from 'vue-router'

import axios from 'axios'

import Chart from 'chart.js/auto'

import UserLayout from '@/layouts/UserLayout.vue'
import api from '@/services/axios'


// ================================================================
// ROUTER
// ================================================================

const router = useRouter()


// ================================================================
// STATE
// ================================================================

const loading = ref(false)

const error = ref(null)

const salesChartCanvas = ref(null)

let salesChart = null


// ================================================================
// DEFAULT DASHBOARD
// ================================================================

const dashboard = ref({

    customers: 0,

    products: 0,

    today_sales: 0,

    total_sales: 0,

    today_invoices: 0,

    today_paid_invoices: 0,

    today_pending_invoices: 0,

    today_customers: 0,

    average_invoice: 0,

    paid_invoices: 0,

    pending_invoices: 0,

    low_stock_products: 0,

    out_of_stock_products: 0,

    recent_invoices: [],

    sales_chart: []

})


// ================================================================
// HAS DATA
// ================================================================

const hasDashboardData = computed(() => {

    return (
        dashboard.value.products > 0 ||
        dashboard.value.customers > 0 ||
        dashboard.value.today_invoices > 0 ||
        dashboard.value.today_sales > 0 ||
        dashboard.value.recent_invoices.length > 0
    )

})


// ================================================================
// 7 DAY SALES
// ================================================================

const sevenDaySales = computed(() => {

    if (
        !Array.isArray(
            dashboard.value.sales_chart
        )
    ) {
        return 0
    }


    return dashboard.value.sales_chart.reduce(
        (total, item) => {

            return (
                total +
                Number(
                    item?.total || 0
                )
            )

        },
        0
    )

})


// ================================================================
// FETCH DASHBOARD
// ================================================================

const fetchDashboard = async () => {

    loading.value = true

    error.value = null


    try {

        console.log(
            'Loading cashier dashboard...'
        )


        const response = await api.get(
            '/cashier/dashboard'
        )


        console.log(
            '================================'
        )

        console.log(
            'CASHIER DASHBOARD RESPONSE'
        )

        console.log(
            'HTTP STATUS:',
            response.status
        )

        console.log(
            'RESPONSE DATA:',
            response.data
        )

        console.log(
            '================================'
        )


        // ========================================================
        // GET DATA
        // ========================================================

        const responseData =
            response.data


        let data =
            responseData?.data


        // ========================================================
        // SUPPORT DIFFERENT API FORMATS
        // ========================================================

        if (
            !data &&
            responseData &&
            typeof responseData === 'object'
        ) {

            // Some APIs return the dashboard
            // directly without "data"

            if (
                responseData.today_sales !== undefined ||
                responseData.products !== undefined ||
                responseData.customers !== undefined
            ) {

                data = responseData

            }

        }


        // ========================================================
        // VALIDATE
        // ========================================================

        if (
            !data ||
            typeof data !== 'object'
        ) {

            console.error(
                'Unexpected Laravel response:',
                responseData
            )

            throw new Error(
                responseData?.message ||
                'Laravel did not return dashboard data.'
            )

        }


        // ========================================================
        // UPDATE DASHBOARD
        // ========================================================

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
                    : dashboard.value.sales_chart

        }


        console.log(
            'DASHBOARD STATE:',
            dashboard.value
        )


        // ========================================================
        // WAIT FOR DOM
        // ========================================================

        await nextTick()


        // ========================================================
        // CHART
        // ========================================================

        createSalesChart()


    } catch (err) {

        console.error(
            '================================'
        )

        console.error(
            'CASHIER DASHBOARD ERROR'
        )

        console.error(
            'MESSAGE:',
            err.message
        )

        console.error(
            'STATUS:',
            err.response?.status
        )

        console.error(
            'SERVER RESPONSE:',
            err.response?.data
        )

        console.error(
            '================================'
        )


        error.value =
            err.response?.data?.message ||
            err.message ||
            'Unable to retrieve cashier dashboard data.'


    } finally {

        loading.value = false

    }

}


// ================================================================
// FORMAT CURRENCY
// ================================================================

const formatCurrency = (value) => {

    const number = Number(
        value || 0
    )


    return new Intl.NumberFormat(
        'en-US',
        {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }
    ).format(number)

}


// ================================================================
// FORMAT DATE
// ================================================================

const formatDate = (date) => {

    if (!date) {
        return '-'
    }


    try {

        const parsedDate =
            new Date(
                String(date).replace(
                    ' ',
                    'T'
                )
            )


        if (
            Number.isNaN(
                parsedDate.getTime()
            )
        ) {

            return date

        }


        return parsedDate.toLocaleString(
            'en-US',
            {
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }
        )

    } catch {

        return date

    }

}


// ================================================================
// STATUS
// ================================================================

const getStatusClass = (status) => {

    if (!status) {
        return ''
    }


    return String(
        status
    ).toLowerCase() === 'paid'

        ? 'status-paid'

        : 'status-pending'

}


// ================================================================
// CHART
// ================================================================

const createSalesChart = () => {

    if (
        !salesChartCanvas.value
    ) {

        console.warn(
            'Sales canvas not found.'
        )

        return

    }


    // ------------------------------------------------------------
    // DESTROY OLD CHART
    // ------------------------------------------------------------

    if (salesChart) {

        salesChart.destroy()

        salesChart = null

    }


    // ------------------------------------------------------------
    // DATA
    // ------------------------------------------------------------

    const chartData =
        Array.isArray(
            dashboard.value.sales_chart
        )
            ? dashboard.value.sales_chart
            : []


    const labels =
        chartData.map(
            item =>
                item.label ||
                item.day ||
                item.date
        )


    const values =
        chartData.map(
            item =>
                Number(
                    item.total || 0
                )
        )


    // ------------------------------------------------------------
    // CREATE CHART
    // ------------------------------------------------------------

    salesChart = new Chart(
        salesChartCanvas.value,
        {

            type: 'line',


            data: {

                labels,

                datasets: [

                    {

                        label: 'Sales',

                        data: values,

                        borderWidth: 2,

                        pointRadius: 4,

                        pointHoverRadius: 6,

                        tension: .35,

                        fill: true,

                        backgroundColor:
                            'rgba(99, 102, 241, 0.08)',

                        borderColor:
                            '#6366f1',

                        pointBackgroundColor:
                            '#6366f1',

                        pointBorderColor:
                            '#ffffff',

                        pointBorderWidth: 2

                    }

                ]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    intersect: false,

                    mode: 'index'

                },


                plugins: {

                    legend: {

                        display: false

                    },


                    tooltip: {

                        backgroundColor:
                            '#171923',

                        titleColor:
                            '#ffffff',

                        bodyColor:
                            '#ffffff',

                        padding: 12,

                        displayColors: false,


                        callbacks: {

                            label:
                                function (
                                    context
                                ) {

                                    return (
                                        ' Sales: ' +
                                        formatCurrency(
                                            context.raw
                                        )
                                    )

                                }

                        }

                    }

                },


                scales: {

                    x: {

                        grid: {

                            display: false

                        },

                        border: {

                            display: false

                        },

                        ticks: {

                            color:
                                '#8b8f9d',

                            font: {

                                size: 11

                            }

                        }

                    },


                    y: {

                        beginAtZero: true,

                        grid: {

                            color:
                                '#f0f1f5',

                            drawBorder: false

                        },

                        border: {

                            display: false

                        },

                        ticks: {

                            color:
                                '#8b8f9d',

                            font: {

                                size: 10

                            },

                            callback:
                                function (
                                    value
                                ) {

                                    return (
                                        '$' +
                                        Number(
                                            value
                                        ).toLocaleString()
                                    )

                                }

                        }

                    }

                }

            }

        }
    )

}


// ================================================================
// NAVIGATION
// ================================================================

const goToNewSale = () => {

    router.push(
        '/cashier/invoices/create'
    )

}


const goToInvoices = () => {

    router.push(
        '/cashier/invoices'
    )

}


const goToCustomers = () => {

    router.push(
        '/cashier/customers'
    )

}


const goToProducts = () => {

    router.push(
        '/cashier/products'
    )

}


// ================================================================
// MOUNT
// ================================================================

onMounted(() => {

    fetchDashboard()

})


// ================================================================
// CLEANUP
// ================================================================

onBeforeUnmount(() => {

    if (salesChart) {

        salesChart.destroy()

        salesChart = null

    }

})

</script>


<style scoped>

/* ================================================================
   DASHBOARD
================================================================ */

.cashier-dashboard {
    width: 100%;
    min-height: 100%;
    padding: 24px;
    background: #f8f9fc;
}


/* ================================================================
   HEADER
================================================================ */

.dashboard-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.page-eyebrow,
.panel-eyebrow {
    display: block;
    color: #6366f1;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.dashboard-header h1 {
    margin: 4px 0 5px;
    color: #171923;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 750;
}

.dashboard-header p {
    margin: 0;
    color: #8b8f9d;
    font-size: 13px;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}


/* ================================================================
   BUTTONS
================================================================ */

.refresh-btn,
.new-sale-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 36px;
    padding: 0 13px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.refresh-btn {
    border: 1px solid #e7e8ee;
    background: #fff;
    color: #626776;
}

.refresh-btn:hover {
    border-color: #d8d9e2;
    color: #454957;
}

.refresh-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.new-sale-btn {
    border: 1px solid #6366f1;
    background: #6366f1;
    color: #fff;
    box-shadow: 0 3px 10px rgba(99, 102, 241, .18);
}

.new-sale-btn:hover {
    background: #5558df;
    border-color: #5558df;
    transform: translateY(-1px);
}


/* ================================================================
   SPIN
================================================================ */

.spin {
    animation: spin .8s linear infinite;
}

@keyframes spin {

    to {
        transform: rotate(360deg);
    }

}


/* ================================================================
   ERROR
================================================================ */

.error-alert {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding: 13px 15px;
    border: 1px solid #f0d7d7;
    border-radius: 10px;
    background: #fff8f8;
}

.error-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #fdecec;
    color: #d9534f;
    flex-shrink: 0;
}

.error-content {
    flex: 1;
}

.error-content strong {
    display: block;
    margin-bottom: 2px;
    color: #3d3131;
    font-size: 12px;
}

.error-content p {
    margin: 0;
    color: #8a7070;
    font-size: 11px;
}

.error-alert button {
    border: 0;
    background: transparent;
    color: #6366f1;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}


/* ================================================================
   LOADING
================================================================ */

.loading-state {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 300px;
    color: #8b8f9d;
    font-size: 12px;
}

.loading-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid #e7e8ee;
    border-top-color: #6366f1;
    border-radius: 50%;
    animation: spin .8s linear infinite;
}


/* ================================================================
   STATS
================================================================ */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 14px;
}

.stat-card {
    min-width: 0;
    padding: 17px;
    border: 1px solid #e8e9ef;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(20, 24, 40, .025);
}

.stat-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.stat-label {
    display: block;
    margin-bottom: 7px;
    color: #9195a2;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .9px;
}

.stat-card h2 {
    margin: 0;
    color: #171923;
    font-size: 23px;
    line-height: 1.1;
    font-weight: 750;
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    flex-shrink: 0;
    font-size: 16px;
}

.sales-icon {
    background: #eef0ff;
    color: #6366f1;
}

.invoice-icon {
    background: #edf7ff;
    color: #3788c8;
}

.customer-icon {
    background: #eefaf4;
    color: #36a269;
}

.average-icon {
    background: #fff5e8;
    color: #d8892d;
}

.stat-bottom {
    margin-top: 13px;
    padding-top: 11px;
    border-top: 1px solid #f0f1f5;
}

.stat-positive,
.stat-muted {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #9296a3;
    font-size: 10px;
}

.stat-positive {
    color: #36a269;
    font-weight: 600;
}

.separator {
    color: #c9cad1;
}


/* ================================================================
   PANELS
================================================================ */

.dashboard-panel {
    min-width: 0;
    border: 1px solid #e8e9ef;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(20, 24, 40, .025);
}

.main-grid,
.lower-grid {
    display: grid;
    grid-template-columns: 1.65fr .8fr;
    gap: 14px;
    margin-bottom: 14px;
}

.sales-panel,
.quick-panel,
.recent-panel,
.inventory-panel,
.status-panel {
    overflow: hidden;
}

.panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 18px 14px;
}

.panel-header h3 {
    margin: 3px 0;
    color: #20222c;
    font-size: 15px;
    font-weight: 750;
}

.panel-header p {
    margin: 0;
    color: #9699a5;
    font-size: 10px;
}


/* ================================================================
   CHART
================================================================ */

.chart-total {
    text-align: right;
}

.chart-total span {
    display: block;
    margin-bottom: 3px;
    color: #a0a3ae;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: .8px;
}

.chart-total strong {
    color: #20222c;
    font-size: 15px;
}

.chart-wrapper {
    position: relative;
    height: 245px;
    padding: 0 15px 15px;
}

.chart-wrapper canvas {
    width: 100% !important;
    height: 100% !important;
}

.empty-chart {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    color: #a0a3ae;
    pointer-events: none;
}

.empty-chart i {
    font-size: 25px;
}

.empty-chart span {
    font-size: 11px;
}


/* ================================================================
   QUICK ACTIONS
================================================================ */

.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 7px;
    padding: 0 14px 14px;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px;
    border: 1px solid #ececf1;
    border-radius: 9px;
    background: #fff;
    color: #20222c;
    text-align: left;
    cursor: pointer;
    transition: .2s ease;
}

.quick-action:hover {
    border-color: #d9daf0;
    background: #fafaff;
    transform: translateX(2px);
}

.quick-action.primary {
    border-color: #e1e2fa;
    background: #f8f8ff;
}

.quick-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 8px;
    background: #eef0ff;
    color: #6366f1;
    font-size: 14px;
    flex-shrink: 0;
}

.quick-content {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 0;
}

.quick-content strong {
    color: #333642;
    font-size: 11px;
    font-weight: 700;
}

.quick-content span {
    margin-top: 2px;
    color: #9a9da8;
    font-size: 9px;
}

.quick-action > i {
    color: #b4b6bf;
    font-size: 11px;
}


/* ================================================================
   INVOICES
================================================================ */

.invoice-list {
    border-top: 1px solid #f0f1f5;
}

.invoice-row {
    display: grid;
    grid-template-columns: 1.5fr .8fr .7fr .65fr;
    align-items: center;
    gap: 10px;
    padding: 11px 18px;
    border-bottom: 1px solid #f0f1f5;
}

.invoice-row:last-child {
    border-bottom: 0;
}

.invoice-main {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.invoice-icon-small {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 7px;
    background: #f2f3ff;
    color: #6366f1;
    font-size: 12px;
    flex-shrink: 0;
}

.invoice-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.invoice-info strong {
    overflow: hidden;
    color: #333642;
    font-size: 10px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.invoice-info span {
    margin-top: 2px;
    overflow: hidden;
    color: #9b9ea9;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.invoice-date {
    color: #8f929e;
    font-size: 9px;
}

.invoice-amount {
    color: #333642;
    font-size: 10px;
    font-weight: 700;
    text-align: right;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 7px;
    border-radius: 20px;
    font-size: 8px;
    font-weight: 700;
}

.status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
}

.status-paid {
    background: #edf9f2;
    color: #319260;
}

.status-paid .status-dot {
    background: #39a96e;
}

.status-pending {
    background: #fff6e9;
    color: #c9862e;
}

.status-pending .status-dot {
    background: #db932e;
}

.view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: 0;
    background: transparent;
    color: #6366f1;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}


/* ================================================================
   EMPTY
================================================================ */

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 180px;
    gap: 5px;
    color: #999ca8;
}

.empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    margin-bottom: 5px;
    border-radius: 10px;
    background: #f5f5f8;
    color: #a2a4af;
}

.empty-state strong {
    color: #555864;
    font-size: 11px;
}

.empty-state span {
    font-size: 9px;
}


/* ================================================================
   STOCK
================================================================ */

.stock-alerts {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 0 14px;
}

.stock-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px;
    border: 1px solid #ececf1;
    border-radius: 9px;
}

.stock-card-left {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.stock-alert-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 8px;
    font-size: 13px;
    flex-shrink: 0;
}

.low-stock .stock-alert-icon {
    background: #fff5e8;
    color: #d58a2c;
}

.out-stock .stock-alert-icon {
    background: #ffeded;
    color: #d55b5b;
}

.stock-card-left div:last-child {
    display: flex;
    flex-direction: column;
}

.stock-card strong {
    color: #3b3d48;
    font-size: 10px;
}

.stock-card span {
    margin-top: 2px;
    color: #9a9da8;
    font-size: 8px;
}

.stock-number {
    color: #333642;
    font-size: 18px;
    font-weight: 750;
}


/* ================================================================
   INVENTORY SUMMARY
================================================================ */

.inventory-summary {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin: 12px 14px 14px;
    padding-top: 12px;
    border-top: 1px solid #f0f1f5;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 7px;
    background: #f4f4f8;
    color: #777b88;
    font-size: 12px;
}

.summary-item div:last-child {
    display: flex;
    flex-direction: column;
}

.summary-item span {
    color: #999ca7;
    font-size: 8px;
}

.summary-item strong {
    margin-top: 2px;
    color: #353742;
    font-size: 13px;
}


/* ================================================================
   STATUS
================================================================ */

.status-panel {
    margin-bottom: 10px;
}
.status-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    border-top: 1px solid #f0f1f5;
}

.status-stat {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 18px;
    border-right: 1px solid #f0f1f5;
}

.status-stat:last-child {
    border-right: 0;
}

.status-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 8px;
    font-size: 13px;
    flex-shrink: 0;
}

.status-stat-icon.paid {
    background: #edf9f2;
    color: #319260;
}

.status-stat-icon.pending {
    background: #fff6e9;
    color: #c9862e;
}

.status-stat-icon.today-pending {
    background: #f1efff;
    color: #756be0;
}

.status-stat-icon.total {
    background: #eef0ff;
    color: #6366f1;
}

.status-stat-content {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.status-stat-content span {
    color: #999ca7;
    font-size: 9px;
}

.status-stat-content strong {
    margin-top: 2px;
    color: #333642;
    font-size: 15px;
    font-weight: 750;
}


/* ================================================================
   RESPONSIVE
================================================================ */

@media (max-width: 1200px) {

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .main-grid,
    .lower-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 768px) {

    .cashier-dashboard {
        padding: 16px;
    }

    .dashboard-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;
    }

    .refresh-btn,
    .new-sale-btn {
        flex: 1;
    }

    .invoice-row {
        grid-template-columns: 1fr auto;
        gap: 7px;
    }

    .invoice-date {
        display: none;
    }

    .invoice-amount {
        text-align: right;
    }

    .status-summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .status-stat:nth-child(2) {
        border-right: 0;
    }

    .status-stat:nth-child(-n + 2) {
        border-bottom: 1px solid #f0f1f5;
    }

}


@media (max-width: 480px) {

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-header h1 {
        font-size: 24px;
    }

    .panel-header {
        padding: 15px;
    }

    .chart-total {
        display: none;
    }

    .invoice-row {
        padding: 10px 14px;
    }

    .invoice-row > div:last-child {
        grid-column: 2;
    }

    .inventory-summary {
        grid-template-columns: 1fr;
    }

    .status-summary {
        grid-template-columns: 1fr;
    }

    .status-stat {
        border-right: 0;
        border-bottom: 1px solid #f0f1f5;
    }

    .status-stat:last-child {
        border-bottom: 0;
    }

}

</style>