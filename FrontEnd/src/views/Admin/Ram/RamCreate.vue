<!-- src/views/rams/RamCreate.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Create RAM</h4>
                    <p class="text-muted small mb-0">Add a new RAM module to your catalog.</p>
                </div>

                <router-link to="/admin/rams" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form @submit.prevent="createRam">

                        <!-- Name -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">RAM Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                :class="{ 'is-invalid': errors.name }"
                                placeholder="Enter RAM name"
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
                            <button type="submit" class="btn btn-save-category" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ loading ? "Saving..." : "Save RAM" }}
                            </button>

                            <router-link to="/admin/rams" class="btn btn-outline-secondary">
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
import { useRamStore } from "@/stores/RamStore";

const router = useRouter();
const ramStore = useRamStore();

const loading = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
});

const form = reactive({
    name: "",
});

const createRam = async () => {
    errors.name = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "RAM name is required.";
        return;
    }

    try {
        loading.value = true;

        const payload = {
            name: form.name.trim(),
        };

        await ramStore.createRam(payload);

        await router.push({
            path: "/admin/rams",
            query: { success: "RAM created successfully." },
        });
    } catch (err) {
        console.error("Create Ram Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to create RAM.";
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