<!-- src/views/suppliers/SupplierList.vue -->

<template>
    <AdminLayout>

        <div class="container py-4 supplier-page">

            <!-- Success alert -->
            <div v-if="successMessage" class="alert-success-flat d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div class="grow">
                    <strong>Success!</strong>
                    {{ successMessage }}
                </div>
                <button type="button" class="btn-close" aria-label="Close" @click="closeSuccessMessage"></button>
            </div>

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h4 class="mb-1 fw-semibold">Suppliers</h4>
                    <p class="text-muted small mb-0">Manage the suppliers available in your catalog.</p>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="stat-plain">
                        <strong>{{ suppliers.length }}</strong> total
                    </span>

                    <button type="button" class="btn btn-save-supplier" @click="addNewSupplier">
                        <i class="bi bi-plus-lg me-1"></i>
                        Add Supplier
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mb-0">Loading suppliers...</p>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="alert alert-danger border-0">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ error }}
            </div>

            <!-- Panel -->
            <div v-else>

                <!-- Toolbar -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">

                    <div class="search-field">
                        <i class="bi bi-search"></i>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by name, phone, or email"
                        />
                        <button
                            v-if="search"
                            type="button"
                            class="btn-clear"
                            @click="search = ''"
                        >
                            <i class="bi bi-x"></i>
                        </button>
                    </div>

                    <span class="text-muted small">
                        {{ filteredSuppliers.length }} of {{ suppliers.length }}
                    </span>

                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 clean-table">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="supplier in filteredSuppliers" :key="supplier.id">

                                <!-- Supplier -->
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="supplier-icon">
                                            <i class="bi bi-truck"></i>
                                        </div>
                                        <div>
                                            <router-link
                                                :to="`/admin/suppliers/${supplier.id}`"
                                                class="fw-semibold text-decoration-none supplier-name"
                                            >
                                                {{ supplier.name }}
                                            </router-link>
                                            <div class="text-muted small">
                                                #{{ supplier.id }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Phone -->
                                <td class="text-muted">
                                    {{ supplier.phone || "—" }}
                                </td>

                                <!-- Email -->
                                <td class="text-muted">
                                    {{ supplier.email || "—" }}
                                </td>

                                <!-- Address -->
                                <td class="text-muted">
                                    {{ supplier.address || "—" }}
                                </td>

                                <!-- Action -->
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">

                                        <router-link
                                            :to="`/admin/suppliers/${supplier.id}`"
                                            class="btn-icon"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </router-link>

                                        <router-link
                                            :to="`/admin/suppliers/${supplier.id}/edit`"
                                            class="btn-icon"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </router-link>

                                        <button
                                            type="button"
                                            class="btn-icon btn-icon-danger"
                                            title="Delete"
                                            :disabled="deletingId === supplier.id"
                                            @click="confirmDelete(supplier)"
                                        >
                                            <span
                                                v-if="deletingId === supplier.id"
                                                class="spinner-border spinner-border-sm"
                                            ></span>
                                            <i v-else class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>

                            <!-- Empty state -->
                            <tr v-if="filteredSuppliers.length === 0">
                                <td colspan="5">
                                    <div class="text-center py-5">
                                        <i
                                            :class="suppliers.length === 0 ? 'bi bi-truck' : 'bi bi-search'"
                                            class="text-muted"
                                            style="font-size: 2rem;"
                                        ></i>
                                        <h6 class="mt-3 mb-1">
                                            {{ suppliers.length === 0 ? "No suppliers yet" : "No suppliers found" }}
                                        </h6>
                                        <p class="text-muted small mb-3">
                                            {{
                                                suppliers.length === 0
                                                    ? 'Click "Add Supplier" to create one.'
                                                    : "Try a different search term."
                                            }}
                                        </p>
                                        <button
                                            v-if="suppliers.length > 0 && search"
                                            type="button"
                                            class="btn btn-outline-secondary btn-sm"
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
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { storeToRefs } from "pinia";
import { useRouter, useRoute } from "vue-router";
import { useSupplierStore } from "@/stores/supplierStore";
import AdminLayout from "@/layouts/AdminLayout.vue";

const router = useRouter();
const route = useRoute();

const supplierStore = useSupplierStore();
const { suppliers, loading, error } = storeToRefs(supplierStore);

const search = ref("");
const deletingId = ref(null);
const successMessage = ref("");
let successTimer = null;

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

const closeSuccessMessage = () => {
    successMessage.value = "";

    if (successTimer) {
        clearTimeout(successTimer);
        successTimer = null;
    }
};

const checkSuccessMessage = () => {
    const message = route.query.success;

    if (!message) {
        return;
    }

    showSuccess(String(message));

    router.replace({ query: {} });
};

const filteredSuppliers = computed(() => {
    const query = search.value.trim().toLowerCase();

    if (!query) {
        return suppliers.value;
    }

    return suppliers.value.filter((supplier) => {
        return (
            supplier.name?.toLowerCase().includes(query) ||
            supplier.phone?.toLowerCase().includes(query) ||
            supplier.email?.toLowerCase().includes(query)
        );
    });
});

const addNewSupplier = () => {
    router.push("/admin/suppliers/create");
};

const confirmDelete = async (supplier) => {
    const confirmed = window.confirm(`Are you sure you want to delete "${supplier.name}"?`);

    if (!confirmed) {
        return;
    }

    try {
        deletingId.value = supplier.id;

        await supplierStore.deleteSupplier(supplier.id);

        showSuccess(`"${supplier.name}" was deleted successfully.`);
    } catch (err) {
        console.error("Delete Supplier Error:", err.response?.data || err);
    } finally {
        deletingId.value = null;
    }
};

onMounted(async () => {
    try {
        await supplierStore.fetchSuppliers();
        checkSuccessMessage();
    } catch (err) {
        console.error("Fetch Suppliers Error:", err.response?.data || err);
    }
});

onBeforeUnmount(() => {
    if (successTimer) {
        clearTimeout(successTimer);
    }
});
</script>

<style lang="scss" scoped>
.supplier-page {
    max-width: 1100px;
}

/* Success alert */
.alert-success-flat {
    padding: 12px 16px;
    margin-bottom: 20px;
    border-radius: 10px;
    background-color: #f0fdf4;
    color: #166534;
    font-size: 0.875rem;
}

.alert-success-flat .btn-close {
    margin-left: auto;
    opacity: 0.6;
}

/* Stat */
.stat-plain {
    font-size: 0.85rem;
    color: #6c757d;

    strong {
        color: #212529;
        font-weight: 700;
    }
}

/* Primary button */
.btn {
    border-radius: 8px;
}

.btn-save-supplier {
    background-color: #6366f1;
    border-color: #6366f1;
    color: #ffffff;
    font-weight: 500;
    padding: 8px 16px;

    &:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    &:focus,
    &:active {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.2);
    }
}

/* Search */
.search-field {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    max-width: 320px;
    height: 40px;
    padding: 0 12px;
    border-radius: 8px;
    background-color: #f8f9fa;
}

.search-field i {
    color: #adb5bd;
    font-size: 0.85rem;
}

.search-field input {
    flex: 1;
    min-width: 0;
    height: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 0.875rem;
    color: #212529;
}

.search-field input::placeholder {
    color: #ced4da;
}

.btn-clear {
    border: none;
    background: transparent;
    color: #adb5bd;
    padding: 0 2px;
}

/* Table */
.clean-table {
    border-collapse: separate;
    border-spacing: 0;
}

.clean-table thead th {
    border: none;
    border-bottom: 1px solid #f1f3f5;
    padding: 10px 16px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #adb5bd;
    background: transparent;
}

.clean-table tbody td {
    border: none;
    border-bottom: 1px solid #f6f7f8;
    padding: 14px 16px;
    font-size: 0.875rem;
}

.clean-table tbody tr:last-child td {
    border-bottom: none;
}

.clean-table tbody tr:hover {
    background-color: #fafbfc;
}

/* Supplier cell */
.supplier-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #eef2ff;
    color: #4f46e5;
    border-radius: 10px;
    font-size: 0.95rem;
}

.supplier-name {
    color: #212529;
}

.supplier-name:hover {
    color: #4f46e5;
}

/* Icon buttons */
.btn-icon {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 7px;
    background: transparent;
    color: #adb5bd;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-icon:hover {
    background-color: #eef2ff;
    color: #4f46e5;
}

.btn-icon-danger:hover {
    background-color: #fef2f2;
    color: #dc2626;
}

.btn-icon:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }
}
</style>