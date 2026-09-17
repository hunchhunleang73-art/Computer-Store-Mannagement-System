```vue
<!-- src/views/invoices/InvoiceDetail.vue -->

<template>
    <UserLayout>

        <div class="container py-4">

            <!-- =====================================================
                 ALERT
            ====================================================== -->

            <transition name="fade">

                <div
                    v-if="alert.show"
                    class="notice"
                    :class="`notice-${alert.type}`"
                    role="alert"
                >

                    <div class="notice-content">

                        <i
                            class="bi"
                            :class="{
                                'bi-check-circle-fill':
                                    alert.type === 'success',

                                'bi-exclamation-triangle-fill':
                                    alert.type === 'warning',

                                'bi-x-circle-fill':
                                    alert.type === 'danger',

                                'bi-info-circle-fill':
                                    alert.type === 'info'
                            }"
                        ></i>

                        <span>
                            {{ alert.message }}
                        </span>

                    </div>

                    <button
                        type="button"
                        class="notice-close"
                        @click="alert.show = false"
                    >
                        <i class="bi bi-x"></i>
                    </button>

                </div>

            </transition>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div
                v-if="loading"
                class="state-panel"
            >

                <div
                    class="spinner-border text-primary mb-3"
                    role="status"
                >
                    <span class="visually-hidden">
                        Loading...
                    </span>
                </div>

                <p class="state-text">
                    Loading invoice…
                </p>

            </div>


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-else-if="error"
                class="state-panel error-panel"
            >

                <i class="bi bi-exclamation-triangle"></i>

                <h6>
                    Couldn't load this invoice
                </h6>

                <p>
                    {{ error }}
                </p>

                <div class="error-actions">

                    <button
                        type="button"
                        class="btn-primary-custom"
                        @click="loadInvoice"
                    >
                        <i class="bi bi-arrow-clockwise"></i>
                        Try Again
                    </button>

                    <router-link
                        :to="invoiceListRoute"
                        class="btn-ghost"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Back to invoices
                    </router-link>

                </div>

            </div>


            <!-- =====================================================
                 NOT FOUND
            ====================================================== -->

            <div
                v-else-if="!invoice"
                class="state-panel"
            >

                <i class="bi bi-receipt"></i>

                <h6>
                    Invoice not found
                </h6>

                <p>
                    It may have been deleted, or the link is out of date.
                </p>

                <router-link
                    :to="invoiceListRoute"
                    class="btn-ghost"
                >
                    Back to invoices
                </router-link>

            </div>


            <!-- =====================================================
                 CONTENT
            ====================================================== -->

            <div v-else>

                <!-- =================================================
                     TOOLBAR
                ================================================== -->

                <div class="toolbar no-print">

                    <!-- STATUS -->

                    <div class="status-control">

                        <select
                            v-model="selectedStatus"
                            class="status-select"
                            :class="statusClass(selectedStatus)"
                            :disabled="
                                updatingStatus ||
                                (
                                    isCashier &&
                                    !canCashierChangeStatus
                                )
                            "
                            @change="updateStatus"
                        >

                            <!-- CASHIER -->

                            <template v-if="isCashier">

                                <option
                                    :value="
                                        invoice.status || 'Pending'
                                    "
                                >
                                    {{ invoice.status || "Pending" }}
                                </option>

                                <option
                                    v-if="
                                        invoice.status === 'Pending'
                                    "
                                    value="Paid"
                                >
                                    Paid
                                </option>

                                <option
                                    v-if="
                                        invoice.status === 'Pending'
                                    "
                                    value="Cancelled"
                                >
                                    Cancelled
                                </option>

                            </template>


                            <!-- ADMIN -->

                            <template v-else>

                                <option value="Pending">
                                    Pending
                                </option>

                                <option value="Paid">
                                    Paid
                                </option>

                                <option value="Cancelled">
                                    Cancelled
                                </option>

                            </template>

                        </select>


                        <i
                            v-if="
                                isCashier &&
                                !canCashierChangeStatus
                            "
                            class="bi bi-lock-fill status-lock"
                            title="This invoice status is locked"
                        ></i>


                        <span
                            v-if="updatingStatus"
                            class="spinner-border spinner-border-sm status-spinner"
                        ></span>

                    </div>


                    <!-- BACK -->

                    <div class="toolbar-actions">

                        <router-link
                            :to="invoiceListRoute"
                            class="back-link"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Invoices
                        </router-link>

                    </div>

                </div>


                <!-- =================================================
                     CASHIER STATUS INFORMATION
                ================================================== -->

                <div
                    v-if="
                        isCashier &&
                        !canCashierChangeStatus
                    "
                    class="status-locked-message no-print"
                >

                    <i class="bi bi-lock-fill"></i>

                    <span>
                        This invoice is
                        <strong>
                            {{ invoice.status }}
                        </strong>.
                        Cashiers cannot change its status.
                    </span>

                </div>


                <!-- =================================================
                     INVOICE
                ================================================= -->

                <div
                    ref="invoiceRef"
                    class="invoice"
                >

                    <!-- =================================================
                         LETTERHEAD
                    ================================================= -->

                    <div class="invoice-head">

                        <div class="company">

                            <div class="company-logo">
                                <i class="bi bi-pc-display"></i>
                            </div>

                            <div>

                                <h3 class="company-name">
                                    Computer Store
                                </h3>

                                <p class="company-subtitle">
                                    Computer Management System
                                </p>

                                <p class="company-line">
                                    123 Street, Phnom Penh, Cambodia
                                </p>

                                <p class="company-line">
                                    Phone: 012 345 678
                                </p>

                                <p class="company-line">
                                    Email: info@computerstore.com
                                </p>

                            </div>

                        </div>


                        <div class="doc-meta">

                            <h3 class="doc-title">
                                INVOICE
                            </h3>

                            <table class="meta-table">

                                <tbody>

                                    <tr>

                                        <td class="meta-label">
                                            Invoice #:
                                        </td>

                                        <td class="meta-value">
                                            {{ invoice.invoice_no || "—" }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="meta-label">
                                            Date:
                                        </td>

                                        <td class="meta-value">
                                            {{ formatDate(invoice.invoice_date) }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="meta-label">
                                            Customer:
                                        </td>

                                        <td class="meta-value">
                                            {{
                                                invoice.customer?.name ||
                                                "Walk-in Customer"
                                            }}
                                        </td>

                                    </tr>

                                    <tr
                                        v-if="invoice.customer?.phone"
                                    >

                                        <td class="meta-label">
                                            Phone:
                                        </td>

                                        <td class="meta-value">
                                            {{ invoice.customer.phone }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="meta-label">
                                            Status:
                                        </td>

                                        <td class="meta-value">

                                            <span
                                                class="status-badge"
                                                :class="
                                                    statusBadgeClass(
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

                    </div>


                    <!-- =================================================
                         CUSTOMER / STAFF
                    ================================================== -->

                    <div class="info-grid">

                        <!-- CUSTOMER -->

                        <div class="info-box">

                            <div class="info-title">

                                <i class="bi bi-person-fill"></i>

                                Customer Information

                            </div>


                            <div class="info-content">

                                <div class="info-row">

                                    <span>
                                        Name
                                    </span>

                                    <strong>
                                        {{
                                            invoice.customer?.name ||
                                            "Walk-in Customer"
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Phone
                                    </span>

                                    <strong>
                                        {{
                                            invoice.customer?.phone ||
                                            "—"
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Email
                                    </span>

                                    <strong>
                                        {{
                                            invoice.customer?.email ||
                                            "—"
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Address
                                    </span>

                                    <strong>
                                        {{
                                            invoice.customer?.address ||
                                            "—"
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Customer Type
                                    </span>

                                    <strong>
                                        {{
                                            invoice.customer
                                                ?.customer_type?.name ||
                                            invoice.customer
                                                ?.customerType?.name ||
                                            "—"
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Discount
                                    </span>

                                    <strong class="discount-text">

                                        {{
                                            formatNumber(
                                                invoice.discount_percent
                                            )
                                        }}%

                                    </strong>

                                </div>

                            </div>

                        </div>


                        <!-- STAFF -->

                        <div class="info-box">

                            <div class="info-title">

                                <i class="bi bi-person-badge-fill"></i>

                                Staff Information

                            </div>


                            <div class="info-content">

                                <div class="info-row">

                                    <span>
                                        Staff
                                    </span>

                                    <strong>
                                        {{ invoice.user?.name || "—" }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Email
                                    </span>

                                    <strong>
                                        {{ invoice.user?.email || "—" }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Created
                                    </span>

                                    <strong>
                                        {{
                                            formatDateTime(
                                                invoice.created_at
                                            )
                                        }}
                                    </strong>

                                </div>


                                <div class="info-row">

                                    <span>
                                        Last Updated
                                    </span>

                                    <strong>
                                        {{
                                            formatDateTime(
                                                invoice.updated_at
                                            )
                                        }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         ITEMS
                    ================================================== -->

                    <div class="items-section">

                        <div class="section-header">

                            <div class="section-title">

                                <i class="bi bi-cart-check-fill"></i>

                                Invoice Items

                            </div>

                            <span class="item-count">

                                {{ invoiceDetails.length }}

                                {{
                                    invoiceDetails.length === 1
                                        ? "Item"
                                        : "Items"
                                }}

                            </span>

                        </div>


                        <div class="table-responsive">

                            <table class="invoice-table">

                                <thead>

                                    <tr>

                                        <th class="col-no">
                                            No.
                                        </th>

                                        <th>
                                            Product
                                        </th>

                                        <th>
                                            Specification
                                        </th>

                                        <th class="text-end">
                                            Price
                                        </th>

                                        <th class="text-end">
                                            Qty
                                        </th>

                                        <th class="text-end">
                                            Subtotal
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <tr
                                        v-for="(
                                            detail,
                                            index
                                        ) in invoiceDetails"
                                        :key="
                                            detail.id || index
                                        "
                                    >

                                        <td class="col-no">
                                            {{ index + 1 }}
                                        </td>


                                        <!-- PRODUCT -->

                                        <td>

                                            <div class="item-name">

                                                {{
                                                    getProduct(detail)?.name ||
                                                    "—"
                                                }}

                                            </div>

                                            <div
                                                v-if="
                                                    getProduct(detail)
                                                        ?.description
                                                "
                                                class="item-description"
                                            >

                                                {{
                                                    getProduct(detail)
                                                        ?.description
                                                }}

                                            </div>

                                        </td>


                                        <!-- SPECIFICATION -->

                                        <td>

                                            <div
                                                v-if="
                                                    hasSpecifications(detail)
                                                "
                                                class="spec-list"
                                            >

                                                <div
                                                    v-if="
                                                        getProductSpecification(
                                                            detail
                                                        )?.cpu
                                                    "
                                                    class="spec-item"
                                                >

                                                    <span class="spec-label">
                                                        CPU
                                                    </span>

                                                    <span>
                                                        {{
                                                            getProductSpecification(
                                                                detail
                                                            )?.cpu?.name
                                                        }}
                                                    </span>

                                                </div>


                                                <div
                                                    v-if="
                                                        getProductSpecification(
                                                            detail
                                                        )?.ram
                                                    "
                                                    class="spec-item"
                                                >

                                                    <span class="spec-label">
                                                        RAM
                                                    </span>

                                                    <span>
                                                        {{
                                                            getProductSpecification(
                                                                detail
                                                            )?.ram?.name
                                                        }}
                                                    </span>

                                                </div>


                                                <div
                                                    v-if="
                                                        getProductSpecification(
                                                            detail
                                                        )?.storage
                                                    "
                                                    class="spec-item"
                                                >

                                                    <span class="spec-label">
                                                        Storage
                                                    </span>

                                                    <span>
                                                        {{
                                                            getProductSpecification(
                                                                detail
                                                            )?.storage?.name
                                                        }}
                                                    </span>

                                                </div>

                                            </div>


                                            <span
                                                v-else
                                                class="text-muted"
                                            >
                                                —
                                            </span>

                                        </td>


                                        <!-- PRICE -->

                                        <td class="text-end">

                                            {{
                                                formatCurrency(
                                                    detail.price
                                                )
                                            }}

                                        </td>


                                        <!-- QTY -->

                                        <td class="text-end">

                                            <span class="qty-badge">
                                                {{ detail.qty || 0 }}
                                            </span>

                                        </td>


                                        <!-- SUBTOTAL -->

                                        <td
                                            class="
                                                text-end
                                                amount-cell
                                            "
                                        >

                                            {{
                                                formatCurrency(
                                                    detail.subtotal
                                                )
                                            }}

                                        </td>

                                    </tr>


                                    <!-- EMPTY -->

                                    <tr
                                        v-if="
                                            invoiceDetails.length === 0
                                        "
                                    >

                                        <td
                                            colspan="6"
                                            class="empty-items"
                                        >

                                            <i class="bi bi-inbox"></i>

                                            <span>
                                                No invoice items found.
                                            </span>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>


                    <!-- =================================================
                         TOTALS
                    ================================================== -->

                    <div class="totals-wrap">

                        <table class="totals-table">

                            <tbody>

                                <tr>

                                    <td>
                                        Sub Total
                                    </td>

                                    <td class="text-end">

                                        {{
                                            formatCurrency(
                                                invoice.subtotal
                                            )
                                        }}

                                    </td>

                                </tr>


                                <tr>

                                    <td>

                                        Discount

                                        <small>
                                            (
                                            {{
                                                formatNumber(
                                                    invoice.discount_percent
                                                )
                                            }}%
                                            )
                                        </small>

                                    </td>

                                    <td
                                        class="
                                            text-end
                                            discount-value
                                        "
                                    >

                                        -

                                        {{
                                            formatCurrency(
                                                invoice.discount_amount
                                            )
                                        }}

                                    </td>

                                </tr>


                                <tr class="grand-total-row">

                                    <td>
                                        Grand Total
                                    </td>

                                    <td class="text-end">

                                        {{
                                            formatCurrency(
                                                invoice.total_amount
                                            )
                                        }}

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <!-- =================================================
                         FOOTER
                    ================================================== -->

                    <div class="invoice-footer">

                        <div class="footer-note">

                            <i class="bi bi-info-circle"></i>

                            <span>
                                Thank you for your business!
                            </span>

                        </div>


                        <div class="footer-recorded">

                            Recorded

                            {{
                                invoice.user
                                    ? `by ${invoice.user.name}`
                                    : ""
                            }}

                        </div>

                    </div>


                    <!-- =================================================
                         ACTIONS
                    ================================================== -->

                    <div class="invoice-actions no-print">

                        <button
                            type="button"
                            class="btn-print"
                            @click="printInvoice"
                        >

                            <i class="bi bi-printer"></i>

                            Print

                        </button>


                        <button
                            type="button"
                            class="btn-download"
                            :disabled="downloadingPdf"
                            @click="handleDownloadPdf"
                        >

                            <span
                                v-if="downloadingPdf"
                                class="spinner-border spinner-border-sm"
                            ></span>

                            <i
                                v-else
                                class="bi bi-file-earmark-arrow-down"
                            ></i>

                            Download PDF

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </UserLayout>
</template>


<script setup>

import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount,
} from "vue";

import {
    useInvoiceStore,
} from "@/stores/invoiceStore";

import {
    useAuthStore,
} from "@/stores/authStore";

import UserLayout
    from "@/layouts/UserLayout.vue";


// =====================================================
// STORES
// =====================================================

const invoiceStore =
    useInvoiceStore();

const authStore =
    useAuthStore();


// =====================================================
// STATE
// =====================================================

const invoice =
    ref(null);

const loading =
    ref(false);

const error =
    ref(null);

const updatingStatus =
    ref(false);

const downloadingPdf =
    ref(false);

const selectedStatus =
    ref("Pending");

const invoiceRef =
    ref(null);


// =====================================================
// ALERT
// =====================================================

const alert =
    ref({
        show: false,
        type: "success",
        message: "",
    });


// =====================================================
// ALERT TIMER
// =====================================================

let alertTimer = null;


// =====================================================
// CURRENT USER
// =====================================================

const currentUser = computed(() => {

    return authStore.user;

});


// =====================================================
// ROLE
// =====================================================

const isAdmin = computed(() => {

    return currentUser.value?.role === "admin";

});


const isCashier = computed(() => {

    return currentUser.value?.role === "cashier";

});


// =====================================================
// INVOICE LIST ROUTE
// =====================================================

const invoiceListRoute = computed(() => {

    return "/cashier/invoices";

});


// =====================================================
// CASHIER STATUS PERMISSION
// =====================================================

const canCashierChangeStatus = computed(() => {

    if (!isCashier.value) {

        return true;

    }

    return (
        invoice.value?.status === "Pending"
    );

});


// =====================================================
// GET INVOICE ID
// =====================================================

const getInvoiceId = () => {

    const path =
        window.location.pathname;

    const parts =
        path
            .split("/")
            .filter(Boolean);

    return parts[
        parts.length - 1
    ];

};


// =====================================================
// INVOICE DETAILS
// =====================================================

const invoiceDetails = computed(() => {

    if (!invoice.value) {

        return [];

    }

    return (
        invoice.value.invoice_details ||
        invoice.value.invoiceDetails ||
        []
    );

});


// =====================================================
// LOAD INVOICE
// =====================================================

const loadInvoice = async () => {

    loading.value = true;

    error.value = null;

    try {

        const id =
            getInvoiceId();

        if (!id) {

            throw new Error(
                "Invoice ID not found."
            );

        }

        const data =
            await invoiceStore.getInvoice(id);

        if (!data) {

            throw new Error(
                "Invoice not found."
            );

        }

        invoice.value =
            data;

        selectedStatus.value =
            data.status || "Pending";

    } catch (err) {

        console.error(
            "Load invoice error:",
            err.response?.data ||
            err
        );

        error.value =
            err.response?.data?.message ||
            err.message ||
            "Failed to load invoice.";

    } finally {

        loading.value = false;

    }

};


// =====================================================
// UPDATE STATUS
// =====================================================

const updateStatus = async () => {

    if (
        !invoice.value ||
        updatingStatus.value
    ) {

        return;

    }

    const oldStatus =
        invoice.value.status ||
        "Pending";

    const newStatus =
        selectedStatus.value;


    // =================================================
    // NO CHANGE
    // =================================================

    if (
        oldStatus === newStatus
    ) {

        return;

    }


    // =================================================
    // CASHIER PERMISSION
    // =================================================

    if (isCashier.value) {

        const allowed =
            oldStatus === "Pending" &&
            (
                newStatus === "Paid" ||
                newStatus === "Cancelled"
            );

        if (!allowed) {

            selectedStatus.value =
                oldStatus;

            showAlert(
                "danger",
                "Cashiers can only change Pending invoices to Paid or Cancelled."
            );

            return;

        }

    }


    updatingStatus.value =
        true;

    try {

        await invoiceStore.updateInvoice(
            invoice.value.id,
            {
                status: newStatus,
            }
        );


        await loadInvoice();


        showAlert(
            "success",
            `Invoice status changed to ${newStatus}.`
        );

    } catch (err) {

        console.error(
            "Update invoice status error:",
            err.response?.data ||
            err
        );

        selectedStatus.value =
            oldStatus;

        showAlert(
            "danger",
            err.response?.data?.message ||
            err.response?.data?.error ||
            err.message ||
            "Failed to update invoice status."
        );

    } finally {

        updatingStatus.value =
            false;

    }

};


// =====================================================
// PRODUCT SPECIFICATION
// =====================================================

const getProductSpecification = (
    detail
) => {

    if (!detail) {

        return null;

    }

    return (
        detail.product_specification ||
        detail.productSpecification ||
        null
    );

};


// =====================================================
// PRODUCT
// =====================================================

const getProduct = (
    detail
) => {

    const specification =
        getProductSpecification(
            detail
        );

    return (
        specification?.product ||
        null
    );

};


// =====================================================
// HAS SPECIFICATIONS
// =====================================================

const hasSpecifications = (
    detail
) => {

    const specification =
        getProductSpecification(
            detail
        );

    return Boolean(
        specification?.cpu ||
        specification?.ram ||
        specification?.storage
    );

};


// =====================================================
// STATUS CLASS
// =====================================================

const statusClass = (
    status
) => {

    switch (status) {

        case "Paid":

            return "status-success";

        case "Pending":

            return "status-warning";

        case "Cancelled":

            return "status-danger";

        default:

            return "status-neutral";

    }

};


// =====================================================
// STATUS BADGE
// =====================================================

const statusBadgeClass = (
    status
) => {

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
// NUMBER
// =====================================================

const formatNumber = (
    value
) => {

    const number =
        Number(value || 0);

    return number.toLocaleString(
        "en-US",
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }
    );

};


// =====================================================
// CURRENCY
// =====================================================

const formatCurrency = (
    value
) => {

    const number =
        Number(value || 0);

    return `$${number.toLocaleString(
        "en-US",
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }
    )}`;

};


// =====================================================
// DATE
// =====================================================

const formatDate = (
    value
) => {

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

    return date.toLocaleDateString(
        "en-US",
        {
            year: "numeric",
            month: "long",
            day: "numeric",
        }
    );

};


// =====================================================
// DATE TIME
// =====================================================

const formatDateTime = (
    value
) => {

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

    return date.toLocaleString(
        "en-US",
        {
            year: "numeric",
            month: "short",
            day: "numeric",
            hour: "2-digit",
            minute: "2-digit",
        }
    );

};


// =====================================================
// ALERT
// =====================================================

const showAlert = (
    type,
    message
) => {

    if (alertTimer) {

        clearTimeout(
            alertTimer
        );

    }

    alert.value = {

        show: true,

        type,

        message,

    };

    alertTimer =
        setTimeout(() => {

            alert.value.show =
                false;

        }, 4000);

};


// =====================================================
// PRINT
// =====================================================

const printInvoice = () => {

    window.print();

};


// =====================================================
// DOWNLOAD PDF
// =====================================================

const handleDownloadPdf =
    async () => {

        if (
            !invoiceRef.value ||
            !invoice.value ||
            downloadingPdf.value
        ) {

            return;

        }

        try {

            downloadingPdf.value =
                true;

            const html2pdf =
                (
                    await import(
                        "html2pdf.js"
                    )
                ).default;

            await html2pdf()
                .set({

                    filename:
                        `${
                            invoice.value.invoice_no ||
                            "invoice"
                        }.pdf`,

                    margin: 10,

                    html2canvas: {

                        scale: 2,

                        useCORS: true,

                    },

                    jsPDF: {

                        unit: "mm",

                        format: "a4",

                        orientation: "portrait",

                    },

                })
                .from(
                    invoiceRef.value
                )
                .save();

        } catch (err) {

            console.error(
                "Download PDF Error:",
                err
            );

            showAlert(
                "danger",
                "Couldn't generate the PDF. Make sure html2pdf.js is installed."
            );

        } finally {

            downloadingPdf.value =
                false;

        }

    };


// =====================================================
// MOUNT
// =====================================================

onMounted(() => {

    loadInvoice();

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


<style lang="scss" scoped>

// =====================================================
// TOKENS
// =====================================================

$ink: #1c1d21;
$muted: #6b7076;
$faint: #9aa0a6;
$border: #dde0e5;
$surface: #ffffff;
$canvas: #f7f7f8;

$accent: #2952e3;
$accent-dark: #1f3fb8;

$green: #1a9e5c;
$green-dark: #157c48;

$success: #12805c;
$success-tint: #e9f7f1;

$warning: #a3660b;
$warning-tint: #fbf1e2;

$danger: #c8393c;
$danger-tint: #fbeceb;


// =====================================================
// CONTAINER
// =====================================================

.container {

    max-width: 1400px;

}


// =====================================================
// TOOLBAR
// =====================================================

.toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    flex-wrap: wrap;

    margin-bottom: 16px;

}

.toolbar-actions {

    display: flex;

    align-items: center;

    gap: 8px;

}


// =====================================================
// BACK
// =====================================================

.back-link {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    font-size: 0.8125rem;

    color: $muted;

    text-decoration: none;

    &:hover {

        color: $ink;

    }

}


// =====================================================
// STATUS
// =====================================================

.status-control {

    display: flex;

    align-items: center;

    gap: 8px;

}

.status-select {

    appearance: none;

    border: 1px solid transparent;

    border-radius: 100px;

    padding: 5px 30px 5px 12px;

    font-size: 0.8125rem;

    font-weight: 600;

    cursor: pointer;

    background-repeat: no-repeat;

    background-position:
        right 10px center;

    background-size: 10px;

    background-image:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath fill='%236b7076' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");

    &:disabled {

        opacity: 0.6;

        cursor: default;

    }

}

.status-spinner {

    color: $muted;

    width: 14px;

    height: 14px;

}

.status-lock {

    color: $muted;

    font-size: 0.75rem;

}


// =====================================================
// CASHIER LOCK
// =====================================================

.status-locked-message {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 16px;

    padding: 10px 13px;

    border: 1px solid $border;

    border-radius: 8px;

    background: $canvas;

    color: $muted;

    font-size: 0.78rem;

}

.status-locked-message i {

    color: $muted;

}

.status-locked-message strong {

    color: $ink;

    font-weight: 700;

}

.status-success {

    background: $success-tint;

    color: $success;

}

.status-warning {

    background: $warning-tint;

    color: $warning;

}

.status-danger {

    background: $danger-tint;

    color: $danger;

}

.status-neutral {

    background: $canvas;

    color: $muted;

}


// =====================================================
// ALERT
// =====================================================

.notice {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    margin-bottom: 16px;

    padding: 11px 14px;

    border-radius: 8px;

    border: 1px solid transparent;

    font-size: 0.8125rem;

}

.notice-content {

    display: flex;

    align-items: center;

    gap: 9px;

}

.notice-success {

    background: $success-tint;

    border-color: rgba(
        18,
        128,
        92,
        0.18
    );

    color: $success;

}

.notice-warning {

    background: $warning-tint;

    border-color: rgba(
        163,
        102,
        11,
        0.18
    );

    color: $warning;

}

.notice-danger {

    background: $danger-tint;

    border-color: rgba(
        200,
        57,
        60,
        0.18
    );

    color: $danger;

}

.notice-info {

    background: #eff6ff;

    border-color: #bfdbfe;

    color: #1e40af;

}

.notice-close {

    border: none;

    background: transparent;

    color: inherit;

    font-size: 1.15rem;

    cursor: pointer;

    padding: 0;

}


// =====================================================
// STATES
// =====================================================

.state-panel {

    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;

    padding: 64px 24px;

    text-align: center;

    box-shadow:
        0 1px 3px
        rgba(
            16,
            24,
            40,
            0.04
        );

    i {

        font-size: 1.75rem;

        color: $faint;

    }

    h6 {

        margin: 14px 0 4px;

        font-weight: 600;

        color: $ink;

        font-size: 0.9375rem;

    }

    p {

        color: $muted;

        font-size: 0.8125rem;

        margin: 0 0 16px;

    }

}

.state-text {

    color: $muted;

    font-size: 0.875rem;

    margin: 0;

}

.error-panel {

    .error-actions {

        display: flex;

        justify-content: center;

        gap: 8px;

        flex-wrap: wrap;

    }

}


// =====================================================
// BUTTONS
// =====================================================

.btn-ghost {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    background: transparent;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 7px 14px;

    font-size: 0.8125rem;

    color: $ink;

    text-decoration: none;

    transition:
        border-color 0.2s ease,
        background 0.2s ease;

    &:hover {

        border-color: $faint;

        background: $canvas;

    }

}

.btn-primary-custom {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    background: $accent;

    border: 1px solid $accent;

    border-radius: 8px;

    padding: 7px 14px;

    color: #fff;

    font-size: 0.8125rem;

    cursor: pointer;

    &:hover {

        background: $accent-dark;

    }

}


// =====================================================
// INVOICE
// =====================================================

.invoice {

    background: $surface;

    border: 1px solid $border;

    border-radius: 12px;

    padding: 32px;

    box-shadow:
        0 1px 3px
        rgba(
            16,
            24,
            40,
            0.06
        );

}


// =====================================================
// LETTERHEAD
// =====================================================

.invoice-head {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 24px;

    flex-wrap: wrap;

    padding-bottom: 24px;

}

.company {

    display: flex;

    align-items: flex-start;

    gap: 14px;

}

.company-logo {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

    border-radius: 10px;

    background: $accent;

    color: #fff;

    font-size: 1.3rem;

}

.company-name {

    color: $accent;

    font-weight: 700;

    font-size: 1.25rem;

    margin: 0 0 2px;

    letter-spacing: 0.02em;

}

.company-subtitle {

    color: $ink;

    font-size: 0.8125rem;

    font-weight: 600;

    margin: 0 0 7px;

}

.company-line {

    color: $muted;

    font-size: 0.8125rem;

    margin: 0 0 2px;

}


// =====================================================
// DOCUMENT META
// =====================================================

.doc-meta {

    text-align: right;

}

.doc-title {

    color: $accent;

    font-weight: 700;

    font-size: 1.25rem;

    margin: 0 0 10px;

    letter-spacing: 0.04em;

}

.meta-table {

    margin-left: auto;

    border-collapse: collapse;

    td {

        padding: 2px 0;

        font-size: 0.8125rem;

        white-space: nowrap;

    }

    .meta-label {

        color: $ink;

        font-weight: 600;

        padding-right: 10px;

    }

    .meta-value {

        color: $muted;

        text-align: right;

    }

}


// =====================================================
// STATUS BADGE
// =====================================================

.status-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 4px 9px;

    border-radius: 100px;

    font-size: 0.68rem;

    font-weight: 700;

}

.badge-paid {

    background: $success-tint;

    color: $success;

}

.badge-pending {

    background: $warning-tint;

    color: $warning;

}

.badge-cancelled {

    background: $danger-tint;

    color: $danger;

}


// =====================================================
// INFORMATION
// =====================================================

.info-grid {

    display: grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0, 1fr)
        );

    gap: 16px;

    padding: 24px 0;

}

.info-box {

    border: 1px solid $border;

    border-radius: 9px;

    background: $canvas;

    padding: 16px;

}

.info-title {

    display: flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 13px;

    color: $ink;

    font-size: 0.85rem;

    font-weight: 700;

    i {

        color: $accent;

    }

}

.info-content {

    display: flex;

    flex-direction: column;

    gap: 8px;

}

.info-row {

    display: flex;

    justify-content: space-between;

    gap: 18px;

    font-size: 0.78rem;

    span {

        color: $muted;

    }

    strong {

        color: $ink;

        font-weight: 600;

        text-align: right;

        word-break: break-word;

    }

}

.discount-text {

    color: $success !important;

}


// =====================================================
// ITEMS
// =====================================================

.items-section {

    margin-top: 0;

}

.section-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    margin-bottom: 10px;

}

.section-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: $ink;

    font-size: 0.9375rem;

    font-weight: 700;

    i {

        color: $accent;

    }

}

.item-count {

    padding: 4px 9px;

    border-radius: 6px;

    background: $canvas;

    color: $muted;

    font-size: 0.7rem;

    font-weight: 600;

}

.table-responsive {

    width: 100%;

    overflow-x: auto;

}

.invoice-table {

    width: 100%;

    border-collapse: collapse;

    font-size: 0.8125rem;

    border: 1px solid $border;

    th {

        padding: 10px 12px;

        background: $canvas;

        border: 1px solid $border;

        color: $ink;

        font-size: 0.7rem;

        font-weight: 700;

        text-transform: uppercase;

        letter-spacing: 0.03em;

        white-space: nowrap;

        text-align: left;

    }

    td {

        padding: 11px 12px;

        border: 1px solid $border;

        color: $ink;

        vertical-align: middle;

    }

    tbody tr:hover {

        background: #fafafa;

    }

    .text-end {

        text-align: right;

    }

}

.col-no {

    width: 48px;

    text-align: center !important;

    color: $muted !important;

}

.item-name {

    color: $ink;

    font-weight: 600;

}

.item-description {

    max-width: 260px;

    margin-top: 2px;

    color: $faint;

    font-size: 0.72rem;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}

.spec-list {

    display: flex;

    flex-direction: column;

    gap: 3px;

}

.spec-item {

    display: flex;

    align-items: flex-start;

    gap: 5px;

    font-size: 0.72rem;

}

.spec-label {

    min-width: 50px;

    color: $muted;

    font-weight: 600;

}

.qty-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 28px;

    height: 25px;

    padding: 0 7px;

    border-radius: 6px;

    background: #eff6ff;

    color: $accent;

    font-size: 0.75rem;

    font-weight: 700;

}

.amount-cell {

    font-weight: 700;

}

.empty-items {

    text-align: center;

    color: $muted !important;

    padding: 32px !important;

    i {

        display: block;

        margin-bottom: 7px;

        font-size: 1.5rem;

        color: $faint;

    }

}


// =====================================================
// TOTALS
// =====================================================

.totals-wrap {

    display: flex;

    justify-content: flex-end;

    margin-top: 18px;

}

.totals-table {

    border-collapse: collapse;

    width: 320px;

    max-width: 100%;

    td {

        padding: 10px 14px;

        border: 1px solid $border;

        font-size: 0.875rem;

        color: $ink;

    }

    tr td:first-child {

        background: $canvas;

        font-weight: 500;

    }

    small {

        color: $muted;

        font-size: 0.7rem;

    }

}

.discount-value {

    color: $success !important;

    font-weight: 600;

}

.grand-total-row {

    td {

        font-weight: 700;

        font-size: 0.9375rem;

        color: $accent;

    }

}


// =====================================================
// FOOTER
// =====================================================

.invoice-footer {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    margin-top: 24px;

    padding-top: 16px;

    border-top: 1px solid $border;

}

.footer-note {

    display: flex;

    align-items: center;

    gap: 7px;

    color: $muted;

    font-size: 0.75rem;

    i {

        color: $accent;

    }

}

.footer-recorded {

    color: $muted;

    font-size: 0.75rem;

}


// =====================================================
// ACTIONS
// =====================================================

.invoice-actions {

    display: flex;

    gap: 10px;

    margin-top: 20px;

}

.btn-print,
.btn-download {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border: none;

    border-radius: 8px;

    padding: 9px 18px;

    color: #fff;

    font-size: 0.875rem;

    font-weight: 500;

    cursor: pointer;

}

.btn-print {

    background: $accent;

    &:hover {

        background: $accent-dark;

    }

}

.btn-download {

    background: $green;

    &:hover {

        background: $green-dark;

    }

    &:disabled {

        opacity: 0.7;

        cursor: not-allowed;

    }

}


// =====================================================
// RESPONSIVE
// =====================================================

@media (max-width: 992px) {

    .invoice-head {

        flex-direction: column;

    }

    .doc-meta {

        width: 100%;

        text-align: left;

    }

    .meta-table {

        margin-left: 0;

    }

    .info-grid {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 768px) {

    .invoice {

        padding: 22px 18px;

    }

    .invoice-head {

        padding-bottom: 18px;

    }

    .toolbar {

        align-items: flex-start;

    }

    .toolbar-actions {

        width: 100%;

        justify-content: flex-end;

        flex-wrap: wrap;

    }

    .info-grid {

        padding: 18px 0;

    }

    .invoice-table {

        min-width: 720px;

    }

    .totals-wrap {

        justify-content: stretch;

    }

    .totals-table {

        width: 100%;

    }

    .invoice-footer {

        align-items: flex-start;

        flex-direction: column;

    }

    .invoice-actions {

        flex-wrap: wrap;

    }

    .btn-print,
    .btn-download {

        flex: 1;

    }

}


@media (max-width: 576px) {

    .container {

        padding-left: 12px;

        padding-right: 12px;

    }

    .invoice {

        padding: 18px 14px;

    }

    .company-name {

        font-size: 1.05rem;

    }

    .doc-title {

        font-size: 1.1rem;

    }

    .info-row {

        flex-direction: column;

        gap: 2px;

        strong {

            text-align: left;

        }

    }

    .error-actions {

        flex-direction: column;

    }

    .error-actions > * {

        width: 100%;

        justify-content: center;

    }

    .invoice-actions {

        flex-direction: column;

    }

    .btn-print,
    .btn-download {

        width: 100%;

    }

    .toolbar-actions {

        justify-content: stretch;

        flex-direction: column;

    }

    .back-link {

        width: 100%;

        justify-content: center;

    }

}


// =====================================================
// PRINT
// =====================================================

@media print {

    body {

        background: #fff !important;

    }

    .no-print,
    .notice,
    .state-panel {

        display: none !important;

    }

    .container {

        max-width: none !important;

        padding: 0 !important;

        margin: 0 !important;

    }

    .invoice {

        border: none !important;

        box-shadow: none !important;

        border-radius: 0 !important;

        padding: 0 !important;

    }

    .invoice-head {

        padding: 20px 0 24px;

    }

    .info-grid {

        padding-left: 0;

        padding-right: 0;

    }

    .invoice-table {

        border: 1px solid #ccc !important;

    }

    .invoice-table th {

        background: #f5f5f5 !important;

        print-color-adjust: exact;

        -webkit-print-color-adjust: exact;

    }

    .qty-badge,
    .status-badge {

        print-color-adjust: exact;

        -webkit-print-color-adjust: exact;

    }

    .invoice-actions {

        display: none !important;

    }

}
</style>
