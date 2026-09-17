<!-- src/views/customer-types/CustomerTypeDetail.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Customer Type Detail</h4>
                    <p class="text-muted small mb-0">View customer type information and details.</p>
                </div>

                <router-link to="/admin/customer-types" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="card border-0 shadow-sm">
                <div class="card-body py-5 text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mb-0">Loading customer type...</p>
                </div>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="alert alert-danger border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                    <div>
                        <strong>Error!</strong>
                        <div class="small">{{ error }}</div>
                    </div>
                </div>
            </div>

            <!-- Not found -->
            <div v-else-if="!customerType" class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 mb-2">Customer Type Not Found</h5>
                    <p class="text-muted mb-4">The customer type you are looking for does not exist.</p>
                    <router-link to="/admin/customer-types" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Customer Types
                    </router-link>
                </div>
            </div>

            <!-- Detail -->
            <div v-else class="card border-0 shadow-sm">

                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="customer-type-icon me-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 fw-semibold">{{ customerType.name }}</h5>
                            <span class="text-muted small">Customer Type #{{ customerType.id }}</span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">

                    <h6 class="fw-semibold mb-3">Basic Information</h6>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-hash me-2"></i>
                                    Customer Type ID
                                </div>
                                <div class="detail-value">{{ customerType.id }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-tag me-2"></i>
                                    Customer Type Name
                                </div>
                                <div class="detail-value">{{ customerType.name }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-percent me-2"></i>
                                    Discount
                                </div>
                                <div class="detail-value">{{ customerType.discount }}%</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="detail-box">
                                <div class="detail-label mb-2">
                                    <i class="bi bi-card-text me-2"></i>
                                    Description
                                </div>
                                <div v-if="customerType.description" class="description-text">
                                    {{ customerType.description }}
                                </div>
                                <div v-else class="text-muted fst-italic">
                                    No description available.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Record info -->
                    <div v-if="customerType.created_at || customerType.updated_at" class="mt-4 pt-4 border-top">
                        <h6 class="fw-semibold mb-3">Record Information</h6>

                        <div class="row g-4">
                            <div v-if="customerType.created_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Created At
                                    </div>
                                    <div class="detail-value">{{ formatDate(customerType.created_at) }}</div>
                                </div>
                            </div>

                            <div v-if="customerType.updated_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-check me-2"></i>
                                        Updated At
                                    </div>
                                    <div class="detail-value">{{ formatDate(customerType.updated_at) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white border-top p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Customer Type ID: <span class="fw-semibold">{{ customerType.id }}</span>
                        </div>

                       
                    </div>
                </div>

            </div>

        </div>

    </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useCustomerTypeStore } from "@/stores/CustomerTypeStore";

const route = useRoute();
const router = useRouter();
const customerTypeStore = useCustomerTypeStore();

const { customerType, loading, error } = storeToRefs(customerTypeStore);

const deleting = ref(false);

const formatDate = (date) => {
    if (!date) return "-";

    try {
        return new Date(date).toLocaleString("en-US", {
            year: "numeric",
            month: "short",
            day: "2-digit",
            hour: "2-digit",
            minute: "2-digit",
        });
    } catch {
        return date;
    }
};

const confirmDelete = async () => {
    const confirmed = window.confirm(`Delete "${customerType.value.name}"? This can't be undone.`);
    if (!confirmed) return;

    try {
        deleting.value = true;
        await customerTypeStore.deleteCustomerType(customerType.value.id);
        router.push({
            path: "/admin/customer-types",
            query: { success: "Customer type deleted successfully." },
        });
    } catch (err) {
        console.error("Delete Customer Type Error:", err.response?.data || err);
    } finally {
        deleting.value = false;
    }
};

onMounted(() => {
    
    customerTypeStore.getCustomerType(route.params.id);
});
</script>

<style scoped>
.card {
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-radius: 12px 12px 0 0;
}

.customer-type-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #e7f1ff;
    color: #0d6efd;
    border-radius: 10px;
    font-size: 1.4rem;
}

.detail-box {
    padding: 16px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    min-height: 82px;
}

.detail-label {
    color: #6c757d;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 6px;
}

.detail-value {
    color: #212529;
    font-size: 1rem;
    font-weight: 500;
}

.description-text {
    color: #495057;
    line-height: 1.6;
    white-space: pre-line;
}

.btn {
    border-radius: 6px;
}

@media (max-width: 768px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }

    .card-footer .d-flex {
        flex-direction: column;
        align-items: stretch !important;
        gap: 12px;
    }
}
</style>