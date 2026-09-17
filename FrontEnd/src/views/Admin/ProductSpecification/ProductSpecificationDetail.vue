<!-- src/views/productSpecifications/ProductSpecificationDetail.vue -->

<template>
    <AdminLayout>

        <div class="spec-detail-page">

            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div v-if="loading" class="loading-card">
                <div class="spinner"></div>
                <p>Loading specification...</p>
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
                 NOT FOUND
            ====================================================== -->

            <div
                v-else-if="!specification"
                class="empty-state standalone"
            >
                <i class="bi bi-inbox"></i>

                <h6>
                    Specification not found
                </h6>

                <p>
                    This product specification may have been removed.
                </p>

                <button
                    type="button"
                    class="btn-secondary"
                    @click="goBack"
                >
                    <i class="bi bi-arrow-left"></i>
                    Back to list
                </button>
            </div>


            <!-- =====================================================
                 MAIN CONTENT
            ====================================================== -->

            <div v-else>

                <!-- =================================================
                     HEADER
                ================================================== -->

                <div class="page-header">

                    <div class="header-left">
                        <div>
                            <h1 class="page-title">
                                Specification #{{ specification.id }}
                            </h1>

                            <p class="page-subtitle">
                                Details of this product specification
                            </p>
                        </div>

                    </div>
                     <button
                            type="button"
                            class="back-btn"
                            title="Back"
                            @click="goBack"
                        >
                            <i class="bi bi-arrow-left"></i>
                        </button>
                </div>


                <!-- =================================================
                     TOP SUMMARY
                ================================================== -->

                <div class="summary-grid">

                    <div class="summary-tile">

                        <div class="summary-icon summary-icon-success">
                            <i class="bi bi-currency-dollar"></i>
                        </div>

                        <div>
                            <p class="summary-label">
                                Price
                            </p>

                            <span class="summary-value">
                                ${{ formatPrice(specification.price) }}
                            </span>
                        </div>

                    </div>


                    <div class="summary-tile">

                        <div class="summary-icon summary-icon-primary">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <p class="summary-label">
                                Quantity
                            </p>

                            <span class="summary-value">
                                {{ specification.qty }}
                            </span>
                        </div>

                    </div>


                    <div class="summary-tile">

                        <div
                            class="summary-icon"
                            :class="stockIconClass"
                        >
                            <i :class="stockIcon"></i>
                        </div>

                        <div>
                            <p class="summary-label">
                                Stock Status
                            </p>

                            <span
                                class="status-badge"
                                :class="stockBadgeClass"
                            >
                                {{ stockLabel }}
                            </span>
                        </div>

                    </div>

                </div>


                <!-- =================================================
                     PANEL
                ================================================== -->

                <div class="panel">

                    <div class="panel-toolbar">

                        <div>
                            <h6 class="panel-title">
                                Component Details
                            </h6>

                            <span class="panel-subtitle">
                                Product, CPU, RAM and storage for this build
                            </span>
                        </div>

                    </div>


                    <div class="detail-grid">

                        <!-- PRODUCT -->

                        <div class="detail-row">

                            <div class="detail-icon">
                                <i class="bi bi-box"></i>
                            </div>

                            <div class="detail-meta">
                                <span class="detail-label">
                                    Product
                                </span>

                                <span class="detail-value">
                                    {{ specification.product?.name || `Product #${specification.product_id}` }}
                                </span>
                            </div>

                        </div>


                        <!-- CPU -->

                        <div class="detail-row">

                            <div class="detail-icon">
                                <i class="bi bi-cpu"></i>
                            </div>

                            <div class="detail-meta">
                                <span class="detail-label">
                                    CPU
                                </span>

                                <span class="detail-value">
                                    {{ specification.cpu?.name || "—" }}
                                </span>
                            </div>

                        </div>


                        <!-- RAM -->

                        <div class="detail-row">

                            <div class="detail-icon">
                                <i class="bi bi-memory"></i>
                            </div>

                            <div class="detail-meta">
                                <span class="detail-label">
                                    RAM
                                </span>

                                <span class="detail-value">
                                    {{ specification.ram?.name || "—" }}
                                </span>
                            </div>

                        </div>


                        <!-- STORAGE -->

                        <div class="detail-row">

                            <div class="detail-icon">
                                <i class="bi bi-device-ssd"></i>
                            </div>

                            <div class="detail-meta">
                                <span class="detail-label">
                                    Storage
                                </span>

                                <span class="detail-value">
                                    {{ specification.storage?.name || "—" }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     META PANEL
                ================================================== -->

                <div class="panel meta-panel">

                    <div class="panel-toolbar">
                        <div>
                            <h6 class="panel-title">
                                Record Info
                            </h6>
                        </div>
                    </div>

                    <div class="meta-grid">

                        <div class="meta-item">
                            <span class="meta-label">
                                Created
                            </span>
                            <span class="meta-value">
                                {{ formatDate(specification.created_at) }}
                            </span>
                        </div>

                        <div class="meta-item">
                            <span class="meta-label">
                                Last Updated
                            </span>
                            <span class="meta-value">
                                {{ formatDate(specification.updated_at) }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import { ref, computed, onMounted } from "vue";
import { storeToRefs } from "pinia";
import { useRouter, useRoute } from "vue-router";

import AdminLayout from "@/layouts/AdminLayout.vue";

import { useProductSpecificationStore }
    from "@/stores/ProductSpecificationStore";


/*
|--------------------------------------------------------------------------
| Router
|--------------------------------------------------------------------------
*/

const router = useRouter();

const route = useRoute();


/*
|--------------------------------------------------------------------------
| Store
|--------------------------------------------------------------------------
*/

const ProductSpecificationStore =
    useProductSpecificationStore();

const {
    loading,
    error,
} = storeToRefs(ProductSpecificationStore);


/*
|--------------------------------------------------------------------------
| Local State
|--------------------------------------------------------------------------
*/

const specification = ref(null);



/*
|--------------------------------------------------------------------------
| Stock Helpers
|--------------------------------------------------------------------------
*/

const stockLabel = computed(() => {

    const qty = Number(specification.value?.qty || 0);

    if (qty > 5) return "In Stock";

    if (qty <= 5) return "Low Stock";

    return "Out of Stock";

});


const stockBadgeClass = computed(() => {

    const qty = Number(specification.value?.qty || 0);

    if (qty > 5) return "status-badge-success";

    if (qty <= 5) return "status-badge-warning";

    return "status-badge-danger";

});


const stockIcon = computed(() => {

    const qty = Number(specification.value?.qty || 0);

    if (qty > 5) return "bi bi-check-circle";

    if (qty <= 5) return "bi bi-exclamation-circle";

    return "bi bi-x-circle";

});


const stockIconClass = computed(() => {

    const qty = Number(specification.value?.qty || 0);

    if (qty > 5) return "summary-icon-success";

    if (qty <= 5) return "summary-icon-warning";

    return "summary-icon-danger";

});


/*
|--------------------------------------------------------------------------
| Format Helpers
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


const formatDate = (date) => {

    if (!date) return "—";

    return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit"
    });

};


/*
|--------------------------------------------------------------------------
| Navigation
|--------------------------------------------------------------------------
*/

const goBack = () => {

    router.push("/admin/product-specifications");

};

/*
|--------------------------------------------------------------------------
| Load Specification
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    try {

        specification.value =
            await ProductSpecificationStore
                .getProductSpecification(route.params.id);

    } catch (err) {

        console.error(
            "Fetch Product Specification Error:",
            err
        );

    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.spec-detail-page {

    max-width: 1000px;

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
   HEADER
===================================================== */

.page-header {

    display: flex;

    flex-wrap: wrap;

    align-items: flex-start;

    justify-content: space-between;

    gap: 16px;

    margin-bottom: 24px;

}


.header-left {

    display: flex;

    align-items: flex-start;

    gap: 14px;

}


.back-btn {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 38px;

    height: 38px;

    min-width: 38px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #52525b;

    cursor: pointer;

    transition: all 0.15s ease;

}


.back-btn:hover {

    background: #fafafa;

    color: #18181b;

}


.page-title {

    margin: 0 0 4px;

    font-size: 22px;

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

    gap: 10px;

}


/* =====================================================
   BUTTONS
===================================================== */

.btn-outline {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 38px;

    padding: 0 16px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #18181b;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    transition: all 0.15s ease;

}


.btn-outline:hover {

    background: #fafafa;

    border-color: #d4d4d8;

}


.btn-danger {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 38px;

    padding: 0 16px;

    border: none;

    border-radius: 8px;

    background: #fef2f2;

    color: #dc2626;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    transition: background 0.15s ease;

}


.btn-danger:hover {

    background: #fee2e2;

}


.btn-danger:disabled {

    cursor: not-allowed;

    opacity: 0.6;

}


.btn-secondary {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 38px;

    padding: 0 16px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #18181b;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    margin-top: 10px;

}


.btn-secondary:hover {

    background: #fafafa;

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


.mini-spinner {

    width: 13px;

    height: 13px;

    border: 2px solid #fecaca;

    border-top-color: #dc2626;

    border-radius: 50%;

    animation: spin 0.6s linear infinite;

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

    margin-bottom: 20px;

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


.summary-icon-danger {

    background: #fef2f2;

    color: #dc2626;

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
   STATUS BADGE
===================================================== */

.status-badge {

    display: inline-flex;

    align-items: center;

    gap: 4px;

    padding: 4px 10px;

    border-radius: 999px;

    font-size: 12px;

    font-weight: 600;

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
   PANEL
===================================================== */

.panel {

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

    overflow: hidden;

    margin-bottom: 20px;

}


.panel-toolbar {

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


/* =====================================================
   DETAIL GRID
===================================================== */

.detail-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

}


.detail-row {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 18px 20px;

    border-bottom: 1px solid #f4f4f6;

    border-right: 1px solid #f4f4f6;

}


.detail-row:nth-child(2n) {

    border-right: none;

}


.detail-row:nth-last-child(-n+2) {

    border-bottom: none;

}


.detail-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 38px;

    height: 38px;

    min-width: 38px;

    border-radius: 50%;

    background: #f4f4f6;

    color: #71717a;

    font-size: 15px;

}


.detail-meta {

    display: flex;

    flex-direction: column;

    line-height: 1.4;

}


.detail-label {

    font-size: 11.5px;

    color: #a1a1aa;

}


.detail-value {

    font-size: 14px;

    font-weight: 600;

    color: #18181b;

}


/* =====================================================
   META PANEL
===================================================== */

.meta-panel {

    margin-bottom: 0;

}


.meta-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 0;

}


.meta-item {

    display: flex;

    flex-direction: column;

    gap: 3px;

    padding: 16px 20px;

}


.meta-item:first-child {

    border-right: 1px solid #f4f4f6;

}


.meta-label {

    font-size: 11.5px;

    color: #a1a1aa;

}


.meta-value {

    font-size: 13.5px;

    font-weight: 600;

    color: #18181b;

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

}


.empty-state.standalone {

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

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

    margin: 0;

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


    .detail-grid {

        grid-template-columns: 1fr;

    }


    .detail-row {

        border-right: none !important;

    }


    .detail-row:not(:last-child) {

        border-bottom: 1px solid #f4f4f6 !important;

    }


    .meta-grid {

        grid-template-columns: 1fr;

    }


    .meta-item:first-child {

        border-right: none;

        border-bottom: 1px solid #f4f4f6;

    }

}


@media (max-width: 640px) {

    .spec-detail-page {

        padding: 20px 16px 32px;

    }


    .header-actions {

        width: 100%;

    }


    .btn-outline,
    .btn-danger {

        flex: 1;

        justify-content: center;

    }

}

</style>