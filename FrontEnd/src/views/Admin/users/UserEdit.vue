<!-- src/views/users/EditUser.vue -->

<template>
    <AdminLayout>

        <div class="page-bg">
            <div class="container py-4" style="max-width: 640px;">

                <!-- Header -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="mb-1 fw-semibold">Edit User</h4>
                        <p class="text-muted small mb-0">Update account details and permissions.</p>
                    </div>
                    <button
                        type="button"
                        class="btn btn-link text-decoration-none p-0"
                        @click="router.back()"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Back
                    </button>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <Loading v-if="loading" />

                        <div v-else-if="userStore.error" class="alert alert-danger py-2 small mb-0">
                            {{ userStore.error }}
                        </div>

                        <form v-else @submit.prevent="updateUser" novalidate>

                            <!-- Server error banner -->
                            <div v-if="serverError" class="alert alert-danger py-2 small mb-4">
                                {{ serverError }}
                            </div>

                            <!-- Profile image -->
                            <div class="text-center mb-4">
                                <label class="form-label small fw-medium d-block">Profile Image</label>

                                <div class="position-relative mx-auto mb-2" style="width: 96px;">
                                    <img
                                        v-if="imagePreview"
                                        :src="imagePreview"
                                        class="rounded-circle border"
                                        style="width: 96px; height: 96px; object-fit: cover;"
                                    />
                                    <div
                                        v-else
                                        class="rounded-circle bg-light border d-flex align-items-center justify-content-center"
                                        style="width: 96px; height: 96px;"
                                    >
                                        <i class="bi bi-person text-muted" style="font-size: 40px;"></i>
                                    </div>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-edit-avatar rounded-circle p-0 position-absolute bottom-0 inset-e-0"
                                        style="width: 30px; height: 30px;"
                                        @click="fileInput.click()"
                                    >
                                        <i class="bi bi-pencil-fill small"></i>
                                    </button>
                                </div>

                                <input
                                    ref="fileInput"
                                    type="file"
                                    class="d-none"
                                    accept="image/*"
                                    @change="handleImageChange"
                                />
                                <div v-if="imageError" class="text-danger small mt-1">{{ imageError }}</div>
                            </div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label small fw-medium">Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>
                                    <input
                                        v-model.trim="form.name"
                                        type="text"
                                        class="form-control border-start-0 ps-0"
                                        autocomplete="name"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label small fw-medium">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input
                                        v-model.trim="form.email"
                                        type="email"
                                        class="form-control border-start-0 ps-0"
                                        :class="{ 'is-invalid': touched.email && !isEmailValid }"
                                        autocomplete="email"
                                        required
                                        @blur="touched.email = true"
                                    />
                                    <div class="invalid-feedback">
                                        Enter a valid email address.
                                    </div>
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="mb-3">
                                <label class="form-label small fw-medium">Role</label>
                                <select v-model="form.role" class="form-select" required>
                                    <option value="" disabled>Select a role</option>
                                    <option value="admin">Admin</option>
                                    <option value="cashier">Cashier</option>
                                </select>
                            </div>

                            <hr class="my-4" />

                            <!-- New password (optional) -->
                            <p class="small text-muted mb-3">
                                Leave the password fields blank to keep the current password.
                            </p>

                            <div class="mb-3">
                                <label class="form-label small fw-medium">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock text-muted"></i>
                                    </span>
                                    <input
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="form-control border-start-0 border-end-0 ps-0"
                                        :class="{ 'is-invalid': touched.password && !isPasswordValid }"
                                        placeholder="At least 8 characters"
                                        autocomplete="new-password"
                                        @blur="touched.password = true"
                                    />
                                    <button
                                        type="button"
                                        class="input-group-text bg-light border-start-0"
                                        @click="showPassword = !showPassword"
                                    >
                                        <i class="bi" :class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    </button>
                                    <div class="invalid-feedback">
                                        Password must be at least 8 characters.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-medium">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock-fill text-muted"></i>
                                    </span>
                                    <input
                                        v-model="form.password_confirmation"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="form-control border-start-0 ps-0"
                                        :class="{ 'is-invalid': touched.confirm && !passwordsMatch }"
                                        autocomplete="new-password"
                                        @blur="touched.confirm = true"
                                    />
                                    <div class="invalid-feedback">
                                        Passwords don't match.
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    :disabled="userStore.loading"
                                    @click="router.back()"
                                >
                                    Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-update-user"
                                    :disabled="userStore.loading || !isFormValid"
                                >
                                    <span
                                        v-if="userStore.loading"
                                        class="spinner-border spinner-border-sm me-2"
                                    ></span>
                                    {{ userStore.loading ? "Saving..." : "Update User" }}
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
import { ref, reactive, computed, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

import AdminLayout from "@/layouts/AdminLayout.vue";
import Loading from "@/components/common/Loading.vue";

import { useUserStore } from "@/stores/userStore";

const route = useRoute();
const router = useRouter();
const userStore = useUserStore();

const BACKEND_URL = "http://127.0.0.1:8000";
const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2MB

const loading = ref(false);
const showPassword = ref(false);
const serverError = ref("");
const imageError = ref("");

const fileInput = ref(null);
const imagePreview = ref("");
const selectedImage = ref(null);

const form = reactive({
    name: "",
    email: "",
    role: "",
    password: "",
    password_confirmation: "",
});

const touched = reactive({
    email: false,
    password: false,
    confirm: false,
});

const isEmailValid = computed(() => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email));

// Password is optional on edit — only validate if the user is actually changing it
const isPasswordValid = computed(() => !form.password || form.password.length >= 8);
const passwordsMatch = computed(
    () => !form.password || form.password === form.password_confirmation
);

const isFormValid = computed(() =>
    form.name &&
    isEmailValid.value &&
    form.role &&
    isPasswordValid.value &&
    passwordsMatch.value
);

const handleImageChange = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    imageError.value = "";

    if (!file.type.startsWith("image/")) {
        imageError.value = "Please choose an image file.";
        return;
    }

    if (file.size > MAX_IMAGE_SIZE) {
        imageError.value = "Image must be smaller than 2MB.";
        return;
    }

    selectedImage.value = file;
    imagePreview.value = URL.createObjectURL(file);
};

const getUser = async () => {
    loading.value = true;

    try {
        userStore.clearError();

        const user = await userStore.getUser(route.params.id);

        form.name = user.name || "";
        form.email = user.email || "";
        form.role = user.role || "";

        if (user.profile_image) {
            imagePreview.value = user.profile_image.startsWith("http")
                ? user.profile_image
                : `${BACKEND_URL}/storage/${user.profile_image}`;
        }
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};

const updateUser = async () => {
    touched.email = true;
    touched.password = true;
    touched.confirm = true;

    if (!isFormValid.value) return;

    serverError.value = "";

    try {
        const payload = new FormData();

        payload.append("name", form.name);
        payload.append("email", form.email);
        payload.append("role", form.role);

        if (form.password) {
            payload.append("password", form.password);
            payload.append("password_confirmation", form.password_confirmation);
        }

        if (selectedImage.value) {
            payload.append("profile_image", selectedImage.value);
        }

        payload.append("_method", "PUT");

        await userStore.updateUser(route.params.id, payload);

        router.push({
            path: "/admin/users",
            query: { success: "User updated successfully." },
        });
    } catch (error) {
        serverError.value =
            error.response?.data?.message || "Something went wrong. Please try again.";
        console.error("Update User Error:", error.response?.data || error);
    }
};

onMounted(() => {
    getUser();
});
</script>

<style lang="scss" scoped>
.page-bg {
    min-height: 100%;
    background-color: #f5f5ff;
}

.btn-update-user,
.btn-edit-avatar {
    background-color: #6366f1;
    border-color: #6366f1;
    color: #ffffff;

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