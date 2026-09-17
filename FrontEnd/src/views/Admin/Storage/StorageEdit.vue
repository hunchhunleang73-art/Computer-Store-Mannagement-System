<!-- src/views/storages/StorageEdit.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Edit Storage</h4>
                    <p class="text-muted small mb-0">Update this storage option's information.</p>
                </div>

                <router-link to="/admin/storages" class="btn btn-outline-secondary">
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
                    <p class="text-muted mb-0">Loading storage...</p>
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

                    <form @submit.prevent="updateStorage">

                        <!-- Name -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Storage Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.name }"
                                placeholder="Enter storage name"
                            />
                            <div v-if="errors.name" class="invalid-feedback">
                                {{ errors.name }}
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
                                {{ saving ? "Updating..." : "Update Storage" }}
                            </button>

                            <router-link to="/admin/storages" class="btn btn-outline-secondary">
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
import { useStorageStore } from "@/stores/StorageStore";

const route = useRoute();
const router = useRouter();
const storageStore = useStorageStore();

const loading = ref(true);
const loadError = ref("");

const saving = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
});

const form = reactive({
    name: "",
});

const updateStorage = async () => {
    errors.name = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "Storage name is required.";
        return;
    }

    try {
        saving.value = true;

        const payload = {
            name: form.name.trim(),
        };

        await storageStore.updateStorage(route.params.id, payload);

        await router.push({
            path: "/admin/storages",
            query: { success: "Storage updated successfully." },
        });
    } catch (err) {
        console.error("Update Storage Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to update storage.";
    } finally {
        saving.value = false;
    }
};

onMounted(async () => {
    try {
        loading.value = true;
        loadError.value = "";

        const storage = await storageStore.getStorage(route.params.id);

        const source = storage || storageStore.storage;

        if (source) {
            form.name = source.name || "";
        } else {
            loadError.value = "Storage not found.";
        }
    } catch (err) {
        console.error("Load Storage Error:", err.response?.data || err);
        loadError.value = err.response?.data?.message || "Failed to load storage.";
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