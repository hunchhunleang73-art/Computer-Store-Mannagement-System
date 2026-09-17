
<!-- src/views/purchases/PurchaseDetail.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- =====================================================
                 SUCCESS ALERT
            ====================================================== -->
            <transition name="fade">
                <div
                    v-if="successAlert.show"
                    class="notice notice-success mb-3"
                    role="alert"
                >
                    <i class="bi bi-check-circle"></i>

                    <div>
                        <strong>Status updated successfully</strong>

                        <div class="notice-detail">
                            {{ successAlert.message }}
                        </div>
                    </div>

                    <button
                        type="button"
                        class="alert-close"
                        @click="successAlert.show = false"
                        aria-label="Close"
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
                    Loading purchase…
                </p>
            </div>


            <!-- =====================================================
                 LOAD ERROR
            ====================================================== -->
            <div
                v-else-if="loadError"
                class="notice notice-error"
            >
                <i class="bi bi-exclamation-triangle"></i>

                <div>
                    <strong>
                        Couldn't load this purchase
                    </strong>

                    <div class="notice-detail">
                        {{ loadError }}
                    </div>
                </div>
            </div>


            <!-- =====================================================
                 NOT FOUND
            ====================================================== -->
            <div
                v-else-if="!purchase"
                class="state-panel"
            >
                <i class="bi bi-receipt"></i>

                <h6>
                    Purchase not found
                </h6>

                <p>
                    It may have been deleted, or the link is out of date.
                </p>

                <router-link
                    to="/admin/purchases"
                    class="btn-ghost"
                >
                    Back to purchases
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

                    <div class="status-control">

                        <select
                            class="status-select"
                            :class="statusClass(purchase.status)"
                            :value="purchase.status"
                            :disabled="updatingStatus"
                            @change="
                                handleStatusChange(
                                    $event.target.value
                                )
                            "
                        >

                            <option value="Pending">
                                Pending
                            </option>

                            <option value="Received">
                                Received
                            </option>

                            <option value="Cancelled">
                                Cancelled
                            </option>

                        </select>

                        <span
                            v-if="updatingStatus"
                            class="spinner-border spinner-border-sm status-spinner"
                        ></span>

                    </div>


                    <div class="toolbar-actions">

                        <!-- Back link -->
                        <router-link
                            to="/admin/purchases"
                            class="back-link no-print"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Purchases
                        </router-link>

                    </div>

                </div>


                <!-- =================================================
                     PURCHASE DOCUMENT
                ================================================== -->
                <div
                    ref="invoiceRef"
                    class="invoice"
                >

                    <!-- =================================================
                         LETTERHEAD
                    ================================================== -->
                    <div class="invoice-head">

                        <div class="company">

                            <h3 class="company-name">
                                {{ company.name }}
                            </h3>

                            <p class="company-line">
                                {{ company.address }}
                            </p>

                            <p class="company-line">
                                Phone: {{ company.phone }}
                            </p>

                            <p class="company-line">
                                Email: {{ company.email }}
                            </p>

                        </div>


                        <div class="doc-meta">

                            <h3 class="doc-title">
                                PURCHASE
                            </h3>

                            <table class="meta-table">

                                <tbody>

                                    <tr>

                                        <td class="meta-label">
                                            Purchase #:
                                        </td>

                                        <td class="meta-value">
                                            {{ purchase.purchase_no }}
                                        </td>

                                    </tr>


                                    <tr>

                                        <td class="meta-label">
                                            Date:
                                        </td>

                                        <td class="meta-value">
                                            {{ purchase.purchase_date || "—" }}
                                        </td>

                                    </tr>


                                    <tr>

                                        <td class="meta-label">
                                            Supplier:
                                        </td>

                                        <td class="meta-value">
                                            {{ purchase.supplier?.name || "—" }}
                                        </td>

                                    </tr>


                                    <tr
                                        v-if="
                                            purchase.supplier?.phone
                                        "
                                    >

                                        <td class="meta-label">
                                            Phone:
                                        </td>

                                        <td class="meta-value">
                                            {{ purchase.supplier.phone }}
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>


                    <!-- =================================================
                         ITEMS
                    ================================================== -->
                    <table class="invoice-table">

                        <thead>

                            <tr>

                                <th class="col-no">
                                    No.
                                </th>

                                <th>
                                    Product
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
                                v-for="
                                    (detail, index)
                                    in purchaseDetails
                                "
                                :key="detail.id"
                            >

                                <td class="col-no">
                                    {{ index + 1 }}
                                </td>


                                <td>

                                    <div class="item-name">
                                        {{
                                            detail
                                                .product_specification
                                                ?.product
                                                ?.name || "—"
                                        }}
                                    </div>


                                    <div
                                        v-if="specSummary(detail)"
                                        class="item-specs"
                                    >
                                        {{ specSummary(detail) }}
                                    </div>

                                </td>


                                <td class="text-end">
                                    {{
                                        formatCurrency(
                                            detail.price
                                        )
                                    }}
                                </td>


                                <td class="text-end">
                                    {{ detail.qty ?? "—" }}
                                </td>


                                <td class="text-end">
                                    {{
                                        formatCurrency(
                                            detail.subtotal
                                        )
                                    }}
                                </td>

                            </tr>


                            <tr
                                v-if="
                                    purchaseDetails.length === 0
                                "
                            >

                                <td colspan="5">

                                    <div class="empty-items">
                                        No items on this purchase.
                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>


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
                                                purchase.subtotal
                                            )
                                        }}
                                    </td>

                                </tr>


                                <tr>

                                    <td>
                                        Discount
                                    </td>

                                    <td class="text-end">
                                        {{
                                            formatCurrency(
                                                discountAmount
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
                                                purchase.total_amount
                                            )
                                        }}
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <!-- =================================================
                         FOOTNOTE
                    ================================================== -->
                    <p class="invoice-footnote">
                        Recorded
                        {{
                            purchase.user
                                ? `by ${purchase.user.name}`
                                : ""
                        }}
                    </p>


                    <!-- =================================================
                         ACTIONS
                    ================================================== -->
                    <div class="invoice-actions no-print">

                        <button
                            type="button"
                            class="btn-print"
                            @click="handlePrint"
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

    </AdminLayout>
</template>


<script setup>

import {
    ref,
    computed,
    onMounted,
    reactive
} from "vue";

import {
    useRouter,
    useRoute
} from "vue-router";

import {
    storeToRefs
} from "pinia";

import Swal from "sweetalert2";

import {
    usePurchaseStore
} from "@/stores/purchaseStore";

import AdminLayout from "@/layouts/AdminLayout.vue";


// =====================================================
// Router
// =====================================================

const router = useRouter();

const route = useRoute();


// =====================================================
// Purchase Store
// =====================================================

const purchaseStore =
    usePurchaseStore();

const {
    purchase: fetchedPurchase
} = storeToRefs(
    purchaseStore
);


// =====================================================
// Company Information
// =====================================================

const company = {

    name: "COMPUTER STORE",

    address:
        "123 Street, Phnom Penh, Cambodia",

    phone:
        "012 345 678",

    email:
        "info@computerstore.com",

};


// =====================================================
// Purchase ID
// =====================================================

const purchaseId = computed(
    () => route.params.id
);


// =====================================================
// Purchase
// =====================================================

const purchase = computed(() => {

    return fetchedPurchase.value;

});


// =====================================================
// Purchase Details
//
// Laravel API returns:
// purchase_details
//
// NOT:
// purchaseDetails
// =====================================================

const purchaseDetails = computed(() => {

    return (
        fetchedPurchase.value
            ?.purchase_details ?? []
    );

});


// =====================================================
// Discount Amount
// =====================================================

const discountAmount = computed(() => {

    if (!purchase.value) {

        return 0;

    }

    const subtotal =
        Number(
            purchase.value.subtotal
        ) || 0;

    const discountPercent =
        Number(
            purchase.value.discount
        ) || 0;

    return (
        subtotal *
        discountPercent /
        100
    );

});


// =====================================================
// States
// =====================================================

const loading =
    ref(true);

const loadError =
    ref("");

const deleting =
    ref(false);

const updatingStatus =
    ref(false);

const downloadingPdf =
    ref(false);

const invoiceRef =
    ref(null);


// =====================================================
// Success Alert
// =====================================================

const successAlert = reactive({

    show: false,

    message: ""

});


// =====================================================
// Format Currency
// =====================================================

const formatCurrency = (value) => {

    if (
        value === undefined ||
        value === null ||
        value === ""
    ) {

        return "—";

    }

    const amount =
        Number(value);

    if (
        Number.isNaN(amount)
    ) {

        return value;

    }

    return new Intl.NumberFormat(
        "en-US",
        {
            style: "currency",
            currency: "USD"
        }
    ).format(amount);

};


// =====================================================
// Product Specification Summary
//
// Laravel API returns:
// product_specification
//
// NOT:
// productSpecification
// =====================================================

const specSummary = (detail) => {

    const spec =
        detail?.product_specification;

    if (!spec) {

        return "";

    }

    return [

        spec.cpu?.name,

        spec.ram?.name,

        spec.storage?.name

    ]
        .filter(Boolean)
        .join(" · ");

};


// =====================================================
// Status Class
// =====================================================

const statusClass = (status) => {

    switch (status) {

        case "Received":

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
// Handle Status Change
//
// NO SWEETALERT CONFIRMATION
// Status updates immediately.
// =====================================================

const handleStatusChange = async (
    newStatus
) => {

    if (
        !purchase.value ||
        newStatus ===
            purchase.value.status
    ) {

        return;

    }


    // Hide previous success alert
    successAlert.show = false;


    try {

        updatingStatus.value =
            true;


        // Update purchase status
        await purchaseStore.updatePurchase(

            purchase.value.id,

            {
                status: newStatus
            }

        );


        // Update local status immediately
        purchase.value.status =
            newStatus;


        // Show inline success alert
        successAlert.message =
            `Purchase status changed to ${newStatus}.`;

        successAlert.show =
            true;


        // Scroll to top so alert is visible
        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });


    } catch (err) {

        console.error(
            "Update Purchase Status Error:",
            err.response?.data || err
        );


        // SweetAlert is only used for errors
        Swal.fire(

            "Error",

            purchaseStore.error ||
                "Couldn't update the status.",

            "error"

        );

    } finally {

        updatingStatus.value =
            false;

    }

};


// =====================================================
// Delete Purchase
// =====================================================

const confirmDelete = async () => {

    if (!purchase.value) {

        return;

    }


    const result =
        await Swal.fire({

            title:
                "Delete purchase?",

            text:
                "You won't be able to revert this.",

            icon: "warning",

            showCancelButton: true,

            confirmButtonText:
                "Delete",

            confirmButtonColor:
                "#c8393c"

        });


    if (!result.isConfirmed) {

        return;

    }


    try {

        deleting.value =
            true;


        // Save values BEFORE delete
        const purchaseIdToDelete =
            purchase.value.id;

        const purchaseNo =
            purchase.value.purchase_no;


        await purchaseStore.deletePurchase(
            purchaseIdToDelete
        );


        router.push({

            path:
                "/admin/purchases",

            query: {

                success:
                    `Purchase "${purchaseNo}" ` +
                    `was deleted successfully.`

            }

        });


    } catch (err) {

        console.error(
            "Delete Purchase Error:",
            err.response?.data || err
        );


        Swal.fire(

            "Error",

            purchaseStore.error ||
                "Couldn't delete this purchase.",

            "error"

        );

    } finally {

        deleting.value =
            false;

    }

};


// =====================================================
// Print
// =====================================================

const handlePrint = () => {

    window.print();

};


// =====================================================
// Download PDF
// =====================================================

const handleDownloadPdf = async () => {

    if (
        !invoiceRef.value ||
        !purchase.value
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
                        purchase.value.purchase_no ||
                        "purchase"
                    }.pdf`,

                margin: 10,

                html2canvas: {

                    scale: 2,

                    useCORS: true

                },

                jsPDF: {

                    unit: "mm",

                    format: "a4",

                    orientation: "portrait"

                }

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


        Swal.fire(

            "Error",

            "Couldn't generate the PDF. " +
                "Make sure the html2pdf.js package is installed.",

            "error"

        );


    } finally {

        downloadingPdf.value =
            false;

    }

};


// =====================================================
// Load Purchase
// =====================================================

onMounted(async () => {

    try {

        loading.value =
            true;

        loadError.value =
            "";

        await purchaseStore.getPurchase(
            purchaseId.value
        );


        // Debug
        console.log(
            "Purchase:",
            purchaseStore.purchase
        );


        console.log(
            "Purchase Details:",
            purchaseStore.purchase
                ?.purchase_details
        );


        console.log(
            "Product:",
            purchaseStore.purchase
                ?.purchase_details?.[0]
                ?.product_specification
                ?.product
        );


        console.log(
            "Product Name:",
            purchaseStore.purchase
                ?.purchase_details?.[0]
                ?.product_specification
                ?.product
                ?.name
        );


        console.log(
            "Subtotal:",
            purchaseStore.purchase
                ?.subtotal
        );


        console.log(
            "Discount:",
            purchaseStore.purchase
                ?.discount
        );


        console.log(
            "Total:",
            purchaseStore.purchase
                ?.total_amount
        );


    } catch (err) {

        console.error(
            "Fetch Purchase Error:",
            err.response?.data || err
        );


        loadError.value =
            purchaseStore.error ||
            "We couldn't load this purchase. Please try again.";


    } finally {

        loading.value =
            false;

    }

});

</script>


<style lang="scss" scoped>

// =====================================================
// Tokens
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
// Fade Transition
// =====================================================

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
        translateY(-5px);

}


// =====================================================
// Back Link
// =====================================================

.back-link {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    font-size: 0.8125rem;

    color: $muted;

    text-decoration: none;

    margin-bottom: 16px;


    &:hover {

        color: $ink;

    }

}


// =====================================================
// Toolbar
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

    gap: 8px;

}


// =====================================================
// State / Notices
// =====================================================

.state-panel {

    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;

    padding: 64px 24px;

    text-align: center;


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


.notice {

    display: flex;

    align-items: flex-start;

    gap: 10px;

    position: relative;

    border-radius: 8px;

    padding: 12px 42px 12px 14px;

    font-size: 0.875rem;

    border: 1px solid transparent;


    i {

        margin-top: 1px;

        font-size: 1rem;

        flex-shrink: 0;

    }

}


.notice-error {

    background: $danger-tint;

    border-color:
        rgba(200, 57, 60, 0.18);

    color: $danger;


    strong {

        color: $ink;

        display: block;

        font-size: 0.875rem;

    }

}


.notice-success {

    background: $success-tint;

    border-color:
        rgba(18, 128, 92, 0.18);

    color: $success;


    strong {

        color: $ink;

        display: block;

        font-size: 0.875rem;

    }

}


.notice-detail {

    color: $muted;

    font-size: 0.8125rem;

    margin-top: 2px;

}


.alert-close {

    position: absolute;

    top: 8px;

    right: 10px;

    width: 28px;

    height: 28px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border: none;

    border-radius: 6px;

    background: transparent;

    color: $muted;

    cursor: pointer;


    &:hover {

        background:
            rgba(0, 0, 0, 0.05);

        color: $ink;

    }

}


// =====================================================
// Status Control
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

    padding: 5px 28px 5px 12px;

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
// Buttons
// =====================================================

.btn-ghost {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: transparent;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 7px 14px;

    font-size: 0.8125rem;

    color: $ink;

    text-decoration: none;


    &:hover {

        border-color: $faint;

        background: $canvas;

    }

}


.btn-danger {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: transparent;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 7px 14px;

    font-size: 0.8125rem;

    color: $danger;


    &:hover {

        background: $danger-tint;

        border-color:
            rgba(200, 57, 60, 0.3);

    }


    &:disabled {

        opacity: 0.6;

    }

}


// =====================================================
// Invoice
// =====================================================

.invoice {

    background: $surface;

    border: 1px solid $border;

    border-radius: 12px;

    padding: 32px;

    box-shadow:
        0 1px 3px
        rgba(16, 24, 40, 0.06);

}


.invoice-head {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 24px;

    flex-wrap: wrap;

    padding-bottom: 24px;

}


.company-name {

    color: $accent;

    font-weight: 700;

    font-size: 1.25rem;

    margin: 0 0 8px;

    letter-spacing: 0.02em;

}


.company-line {

    color: $muted;

    font-size: 0.8125rem;

    margin: 0 0 2px;

}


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

        padding: 1px 0;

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
// Items Table
// =====================================================

.invoice-table {

    width: 100%;

    border-collapse: collapse;

    font-size: 0.875rem;

    border: 1px solid $border;


    thead th {

        background: $canvas;

        text-align: left;

        font-weight: 600;

        color: $ink;

        font-size: 0.8125rem;

        padding: 10px 14px;

        border: 1px solid $border;

    }


    tbody td {

        padding: 10px 14px;

        border: 1px solid $border;

        vertical-align: middle;

    }


    .text-end {

        text-align: right;

    }


    .col-no {

        width: 48px;

        text-align: center;

        color: $muted;

    }

}


.item-name {

    font-weight: 500;

    color: $ink;

}


.item-specs {

    color: $faint;

    font-size: 0.75rem;

    margin-top: 1px;

}


.empty-items {

    text-align: center;

    color: $muted;

    font-size: 0.8125rem;

    padding: 32px 0;

}


// =====================================================
// Totals
// =====================================================

.totals-wrap {

    display: flex;

    justify-content: flex-end;

    margin-top: -1px;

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

}


.grand-total-row {

    td {

        font-weight: 700;

        font-size: 0.9375rem;

        color: $accent;

    }

}


.invoice-footnote {

    text-align: center;

    color: $muted;

    font-size: 0.8125rem;

    margin: 24px 0 0;

}


// =====================================================
// Actions
// =====================================================

.invoice-actions {

    display: flex;

    gap: 10px;

    margin-top: 24px;

}


.btn-print {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: $accent;

    color: #fff;

    border: none;

    border-radius: 8px;

    padding: 9px 18px;

    font-size: 0.875rem;

    font-weight: 500;


    &:hover {

        background: $accent-dark;

    }

}


.btn-download {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: $green;

    color: #fff;

    border: none;

    border-radius: 8px;

    padding: 9px 18px;

    font-size: 0.875rem;

    font-weight: 500;


    &:hover {

        background: $green-dark;

    }


    &:disabled {

        opacity: 0.7;

    }

}


// =====================================================
// Responsive
// =====================================================

@media (max-width: 768px) {

    .invoice {

        padding: 20px;

    }


    .invoice-head {

        gap: 16px;

    }


    .doc-meta {

        text-align: left;

    }


    .meta-table {

        margin-left: 0;

    }


    .invoice-table {

        display: block;

        overflow-x: auto;

        white-space: nowrap;

    }


    .invoice-actions {

        flex-wrap: wrap;

    }


    .btn-print,
    .btn-download {

        flex: 1;

    }

}


// =====================================================
// Print
// =====================================================

@media print {

    .no-print {

        display: none !important;

    }


    .invoice {

        border: none;

        box-shadow: none;

        padding: 0;

    }

}

</style>
