```vue
<!-- src/views/productSpecifications/ProductSpecificationList.vue -->

<template>
    <AdminLayout>

        <div class="specs-page">

            <!-- =====================================================
                 SUCCESS ALERT
            ====================================================== -->

            <div
                v-if="successMessage"
                class="alert-success"
                role="alert"
            >
                <i class="bi bi-check-circle-fill me-2"></i>

                <strong>Success!</strong>

                {{ successMessage }}

                <button
                    type="button"
                    class="btn-close"
                    aria-label="Close"
                    @click="closeSuccessMessage"
                ></button>
            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div v-if="loading" class="loading-card">

                <div class="spinner"></div>

                <p>Loading specifications...</p>

            </div>


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-else-if="error"
                class="error-banner"
            >
                <i class="bi bi-exclamation-triangle"></i>

                {{ error }}
            </div>


            <!-- =====================================================
                 MAIN CONTENT
            ====================================================== -->

            <div v-else>

                <!-- =================================================
                     HEADER
                ================================================== -->

                <div class="page-header">

                    <div>

                        <h1 class="page-title">
                            Product Specifications
                        </h1>

                        <p class="page-subtitle">
                            Manage product CPU, RAM, storage, price and quantity
                        </p>

                    </div>


                    <div class="header-actions">

                        <div class="stat-pill">

                            <span class="stat-value">
                                {{ productSpecifications.length }}
                            </span>

                            <span class="stat-label">
                                total
                            </span>

                        </div>


                        <button
                            type="button"
                            class="btn-primary"
                            @click="addSpecification"
                        >
                            <i class="bi bi-plus-lg"></i>
                            Add Specification
                        </button>

                    </div>

                </div>


                <!-- =================================================
                     SUMMARY TILES
                ================================================== -->

                <div class="summary-grid">

                    <!-- Total Specifications -->

                    <div class="summary-tile">

                        <div class="summary-icon summary-icon-primary">
                            <i class="bi bi-cpu"></i>
                        </div>

                        <div>

                            <p class="summary-label">
                                Total Specifications
                            </p>

                            <span class="summary-value">
                                {{ productSpecifications.length }}
                            </span>

                        </div>

                    </div>


                    <!-- Total Quantity -->

                    <div class="summary-tile">

                        <div class="summary-icon summary-icon-success">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>

                            <p class="summary-label">
                                Total Quantity
                            </p>

                            <span class="summary-value">
                                {{ totalQuantity }}
                            </span>

                        </div>

                    </div>


                    <!-- Low Stock -->

                    <div class="summary-tile">

                        <div class="summary-icon summary-icon-warning">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>

                        <div>

                            <p class="summary-label">
                                Low / Out of Stock
                            </p>

                            <span class="summary-value">
                                {{ lowStockCount }}
                            </span>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     PANEL
                ================================================== -->

                <div class="panel">

                    <!-- Toolbar -->

                    <div class="panel-toolbar">

                        <div>

                            <h6 class="panel-title">
                                Specification List
                            </h6>

                            <span class="panel-subtitle">
                                All product specifications
                            </span>

                        </div>

                        <span class="result-count">

                            {{ productSpecifications.length }}

                            {{
                                productSpecifications.length === 1
                                    ? "record"
                                    : "records"
                            }}

                        </span>

                    </div>


                    <!-- Table -->

                    <table class="specs-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Product
                                </th>

                                <th>
                                    CPU
                                </th>

                                <th>
                                    RAM
                                </th>

                                <th>
                                    Storage
                                </th>

                                <th class="col-end">
                                    Price
                                </th>

                                <th class="col-end">
                                    Qty
                                </th>

                                <th class="col-center">
                                    Status
                                </th>

                                <th class="col-action">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr
                                v-for="(item, index) in productSpecifications"
                                :key="item.id"
                            >

                                <!-- # -->

                                <td class="text-muted">

                                    {{ index + 1 }}

                                </td>


                                <!-- PRODUCT -->

                                <td>

                                    <span class="type-badge type-badge-primary">

                                        {{
                                            item.product?.name ||
                                            `Product #${item.product_id}`
                                        }}

                                    </span>

                                </td>


                                <!-- CPU -->

                                <td>

                                    <div class="component-cell">

                                        <div class="component-icon">

                                            <i class="bi bi-cpu"></i>

                                        </div>

                                        <span>

                                            {{
                                                item.cpu?.name || "—"
                                            }}

                                        </span>

                                    </div>

                                </td>


                                <!-- RAM -->

                                <td>

                                    <div class="component-cell">

                                        <div class="component-icon">

                                            <i class="bi bi-memory"></i>

                                        </div>

                                        <span>

                                            {{
                                                item.ram?.name || "—"
                                            }}

                                        </span>

                                    </div>

                                </td>


                                <!-- STORAGE -->

                                <td>

                                    <div class="component-cell">

                                        <div class="component-icon">

                                            <i class="bi bi-device-ssd"></i>

                                        </div>

                                        <span>

                                            {{
                                                item.storage?.name || "—"
                                            }}

                                        </span>

                                    </div>

                                </td>


                                <!-- PRICE -->

                                <td class="col-end">

                                    <span class="price-value">

                                        ${{ formatPrice(item.price) }}

                                    </span>

                                </td>


                                <!-- QTY -->

                                <td class="col-end">

                                    <span class="qty-value">

                                        {{ item.qty }}

                                    </span>

                                </td>


                                <!-- =================================================
                                     STATUS
                                ================================================== -->

                                <td class="col-center">

                                    <!--
                                        QTY = 0
                                        OUT OF STOCK
                                    -->

                                    <span
                                        v-if="Number(item.qty || 0) === 0"
                                        class="status-badge status-badge-danger"
                                    >

                                        <i class="bi bi-x-circle"></i>

                                        Out of Stock

                                    </span>


                                    <!--
                                        QTY = 1 - 5
                                        LOW STOCK
                                    -->

                                    <span
                                        v-else-if="Number(item.qty || 0) <= 5"
                                        class="status-badge status-badge-warning"
                                    >

                                        <i class="bi bi-exclamation-circle"></i>

                                        Low Stock

                                    </span>


                                    <!--
                                        QTY >= 6
                                        IN STOCK
                                    -->

                                    <span
                                        v-else
                                        class="status-badge status-badge-success"
                                    >

                                        <i class="bi bi-check-circle"></i>

                                        In Stock

                                    </span>

                                </td>


                                <!-- ACTIONS -->

                                <td class="col-action">

                                    <div class="action-group">

                                        <!-- VIEW -->

                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="View"
                                            @click="viewSpecification(item.id)"
                                        >

                                            <i class="bi bi-eye"></i>

                                        </button>


                                        <!-- EDIT -->

                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="Edit"
                                            @click="editSpecification(item.id)"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </button>


                                        <!-- DELETE -->

                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            @click="deleteSpecification(item.id)"
                                        >

                                            <i class="bi bi-trash"></i>
                                        
                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <!-- =================================================
                                 EMPTY STATE
                            ================================================== -->

                            <tr
                                v-if="productSpecifications.length === 0"
                            >

                                <td colspan="9">

                                    <div class="empty-state">

                                        <i class="bi bi-inbox"></i>

                                        <h6>
                                            No product specifications
                                        </h6>

                                        <p>
                                            There are no product specifications available.
                                        </p>

                                        <button
                                            type="button"
                                            class="btn-primary"
                                            @click="addSpecification"
                                        >

                                            <i class="bi bi-plus-lg"></i>

                                            Add Specification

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
    onBeforeUnmount,
    ref
} from "vue";

import {
    storeToRefs
} from "pinia";

import {
    useRouter,
    useRoute
} from "vue-router";

import AdminLayout from "@/layouts/AdminLayout.vue";

import {
    useProductSpecificationStore
} from "@/stores/ProductSpecificationStore";


/*
|--------------------------------------------------------------------------
| Store
|--------------------------------------------------------------------------
*/

const ProductSpecificationStore =
    useProductSpecificationStore();


/*
|--------------------------------------------------------------------------
| Store Refs
|--------------------------------------------------------------------------
*/

const {
    productSpecifications,
    loading,
    error,
} = storeToRefs(ProductSpecificationStore);


/*
|--------------------------------------------------------------------------
| Router
|--------------------------------------------------------------------------
*/

const router = useRouter();

const route = useRoute();


/*
|--------------------------------------------------------------------------
| Success Message State
|--------------------------------------------------------------------------
*/

const successMessage = ref("");

let successTimer = null;


/*
|--------------------------------------------------------------------------
| Total Quantity
|--------------------------------------------------------------------------
*/

const totalQuantity = computed(() => {

    return productSpecifications.value.reduce(
        (total, item) => {

            return total + Number(item.qty || 0);

        },
        0
    );

});


/*
|--------------------------------------------------------------------------
| Low Stock Count
|--------------------------------------------------------------------------
|
| 0     = Out of Stock
| 1 - 5 = Low Stock
| 6+    = In Stock
|
| Since the summary says "Low / Out of Stock",
| quantities from 0 through 5 are counted.
|--------------------------------------------------------------------------
*/

const lowStockCount = computed(() => {

    return productSpecifications.value.filter(
        item => Number(item.qty || 0) <= 5
    ).length;

});


/*
|--------------------------------------------------------------------------
| Format Price
|--------------------------------------------------------------------------
*/

const formatPrice = (price) => {

    return Number(price || 0).toLocaleString(
        "en-US",
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }
    );

};


/*
|--------------------------------------------------------------------------
| Show Success Message
|--------------------------------------------------------------------------
*/

const showSuccess = (message) => {

    successMessage.value = message;


    if (successTimer) {

        clearTimeout(successTimer);

    }


    successTimer = setTimeout(() => {

        successMessage.value = "";

        successTimer = null;

    }, 4000);

};


/*
|--------------------------------------------------------------------------
| Close Success Message
|--------------------------------------------------------------------------
*/

const closeSuccessMessage = () => {

    successMessage.value = "";


    if (successTimer) {

        clearTimeout(successTimer);

        successTimer = null;

    }

};


/*
|--------------------------------------------------------------------------
| Check Success Message
| From redirect query
|--------------------------------------------------------------------------
*/

const checkSuccessMessage = () => {

    const message = route.query.success;


    if (!message) {

        return;

    }


    showSuccess(String(message));


    router.replace({
        query: {}
    });

};


/*
|--------------------------------------------------------------------------
| Add Specification
|--------------------------------------------------------------------------
*/

const addSpecification = () => {

    router.push(
        "/admin/product-specifications/create"
    );

};


/*
|--------------------------------------------------------------------------
| View Specification
|--------------------------------------------------------------------------
*/

const viewSpecification = (id) => {

    router.push(
        `/admin/product-specifications/${id}`
    );

};


/*
|--------------------------------------------------------------------------
| Edit Specification
|--------------------------------------------------------------------------
*/

const editSpecification = (id) => {

    router.push(
        `/admin/product-specifications/${id}/edit`
    );

};


/*
|--------------------------------------------------------------------------
| Delete Specification
|--------------------------------------------------------------------------
*/

const deleteSpecification = async (id) => {

    const confirmed = window.confirm(
        "Are you sure you want to delete this product specification?"
    );


    if (!confirmed) {

        return;

    }


    try {

        await ProductSpecificationStore
            .deleteProductSpecification(id);

        showSuccess(
            "Product specification was deleted successfully."
        );

    } catch (err) {

        console.error(
            "Delete Product Specification Error:",
            err
        );

    }

};


/*
|--------------------------------------------------------------------------
| Fetch Data
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    await ProductSpecificationStore
        .fetchProductSpecifications();

    checkSuccessMessage();

});


/*
|--------------------------------------------------------------------------
| Cleanup
|--------------------------------------------------------------------------
*/

onBeforeUnmount(() => {

    if (successTimer) {

        clearTimeout(successTimer);

    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.specs-page {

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
   SUCCESS ALERT
===================================================== */

.alert-success {

    display: flex;

    align-items: center;

    gap: 4px;

    margin-bottom: 20px;

    padding: 13px 16px;

    border: none;

    border-left: 4px solid #198754;

    border-radius: 8px;

    background: #f0fdf4;

    color: #166534;

    font-size: 14px;

}


.alert-success .btn-close {

    margin-left: auto;

    border: none;

    background: transparent;

    opacity: 0.6;

    cursor: pointer;

}


/* =====================================================
   HEADER
===================================================== */

.page-header {

    display: flex;

    flex-wrap: wrap;

    align-items: flex-end;

    justify-content: space-between;

    gap: 16px;

    margin-bottom: 24px;

}


.page-title {

    margin: 0 0 4px;

    font-size: 24px;

    font-weight: 700;

    letter-spacing: -0.4px;

    color: #18181b;

}


.page-subtitle {

    margin: 0;

    font-size: 13.5px;

    color: #8b8fa8;

}


.header-actions {

    display: flex;

    align-items: center;

    gap: 12px;

}


/* =====================================================
   TOTAL STAT
===================================================== */

.stat-pill {

    display: flex;

    align-items: baseline;

    gap: 5px;

    padding: 8px 14px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

}


.stat-value {

    font-size: 15px;

    font-weight: 700;

    color: #18181b;

}


.stat-label {

    font-size: 12px;

    color: #a1a1aa;

}


/* =====================================================
   PRIMARY BUTTON
===================================================== */

.btn-primary {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 38px;

    padding: 0 16px;

    border: none;

    border-radius: 8px;

    background: #4f46e5;

    color: #ffffff;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    transition: background 0.15s ease;

}


.btn-primary:hover {

    background: #4338ca;

}


/* =====================================================
   LOADING
===================================================== */

.loading-card {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 14px;

    padding: 64px 20px;

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

    color: #a1a1aa;

    font-size: 13.5px;

}


.spinner {

    width: 28px;

    height: 28px;

    border: 3px solid #e4e4e7;

    border-top-color: #4f46e5;

    border-radius: 50%;

    animation: spin 0.7s linear infinite;

}


@keyframes spin {

    to {

        transform: rotate(360deg);

    }

}


/* =====================================================
   ERROR
===================================================== */

.error-banner {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 13px 16px;

    border-radius: 10px;

    background: #fef2f2;

    color: #dc2626;

    font-size: 13.5px;

}


/* =====================================================
   SUMMARY TILES
===================================================== */

.summary-grid {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 14px;

    margin-bottom: 24px;

}


.summary-tile {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 16px;

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

}


.summary-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 44px;

    height: 44px;

    min-width: 44px;

    border-radius: 10px;

    font-size: 17px;

}


.summary-icon-primary {

    background: #eef2ff;

    color: #4f46e5;

}


.summary-icon-success {

    background: #f0fdf4;

    color: #16a34a;

}


.summary-icon-warning {

    background: #fffbeb;

    color: #d97706;

}


.summary-label {

    margin: 0 0 2px;

    font-size: 12px;

    color: #a1a1aa;

}


.summary-value {

    font-size: 18px;

    font-weight: 700;

    color: #18181b;

}


/* =====================================================
   PANEL
===================================================== */

.panel {

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

    overflow: hidden;

}


/* =====================================================
   TOOLBAR
===================================================== */

.panel-toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    padding: 16px 20px;

    border-bottom: 1px solid #f0f0f3;

}


.panel-title {

    margin: 0;

    font-size: 14px;

    font-weight: 700;

    color: #18181b;

}


.panel-subtitle {

    font-size: 12px;

    color: #a1a1aa;

}


.result-count {

    flex-shrink: 0;

    font-size: 12.5px;

    color: #a1a1aa;

}


/* =====================================================
   TABLE
===================================================== */

.specs-table {

    width: 100%;

    border-collapse: collapse;

}


.specs-table thead th {

    padding: 10px 20px;

    text-align: left;

    font-size: 11px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 0.5px;

    color: #a1a1aa;

    background: #fafafa;

    border-bottom: 1px solid #f0f0f3;

    white-space: nowrap;

}


.specs-table tbody td {

    padding: 14px 20px;

    border-bottom: 1px solid #f4f4f6;

    font-size: 13.5px;

    vertical-align: middle;

}


.specs-table tbody tr:last-child td {

    border-bottom: none;

}


.specs-table tbody tr:hover {

    background: #fafafa;

}


.text-muted {

    color: #71717a;

}


.col-end {

    text-align: right;

}


.col-center {

    text-align: center;

}


/* =====================================================
   PRODUCT BADGE
===================================================== */

.type-badge {

    display: inline-block;

    padding: 3px 10px;

    border-radius: 999px;

    font-size: 11.5px;

    font-weight: 600;

}


.type-badge-primary {

    background: #eef2ff;

    color: #4f46e5;

}


/* =====================================================
   COMPONENT CELL
===================================================== */

.component-cell {

    display: flex;

    align-items: center;

    gap: 9px;

}


.component-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 30px;

    height: 30px;

    min-width: 30px;

    border-radius: 50%;

    background: #f4f4f6;

    color: #71717a;

    font-size: 13px;

}


/* =====================================================
   PRICE / QTY
===================================================== */

.price-value {

    font-weight: 600;

    color: #16a34a;

}


.qty-value {

    font-weight: 600;

    color: #18181b;

}


/* =====================================================
   STATUS BADGE
===================================================== */

.status-badge {

    display: inline-flex;

    align-items: center;

    gap: 4px;

    padding: 4px 10px;

    border-radius: 999px;

    font-size: 11px;

    font-weight: 600;

    white-space: nowrap;

}


.status-badge-success {

    background: #f0fdf4;

    color: #16a34a;

}


.status-badge-warning {

    background: #fffbeb;

    color: #d97706;

}


.status-badge-danger {

    background: #fef2f2;

    color: #dc2626;

}


/* =====================================================
   ACTIONS
===================================================== */

.col-action {

    width: 1%;

    white-space: nowrap;

}


.action-group {

    display: flex;

    gap: 4px;

}


.icon-btn {

    width: 30px;

    height: 30px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border: none;

    border-radius: 7px;

    background: transparent;

    color: #a1a1aa;

    cursor: pointer;

    transition: all 0.15s ease;

}


.icon-btn:hover {

    background: #eef2ff;

    color: #4f46e5;

}


.icon-btn-danger:hover {

    background: #fef2f2;

    color: #dc2626;

}


/* =====================================================
   EMPTY STATE
===================================================== */

.empty-state {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 4px;

    padding: 48px 20px;

    text-align: center;

    white-space: normal;

}


.empty-state i {

    font-size: 26px;

    color: #d4d4d8;

    margin-bottom: 6px;

}


.empty-state h6 {

    margin: 0;

    font-size: 14px;

    font-weight: 700;

    color: #52525b;

}


.empty-state p {

    margin: 0 0 12px;

    font-size: 12.5px;

    color: #a1a1aa;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 900px) {

    .summary-grid {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 640px) {

    .specs-page {

        padding: 20px 16px 32px;

    }


    .page-header {

        align-items: flex-start;

    }


    .header-actions {

        width: 100%;

        justify-content: space-between;

    }

}

</style>