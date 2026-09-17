<!-- src/views/suppliers/SupplierEdit.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Edit Supplier</h4>
                    <p class="text-muted small mb-0">Update this supplier's information.</p>
                </div>

                <router-link to="/admin/suppliers" class="btn btn-outline-secondary">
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
                    <p class="text-muted mb-0">Loading supplier...</p>
                </div>
            </div>

            <!-- Error -->
            <div v-else-if="loadError" class="alert alert-danger border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                    <div>
                        <strong>Error!</strong>
                        <div class="small">{{ loadError }}</div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div v-else class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form @submit.prevent="updateSupplier">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Supplier Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.name }"
                                placeholder="Enter supplier name"
                            />
                            <div v-if="errors.name" class="invalid-feedback">
                                {{ errors.name }}
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Phone</label>
                            <input
                                v-model="form.phone"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.phone }"
                                placeholder="Enter phone number"
                            />
                            <div v-if="errors.phone" class="invalid-feedback">
                                {{ errors.phone }}
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input
                                v-model="form.email"
                                type="email"
                                class="form-control"
                                :class="{ 'is-invalid': errors.email }"
                                placeholder="Enter email address"
                            />
                            <div v-if="errors.email" class="invalid-feedback">
                                {{ errors.email }}
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Address</label>
                            <textarea
                                v-model="form.address"
                                class="form-control"
                                :class="{ 'is-invalid': errors.address }"
                                rows="4"
                                placeholder="Enter supplier address"
                            ></textarea>
                            <div v-if="errors.address" class="invalid-feedback">
                                {{ errors.address }}
                            </div>
                        </div>

                        <div v-if="submitError" class="alert alert-danger py-2 mb-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ submitError }}
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save-category" :disabled="saving">
                                <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ saving ? "Updating..." : "Update Supplier" }}
                            </button>

                            <router-link to="/admin/suppliers" class="btn btn-outline-secondary">
                                Cancel
                            </router-link>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </AdminLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useSupplierStore } from "@/stores/supplierStore";

const route = useRoute();
const router = useRouter();
const supplierStore = useSupplierStore();

const loading = ref(true);
const loadError = ref("");

const saving = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
    phone: "",
    email: "",
    address: "",
});

const form = reactive({
    name: "",
    phone: "",
    email: "",
    address: "",
});

const updateSupplier = async () => {
    errors.name = "";
    errors.phone = "";
    errors.email = "";
    errors.address = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "Supplier name is required.";
        return;
    }

    try {
        saving.value = true;

        const payload = {
            name: form.name.trim(),
            phone: form.phone.trim() || null,
            email: form.email.trim() || null,
            address: form.address.trim() || null,
        };

        await supplierStore.updateSupplier(route.params.id, payload);

        await router.push({
            path: "/admin/suppliers",
            query: { success: "Supplier updated successfully." },
        });
    } catch (err) {
        console.error("Update Supplier Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
            errors.phone = validationErrors.phone?.[0] || "";
            errors.email = validationErrors.email?.[0] || "";
            errors.address = validationErrors.address?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to update supplier.";
    } finally {
        saving.value = false;
    }
};

onMounted(async () => {
    try {
        loading.value = true;
        loadError.value = "";

        const supplier = await supplierStore.getsupplier(route.params.id);

        const source = supplier || supplierStore.supplier;

        if (source) {
            form.name = source.name || "";
            form.phone = source.phone || "";
            form.email = source.email || "";
            form.address = source.address || "";
        } else {
            loadError.value = "Supplier not found.";
        }
    } catch (err) {
        console.error("Load Supplier Error:", err.response?.data || err);
        loadError.value = err.response?.data?.message || "Failed to load supplier.";
    } finally {
        loading.value = false;
    }
});
</script>

<style lang="scss" scoped>
.card {
    border-radius: 12px;
}

.form-control {
    border-radius: 6px;
}

.btn {
    border-radius: 6px;
}

.btn-save-category {
    background-color: #6366f1;
    border-color: #6366f1;
    color: #ffffff;
    font-weight: 500;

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
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    &:disabled {
        background-color: #a5b4fc;
        border-color: #a5b4fc;
        color: #ffffff;
        opacity: 0.75;
    }
}
</style>