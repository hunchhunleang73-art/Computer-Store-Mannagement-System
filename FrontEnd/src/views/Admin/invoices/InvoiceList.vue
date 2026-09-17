```vue
<!-- src/views/invoices/InvoiceList.vue -->

<template>
    <AdminLayout>

        <div class="invoice-page">

            <!-- =====================================================
                 MESSAGE ALERT
            ====================================================== -->

            <transition name="fade">
                <div
                    v-if="alert.show"
                    class="alert-box"
                    :class="alert.type"
                    role="alert"
                >

                    <i
                        class="bi"
                        :class="alertIcon"
                    ></i>

                    <strong>
                        {{ alertLabel }}
                    </strong>

                    <span>
                        {{ alert.message }}
                    </span>

                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Close"
                        @click="closeAlert"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>

                </div>
            </transition>


            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <header class="page-header">

                <div>

                    <h1 class="page-title">
                        Invoices
                    </h1>

                    <p class="page-subtitle">
                        Manage your sales invoices
                    </p>

                </div>


                <router-link
                    to="/admin/invoices/create"
                    class="btn-primary"
                >

                    <i class="bi bi-plus-lg"></i>

                    Create Invoice

                </router-link>

            </header>


            <!-- =====================================================
                 TOOLBAR
            ====================================================== -->

            <div class="toolbar">

                <!-- SEARCH -->

                <div class="search-field">

                    <i class="bi bi-search"></i>

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search invoice number or customer..."
                    />

                    <button
                        v-if="search"
                        type="button"
                        class="clear-search"
                        title="Clear search"
                        @click="search = ''"
                    >

                        <i class="bi bi-x"></i>

                    </button>

                </div>


                <!-- STATUS -->

                <select
                    v-model="statusFilter"
                    class="status-select"
                >

                    <option value="">
                        All Status
                    </option>

                    <option value="Pending">
                        Pending
                    </option>

                    <option value="Paid">
                        Paid
                    </option>

                    <option value="Cancelled">
                        Cancelled
                    </option>

                </select>


                <!-- RESULT COUNT -->

                <span class="result-count">

                    {{ filteredInvoices.length }}

                    of

                    {{ invoices.length }}

                </span>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div
                v-if="
                    invoiceStore.loading &&
                    invoices.length === 0
                "
                class="panel panel-center"
            >

                <div class="spinner"></div>

                <h5>
                    Loading invoices...
                </h5>

                <p>
                    Please wait while invoices are being loaded.
                </p>

            </div>


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-else-if="errorMessage"
                class="panel panel-center"
            >

                <div class="panel-icon panel-icon-danger">

                    <i class="bi bi-exclamation-triangle"></i>

                </div>

                <h5>
                    Unable to load invoices
                </h5>

                <p>
                    {{ errorMessage }}
                </p>

                <button
                    type="button"
                    class="btn-primary"
                    @click="loadInvoices"
                >

                    <i class="bi bi-arrow-clockwise"></i>

                    Try Again

                </button>

            </div>


            <!-- =====================================================
                 INVOICE TABLE
            ====================================================== -->

            <div
                v-else
                class="card"
            >

                <!-- =================================================
                     EMPTY STATE
                ================================================== -->

                <div
                    v-if="filteredInvoices.length === 0"
                    class="empty-state"
                >

                    <div class="empty-icon">

                        <i
                            :class="
                                search || statusFilter
                                    ? 'bi bi-search'
                                    : 'bi bi-receipt'
                            "
                        ></i>

                    </div>

                    <h5>

                        {{
                            search || statusFilter
                                ? "No invoices found"
                                : "No invoices yet"
                        }}

                    </h5>

                    <p>

                        {{
                            search || statusFilter
                                ? "No invoices match your search or filter."
                                : "You haven't created any invoices yet."
                        }}

                    </p>


                    <!-- CLEAR FILTER -->

                    <button
                        v-if="search || statusFilter"
                        type="button"
                        class="clear-filter-btn"
                        @click="
                            search = '';
                            statusFilter = '';
                        "
                    >

                        Clear filters

                    </button>


                    <!-- CREATE -->

                    <router-link
                        v-if="!search && !statusFilter"
                        to="/admin/invoices/create"
                        class="btn-primary"
                    >

                        <i class="bi bi-plus-lg"></i>

                        Create Invoice

                    </router-link>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div
                    v-else
                    class="table-scroll"
                >

                    <table class="invoice-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Invoice No
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Subtotal
                                </th>

                                <th>
                                    Discount
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="text-end">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr
                                v-for="(
                                    invoice,
                                    index
                                ) in filteredInvoices"
                                :key="invoice.id"
                            >

                                <!-- NUMBER -->

                                <td class="muted">
                                    {{ index + 1 }}
                                </td>


                                <!-- INVOICE NUMBER -->

                                <td>

                                    <router-link
                                        :to="`/admin/invoices/${invoice.id}`"
                                        class="invoice-number"
                                    >

                                        {{
                                            invoice.invoice_no ||
                                            "—"
                                        }}

                                    </router-link>

                                </td>


                                <!-- CUSTOMER -->

                                <td>

                                    <div class="customer-name">

                                        {{
                                            invoice.customer?.name ||
                                            invoice.customer?.customer_name ||
                                            "Walk-in Customer"
                                        }}

                                    </div>


                                    <div
                                        v-if="
                                            invoice.customer
                                                ?.customerType
                                                ?.name
                                        "
                                        class="subtext"
                                    >

                                        {{
                                            invoice.customer
                                                .customerType.name
                                        }}

                                    </div>


                                    <div
                                        v-if="
                                            invoice.customer?.phone
                                        "
                                        class="subtext"
                                    >

                                        {{
                                            invoice.customer.phone
                                        }}

                                    </div>

                                </td>


                                <!-- DATE -->

                                <td class="muted">

                                    {{
                                        formatDate(
                                            invoice.invoice_date
                                        )
                                    }}

                                </td>


                                <!-- SUBTOTAL -->

                                <td>

                                    {{
                                        formatCurrency(
                                            invoice.subtotal
                                        )
                                    }}

                                </td>


                                <!-- DISCOUNT -->

                                <td>

                                    <div class="discount-percent">

                                        {{
                                            Number(
                                                invoice.discount_percent ||
                                                0
                                            )
                                        }}%

                                    </div>

                                    <div class="discount-amount">

                                        -
                                        {{
                                            formatCurrency(
                                                invoice.discount_amount
                                            )
                                        }}

                                    </div>

                                </td>


                                <!-- TOTAL -->

                                <td class="total">

                                    {{
                                        formatCurrency(
                                            invoice.total_amount
                                        )
                                    }}

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge"
                                        :class="
                                            statusClass(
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


                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">

                                        <!-- VIEW -->

                                        <router-link
                                            :to="`/admin/invoices/${invoice.id}`"
                                            class="icon-btn"
                                            title="View Invoice"
                                        >

                                            <i class="bi bi-eye"></i>

                                        </router-link>
                                        <!-- DELETE -->

                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            :disabled="
                                                deletingId === invoice.id
                                            "
                                            @click="confirmDelete(invoice)"
                                        >

                                            <span
                                                v-if="
                                                    deletingId === invoice.id
                                                "
                                                class="mini-spinner"
                                            ></span>

                                            <i
                                                v-else
                                                class="bi bi-trash"
                                            ></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     FOOTER
                ================================================== -->

                <div
                    v-if="filteredInvoices.length > 0"
                    class="card-footer"
                >

                    Showing

                    <strong>
                        {{ filteredInvoices.length }}
                    </strong>

                    invoice{{
                        filteredInvoices.length !== 1
                            ? "s"
                            : ""
                    }}

                    <span
                        v-if="
                            search ||
                            statusFilter
                        "
                    >

                        of

                        <strong>
                            {{ invoices.length }}
                        </strong>

                        total

                    </span>

                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import {
    computed,
    onMounted,
    onBeforeUnmount,
    ref
} from "vue";

import {
    useRouter,
    useRoute
} from "vue-router";

import AdminLayout
    from "@/layouts/AdminLayout.vue";

import {
    useInvoiceStore
} from "@/stores/invoiceStore";


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();

const route = useRoute();


// =====================================================
// STORE
// =====================================================

const invoiceStore =
    useInvoiceStore();


// =====================================================
// STATE
// =====================================================

const search = ref("");

const statusFilter = ref("");

const errorMessage = ref(null);

const deletingId = ref(null);


// =====================================================
// ALERT STATE
// =====================================================

const alert = ref({

    show: false,

    type: "",

    message: ""

});

let alertTimer = null;


// =====================================================
// INVOICES
// =====================================================

const invoices = computed(() => {

    return Array.isArray(
        invoiceStore.invoices
    )
        ? invoiceStore.invoices
        : [];

});


// =====================================================
// ALERT ICON
// =====================================================

const alertIcon = computed(() => {

    switch (alert.value.type) {

        case "success":

            return "bi-check-circle-fill";

        case "error":

            return "bi-exclamation-circle-fill";

        default:

            return "bi-info-circle-fill";

    }

});


// =====================================================
// ALERT LABEL
// =====================================================

const alertLabel = computed(() => {

    switch (alert.value.type) {

        case "success":

            return "Success!";

        case "error":

            return "Error!";

        default:

            return "Notice!";

    }

});


// =====================================================
// SHOW ALERT
// =====================================================

const showAlert = (
    type,
    message
) => {

    alert.value = {

        show: true,

        type,

        message

    };


    // Clear previous timer

    if (alertTimer) {

        clearTimeout(
            alertTimer
        );

        alertTimer = null;

    }


    // Auto hide after 4 seconds

    alertTimer = setTimeout(() => {

        alert.value.show = false;

        alertTimer = null;

    }, 4000);

};


// =====================================================
// CLOSE ALERT
// =====================================================

const closeAlert = () => {

    alert.value.show = false;


    if (alertTimer) {

        clearTimeout(
            alertTimer
        );

        alertTimer = null;

    }

};


// =====================================================
// SUCCESS MESSAGE FROM QUERY
// =====================================================

const checkSuccessMessage = () => {

    const message =
        route.query.success;


    if (!message) {

        return;

    }


    showAlert(
        "success",
        String(message)
    );


    // Remove only success query parameter

    const newQuery = {
        ...route.query
    };

    delete newQuery.success;


    router.replace({
        query: newQuery
    });

};


// =====================================================
// LOAD INVOICES
// =====================================================

const loadInvoices = async () => {

    errorMessage.value = null;


    try {

        await invoiceStore.fetchInvoices();


        // Make sure invoices is always an array

        if (
            !Array.isArray(
                invoiceStore.invoices
            )
        ) {

            invoiceStore.invoices = [];

        }

    } catch (error) {

        console.error(
            "Invoice List Error:",
            error.response?.data ||
            error
        );


        // If API returns no invoices

        if (
            error.response?.status === 404 &&
            error.response?.data?.message ===
                "Invoices Not Found"
        ) {

            invoiceStore.invoices = [];

            errorMessage.value = null;

            return;

        }


        errorMessage.value =
            error.response?.data?.message ||
            error.response?.data?.error ||
            "Failed to load invoices.";

    }

};


// =====================================================
// FILTERED INVOICES
// =====================================================

const filteredInvoices = computed(() => {

    const keyword =
        search.value
            .trim()
            .toLowerCase();


    return invoices.value.filter(
        (invoice) => {

            // -----------------------------------------
            // Invoice Number
            // -----------------------------------------

            const invoiceNo =
                String(
                    invoice.invoice_no ||
                    ""
                ).toLowerCase();


            // -----------------------------------------
            // Customer Name
            // -----------------------------------------

            const customerName =
                String(
                    invoice.customer?.name ||
                    invoice.customer?.customer_name ||
                    ""
                ).toLowerCase();


            // -----------------------------------------
            // Customer Phone
            // -----------------------------------------

            const customerPhone =
                String(
                    invoice.customer?.phone ||
                    ""
                ).toLowerCase();


            // -----------------------------------------
            // Search
            // -----------------------------------------

            const matchesSearch =
                !keyword ||
                invoiceNo.includes(keyword) ||
                customerName.includes(keyword) ||
                customerPhone.includes(keyword);


            // -----------------------------------------
            // Status
            // -----------------------------------------

            const matchesStatus =
                !statusFilter.value ||
                invoice.status ===
                    statusFilter.value;


            return (
                matchesSearch &&
                matchesStatus
            );

        }
    );

});


// =====================================================
// FORMAT CURRENCY
// =====================================================

const formatCurrency = (value) => {

    return new Intl.NumberFormat(
        "en-US",
        {
            style: "currency",
            currency: "USD"
        }
    ).format(
        Number(value) || 0
    );

};


// =====================================================
// FORMAT DATE
// =====================================================

const formatDate = (value) => {

    if (!value) {

        return "—";

    }


    const date =
        new Date(value);


    if (
        Number.isNaN(
            date.getTime()
        )
    ) {

        return value;

    }


    return new Intl.DateTimeFormat(
        "en-US",
        {
            year: "numeric",
            month: "short",
            day: "numeric"
        }
    ).format(date);

};


// =====================================================
// STATUS CLASS
// =====================================================

const statusClass = (status) => {

    switch (status) {

        case "Paid":

            return "badge-paid";


        case "Cancelled":

            return "badge-cancelled";


        case "Pending":

        default:

            return "badge-pending";

    }

};


// =====================================================
// DELETE INVOICE
// =====================================================

const confirmDelete = async (invoice) => {

    // -----------------------------------------
    // Correct invoice display name
    // -----------------------------------------

    const invoiceNo =
        invoice.invoice_no ||
        `Invoice #${invoice.id}`;


    // -----------------------------------------
    // Confirm
    // -----------------------------------------

    const confirmed =
        window.confirm(
            `Are you sure you want to delete "${invoiceNo}"?`
        );


    if (!confirmed) {

        return;

    }


    try {

        // -------------------------------------
        // Set deleting state
        // -------------------------------------

        deletingId.value =
            invoice.id;


        // -------------------------------------
        // Delete from store / API
        // -------------------------------------

        await invoiceStore.deleteInvoice(
            invoice.id
        );


        // -------------------------------------
        // Success alert
        // -------------------------------------

        showAlert(
            "success",
            `"${invoiceNo}" was deleted successfully.`
        );


    } catch (err) {

        console.error(
            "Delete Invoice Error:",
            err.response?.data ||
            err
        );


        // -------------------------------------
        // Error alert
        // -------------------------------------

        showAlert(
            "error",
            err.response?.data?.message ||
            err.response?.data?.error ||
            "Failed to delete invoice."
        );


    } finally {

        // -------------------------------------
        // Stop deleting spinner
        // -------------------------------------

        deletingId.value = null;

    }

};


// =====================================================
// MOUNTED
// =====================================================

onMounted(async () => {

    await loadInvoices();

    checkSuccessMessage();

});


// =====================================================
// CLEANUP
// =====================================================

onBeforeUnmount(() => {

    if (alertTimer) {

        clearTimeout(
            alertTimer
        );

        alertTimer = null;

    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.invoice-page {

    max-width: 1200px;

    margin: 0 auto;

    padding: 32px 24px 48px;

    font-family:
        "Inter",
        -apple-system,
        BlinkMacSystemFont,
        sans-serif;

    color: #18181b;

}


/* =====================================================
   ALERT
===================================================== */

.alert-box {

    display: flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 20px;

    padding: 13px 16px;

    border: none;

    border-left: 4px solid;

    border-radius: 8px;

    font-size: 14px;

}


.alert-box i:first-child {

    margin-right: 4px;

    font-size: 15px;

}


.alert-box strong {

    font-weight: 700;

}


.alert-box.success {

    border-left-color:
        #198754;

    background:
        #f0fdf4;

    color:
        #166534;

}


.alert-box.error {

    border-left-color:
        #dc2626;

    background:
        #fef2f2;

    color:
        #dc2626;

}


.alert-box.info {

    border-left-color:
        #4f46e5;

    background:
        #eef2ff;

    color:
        #4338ca;

}


.alert-box .btn-close {

    display: flex;

    align-items: center;

    justify-content: center;

    margin-left: auto;

    width: 28px;

    height: 28px;

    border: none;

    border-radius: 6px;

    background:
        transparent;

    color: inherit;

    opacity: 0.6;

    cursor: pointer;

}


.alert-box .btn-close:hover {

    background:
        rgba(0, 0, 0, 0.05);

    opacity: 1;

}


/* =====================================================
   FADE
===================================================== */

.fade-enter-active,
.fade-leave-active {

    transition:
        opacity 0.2s ease,
        transform 0.2s ease;

}


.fade-enter-from,
.fade-leave-to {

    opacity: 0;

    transform:
        translateY(-6px);

}


/* =====================================================
   PAGE HEADER
===================================================== */

.page-header {

    display: flex;

    align-items: center;

    justify-content:
        space-between;

    gap: 16px;

    margin-bottom: 22px;

}


.page-title {

    margin: 0;

    color: #18181b;

    font-size: 24px;

    font-weight: 700;

    letter-spacing:
        -0.4px;

}


.page-subtitle {

    margin:
        4px 0 0;

    color: #8b8fa8;

    font-size:
        13.5px;

}


/* =====================================================
   PRIMARY BUTTON
===================================================== */

.btn-primary {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    height: 38px;

    padding:
        0 15px;

    border: none;

    border-radius: 8px;

    background:
        #4f46e5;

    color:
        #ffffff;

    font-size:
        13.5px;

    font-weight:
        600;

    text-decoration:
        none;

    cursor:
        pointer;

    transition:
        background 0.15s ease;

}


.btn-primary:hover {

    background:
        #4338ca;

    color:
        #ffffff;

}


/* =====================================================
   TOOLBAR
===================================================== */

.toolbar {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 16px;

}


.search-field {

    position: relative;

    display: flex;

    align-items: center;

    flex: 1;

    max-width: 420px;

    height: 38px;

}


.search-field > i {

    position: absolute;

    left: 13px;

    color: #a1a1aa;

    font-size: 14px;

    pointer-events: none;

}


.search-field input {

    width: 100%;

    height: 100%;

    padding:
        0 40px 0 36px;

    border:
        1px solid #e4e4e7;

    border-radius: 8px;

    outline: none;

    background:
        #ffffff;

    color:
        #18181b;

    font-size:
        13.5px;

}


.search-field input::placeholder {

    color:
        #a1a1aa;

}


.search-field input:focus {

    border-color:
        #c7d2fe;

}


.clear-search {

    position: absolute;

    right: 8px;

    display: flex;

    align-items: center;

    justify-content: center;

    width: 25px;

    height: 25px;

    border: none;

    border-radius: 5px;

    background:
        transparent;

    color:
        #a1a1aa;

    cursor:
        pointer;

}


.clear-search:hover {

    background:
        #f4f4f5;

    color:
        #52525b;

}


/* =====================================================
   STATUS SELECT
===================================================== */

.status-select {

    width: 160px;

    height: 38px;

    padding:
        0 12px;

    border:
        1px solid #e4e4e7;

    border-radius: 8px;

    outline: none;

    background:
        #ffffff;

    color:
        #18181b;

    font-size:
        13.5px;

}


.status-select:focus {

    border-color:
        #c7d2fe;

}


/* =====================================================
   RESULT COUNT
===================================================== */

.result-count {

    margin-left:
        auto;

    flex-shrink:
        0;

    color:
        #a1a1aa;

    font-size:
        12.5px;

}


/* =====================================================
   CARD
===================================================== */

.card {

    border:
        1px solid #e4e4e7;

    border-radius:
        12px;

    background:
        #ffffff;

    overflow:
        hidden;

}


/* =====================================================
   PANEL
===================================================== */

.panel {

    border:
        1px solid #e4e4e7;

    border-radius:
        12px;

    background:
        #ffffff;

}


/* =====================================================
   TABLE SCROLL
===================================================== */

.table-scroll {

    overflow-x:
        auto;

}


/* =====================================================
   TABLE
===================================================== */

.invoice-table {

    width:
        100%;

    min-width:
        1050px;

    border-collapse:
        collapse;

}


.invoice-table thead th {

    padding:
        11px 16px;

    border-bottom:
        1px solid #e4e4e7;

    background:
        #fafafa;

    color:
        #a1a1aa;

    font-size:
        10.5px;

    font-weight:
        700;

    letter-spacing:
        0.5px;

    text-transform:
        uppercase;

    text-align:
        left;

    white-space:
        nowrap;

}


.invoice-table tbody td {

    padding:
        13px 16px;

    border-bottom:
        1px solid #f0f0f3;

    color:
        #18181b;

    font-size:
        13px;

    vertical-align:
        middle;

    white-space:
        nowrap;

}


.invoice-table tbody tr:last-child td {

    border-bottom:
        none;

}


.invoice-table tbody tr:hover {

    background:
        #fafafa;

}


.text-end {

    text-align:
        right !important;

}


/* =====================================================
   TEXT
===================================================== */

.muted {

    color:
        #70757c !important;

}


.invoice-number {

    color:
        #4f46e5;

    font-weight:
        600;

    text-decoration:
        none;

}


.invoice-number:hover {

    color:
        #4338ca;

    text-decoration:
        underline;

}


.customer-name {

    font-weight:
        600;

    color:
        #18181b;

}


.subtext {

    margin-top:
        2px;

    color:
        #a1a1aa;

    font-size:
        11px;

}


.discount-percent {

    font-weight:
        600;

}


.discount-amount {

    margin-top:
        2px;

    color:
        #a1a1aa;

    font-size:
        11px;

}


.total {

    font-weight:
        700;

}


/* =====================================================
   BADGES
===================================================== */

.badge {

    display:
        inline-flex;

    align-items:
        center;

    padding:
        4px 10px;

    border-radius:
        999px;

    font-size:
        11px;

    font-weight:
        700;

}


.badge-paid {

    background:
        #ecf9f3;

    color:
        #0f8a5f;

}


.badge-pending {

    background:
        #fdf4e3;

    color:
        #b17106;

}


.badge-cancelled {

    background:
        #fdecec;

    color:
        #d1393c;

}


/* =====================================================
   ACTIONS
===================================================== */

.actions {

    display:
        flex;

    align-items:
        center;

    justify-content:
        flex-end;

    gap:
        5px;

}


.icon-btn {

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    width:
        30px;

    height:
        30px;

    border:
        none;

    border-radius:
        7px;

    background:
        transparent;

    color:
        #a1a1aa;

    text-decoration:
        none;

    cursor:
        pointer;

    transition:
        background 0.15s ease,
        color 0.15s ease;

}


.icon-btn:hover {

    background:
        #eef2ff;

    color:
        #4f46e5;

}


.icon-btn-danger:hover {

    background:
        #fef2f2;

    color:
        #dc2626;

}


.icon-btn:disabled {

    opacity:
        0.5;

    cursor:
        not-allowed;

}


/* =====================================================
   MINI SPINNER
===================================================== */

.mini-spinner {

    width:
        13px;

    height:
        13px;

    border:
        2px solid #e4e4e7;

    border-top-color:
        #dc2626;

    border-radius:
        50%;

    animation:
        spin 0.6s linear infinite;

}


/* =====================================================
   LOADING
===================================================== */

.panel-center {

    display:
        flex;

    min-height:
        320px;

    align-items:
        center;

    justify-content:
        center;

    flex-direction:
        column;

    padding:
        40px;

    text-align:
        center;

}


.panel-center h5 {

    margin:
        0 0 5px;

    color:
        #18181b;

    font-size:
        15px;

    font-weight:
        700;

}


.panel-center p {

    margin:
        0 0 16px;

    color:
        #70757c;

    font-size:
        13px;

}


.spinner {

    width:
        32px;

    height:
        32px;

    margin-bottom:
        14px;

    border:
        3px solid #e4e4e7;

    border-top-color:
        #4f46e5;

    border-radius:
        50%;

    animation:
        spin 0.7s linear infinite;

}


.panel-icon {

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    width:
        48px;

    height:
        48px;

    margin-bottom:
        14px;

    border-radius:
        50%;

    font-size:
        20px;

}


.panel-icon-danger {

    background:
        #fef2f2;

    color:
        #dc2626;

}


/* =====================================================
   EMPTY STATE
===================================================== */

.empty-state {

    display:
        flex;

    min-height:
        320px;

    align-items:
        center;

    justify-content:
        center;

    flex-direction:
        column;

    padding:
        40px;

    text-align:
        center;

}


.empty-icon {

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    width:
        52px;

    height:
        52px;

    margin-bottom:
        14px;

    border-radius:
        50%;

    background:
        #eef2ff;

    color:
        #4f46e5;

    font-size:
        21px;

}


.empty-state h5 {

    margin:
        0 0 5px;

    color:
        #18181b;

    font-size:
        15px;

    font-weight:
        700;

}


.empty-state p {

    margin:
        0 0 16px;

    color:
        #70757c;

    font-size:
        13px;

}


.clear-filter-btn {

    margin-bottom:
        10px;

    padding:
        7px 14px;

    border:
        1px solid #e4e4e7;

    border-radius:
        7px;

    background:
        #ffffff;

    color:
        #52525b;

    font-size:
        12.5px;

    font-weight:
        600;

    cursor:
        pointer;

}


.clear-filter-btn:hover {

    background:
        #fafafa;

}


/* =====================================================
   FOOTER
===================================================== */

.card-footer {

    padding:
        12px 16px;

    border-top:
        1px solid #e4e4e7;

    color:
        #70757c;

    font-size:
        12px;

}


.card-footer strong {

    color:
        #18181b;

}


/* =====================================================
   ANIMATION
===================================================== */

@keyframes spin {

    to {

        transform:
            rotate(360deg);

    }

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 768px) {

    .invoice-page {

        padding:
            20px 16px 32px;

    }


    .page-header {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .page-header .btn-primary {

        width:
            100%;

    }


    .toolbar {

        flex-direction:
            column;

        align-items:
            stretch;

    }


    .search-field {

        max-width:
            none;

    }


    .status-select {

        width:
            100%;

    }


    .result-count {

        margin-left:
            0;

        align-self:
            flex-end;

    }

}

</style>
