<!-- src/views/brands/CreateBrand.vue -->

<template>
    <AdminLayout>

        <div class="page-bg">
            <div class="container py-4">

                <!-- Header -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-1 fw-semibold">Create Brand</h4>
                        <p class="text-muted small mb-0">Add a new brand to your catalog.</p>
                    </div>

                    <button type="button" class="btn btn-outline-secondary" @click="router.back()">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back
                    </button>
                </div>

                <!-- Form -->
                <div class="card border-0 shadow-sm" style="max-width: 700px;">
                    <div class="card-body p-4">

                        <div v-if="error" class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Error!</strong>
                            {{ error }}
                        </div>

                        <form @submit.prevent="submitForm">

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Brand Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.name }"
                                    placeholder="Enter brand name"
                                    :disabled="saving"
                                />
                                <div v-if="errors.name" class="invalid-feedback">
                                    {{ errors.name }}
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.description }"
                                    rows="4"
                                    placeholder="Enter brand description"
                                    :disabled="saving"
                                ></textarea>
                                <div v-if="errors.description" class="invalid-feedback">
                                    {{ errors.description }}
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <router-link
                                    to="/brands"
                                    class="btn btn-outline-secondary"
                                    :class="{ disabled: saving }"
                                >
                                    <i class="bi bi-x-lg me-1"></i>
                                    Cancel
                                </router-link>

                                <button type="submit" class="btn btn-create-brand" :disabled="saving">
                                    <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-check-lg me-1"></i>
                                    {{ saving ? "Creating..." : "Create Brand" }}
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </AdminLayout>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useBrandStore } from "@/stores/brandStore";

const router = useRouter();
const brandStore = useBrandStore();

const saving = ref(false);
const error = ref("");

const form = reactive({
    name: "",
    description: "",
});

const errors = reactive({
    name: "",
    description: "",
});

const clearErrors = () => {
    errors.name = "";
    errors.description = "";
    error.value = "";
};

const validateForm = () => {
    clearErrors();

    if (!form.name.trim()) {
        errors.name = "Brand name is required.";
        return false;
    }

    if (form.name.trim().length < 3) {
        errors.name = "Brand name must be at least 3 characters.";
        return false;
    }

    return true;
};

// Maps a failed request to a friendly message, same helper used in EditBrand.
const resolveErrorMessage = (err) => {
    const status = err.response?.status;

    if (status === 401) return "You are not authorized. Please login again.";
    if (status === 403) return "You do not have permission to create a brand.";
    if (status === 404) return "Brand API endpoint was not found.";
    if (status >= 500) return "Server error. Please check your Laravel backend.";

    return err.response?.data?.message || err.message || "Failed to create brand.";
};

const submitForm = async () => {
    if (!validateForm()) return;

    try {
        saving.value = true;

        const data = {
            name: form.name.trim(),
            description: form.description.trim() || null,
        };

        await brandStore.createBrand(data);

        await router.push({
            name: "BrandList",
            query: { success: "Brand created successfully." },
        });
    } catch (err) {
        console.error("Create Brand Error:", err.response?.data || err);

        if (err.response?.status === 422) {
            const validationErrors = err.response?.data?.errors || {};

            if (validationErrors.name) {
                errors.name = Array.isArray(validationErrors.name)
                    ? validationErrors.name[0]
                    : validationErrors.name;
            }

            if (validationErrors.description) {
                errors.description = Array.isArray(validationErrors.description)
                    ? validationErrors.description[0]
                    : validationErrors.description;
            }

            error.value = err.response?.data?.message || "Please check the form.";
            return;
        }

        error.value = resolveErrorMessage(err);
    } finally {
        saving.value = false;
    }
};
</script>

<style lang="scss" scoped>
.page-bg {
    min-height: 100%;
    background-color: #f8f9fc;
}

.card {
    border-radius: 12px;
}

.form-control {
    border-radius: 7px;
}

.btn {
    border-radius: 6px;
}

.alert-danger {
    border: none;
    border-left: 4px solid #dc3545;
    border-radius: 8px;
}

.is-invalid {
    border-color: #dc3545;
}

.disabled {
    pointer-events: none;
    opacity: 0.65;
}

.btn-create-brand {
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
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: #ffffff !important;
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