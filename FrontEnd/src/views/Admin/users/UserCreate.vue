<!-- src/views/users/CreateUser.vue -->

<template>
    <AdminLayout>

        <div class="page-bg">
            <div class="container py-4" style="max-width: 640px;">

                <!-- Header -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="mb-1 fw-semibold">New User</h4>
                        <p class="text-muted small mb-0">Create an account and assign a role.</p>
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

                        <!-- Server error banner -->
                        <div v-if="serverError" class="alert alert-danger py-2 small mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ serverError }}
                        </div>

                        <form @submit.prevent="submitForm" novalidate>

                            <!-- Profile image -->
                            <div class="text-center mb-4">
                                <label class="form-label small fw-medium d-block">Profile Image</label>

                                <div class="position-relative mx-auto mb-2" style="width: 96px;">
                                    <img
                                        v-if="imagePreview"
                                        :src="imagePreview"
                                        alt="Profile preview"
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
                                    accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="handleImageChange"
                                />
                                <div class="small text-muted">JPG, PNG or WEBP. Max 2MB.</div>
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
                                        placeholder="e.g. Jane Cooper"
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
                                        placeholder="name@company.com"
                                        autocomplete="email"
                                        required
                                        @blur="touched.email = true"
                                    />
                                    <div class="invalid-feedback">
                                        Enter a valid email address.
                                    </div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label small fw-medium">Password</label>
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
                                        required
                                        minlength="8"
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

                            <!-- Confirm password -->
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
                                        placeholder="Re-enter password"
                                        autocomplete="new-password"
                                        required
                                        @blur="touched.confirm = true"
                                    />
                                    <div class="invalid-feedback">
                                        Passwords don't match.
                                    </div>
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="mb-4">
                                <label class="form-label small fw-medium">Role</label>
                                <select v-model="form.role" class="form-select" required>
                                    <option value="" disabled>Select a role</option>
                                    <option value="admin">Admin</option>
                                    <option value="cashier">Cashier</option>
                                </select>
                            </div>

                            <hr class="mb-4" />

                            <div class="d-flex justify-content-end gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    :disabled="loading"
                                    @click="router.back()"
                                >
                                    Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-create-user"
                                    :disabled="loading || !isFormValid"
                                >
                                    <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="bi bi-person-plus me-1"></i>
                                    {{ loading ? "Saving..." : "Create User" }}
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
import { ref, reactive, computed, onBeforeUnmount } from "vue";
import { useRouter } from "vue-router";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useUserStore } from "@/stores/userStore";

const ALLOWED_IMAGE_TYPES = ["image/jpeg", "image/png", "image/jpg", "image/webp"];
const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2MB

const router = useRouter();
const userStore = useUserStore();

const loading = ref(false);
const showPassword = ref(false);
const serverError = ref("");

const fileInput = ref(null);
const imagePreview = ref("");
const selectedImage = ref(null);

const form = reactive({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    role: "",
});

const touched = reactive({
    email: false,
    password: false,
    confirm: false,
});

const isEmailValid = computed(() => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email));
const isPasswordValid = computed(() => form.password.length >= 8);
const passwordsMatch = computed(
    () => form.password_confirmation.length > 0 && form.password === form.password_confirmation
);

const isFormValid = computed(() =>
    form.name &&
    isEmailValid.value &&
    isPasswordValid.value &&
    passwordsMatch.value &&
    form.role
);

const resetImage = (event) => {
    if (event) event.target.value = "";
    selectedImage.value = null;
    imagePreview.value = "";
};

const handleImageChange = (event) => {
    const file = event.target.files?.[0];
    if (!file) {
        resetImage();
        return;
    }

    if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
        serverError.value = "Please select a JPG, PNG or WEBP image.";
        resetImage(event);
        return;
    }

    if (file.size > MAX_IMAGE_SIZE) {
        serverError.value = "Profile image must not be larger than 2MB.";
        resetImage(event);
        return;
    }

    serverError.value = "";
    selectedImage.value = file;
    imagePreview.value = URL.createObjectURL(file);
};

const submitForm = async () => {
    touched.email = true;
    touched.password = true;
    touched.confirm = true;

    if (!isFormValid.value) return;

    serverError.value = "";

    try {
        loading.value = true;

        const formData = new FormData();
        formData.append("name", form.name);
        formData.append("email", form.email);
        formData.append("password", form.password);
        formData.append("password_confirmation", form.password_confirmation);
        formData.append("role", form.role);

        if (selectedImage.value) {
            formData.append("profile_image", selectedImage.value);
        }

        await userStore.createUser(formData);

        router.push({
            path: "/admin/users",
            query: { success: "User created successfully." },
        });
    } catch (error) {
        console.error("Create User Error:", error.response?.data || error);

        const errors = error.response?.data?.errors;
        serverError.value = errors
            ? Object.values(errors).flat().join(" ")
            : error.response?.data?.message || "Something went wrong. Please try again.";
    } finally {
        loading.value = false;
    }
};

onBeforeUnmount(() => {
    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
    }
});
</script>

<style lang="scss" scoped>
.page-bg {
    min-height: 100%;
    background-color: #f5f5ff;
}

.btn-create-user,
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