<!-- src/views/suppliers/SupplierCreate.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Create Supplier</h4>
                    <p class="text-muted small mb-0">Add a new supplier to your catalog.</p>
                </div>

                <router-link to="/admin/suppliers" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form @submit.prevent="createSupplier">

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
                            <button type="submit" class="btn btn-save-category" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ loading ? "Saving..." : "Save Supplier" }}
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
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useSupplierStore } from "@/stores/supplierStore";

const router = useRouter();
const supplierStore = useSupplierStore();

const loading = ref(false);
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

const createSupplier = async () => {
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
        loading.value = true;

        const payload = {
            name: form.name.trim(),
            phone: form.phone.trim() || null,
            email: form.email.trim() || null,
            address: form.address.trim() || null,
        };

        await supplierStore.createsupplier(payload);

        await router.push({
            path: "/admin/suppliers",
            query: { success: "Supplier created successfully." },
        });
    } catch (err) {
        console.error("Create Supplier Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
            errors.phone = validationErrors.phone?.[0] || "";
            errors.email = validationErrors.email?.[0] || "";
            errors.address = validationErrors.address?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to create supplier.";
    } finally {
        loading.value = false;
    }
};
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