
<!-- src/views/purchases/PurchaseList.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- =====================================================
                 SUCCESS ALERT
            ====================================================== -->
            <transition name="fade">
                <div
                    v-if="successAlert.show"
                    class="notice"
                    :class="successAlert.type === 'error'
                        ? 'notice-error'
                        : 'notice-success'"
                    role="alert"
                >
                    <i
                        class="bi"
                        :class="successAlert.type === 'error'
                            ? 'bi-exclamation-triangle'
                            : 'bi-check-circle'"
                    ></i>

                    <div class="notice-content">
                        <strong>
                            {{ successAlert.title }}
                        </strong>

                        <div class="notice-detail">
                            {{ successAlert.message }}
                        </div>
                    </div>

                    <button
                        type="button"
                        class="alert-close"
                        aria-label="Close"
                        @click="successAlert.show = false"
                    >
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </transition>


            <!-- =====================================================
                 STORE ERROR
            ====================================================== -->
            <div
                v-if="purchaseStore.error && !successAlert.show"
                class="notice notice-error"
                role="alert"
            >
                <i class="bi bi-exclamation-triangle"></i>

                <div class="notice-content">
                    <strong>
                        Couldn't load purchases
                    </strong>

                    <div class="notice-detail">
                        {{ purchaseStore.error }}
                    </div>
                </div>
            </div>


            <!-- =====================================================
                 HEADER
            ====================================================== -->
            <div class="page-header">

                <div>
                    <h4 class="page-title">
                        Purchases
                    </h4>

                    <p class="page-subtitle">
                        Manage your purchase orders
                    </p>
                </div>

                <router-link
                    to="/admin/purchases/create"
                    class="btn-primary"
                >
                    <i class="bi bi-plus-lg"></i>
                    Add purchase
                </router-link>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->
            <div
                v-if="purchaseStore.loading"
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
                    Loading purchases…
                </p>
            </div>


            <!-- =====================================================
                 PANEL
            ====================================================== -->
            <div v-else class="panel">

                <!-- =================================================
                     TOOLBAR
                ================================================== -->
                <div class="toolbar">

                    <div class="search-field">

                        <i class="bi bi-search"></i>

                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by purchase no."
                        />

                        <button
                            v-if="search"
                            type="button"
                            class="search-clear"
                            aria-label="Clear search"
                            @click="search = ''"
                        >
                            <i class="bi bi-x"></i>
                        </button>

                    </div>


                    <div class="toolbar-meta">

                        <span class="count-pill">
                            {{ purchaseStore.purchases.length }}
                            total
                        </span>

                        <span
                            v-if="search"
                            class="result-count"
                        >
                            {{ filteredPurchases.length }}
                            match{{ filteredPurchases.length === 1 ? "" : "es" }}
                        </span>

                    </div>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->
                <div class="table-wrap">

                    <table class="purchase-table">

                        <thead>
                            <tr>

                                <th>
                                    Purchase No
                                </th>

                                <th>
                                    Supplier
                                </th>

                                <th>
                                    Date
                                </th>

                                <th class="text-end">
                                    Subtotal
                                </th>

                                <th class="text-end">
                                    Discount
                                </th>

                                <th class="text-end">
                                    Total
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="col-action">
                                    Actions
                                </th>

                            </tr>
                        </thead>


                        <tbody>

                            <tr
                                v-for="purchase in filteredPurchases"
                                :key="purchase.id"
                            >

                                <!-- Purchase No -->
                                <td>
                                    <router-link
                                        :to="`/admin/purchases/${purchase.id}`"
                                        class="purchase-no"
                                    >
                                        {{ purchase.purchase_no }}
                                    </router-link>
                                </td>


                                <!-- Supplier -->
                                <td class="cell-muted">
                                    {{ purchase.supplier?.name || "—" }}
                                </td>


                                <!-- Date -->
                                <td class="cell-muted">
                                    {{ purchase.purchase_date || "—" }}
                                </td>


                                <!-- Subtotal -->
                                <td class="text-end cell-muted">
                                    {{ formatCurrency(purchase.subtotal) }}
                                </td>


                                <!-- Discount -->
                                <td class="text-end cell-muted">
                                    {{ purchase.discount || 0 }}%
                                </td>


                                <!-- Total -->
                                <td class="text-end">
                                    {{ formatCurrency(purchase.total_amount) }}
                                </td>


                                <!-- Status -->
                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(purchase.status)"
                                    >
                                        {{ purchase.status }}
                                    </span>
                                </td>


                                <!-- Actions -->
                                <td class="col-action">

                                    <div class="row-actions">

                                        <!-- View -->
                                        <router-link
                                            :to="`/admin/purchases/${purchase.id}`"
                                            class="icon-btn"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </router-link>


                                        <!-- Edit -->
                                        <router-link
                                            :to="`/admin/purchases/${purchase.id}/edit`"
                                            class="icon-btn"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </router-link>


                                        <!-- Delete -->
                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            :disabled="deletingId === purchase.id"
                                            @click="deletePurchase(purchase)"
                                        >
                                            <span
                                                v-if="deletingId === purchase.id"
                                                class="spinner-border spinner-border-sm"
                                            ></span>

                                            <i
                                                v-else
                                                class="bi bi-trash"
                                            ></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <!-- =================================================
                                 EMPTY STATE
                            ================================================== -->
                            <tr
                                v-if="filteredPurchases.length === 0"
                            >

                                <td colspan="8">

                                    <div class="empty-state">

                                        <i
                                            :class="
                                                purchaseStore.purchases.length === 0
                                                    ? 'bi bi-receipt'
                                                    : 'bi bi-search'
                                            "
                                        ></i>

                                        <h6>
                                            {{
                                                purchaseStore.purchases.length === 0
                                                    ? "No purchases yet"
                                                    : "No matches found"
                                            }}
                                        </h6>

                                        <p>
                                            {{
                                                purchaseStore.purchases.length === 0
                                                    ? "Add your first purchase to get started."
                                                    : "Try a different search term."
                                            }}
                                        </p>


                                        <router-link
                                            v-if="purchaseStore.purchases.length === 0"
                                            to="/admin/purchases/create"
                                            class="btn-primary btn-sm"
                                        >
                                            <i class="bi bi-plus-lg"></i>
                                            Add purchase
                                        </router-link>


                                        <button
                                            v-else-if="search"
                                            type="button"
                                            class="btn-ghost"
                                            @click="search = ''"
                                        >
                                            Clear search
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import {
    computed,
    onMounted,
    reactive,
    ref
} from "vue";

import {
    usePurchaseStore
} from "@/stores/purchaseStore";

import AdminLayout from "@/layouts/AdminLayout.vue";


/* =====================================================
   PURCHASE STORE
===================================================== */

const purchaseStore = usePurchaseStore();


/* =====================================================
   SEARCH
===================================================== */

const search = ref("");


/* =====================================================
   DELETE STATE
===================================================== */

const deletingId = ref(null);


/* =====================================================
   SUCCESS / ERROR ALERT
===================================================== */

const successAlert = reactive({

    show: false,

    type: "success",

    title: "",

    message: ""

});


/* =====================================================
   ALERT TIMER
===================================================== */

let alertTimer = null;


/* =====================================================
   SHOW SUCCESS ALERT
===================================================== */

const showSuccess = (
    title,
    message
) => {

    if (alertTimer) {
        clearTimeout(alertTimer);
    }

    successAlert.type = "success";

    successAlert.title = title;

    successAlert.message = message;

    successAlert.show = true;


    alertTimer = setTimeout(() => {

        successAlert.show = false;

    }, 4000);

};


/* =====================================================
   SHOW ERROR ALERT
===================================================== */

const showError = (
    title,
    message
) => {

    if (alertTimer) {
        clearTimeout(alertTimer);
    }

    successAlert.type = "error";

    successAlert.title = title;

    successAlert.message = message;

    successAlert.show = true;


    alertTimer = setTimeout(() => {

        successAlert.show = false;

    }, 5000);

};


/* =====================================================
   LOAD PURCHASES
===================================================== */

onMounted(() => {

    purchaseStore.fetchPurchases();

});


/* =====================================================
   FILTERED PURCHASES
===================================================== */

const filteredPurchases = computed(() => {

    const query =
        search.value
            .trim()
            .toLowerCase();


    if (!query) {

        return purchaseStore.purchases;

    }


    return purchaseStore.purchases.filter(
        (purchase) =>
            purchase.purchase_no
                ?.toLowerCase()
                .includes(query)
    );

});


/* =====================================================
   FORMAT CURRENCY
===================================================== */

const formatCurrency = (
    value
) => {

    if (
        value === undefined ||
        value === null ||
        value === ""
    ) {

        return "—";

    }


    const amount = Number(value);


    if (Number.isNaN(amount)) {

        return value;

    }


    return new Intl.NumberFormat(
        undefined,
        {
            style: "currency",
            currency: "USD"
        }
    ).format(amount);

};


/* =====================================================
   DELETE PURCHASE
===================================================== */

const deletePurchase = async (
    purchase
) => {

    /*
     * Confirm using the actual purchase number.
     */
    const purchaseNo =
        purchase.purchase_no || `#${purchase.id}`;


    const confirmed =
        window.confirm(
            `Are you sure you want to delete "${purchaseNo}"?\n\nThis action cannot be undone.`
        );


    /*
     * Stop immediately when user clicks Cancel.
     */
    if (!confirmed) {

        return;

    }


    try {

        deletingId.value =
            purchase.id;


        /*
         * Delete from store.
         */
        await purchaseStore.deletePurchase(
            purchase.id
        );


        /*
         * Show success message.
         */
        showSuccess(
            "Purchase deleted successfully",
            `"${purchaseNo}" has been removed successfully.`
        );


    } catch (err) {

        console.error(
            "Delete Purchase Error:",
            err.response?.data || err
        );


        /*
         * Show error message.
         */
        showError(
            "Delete failed",
            purchaseStore.error ||
            err.response?.data?.message ||
            "Couldn't delete this purchase."
        );


    } finally {

        deletingId.value =
            null;

    }

};


/* =====================================================
   STATUS CLASS
===================================================== */

const statusClass = (
    status
) => {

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

</script>


<style lang="scss" scoped>

/* =====================================================
   Tokens
===================================================== */

$ink: #1c1d21;
$muted: #6b7076;
$faint: #9aa0a6;
$border: #e6e7eb;
$surface: #ffffff;
$canvas: #f7f7f8;

$accent: #4f46e5;
$accent-dark: #4338ca;
$accent-tint: #eef0fd;

$success: #12805c;
$success-tint: #e9f7f1;

$warning: #a3660b;
$warning-tint: #fbf1e2;

$danger: #c8393c;
$danger-tint: #fbeceb;


/* =====================================================
   Page Header
===================================================== */

.page-header {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 16px;

    flex-wrap: wrap;

    margin-bottom: 24px;

}


.page-title {

    font-size: 1.25rem;

    font-weight: 600;

    color: $ink;

    margin: 0 0 2px;

}


.page-subtitle {

    font-size: 0.875rem;

    color: $muted;

    margin: 0;

}


/* =====================================================
   Buttons
===================================================== */

.btn-primary {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: $accent;

    color: #fff;

    border: 1px solid $accent;

    border-radius: 8px;

    padding: 8px 14px;

    font-size: 0.875rem;

    font-weight: 500;

    text-decoration: none;

    line-height: 1.3;

    transition:
        background-color 0.15s ease;


    &:hover {

        background: $accent-dark;

        border-color: $accent-dark;

        color: #fff;

    }


    &.btn-sm {

        padding: 6px 12px;

        font-size: 0.8125rem;

    }

}


.btn-ghost {

    background: transparent;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 6px 14px;

    font-size: 0.8125rem;

    color: $muted;

    cursor: pointer;


    &:hover {

        border-color: $faint;

        color: $ink;

    }

}


/* =====================================================
   Success / Error Alerts
===================================================== */

.notice {

    display: flex;

    align-items: flex-start;

    gap: 10px;

    position: relative;

    border-radius: 8px;

    padding: 12px 42px 12px 14px;

    font-size: 0.875rem;

    margin-bottom: 20px;

    border: 1px solid transparent;


    > i {

        margin-top: 1px;

        font-size: 1rem;

        flex-shrink: 0;

    }

}


.notice-content {

    flex: 1;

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


/* =====================================================
   Fade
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
        translateY(-5px);

}


/* =====================================================
   State Panel
===================================================== */

.state-panel {

    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;

    padding: 64px 24px;

    text-align: center;

}


.state-text {

    color: $muted;

    font-size: 0.875rem;

    margin: 0;

}


/* =====================================================
   Panel
===================================================== */

.panel {

    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;

    overflow: hidden;

}


/* =====================================================
   Toolbar
===================================================== */

.toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    flex-wrap: wrap;

    padding: 14px 18px;

    border-bottom: 1px solid $border;

}


.search-field {

    display: flex;

    align-items: center;

    gap: 8px;

    max-width: 320px;

    width: 100%;

    background: $canvas;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 7px 10px;


    i {

        color: $faint;

        font-size: 0.9rem;

    }


    input {

        border: none;

        background: transparent;

        outline: none;

        font-size: 0.875rem;

        color: $ink;

        width: 100%;


        &::placeholder {

            color: $faint;

        }

    }

}


.search-clear {

    background: none;

    border: none;

    color: $faint;

    padding: 0;

    line-height: 1;

    cursor: pointer;


    &:hover {

        color: $ink;

    }

}


.toolbar-meta {

    display: flex;

    align-items: center;

    gap: 10px;

    font-size: 0.8125rem;

}


.count-pill {

    background: $accent-tint;

    color: $accent-dark;

    font-weight: 600;

    padding: 4px 10px;

    border-radius: 100px;

    font-size: 0.75rem;

}


.result-count {

    color: $muted;

}


/* =====================================================
   Table
===================================================== */

.table-wrap {

    overflow-x: auto;

}


.purchase-table {

    width: 100%;

    border-collapse: collapse;

    font-size: 0.875rem;


    thead th {

        text-align: left;

        font-weight: 500;

        color: $muted;

        font-size: 0.75rem;

        padding: 10px 18px;

        border-bottom: 1px solid $border;

        white-space: nowrap;

    }


    tbody td {

        padding: 10px 18px;

        border-bottom: 1px solid $border;

        vertical-align: middle;

        white-space: nowrap;

    }


    tbody tr:last-child td {

        border-bottom: none;

    }


    tbody tr:hover {

        background: $canvas;

    }


    tbody tr:hover .col-action {

        background: $canvas;

    }


    .text-end {

        text-align: right;

    }


    .col-action {

        width: 1%;

        white-space: nowrap;

        position: sticky;

        right: 0;

        z-index: 1;

        background: $surface;

        box-shadow:
            -6px 0 8px -6px
            rgba(0, 0, 0, 0.08);

    }

}


/* =====================================================
   Purchase No
===================================================== */

.purchase-no {

    font-weight: 500;

    color: $ink;

    text-decoration: none;


    &:hover {

        color: $accent;

    }

}


.cell-muted {

    color: $muted;

}


/* =====================================================
   Status
===================================================== */

.status-badge {

    display: inline-flex;

    align-items: center;

    padding: 3px 10px;

    border-radius: 100px;

    font-size: 0.75rem;

    font-weight: 600;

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


/* =====================================================
   Row Actions
===================================================== */

.row-actions {

    display: flex;

    align-items: center;

    gap: 2px;

}


.icon-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    width: 30px;

    height: 30px;

    border: none;

    background: transparent;

    border-radius: 6px;

    color: $muted;

    text-decoration: none;

    font-size: 0.9rem;

    cursor: pointer;


    &:hover {

        background: $canvas;

        color: $ink;

    }


    &:disabled {

        opacity: 0.5;

        cursor: default;

    }

}


.icon-btn-danger:hover {

    background: $danger-tint;

    color: $danger;

}


/* =====================================================
   Empty State
===================================================== */

.empty-state {

    text-align: center;

    padding: 56px 24px;

    white-space: normal;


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


/* =====================================================
   Responsive
===================================================== */

@media (max-width: 768px) {

    .container {

        padding-left: 15px;

        padding-right: 15px;

    }

}

</style>
