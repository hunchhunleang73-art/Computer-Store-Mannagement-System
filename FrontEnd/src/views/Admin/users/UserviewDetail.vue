<template>
    <AdminLayout>

        <div class="detail-page">

            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="page-header">

                <div class="header-left">

                    <button type="button" class="back-btn" @click="goBack">
                        <i class="bi bi-arrow-left"></i>
                    </button>

                    <div>
                        <h1 class="page-title">User details</h1>
                        <p class="page-subtitle">View detailed information about this user</p>
                    </div>

                </div>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <Loading v-if="loading" />


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div v-else-if="error" class="error-banner">
                <i class="bi bi-exclamation-triangle"></i>
                {{ error }}
            </div>


            <!-- =====================================================
                 USER DETAILS
            ====================================================== -->

            <div v-else-if="user" class="detail-grid">

                <!-- =================================================
                     PROFILE CARD
                ================================================== -->

                <div class="panel profile-panel">

                    <div class="profile-body">

                        <div class="profile-image-wrapper">

                            <img
                                :src="profileImage(user.profile_image)"
                                :alt="user.name"
                                class="profile-image"
                                @error="handleImageError"
                            />

                            <span class="online-indicator" title="Active"></span>

                        </div>

                        <h4 class="profile-name">{{ user.name }}</h4>

                        <p class="profile-email">
                            <i class="bi bi-envelope"></i>
                            {{ user.email }}
                        </p>

                        <span class="role-tag" :class="roleClass(user.role)">
                            <span class="role-dot"></span>
                            {{ user.role || "User" }}
                        </span>

                        <div class="status-tag">
                            <span class="status-dot"></span>
                            Active
                        </div>

                    </div>

                    <div class="profile-footer">
                        User ID: <strong>#{{ user.id }}</strong>
                    </div>

                </div>


                <!-- =================================================
                     INFORMATION
                ================================================== -->

                <div class="detail-main">

                    <div class="panel">

                        <div class="panel-header">
                            <h2 class="panel-title">Personal information</h2>
                            <p class="panel-subtitle">User account information</p>
                        </div>

                        <div class="info-grid">

                            <div class="info-item">
                                <i class="bi bi-hash"></i>
                                <div>
                                    <small>User ID</small>
                                    <strong>#{{ user.id }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="bi bi-person"></i>
                                <div>
                                    <small>Full name</small>
                                    <strong>{{ user.name || "-" }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="bi bi-envelope"></i>
                                <div>
                                    <small>Email address</small>
                                    <strong class="text-break">{{ user.email || "-" }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <small>Role</small>
                                    <strong class="text-capitalize">{{ user.role || "User" }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="bi bi-check-circle"></i>
                                <div>
                                    <small>Account status</small>
                                    <strong class="text-success">Active</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="bi bi-image"></i>
                                <div>
                                    <small>Profile image</small>
                                    <strong>{{ user.profile_image ? "Available" : "Default image" }}</strong>
                                </div>
                            </div>

                        </div>

                    </div>


                    <!-- =============================================
                         ACCOUNT SUMMARY
                    ============================================== -->

                    <div class="panel">

                        <div class="panel-header">
                            <h2 class="panel-title">Account summary</h2>
                        </div>

                        <div class="summary-grid">

                            <div class="summary-item">
                                <small>Account</small>
                                <strong>Active</strong>
                            </div>

                            <div class="summary-item">
                                <small>Permission</small>
                                <strong class="text-capitalize">{{ user.role || "User" }}</strong>
                            </div>

                            <div class="summary-item">
                                <small>User ID</small>
                                <strong>#{{ user.id }}</strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 USER NOT FOUND
            ====================================================== -->

            <div v-else class="panel">

                <div class="empty-state">
                    <i class="bi bi-person-x"></i>
                    <h6>User not found</h6>
                    <p>The requested user could not be found.</p>

                    <button type="button" class="btn-primary" @click="goBack">
                        <i class="bi bi-arrow-left"></i>
                        Back to users
                    </button>
                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import { computed, onMounted } from "vue";
import { storeToRefs } from "pinia";
import { useRoute, useRouter } from "vue-router";
import { useUserStore } from "@/stores/userStore";
import Loading from "@/components/common/Loading.vue";
import AdminLayout from "@/layouts/AdminLayout.vue";

const route = useRoute();
const router = useRouter();

const userStore = useUserStore();

const { users, loading, error } = storeToRefs(userStore);

const BACKEND_URL = "http://127.0.0.1:8000";

const userId = computed(() => Number(route.params.id));

const user = computed(() => {
    return users.value.find((item) => Number(item.id) === userId.value) || null;
});

const profileImage = (image) => {

    if (!image) {
        return "/default-avatar.png";
    }

    if (image.startsWith("http://") || image.startsWith("https://")) {
        return image;
    }

    return `${BACKEND_URL}/storage/${image}`;

};

const handleImageError = (event) => {
    event.target.src = "/default-avatar.png";
};

const roleClass = (role) => {

    const currentRole = role?.toLowerCase();

    if (currentRole === "admin") {
        return "role-admin";
    }

    if (currentRole === "cashier") {
        return "role-cashier";
    }

    return "role-default";

};

const goBack = () => {
    router.push("/admin/users");
};

onMounted(async () => {

    if (users.value.length === 0) {
        await userStore.fetchUsers();
    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.detail-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 32px 24px 48px;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    color: #18181b;
}

/* =====================================================
   HEADER
===================================================== */

.page-header {
    margin-bottom: 28px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.back-btn {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e4e4e7;
    border-radius: 8px;
    background: #ffffff;
    color: #71717a;
    cursor: pointer;
    transition: all 0.15s ease;
}

.back-btn:hover {
    background: #eef2ff;
    color: #4f46e5;
    border-color: #c7d2fe;
}

.page-title {
    margin: 0 0 2px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.4px;
    color: #18181b;
}

.page-subtitle {
    margin: 0;
    font-size: 13.5px;
    color: #8b8fa8;
}

/* =====================================================
   ERROR
===================================================== */

.error-banner {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 13px 16px;
    border-radius: 10px;
    background: #fef2f2;
    color: #dc2626;
    font-size: 13.5px;
}

/* =====================================================
   GRID
===================================================== */

.detail-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 20px;
    align-items: start;
}

.detail-main {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* =====================================================
   PANEL
===================================================== */

.panel {
    border: 1px solid #e4e4e7;
    border-radius: 12px;
    background: #ffffff;
    overflow: hidden;
}

.panel-header {
    padding: 18px 20px;
    border-bottom: 1px solid #f0f0f3;
}

.panel-title {
    margin: 0 0 2px;
    font-size: 14.5px;
    font-weight: 700;
    color: #18181b;
}

.panel-subtitle {
    margin: 0;
    font-size: 12.5px;
    color: #a1a1aa;
}

/* =====================================================
   PROFILE PANEL
===================================================== */

.profile-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 32px 20px 24px;
}

.profile-image-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    margin-bottom: 16px;
}

.profile-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    background: #f0f0f3;
    border: 3px solid #ffffff;
    box-shadow: 0 0 0 1px #e4e4e7;
}

.online-indicator {
    position: absolute;
    right: 3px;
    bottom: 4px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: #16a34a;
    border: 2.5px solid #ffffff;
}

.profile-name {
    margin: 0 0 4px;
    font-size: 16px;
    font-weight: 700;
    color: #18181b;
}

.profile-email {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0 0 16px;
    font-size: 12.5px;
    color: #a1a1aa;
}

.role-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
    font-size: 12.5px;
    font-weight: 600;
    text-transform: capitalize;
    color: #52525b;
}

.role-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #a1a1aa;
}

.role-admin .role-dot {
    background: #dc2626;
}

.role-cashier .role-dot {
    background: #16a34a;
}

.status-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #16a34a;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #16a34a;
}

.profile-footer {
    padding: 14px 20px;
    border-top: 1px solid #f0f0f3;
    text-align: center;
    font-size: 12.5px;
    color: #a1a1aa;
}

.profile-footer strong {
    color: #52525b;
}

/* =====================================================
   INFO GRID
===================================================== */

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    padding: 20px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border: 1px solid #f0f0f3;
    border-radius: 10px;
    background: #fafafa;
}

.info-item i {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 14.5px;
}

.info-item small {
    display: block;
    margin-bottom: 2px;
    font-size: 11.5px;
    color: #a1a1aa;
}

.info-item strong {
    display: block;
    font-size: 13.5px;
    color: #18181b;
}

.text-break {
    word-break: break-word;
}

.text-success {
    color: #16a34a !important;
}

/* =====================================================
   SUMMARY GRID
===================================================== */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    padding: 20px;
}

.summary-item {
    padding: 14px;
    border: 1px solid #f0f0f3;
    border-radius: 10px;
    background: #fafafa;
}

.summary-item small {
    display: block;
    margin-bottom: 3px;
    font-size: 11.5px;
    color: #a1a1aa;
}

.summary-item strong {
    display: block;
    font-size: 13.5px;
    color: #18181b;
    text-transform: capitalize;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 56px 20px;
    text-align: center;
}

.empty-state i {
    font-size: 28px;
    color: #d4d4d8;
    margin-bottom: 8px;
}

.empty-state h6 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: #52525b;
}

.empty-state p {
    margin: 0 0 18px;
    font-size: 12.5px;
    color: #a1a1aa;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border: none;
    border-radius: 8px;
    background: #4f46e5;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
}

.btn-primary:hover {
    background: #4338ca;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 860px) {

    .detail-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 640px) {

    .detail-page {
        padding: 20px 16px 32px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

}

</style>