<!-- src/views/categories/CategoryEdit.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Edit Category</h4>
                    <p class="text-muted small mb-0">Update this category's details.</p>
                </div>

                <router-link to="/admin/categories" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <!-- Initial load state -->
                    <div v-if="fetching" class="d-flex align-items-center justify-content-center py-5">
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        Loading category...
                    </div>

                    <div v-else-if="fetchError" class="alert alert-danger py-2 mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ fetchError }}
                    </div>

                    <form v-else @submit.prevent="updateCategory">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Category Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.name }"
                                placeholder="Enter category name"
                            />
                            <div v-if="errors.name" class="invalid-feedback">
                                {{ errors.name }}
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
                                placeholder="Enter category description"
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
                            <button type="submit" class="btn btn-save-category" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ loading ? "Saving..." : "Update Category" }}
                            </button>

                            <router-link to="/admin/categories" class="btn btn-outline-secondary">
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
import { onMounted, reactive, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useCategoryStore } from "@/stores/categoryStore";

const route = useRoute();
const router = useRouter();
const categoryStore = useCategoryStore();

const categoryId = route.params.id;

const fetching = ref(true);
const fetchError = ref("");

const loading = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
    description: "",
});

const form = reactive({
    name: "",
    description: "",
});

const loadCategory = async () => {
    fetching.value = true;
    fetchError.value = "";

    try {
        // NOTE: adjust the method name below to match whatever categoryStore
        // actually exposes for fetching a single category (e.g. fetchCategory,
        // getCategoryById, showCategory, etc).
        const category = await categoryStore.getCategory(categoryId);

        form.name = category?.name ?? "";
        form.description = category?.description ?? "";
    } catch (err) {
        console.error("Fetch Category Error:", err.response?.data || err);
        fetchError.value = err.response?.data?.message || "Failed to load category.";
    } finally {
        fetching.value = false;
    }
};

const updateCategory = async () => {
    errors.name = "";
    errors.description = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "Category name is required.";
        return;
    }

    try {
        loading.value = true;

        const payload = {
            name: form.name.trim(),
            description: form.description.trim() || null,
        };

        // NOTE: adjust the method name below to match whatever categoryStore
        // actually exposes for updating a category (e.g. updateCategory(id, payload)).
        await categoryStore.updateCategory(categoryId, payload);

        await router.push({
            path: "/admin/categories",
            query: { success: "Category updated successfully." },
        });
    } catch (err) {
        console.error("Update Category Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
            errors.description = validationErrors.description?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to update category.";
    } finally {
        loading.value = false;
    }
};

onMounted(loadCategory);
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