<template>

    <div class="container-fluid p-3 p-md-4 profile-page">

        <!-- ================================================= -->
        <!-- PAGE HEADER -->
        <!-- ================================================= -->

        <div class="page-header mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    My Profile
                </h4>

                <p class="text-muted mb-0">
                    Manage your account information and security
                </p>
            </div>


            <!-- ================================================= -->
            <!-- BACK BUTTON -->
            <!-- ================================================= -->

            <button
                type="button"
                class="btn back-btn"
                @click="goBack"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Back

            </button>

        </div>


        <!-- ================================================= -->
        <!-- LOADING -->
        <!-- ================================================= -->

        <div
            v-if="loading"
            class="loading-card"
        >

            <div class="loading-content">

                <div class="spinner-border"></div>

                <p class="text-muted mt-3 mb-0">
                    Loading profile...
                </p>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- PROFILE -->
        <!-- ================================================= -->

        <div
            v-else-if="user"
            class="row g-4"
        >

            <!-- ================================================= -->
            <!-- LEFT PROFILE CARD -->
            <!-- ================================================= -->

            <div class="col-12 col-lg-4">

                <div class="profile-card">

                    <!-- ================================================= -->
                    <!-- COVER -->
                    <!-- ================================================= -->

                    <div class="profile-cover"></div>


                    <!-- ================================================= -->
                    <!-- PROFILE BODY -->
                    <!-- ================================================= -->

                    <div class="profile-card-body">


                        <!-- ================================================= -->
                        <!-- AVATAR -->
                        <!-- ================================================= -->

                        <div class="avatar-wrapper">

                            <div class="avatar">


                                <!-- PROFILE IMAGE -->

                                <img
                                    v-if="
                                        user.profile_image &&
                                        !imageError
                                    "
                                    :src="
                                        getProfileImage(
                                            user.profile_image
                                        )
                                    "
                                    alt="Profile Photo"
                                    @error="imageLoadError"
                                />


                                <!-- INITIALS -->

                                <span v-else>
                                    {{ userInitials }}
                                </span>


                                <!-- CAMERA BUTTON -->

                                <label
                                    class="avatar-upload"
                                    title="Change profile photo"
                                >

                                    <i
                                        v-if="!imageUploading"
                                        class="bi bi-camera-fill"
                                    ></i>


                                    <span
                                        v-else
                                        class="spinner-border spinner-border-sm"
                                    ></span>


                                    <input
                                        type="file"
                                        accept="
                                            image/jpeg,
                                            image/jpg,
                                            image/png,
                                            image/webp
                                        "
                                        @change="handleImageChange"
                                        :disabled="imageUploading"
                                    />

                                </label>

                            </div>

                        </div>


                        <!-- ================================================= -->
                        <!-- NAME -->
                        <!-- ================================================= -->

                        <h5 class="profile-name">
                            {{ user.name }}
                        </h5>


                        <!-- ================================================= -->
                        <!-- EMAIL -->
                        <!-- ================================================= -->

                        <p class="profile-email">
                            {{ user.email }}
                        </p>


                        <!-- ================================================= -->
                        <!-- ROLE -->
                        <!-- ================================================= -->

                        <span class="role-badge">

                            <i class="bi bi-shield-check"></i>

                            {{ roleName }}

                        </span>


                        <!-- ================================================= -->
                        <!-- PHOTO HINT -->
                        <!-- ================================================= -->

                        <p class="change-photo-text">

                            Click the camera to change your photo

                        </p>


                        <!-- ================================================= -->
                        <!-- DIVIDER -->
                        <!-- ================================================= -->

                        <div class="profile-divider"></div>


                        <!-- ================================================= -->
                        <!-- USER ID -->
                        <!-- ================================================= -->

                        <div class="profile-meta">

                            <div class="meta-icon">

                                <i class="bi bi-person-badge"></i>

                            </div>


                            <div>

                                <small>
                                    User ID
                                </small>

                                <strong>
                                    #{{ user.id }}
                                </strong>

                            </div>

                        </div>


                        <!-- ================================================= -->
                        <!-- ACCOUNT STATUS -->
                        <!-- ================================================= -->

                        <div class="profile-meta">

                            <div class="meta-icon success">

                                <i class="bi bi-check-circle"></i>

                            </div>


                            <div>

                                <small>
                                    Account Status
                                </small>

                                <strong class="text-success-custom">
                                    Active
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ================================================= -->
            <!-- RIGHT CONTENT -->
            <!-- ================================================= -->

            <div class="col-12 col-lg-8">


                <!-- ================================================= -->
                <!-- PERSONAL INFORMATION -->
                <!-- ================================================= -->

                <div class="content-card mb-4">


                    <!-- HEADER -->

                    <div class="content-header">

                        <div>

                            <h6 class="mb-1 fw-bold">
                                Personal Information
                            </h6>

                            <p class="text-muted small mb-0">
                                Update your basic account information
                            </p>

                        </div>


                        <!-- EDIT BUTTON -->

                        <button
                            v-if="!editing"
                            type="button"
                            class="btn primary-btn edit-btn"
                            @click="startEditing"
                        >

                            <i class="bi bi-pencil me-1"></i>

                            Edit Profile

                        </button>

                    </div>


                    <!-- BODY -->

                    <div class="content-body">


                        <!-- ================================================= -->
                        <!-- VIEW MODE -->
                        <!-- ================================================= -->

                        <template v-if="!editing">


                            <!-- NAME -->

                            <div class="info-item">

                                <div class="info-icon">

                                    <i class="bi bi-person"></i>

                                </div>


                                <div class="info-content">

                                    <span>
                                        Full Name
                                    </span>

                                    <strong>
                                        {{ user.name }}
                                    </strong>

                                </div>

                            </div>


                            <!-- EMAIL -->

                            <div class="info-item">

                                <div class="info-icon">

                                    <i class="bi bi-envelope"></i>

                                </div>


                                <div class="info-content">

                                    <span>
                                        Email Address
                                    </span>

                                    <strong>
                                        {{ user.email }}
                                    </strong>

                                </div>

                            </div>


                            <!-- ROLE -->

                            <div class="info-item">

                                <div class="info-icon">

                                    <i class="bi bi-shield-check"></i>

                                </div>


                                <div class="info-content">

                                    <span>
                                        Role
                                    </span>

                                    <strong>
                                        {{ roleName }}
                                    </strong>

                                </div>

                            </div>

                        </template>


                        <!-- ================================================= -->
                        <!-- EDIT MODE -->
                        <!-- ================================================= -->

                        <template v-else>


                            <!-- NAME -->

                            <div class="form-group">

                                <label class="form-label">
                                    Full Name
                                </label>


                                <div class="input-wrapper">

                                    <i class="bi bi-person"></i>

                                    <input
                                        v-model="editForm.name"
                                        type="text"
                                        class="form-control"
                                        placeholder="Enter your name"
                                    />

                                </div>

                            </div>


                            <!-- EMAIL -->

                            <div class="form-group">

                                <label class="form-label">
                                    Email Address
                                </label>


                                <div class="input-wrapper">

                                    <i class="bi bi-envelope"></i>

                                    <input
                                        v-model="editForm.email"
                                        type="email"
                                        class="form-control"
                                        placeholder="Enter your email"
                                    />

                                </div>

                            </div>


                            <!-- ACTIONS -->

                            <div class="edit-actions">


                                <button
                                    type="button"
                                    class="btn ghost-btn"
                                    @click="cancelEditing"
                                    :disabled="saving"
                                >

                                    Cancel

                                </button>


                                <button
                                    type="button"
                                    class="btn primary-btn"
                                    @click="saveProfile"
                                    :disabled="saving"
                                >

                                    <span
                                        v-if="saving"
                                        class="spinner-border spinner-border-sm me-2"
                                    ></span>


                                    {{
                                        saving
                                            ? "Saving..."
                                            : "Save Changes"
                                    }}

                                </button>

                            </div>

                        </template>

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- SECURITY -->
                <!-- ================================================= -->

                <div class="content-card">


                    <!-- HEADER -->

                    <div class="content-header">

                        <div>

                            <h6 class="mb-1 fw-bold">
                                Account Security
                            </h6>

                            <p class="text-muted small mb-0">
                                Keep your account secure
                            </p>

                        </div>

                    </div>


                    <!-- BODY -->

                    <div class="content-body">


                        <!-- PASSWORD -->

                        <div class="security-item">

                            <div class="security-icon">

                                <i class="bi bi-lock"></i>

                            </div>


                            <div class="security-content">

                                <strong>
                                    Password
                                </strong>

                                <span>
                                    Change your account password
                                </span>

                            </div>


                            <button
                                type="button"
                                class="btn outline-btn btn-sm"
                                @click="togglePasswordForm"
                            >

                                {{
                                    showPasswordForm
                                        ? "Cancel"
                                        : "Change"
                                }}

                            </button>

                        </div>


                        <!-- ================================================= -->
                        <!-- PASSWORD FORM -->
                        <!-- ================================================= -->

                        <div
                            v-if="showPasswordForm"
                            class="password-form"
                        >


                            <!-- CURRENT PASSWORD -->

                            <div class="form-group">

                                <label class="form-label">
                                    Current Password
                                </label>


                                <div class="password-input">

                                    <i class="bi bi-lock"></i>

                                    <input
                                        v-model="
                                            passwordForm.current_password
                                        "
                                        type="password"
                                        class="form-control"
                                        placeholder="Current password"
                                    />

                                </div>

                            </div>


                            <!-- NEW PASSWORD -->

                            <div class="form-group">

                                <label class="form-label">
                                    New Password
                                </label>


                                <div class="password-input">

                                    <i class="bi bi-key"></i>

                                    <input
                                        v-model="
                                            passwordForm.password
                                        "
                                        type="password"
                                        class="form-control"
                                        placeholder="New password"
                                    />

                                </div>

                            </div>


                            <!-- CONFIRM PASSWORD -->

                            <div class="form-group mb-3">

                                <label class="form-label">
                                    Confirm New Password
                                </label>


                                <div class="password-input">

                                    <i
                                        class="bi bi-shield-check"
                                    ></i>

                                    <input
                                        v-model="
                                            passwordForm.password_confirmation
                                        "
                                        type="password"
                                        class="form-control"
                                        placeholder="Confirm new password"
                                    />

                                </div>

                            </div>


                            <!-- UPDATE -->

                            <div class="text-end">

                                <button
                                    type="button"
                                    class="btn primary-btn"
                                    @click="changePassword"
                                    :disabled="changingPassword"
                                >

                                    <span
                                        v-if="changingPassword"
                                        class="spinner-border spinner-border-sm me-2"
                                    ></span>


                                    {{
                                        changingPassword
                                            ? "Updating..."
                                            : "Update Password"
                                    }}

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- ERROR -->
        <!-- ================================================= -->

        <div
            v-else
            class="error-card"
        >

            <div class="error-icon">

                <i class="bi bi-exclamation-triangle"></i>

            </div>


            <div>

                <h6 class="fw-bold mb-1">
                    Unable to load profile
                </h6>

                <p class="text-muted mb-0">
                    Please try again or login again.
                </p>

            </div>

        </div>

    </div>

</template>


<script setup>

import {
    ref,
    computed,
    onMounted
} from "vue";

import {
    useRouter
} from "vue-router";

import {
    useAuthStore
} from "@/stores/authStore";

import api from "@/services/axios";


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();


// =====================================================
// BACK
// =====================================================

const goBack = () => {

    router.push("/admin/dashboard");

};


// =====================================================
// AUTH STORE
// =====================================================

const authStore = useAuthStore();


// =====================================================
// STATE
// =====================================================

const user = ref(null);

const loading = ref(false);

const editing = ref(false);

const saving = ref(false);

const imageUploading = ref(false);
const imageVersion = ref(Date.now());

const imageError = ref(false);

const showPasswordForm = ref(false);

const changingPassword = ref(false);


// =====================================================
// EDIT FORM
// =====================================================

const editForm = ref({

    name: "",

    email: ""

});


// =====================================================
// PASSWORD FORM
// =====================================================

const passwordForm = ref({

    current_password: "",

    password: "",

    password_confirmation: ""

});


// =====================================================
// ROLE
// =====================================================

const roleName = computed(() => {

    if (!user.value) {

        return "User";

    }


    if (
        typeof user.value.role === "object" &&
        user.value.role !== null
    ) {

        return (
            user.value.role?.name ||
            "User"
        );

    }


    return (
        user.value.role ||
        "User"
    );

});


// =====================================================
// INITIALS
// =====================================================

const userInitials = computed(() => {

    if (!user.value?.name) {

        return "U";

    }


    return user.value.name
        .trim()
        .split(/\s+/)
        .map(name => name.charAt(0))
        .slice(0, 2)
        .join("")
        .toUpperCase();

});


// =====================================================
// PROFILE IMAGE URL
// =====================================================
const getProfileImage = (image) => {
    if (!image) {
        return "";
    }

    image = String(image).trim();

    if (
        image.startsWith("http://") ||
        image.startsWith("https://")
    ) {
        const separator = image.includes("?") ? "&" : "?";

        return `${image}${separator}v=${imageVersion.value}`;
    }

    image = image.replace(/^\/+/, "");

    let url = "";

    if (image.startsWith("storage/")) {
        url = `http://127.0.0.1:8000/${image}`;
    } else {
        url = `http://127.0.0.1:8000/storage/${image}`;
    }

    return `${url}?v=${imageVersion.value}`;
};
// =====================================================
// IMAGE LOAD ERROR
// =====================================================

const imageLoadError = (event) => {

    console.error(
        "Profile image could not be loaded:",
        event.target?.src
    );

    imageError.value = true;

};


// =====================================================
// HANDLE IMAGE CHANGE
// =====================================================

const handleImageChange = async (event) => {

    const file = event.target.files?.[0];


    if (!file) {

        return;

    }


    // =================================================
    // FILE TYPE
    // =================================================

    const allowedTypes = [

        "image/jpeg",

        "image/jpg",

        "image/png",

        "image/webp"

    ];


    if (!allowedTypes.includes(file.type)) {

        alert(
            "Please select JPG, PNG, or WEBP image."
        );

        event.target.value = "";

        return;

    }


    // =================================================
    // FILE SIZE
    // =================================================

    if (file.size > 2 * 1024 * 1024) {

        alert(
            "Profile image must be smaller than 2MB."
        );

        event.target.value = "";

        return;

    }


    imageUploading.value = true;

    imageError.value = false;


    try {

        const formData = new FormData();


        formData.append(
            "profile_image",
            file
        );


        // =================================================
        // UPLOAD
        // =================================================

        const response = await api.post(
            "/profile/image",
            formData,
            {
                headers: {
                    "Content-Type":
                        "multipart/form-data"
                }
            }
        );


        console.log(
            "Image upload response:",
            response.data
        );


        // =================================================
        // UPDATE USER
        // =================================================

        if (response.data?.user) {

            user.value = {
                ...response.data.user
            };


            imageError.value = false;


            // Update Pinia store

            authStore.user = {

                ...authStore.user,

                ...response.data.user

            };

        }


        // =================================================
        // BACKEND ONLY RETURNS IMAGE
        // =================================================

        else if (
            response.data?.profile_image
        ) {

            user.value.profile_image =
                response.data.profile_image;

            imageError.value = false;

        }


        alert(
            response.data?.message ||
            "Profile image updated successfully."
        );

    }


    catch (error) {

        console.error(
            "Profile image upload error:",
            error.response?.data || error
        );


        // =================================================
        // 401
        // =================================================

        if (
            error.response?.status === 401
        ) {

            alert(
                "Your session has expired. Please login again."
            );

            authStore.clearAuth();

            await router.push({
                name: "Login"
            });

            return;

        }


        // =================================================
        // 422
        // =================================================

        if (
            error.response?.status === 422 &&
            error.response?.data?.errors
        ) {

            const errors =
                error.response.data.errors;


            const firstError =
                Object.values(errors)[0]?.[0];


            alert(
                firstError ||
                "Invalid profile image."
            );

        }

        else {

            alert(
                error.response?.data?.message ||
                "Failed to update profile image."
            );

        }

    }


    finally {

        imageUploading.value = false;

        event.target.value = "";

    }

};


// =====================================================
// START EDITING
// =====================================================

const startEditing = () => {

    editForm.value = {

        name:
            user.value?.name || "",

        email:
            user.value?.email || ""

    };


    editing.value = true;

};


// =====================================================
// CANCEL EDITING
// =====================================================

const cancelEditing = () => {

    editForm.value = {

        name:
            user.value?.name || "",

        email:
            user.value?.email || ""

    };


    editing.value = false;

};


// =====================================================
// SAVE PROFILE
// =====================================================

const saveProfile = async () => {

    const name =
        editForm.value.name.trim();

    const email =
        editForm.value.email.trim();


    // =================================================
    // VALIDATION
    // =================================================

    if (!name) {

        alert(
            "Name is required."
        );

        return;

    }


    if (!email) {

        alert(
            "Email is required."
        );

        return;

    }


    saving.value = true;


    try {

        const response = await api.put(
            "/profile",
            {
                name,
                email
            }
        );


        console.log(
            "Profile update response:",
            response.data
        );


        // =================================================
        // UPDATE USER
        // =================================================

        if (response.data?.user) {

            user.value = {

                ...response.data.user

            };

        }

        else {

            user.value = {

                ...user.value,

                name,

                email

            };

        }


        // =================================================
        // UPDATE STORE
        // =================================================

        authStore.user = {

            ...authStore.user,

            ...user.value

        };


        editing.value = false;


        alert(
            response.data?.message ||
            "Profile updated successfully."
        );

    }


    catch (error) {

        console.error(
            "Update profile error:",
            error.response?.data || error
        );


        // =================================================
        // 401
        // =================================================

        if (
            error.response?.status === 401
        ) {

            alert(
                "Your session has expired. Please login again."
            );

            authStore.clearAuth();

            await router.push({
                name: "Login"
            });

            return;

        }


        // =================================================
        // 422
        // =================================================

        if (
            error.response?.status === 422 &&
            error.response?.data?.errors
        ) {

            const errors =
                error.response.data.errors;


            const firstError =
                Object.values(errors)[0]?.[0];


            alert(
                firstError ||
                "Validation failed."
            );

        }

        else {

            alert(
                error.response?.data?.message ||
                "Failed to update profile."
            );

        }

    }


    finally {

        saving.value = false;

    }

};


// =====================================================
// TOGGLE PASSWORD
// =====================================================

const togglePasswordForm = () => {

    showPasswordForm.value =
        !showPasswordForm.value;

};


// =====================================================
// CHANGE PASSWORD
// =====================================================

const changePassword = async () => {

    const currentPassword =
        passwordForm.value.current_password;

    const password =
        passwordForm.value.password;

    const confirmation =
        passwordForm.value.password_confirmation;


    // =================================================
    // VALIDATION
    // =================================================

    if (
        !currentPassword ||
        !password ||
        !confirmation
    ) {

        alert(
            "Please fill in all password fields."
        );

        return;

    }


    if (password.length < 8) {

        alert(
            "New password must be at least 8 characters."
        );

        return;

    }


    if (password !== confirmation) {

        alert(
            "New passwords do not match."
        );

        return;

    }


    changingPassword.value = true;


    try {

        const response = await api.put(
            "/profile/password",
            {
                current_password:
                    currentPassword,

                password:
                    password,

                password_confirmation:
                    confirmation
            }
        );


        console.log(
            "Password response:",
            response.data
        );


        alert(
            response.data?.message ||
            "Password changed successfully."
        );


        // =================================================
        // RESET FORM
        // =================================================

        passwordForm.value = {

            current_password: "",

            password: "",

            password_confirmation: ""

        };


        showPasswordForm.value = false;

    }


    catch (error) {

        console.error(
            "Change password error:",
            error.response?.data || error
        );


        // =================================================
        // 401
        // =================================================

        if (
            error.response?.status === 401
        ) {

            alert(
                "Your session has expired. Please login again."
            );

            authStore.clearAuth();

            await router.push({
                name: "Login"
            });

            return;

        }


        // =================================================
        // 422
        // =================================================

        if (
            error.response?.status === 422 &&
            error.response?.data?.errors
        ) {

            const errors =
                error.response.data.errors;


            const firstError =
                Object.values(errors)[0]?.[0];


            alert(
                firstError ||
                "Password validation failed."
            );

        }

        else {

            alert(
                error.response?.data?.message ||
                "Failed to change password."
            );

        }

    }


    finally {

        changingPassword.value = false;

    }

};


// =====================================================
// LOAD PROFILE
// =====================================================

const loadProfile = async () => {

    loading.value = true;


    try {

        // =================================================
        // SHOW STORE USER FIRST
        // =================================================

        if (authStore.user) {

            user.value = {

                ...authStore.user

            };

            imageError.value = false;

        }


        // =================================================
        // GET CURRENT USER
        // =================================================

        const profile =
            await authStore.loadUser();


        console.log(
            "Loaded profile:",
            profile
        );


        // =================================================
        // UPDATE USER
        // =================================================

        if (profile) {

            user.value = {

                ...profile

            };

            imageError.value = false;

        }

    }


    catch (error) {

        console.error(
            "Failed to load profile:",
            error.response?.data || error
        );


        // =================================================
        // UNAUTHORIZED
        // =================================================

        if (
            error.response?.status === 401
        ) {

            authStore.clearAuth();

            await router.push({
                name: "Login"
            });

        }

    }


    finally {

        loading.value = false;

    }

};


// =====================================================
// MOUNT
// =====================================================

onMounted(() => {

    loadProfile();

});

</script>


<style scoped>

/* ===================================================== */
/* FONT + TOKENS */
/* ===================================================== */

@import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap');

.profile-page {

    --ink: #22252A;

    --ink-soft: #6B6E76;

    --ink-faint: #9CA0A8;

    --paper: #F5F4EF;

    --surface: #FFFFFF;

    --border: #E3E1D8;

    --pine: #635BFF;

    --pine-dark: #4F46E5;

    --pine-soft: #EDECFE;

    --gold: #A9822E;

    --gold-soft: #F5EEE0;

    --rust: #A6432E;

    --rust-soft: #F6EBE8;

    font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, sans-serif;

    color: var(--ink);

    max-width: 1400px;

}


/* ===================================================== */
/* HEADER */
/* ===================================================== */

.page-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding-bottom: 20px;

    border-bottom: 1px solid var(--border);

}

.page-header h4 {

    color: var(--ink);

    font-weight: 600;

    letter-spacing: -0.01em;

}

.page-header p {

    font-size: 14px;

    color: var(--ink-soft);

}


/* ===================================================== */
/* BUTTONS (shared) */
/* ===================================================== */

.back-btn,
.primary-btn,
.outline-btn,
.ghost-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border-radius: 6px;

    padding: 9px 16px;

    font-size: 13px;

    font-weight: 500;

    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;

    white-space: nowrap;

    border: 1px solid transparent;

}

.back-btn {

    background: transparent;

    border-color: var(--border);

    color: var(--ink-soft);

}

.back-btn:hover {

    background: var(--surface);

    color: var(--ink);

    border-color: var(--ink-faint);

}

.primary-btn {

    background: var(--pine);

    color: #FFFFFF;

}

.primary-btn:hover:not(:disabled) {

    background: var(--pine-dark);

}

.primary-btn:disabled {

    opacity: 0.6;

}

.outline-btn {

    background: transparent;

    border-color: var(--pine);

    color: var(--pine);

}

.outline-btn:hover {

    background: var(--pine-soft);

}

.ghost-btn {

    background: transparent;

    color: var(--ink-soft);

    border-color: var(--border);

}

.ghost-btn:hover:not(:disabled) {

    background: var(--paper);

    color: var(--ink);

}


/* ===================================================== */
/* PROFILE CARD */
/* ===================================================== */

.profile-card {

    background: var(--surface);

    border-radius: 10px;

    overflow: hidden;

    border: 1px solid var(--border);

    height: 100%;

}


/* ===================================================== */
/* COVER — flat, no gradient blobs */
/* ===================================================== */

.profile-cover {

    height: 88px;

    background: var(--pine);

    border-bottom: 3px solid var(--gold);

}


/* ===================================================== */
/* PROFILE BODY */
/* ===================================================== */

.profile-card-body {

    padding: 0 28px 30px;

    text-align: center;

    position: relative;

}


/* ===================================================== */
/* AVATAR */
/* ===================================================== */

.avatar-wrapper {

    margin-top: -44px;

    margin-bottom: 16px;

}

.avatar {

    width: 108px;

    height: 108px;

    margin: auto;

    border-radius: 50%;

    background: var(--pine-soft);

    border: 4px solid var(--surface);

    display: flex;

    align-items: center;

    justify-content: center;

    position: relative;

    font-size: 30px;

    font-weight: 600;

    color: var(--pine);

}


/* ===================================================== */
/* IMAGE */
/* ===================================================== */

.avatar img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    border-radius: 50%;

    display: block;

}


/* ===================================================== */
/* CAMERA */
/* ===================================================== */

.avatar-upload {

    position: absolute;

    right: -2px;

    bottom: -2px;

    width: 34px;

    height: 34px;

    border-radius: 50%;

    background: var(--gold);

    color: #FFFFFF;

    border: 3px solid var(--surface);

    display: flex;

    align-items: center;

    justify-content: center;

    cursor: pointer;

    z-index: 20;

    transition: background-color 0.15s ease;

}

.avatar-upload:hover {

    background: #8E6C24;

}

.avatar-upload i {

    font-size: 13px;

}

.avatar-upload input {

    display: none;

}


/* ===================================================== */
/* TEXT */
/* ===================================================== */

.profile-name {

    color: var(--ink);

    font-weight: 600;

    margin-bottom: 4px;

}

.profile-email {

    color: var(--ink-soft);

    font-size: 14px;

    margin-bottom: 14px;

    word-break: break-word;

}


/* ===================================================== */
/* ROLE */
/* ===================================================== */

.role-badge {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 14px;

    border-radius: 5px;

    background: var(--pine-soft);

    color: var(--pine-dark);

    font-size: 13px;

    font-weight: 600;

}


/* ===================================================== */
/* PHOTO TEXT */
/* ===================================================== */

.change-photo-text {

    font-size: 12px;

    color: var(--ink-faint);

    margin-top: 12px;

    margin-bottom: 0;

}


/* ===================================================== */
/* DIVIDER */
/* ===================================================== */

.profile-divider {

    height: 1px;

    background: var(--border);

    margin: 22px 0;

}


/* ===================================================== */
/* META */
/* ===================================================== */

.profile-meta {

    display: flex;

    align-items: center;

    text-align: left;

    gap: 12px;

    margin-bottom: 16px;

}

.profile-meta:last-child {

    margin-bottom: 0;

}

.profile-meta small {

    display: block;

    color: var(--ink-faint);

    font-size: 12px;

    margin-bottom: 2px;

}

.profile-meta strong {

    font-size: 14px;

    color: var(--ink);

    font-weight: 600;

}

.meta-icon {

    width: 38px;

    height: 38px;

    border-radius: 8px;

    background: var(--pine-soft);

    color: var(--pine-dark);

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

}

.meta-icon.success {

    background: #E5F0E8;

    color: #2E7D46;

}

.text-success-custom {

    color: #2E7D46 !important;

}


/* ===================================================== */
/* CONTENT CARD */
/* ===================================================== */

.content-card {

    background: var(--surface);

    border-radius: 10px;

    border: 1px solid var(--border);

    overflow: hidden;

}


/* ===================================================== */
/* CONTENT HEADER */
/* ===================================================== */

.content-header {

    padding: 20px 24px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom: 1px solid var(--border);

}

.content-header h6 {

    color: var(--ink);

    font-weight: 600;

}


/* ===================================================== */
/* CONTENT BODY */
/* ===================================================== */

.content-body {

    padding: 8px 24px 20px;

}


/* ===================================================== */
/* INFO */
/* ===================================================== */

.info-item {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 18px 0;

    border-bottom: 1px solid var(--border);

}

.info-item:last-child {

    border-bottom: none;

}

.info-icon {

    width: 40px;

    height: 40px;

    border-radius: 8px;

    background: var(--pine-soft);

    color: var(--pine-dark);

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

}

.info-icon i {

    font-size: 16px;

}

.info-content {

    display: flex;

    flex-direction: column;

    gap: 3px;

}

.info-content span {

    color: var(--ink-faint);

    font-size: 12px;

}

.info-content strong {

    color: var(--ink);

    font-size: 14px;

    font-weight: 600;

}


/* ===================================================== */
/* EDIT */
/* ===================================================== */

.form-group {

    margin-bottom: 20px;

}

.form-label {

    font-size: 13px;

    font-weight: 600;

    color: var(--ink);

    margin-bottom: 7px;

    display: block;

}

.input-wrapper {

    position: relative;

}

.input-wrapper i {

    position: absolute;

    left: 14px;

    top: 50%;

    transform: translateY(-50%);

    color: var(--ink-faint);

    z-index: 2;

}

.input-wrapper .form-control {

    padding-left: 42px;

    height: 42px;

    border-radius: 6px;

    border: 1px solid var(--border);

    background: var(--paper);

}

.input-wrapper .form-control:focus {

    border-color: var(--pine);

    background: var(--surface);

    box-shadow: 0 0 0 3px var(--pine-soft);

}

.edit-actions {

    display: flex;

    justify-content: flex-end;

    gap: 10px;

    padding-top: 5px;

}


/* ===================================================== */
/* SECURITY */
/* ===================================================== */

.security-item {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 12px 0;

}

.security-icon {

    width: 40px;

    height: 40px;

    border-radius: 8px;

    background: var(--gold-soft);

    color: var(--gold);

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

}

.security-content {

    flex: 1;

    display: flex;

    flex-direction: column;

    gap: 3px;

}

.security-content strong {

    font-size: 14px;

    color: var(--ink);

    font-weight: 600;

}

.security-content span {

    font-size: 12px;

    color: var(--ink-faint);

}


/* ===================================================== */
/* PASSWORD */
/* ===================================================== */

.password-input {

    position: relative;

}

.password-input i {

    position: absolute;

    left: 14px;

    top: 50%;

    transform: translateY(-50%);

    color: var(--ink-faint);

    z-index: 2;

}

.password-input .form-control {

    padding-left: 42px;

    height: 42px;

    border-radius: 6px;

    border: 1px solid var(--border);

    background: var(--surface);

}

.password-input .form-control:focus {

    border-color: var(--pine);

    box-shadow: 0 0 0 3px var(--pine-soft);

}

.password-form {

    margin-top: 20px;

    padding: 20px;

    background: var(--paper);

    border-radius: 8px;

    border: 1px solid var(--border);

}


/* ===================================================== */
/* LOADING */
/* ===================================================== */

.loading-card {

    background: var(--surface);

    border-radius: 10px;

    border: 1px solid var(--border);

}

.loading-content {

    text-align: center;

    padding: 60px 20px;

}

.loading-content .spinner-border {

    color: var(--pine);

}


/* ===================================================== */
/* ERROR */
/* ===================================================== */

.error-card {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 20px;

    background: var(--rust-soft);

    border: 1px solid #E8C9C2;

    border-radius: 8px;

    color: var(--rust);

}

.error-icon {

    width: 42px;

    height: 42px;

    border-radius: 8px;

    background: #F0DAD4;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-shrink: 0;

}

.error-icon i {

    font-size: 19px;

}


/* ===================================================== */
/* RESPONSIVE */
/* ===================================================== */

@media (max-width: 767px) {

    .page-header {

        align-items: flex-start;

    }


    .back-btn {

        padding: 7px 12px;

    }


    .content-header {

        align-items: flex-start;

        gap: 15px;

        flex-direction: column;

    }


    .edit-btn {

        width: 100%;

    }


    .security-item {

        align-items: flex-start;

        flex-wrap: wrap;

    }


    .security-item .btn {

        white-space: nowrap;

    }


    .profile-card-body {

        padding-left: 20px;

        padding-right: 20px;

    }


    .content-body {

        padding-left: 18px;

        padding-right: 18px;

    }


    .edit-actions {

        flex-direction: column-reverse;

    }


    .edit-actions button {

        width: 100%;

    }


    .profile-name {

        font-size: 18px;

    }


    .security-content {

        min-width: 150px;

    }

}

</style>