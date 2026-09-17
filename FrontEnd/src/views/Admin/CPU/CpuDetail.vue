<!-- src/views/cpus/CpuDetail.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">CPU Detail</h4>
                    <p class="text-muted small mb-0">View CPU information and details.</p>
                </div>

                <router-link to="/admin/cpus" class="btn btn-outline-secondary">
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
                    <p class="text-muted mb-0">Loading CPU...</p>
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
            <div v-else-if="!cpu" class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-cpu text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 mb-2">CPU Not Found</h5>
                    <p class="text-muted mb-4">The CPU you are looking for does not exist.</p>
                    <router-link to="/admin/cpus" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to CPUs
                    </router-link>
                </div>
            </div>

            <!-- Detail -->
            <div v-else class="card border-0 shadow-sm">

                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="cpu-icon me-3">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 fw-semibold">{{ cpu.name }}</h5>
                            <span class="text-muted small">CPU #{{ cpu.id }}</span>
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
                                    CPU ID
                                </div>
                                <div class="detail-value">{{ cpu.id }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box">
                                <div class="detail-label">
                                    <i class="bi bi-tag me-2"></i>
                                    CPU Name
                                </div>
                                <div class="detail-value">{{ cpu.name }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Record info -->
                    <div v-if="cpu.created_at || cpu.updated_at" class="mt-4 pt-4 border-top">
                        <h6 class="fw-semibold mb-3">Record Information</h6>

                        <div class="row g-4">
                            <div v-if="cpu.created_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Created At
                                    </div>
                                    <div class="detail-value">{{ formatDate(cpu.created_at) }}</div>
                                </div>
                            </div>

                            <div v-if="cpu.updated_at" class="col-md-6">
                                <div class="detail-box">
                                    <div class="detail-label">
                                        <i class="bi bi-calendar-check me-2"></i>
                                        Updated At
                                    </div>
                                    <div class="detail-value">{{ formatDate(cpu.updated_at) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white border-top p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            CPU ID: <span class="fw-semibold">{{ cpu.id }}</span>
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
import { useCpuStore } from "@/stores/CpuStore";

const route = useRoute();
const router = useRouter();
const cpuStore = useCpuStore();

const { cpu, loading, error } = storeToRefs(cpuStore);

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
    const confirmed = window.confirm(`Delete "${cpu.value.name}"? This can't be undone.`);
    if (!confirmed) return;

    try {
        deleting.value = true;
        await cpuStore.deleteCpu(cpu.value.id);
        router.push({
            path: "/admin/cpus",
            query: { success: "CPU deleted successfully." },
        });
    } catch (err) {
        console.error("Delete Cpu Error:", err.response?.data || err);
    } finally {
        deleting.value = false;
    }
};

onMounted(() => {
    cpuStore.getCpu(route.params.id);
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

.cpu-icon {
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