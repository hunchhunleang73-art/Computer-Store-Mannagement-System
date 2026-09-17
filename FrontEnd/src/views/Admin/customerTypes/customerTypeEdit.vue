<!-- src/views/customer-types/CustomerTypeEdit.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Edit Customer Type</h4>
                    <p class="text-muted small mb-0">Update this customer type's information.</p>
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

                    <form @submit.prevent="updateCustomerType">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Customer Type Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.name }"
                                placeholder="Enter customer type name"
                            />
                            <div v-if="errors.name" class="invalid-feedback">
                                {{ errors.name }}
                            </div>
                        </div>

                        <!-- Discount -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Discount</label>
                            <div class="input-group">
                                <input
                                    v-model.number="form.discount"
                                    type="number"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.discount }"
                                    placeholder="0"
                                />
                                <span class="input-group-text">%</span>
                                <div v-if="errors.discount" class="invalid-feedback">
                                    {{ errors.discount }}
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Description</label>
                            <textarea
                                v-model="form.description"
                                class="form-control"
                                :class="{ 'is-invalid': errors.description }"
                                rows="4"
                                placeholder="Enter customer type description"
                            ></textarea>
                            <div v-if="errors.description" class="invalid-feedback">
                                {{ errors.description }}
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
                                {{ saving ? "Updating..." : "Update Customer Type" }}
                            </button>

                            <router-link to="/admin/customer-types" class="btn btn-outline-secondary">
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
import { useCustomerTypeStore } from "@/stores/CustomerTypeStore";

const route = useRoute();
const router = useRouter();
const customerTypeStore = useCustomerTypeStore();

const loading = ref(true);
const loadError = ref("");

const saving = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
    discount: "",
    description: "",
});

const form = reactive({
    name: "",
    discount: 0,
    description: "",
});

const updateCustomerType = async () => {
    errors.name = "";
    errors.discount = "";
    errors.description = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "Customer type name is required.";
        return;
    }

    if (form.discount === null || form.discount === "" || form.discount < 0 || form.discount > 100) {
        errors.discount = "Discount must be between 0 and 100.";
        return;
    }

    try {
        saving.value = true;

        const payload = {
            name: form.name.trim(),
            discount: form.discount,
            description: form.description.trim() || null,
        };

        await customerTypeStore.updateCustomerType(route.params.id, payload);

        await router.push({
            path: "/admin/customer-types",
            query: { success: "Customer type updated successfully." },
        });
    } catch (err) {
        console.error("Update Customer Type Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
            errors.discount = validationErrors.discount?.[0] || "";
            errors.description = validationErrors.description?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to update customer type.";
    } finally {
        saving.value = false;
    }
};

onMounted(async () => {
    try {
        loading.value = true;
        loadError.value = "";

        const customerType = await customerTypeStore.getCustomerType(route.params.id);

        const source = customerType || customerTypeStore.customerType;

        if (source) {
            form.name = source.name || "";
            form.discount = source.discount ?? 0;
            form.description = source.description || "";
        } else {
            loadError.value = "Customer type not found.";
        }
    } catch (err) {
        console.error("Load Customer Type Error:", err.response?.data || err);
        loadError.value = err.response?.data?.message || "Failed to load customer type.";
    } finally {
        loading.value = false;
    }
});
</script>

<style lang="scss" scoped>
.card {
    border-radius: 12px;
}

.form-control,
.input-group-text {
    border-radius: 6px;
}

.input-group .form-control {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group .input-group-text {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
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