<!-- src/views/customers/CustomerDetail.vue -->

<template>
   <user-layout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Customer Detail</h4>
                    <p class="text-muted small mb-0">View customer information and details.</p>
                </div>

                <router-link to="/admin/customers" class="btn btn-outline-secondary">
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
                    <p class="text-muted mb-0">Loading customer...</p>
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
            <div v-else-if="!customer" class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-person-x text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 mb-2">Customer Not Found</h5>
                    <p class="text-muted mb-4">The customer you are looking for does not exist.</p>
                    <router-link to="/admin/customers" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Customers
                    </router-link>
                </div>
            </div>

            <!-- Detail -->
            <div v-else class="card border-0 shadow-sm">

                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="customer-icon me-3">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 fw-semibold">{{ customer.name }}</h5>
                            <span class="text-muted small">Customer #{{ customer.id }}</span>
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
                                    Customer ID
                                </div>
                                <div class="detail-value">{{ customer.id }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-tag me-2"></i>
                                    Customer Name
                                </div>
                                <div class="detail-value">{{ customer.name }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-gender-ambiguous me-2"></i>
                                    Gender
                                </div>
                                <div class="detail-value">{{ customer.gender || "—" }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-people me-2"></i>
                                    Customer Type ID
                                </div>
                                <div class="detail-value">{{ customer.customer_type_id ?? "—" }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-telephone me-2"></i>
                                    Phone
                                </div>
                                <div class="detail-value">{{ customer.phone || "—" }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-envelope me-2"></i>
                                    Email
                                </div>
                                <div class="detail-value">{{ customer.email || "—" }}</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="detail-box">
                                <div class="detail-label mb-2">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    Address
                                </div>
                                <div v-if="customer.address" class="description-text">
                                    {{ customer.address }}
                                </div>
                                <div v-else class="text-muted fst-italic">
                                    No address available.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Record info -->
                    <div v-if="customer.created_at || customer.updated_at" class="mt-4 pt-4 border-top">
                        <h6 class="fw-semibold mb-3">Record Information</h6>

                        <div class="row g-4">
                            <div v-if="customer.created_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Created At
                                    </div>
                                    <div class="detail-value">{{ formatDate(customer.created_at) }}</div>
                                </div>
                            </div>

                            <div v-if="customer.updated_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-check me-2"></i>
                                        Updated At
                                    </div>
                                    <div class="detail-value">{{ formatDate(customer.updated_at) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white border-top p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Customer ID: <span class="fw-semibold">{{ customer.id }}</span>
                        </div>

                       
                    </div>
                </div>

            </div>

        </div>

    </user-layout>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useCustomerStore } from "@/stores/customerStore";
import UserLayout from "@/layouts/UserLayout.vue";

const route = useRoute();
const router = useRouter();
const customerStore = useCustomerStore();

const { customer, loading, error } = storeToRefs(customerStore);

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
    const confirmed = window.confirm(`Delete "${customer.value.name}"? This can't be undone.`);
    if (!confirmed) return;

    try {
        deleting.value = true;
        await customerStore.deleteCustomer(customer.value.id);
        router.push({
            path: "/admin/customers",
            query: { success: "Customer deleted successfully." },
        });
    } catch (err) {
        console.error("Delete Customer Error:", err.response?.data || err);
    } finally {
        deleting.value = false;
    }
};

onMounted(() => {
    customerStore.getCustomeer(route.params.id);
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

.customer-icon {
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