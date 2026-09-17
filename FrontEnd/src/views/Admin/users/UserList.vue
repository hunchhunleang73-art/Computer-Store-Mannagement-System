<template>
    <AdminLayout>

        <div class="users-page">

            <!-- =====================================================
                 SUCCESS ALERT
            ====================================================== -->

            <div
                v-if="successMessage"
                class="alert alert-success alert-dismissible fade show shadow-sm"
                role="alert"
            >
                <i class="bi bi-check-circle-fill me-2"></i>

                <strong>Success!</strong>
                {{ successMessage }}

                <button
                    type="button"
                    class="btn-close"
                    @click="successMessage = ''"
                ></button>
            </div>


            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="page-header">

                <div>
                    <h1 class="page-title">
                        Users
                    </h1>

                    <p class="page-subtitle">
                        Manage and view all registered users
                    </p>
                </div>


                <div class="header-actions">

                    <div class="stat-pill">

                        <span class="stat-value">
                            {{ users.length }}
                        </span>

                        <span class="stat-label">
                            total
                        </span>

                    </div>


                    <button
                        type="button"
                        class="btn-primary"
                        @click="addNewUser"
                    >

                        <i class="bi bi-plus-lg"></i>

                        Add user

                    </button>

                </div>

            </div>


            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <Loading v-if="loading" />


            <!-- =====================================================
                 ERROR
            ====================================================== -->

            <div
                v-else-if="error"
                class="error-banner"
            >

                <i class="bi bi-exclamation-triangle"></i>

                {{ error }}

            </div>


            <!-- =====================================================
                 USERS PANEL
            ====================================================== -->

            <div
                v-else
                class="panel"
            >

                <!-- =================================================
                     TOOLBAR
                ================================================== -->

                <div class="panel-toolbar">

                    <div class="search-field">

                        <i class="bi bi-search"></i>

                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by name, email or role"
                        />

                        <button
                            v-if="search"
                            type="button"
                            class="clear-btn"
                            @click="search = ''"
                        >

                            <i class="bi bi-x"></i>

                        </button>

                    </div>


                    <span class="result-count">

                        {{ filteredUsers.length }}
                        of
                        {{ users.length }}

                    </span>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div class="table-scroll">

                    <table class="users-table">

                        <thead>

                            <tr>

                                <th>
                                    User
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    Role
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="col-action">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <!-- =================================================
                                 USERS
                            ================================================== -->

                            <tr
                                v-for="user in filteredUsers"
                                :key="user.id"
                            >

                                <!-- USER -->

                                <td>

                                    <div class="user-cell">

                                        <!-- PROFILE IMAGE -->

                                        <img
                                            v-if="user.profile_image"
                                            :src="
                                                profileImage(
                                                    user.profile_image
                                                )
                                            "
                                            :alt="user.name"
                                            class="avatar"
                                            @error="handleImageError"
                                        />


                                        <!-- FALLBACK -->

                                        <div
                                            v-else
                                            class="avatar avatar-fallback"
                                        >

                                            {{ initials(user.name) }}

                                        </div>


                                        <!-- USER INFO -->

                                        <div class="user-meta">

                                            <span class="user-name">
                                                {{ user.name }}
                                            </span>

                                            <span class="user-id">
                                                #{{ user.id }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                <!-- EMAIL -->

                                <td class="text-muted">

                                    {{ user.email }}

                                </td>


                                <!-- ROLE -->

                                <td>

                                    <span
                                        class="role-tag"
                                        :class="
                                            roleClass(
                                                user.role
                                            )
                                        "
                                    >

                                        <span
                                            class="role-dot"
                                        ></span>

                                        {{ user.role }}

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="status-tag">

                                        <span
                                            class="status-dot"
                                        ></span>

                                        Active

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td class="col-action">

                                    <div class="action-group">

                                        <!-- VIEW -->

                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="View"
                                            @click="viewUser(user)"
                                        >

                                            <i class="bi bi-eye"></i>

                                        </button>


                                        <!-- EDIT -->

                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="Edit"
                                            @click="editUser(user)"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </button>


                                        <!-- DELETE -->

                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            @click="deleteUser(user)"
                                        >

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <!-- =================================================
                                 EMPTY
                            ================================================== -->

                            <tr
                                v-if="
                                    filteredUsers.length === 0
                                "
                            >

                                <td colspan="5">

                                    <div class="empty-state">

                                        <i class="bi bi-people"></i>

                                        <h6>
                                            No users found
                                        </h6>

                                        <p>
                                            Try a different search term.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount
} from "vue";

import {
    storeToRefs
} from "pinia";

import {
    useRouter,
    useRoute
} from "vue-router";

import {
    useUserStore
} from "@/stores/userStore";

import Loading
    from "@/components/common/Loading.vue";

import AdminLayout
    from "@/layouts/AdminLayout.vue";


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();

const route = useRoute();


// =====================================================
// STORE
// =====================================================

const userStore = useUserStore();


// =====================================================
// STORE REFS
// =====================================================

const {
    users,
    loading,
    error
} = storeToRefs(userStore);


// =====================================================
// SEARCH
// =====================================================

const search = ref("");


// =====================================================
// SUCCESS MESSAGE
// =====================================================

const successMessage = ref("");

let successTimer = null;


// =====================================================
// SHOW SUCCESS MESSAGE
// =====================================================

const showSuccess = (message) => {

    successMessage.value = message;


    // Clear previous timer

    if (successTimer) {

        clearTimeout(successTimer);

    }


    // Hide after 4 seconds

    successTimer = setTimeout(() => {

        successMessage.value = "";

    }, 4000);

};


// =====================================================
// CHECK ROUTER MESSAGE
// =====================================================

const checkSuccessMessage = () => {

    const message = route.query.success;


    if (!message) {

        return;

    }


    showSuccess(message);


    // Remove query parameter
    // without reloading page

    router.replace({
        query: {}
    });

};


// =====================================================
// BACKEND URL
// =====================================================

const BACKEND_URL =
    "http://127.0.0.1:8000";


// =====================================================
// FILTER USERS
// =====================================================

const filteredUsers = computed(() => {

    const keyword =
        search.value
            .toLowerCase()
            .trim();


    if (!keyword) {

        return users.value;

    }


    return users.value.filter(
        (user) => {

            const name =
                user.name
                    ?.toLowerCase() || "";

            const email =
                user.email
                    ?.toLowerCase() || "";

            const role =
                user.role
                    ?.toLowerCase() || "";


            return (
                name.includes(keyword) ||
                email.includes(keyword) ||
                role.includes(keyword)
            );

        }
    );

});


// =====================================================
// PROFILE IMAGE
// =====================================================

const profileImage = (image) => {

    if (!image) {

        return "/default-avatar.png";

    }


    if (
        image.startsWith("http://") ||
        image.startsWith("https://")
    ) {

        return image;

    }


    if (
        image.startsWith("/storage/")
    ) {

        return `${BACKEND_URL}${image}`;

    }


    if (
        image.startsWith("storage/")
    ) {

        return `${BACKEND_URL}/${image}`;

    }


    return `${BACKEND_URL}/storage/${image}`;

};


// =====================================================
// IMAGE ERROR
// =====================================================

const handleImageError = (event) => {

    event.target.onerror = null;

    event.target.src =
        "/default-avatar.png";

};


// =====================================================
// INITIALS
// =====================================================

const initials = (name) => {

    if (!name) {

        return "?";

    }


    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map(
            part =>
                part[0]?.toUpperCase()
        )
        .join("");

};


// =====================================================
// ROLE CLASS
// =====================================================

const roleClass = (role) => {

    const currentRole =
        role?.toLowerCase();


    if (
        currentRole === "admin"
    ) {

        return "role-admin";

    }


    if (
        currentRole === "cashier"
    ) {

        return "role-cashier";

    }


    return "role-default";

};


// =====================================================
// ADD USER
// =====================================================

const addNewUser = () => {

    router.push({
        name: "AddNewUser"
    });

};


// =====================================================
// VIEW USER
// =====================================================

const viewUser = (user) => {

    router.push({

        name: "UserDetail",

        params: {
            id: user.id
        }

    });

};


// =====================================================
// EDIT USER
// =====================================================

const editUser = (user) => {

    router.push({

        name: "EditUser",

        params: {
            id: user.id
        }

    });

};


// =====================================================
// DELETE USER
// =====================================================

const deleteUser = async (user) => {

    const confirmed = window.confirm(
        `Are you sure you want to delete "${user.name}"?`
    );

    if (!confirmed) {
        return;
    }

    try {

        await userStore.deleteUser(user.id);

        showSuccess(
            `"${user.name}" was deleted successfully.`
        );

    } catch (err) {

        console.error(
            "Delete User Error:",
            err.response?.data || err
        );

    }

};


// =====================================================
// FETCH USERS
// =====================================================

onMounted(async () => {

    try {

        await userStore.fetchUsers();

        checkSuccessMessage();

    }

    catch (err) {

        console.error(
            "Fetch Users Error:",
            err.response?.data || err
        );

    }

});


// =====================================================
// CLEANUP
// =====================================================

onBeforeUnmount(() => {

    if (successTimer) {

        clearTimeout(successTimer);

    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.users-page {

    max-width: 1200px;

    margin: 0 auto;

    padding: 32px 24px 48px;

    font-family:
        "Inter",
        -apple-system,
        BlinkMacSystemFont,
        sans-serif;

    color: #18181b;

}


/* =====================================================
   SUCCESS ALERT
===================================================== */

.alert-success {

    border: none;

    border-left: 4px solid #198754;

    border-radius: 8px;

    font-size: 14px;

}


/* =====================================================
   HEADER
===================================================== */

.page-header {

    display: flex;

    flex-wrap: wrap;

    align-items: flex-end;

    justify-content: space-between;

    gap: 16px;

    margin-bottom: 28px;

}


.page-title {

    margin: 0 0 4px;

    font-size: 24px;

    font-weight: 700;

    letter-spacing: -0.4px;

    color: #18181b;

}


.page-subtitle {

    margin: 0;

    font-size: 13.5px;

    color: #8b8fa8;

}


.header-actions {

    display: flex;

    align-items: center;

    gap: 12px;

}


.stat-pill {

    display: flex;

    align-items: baseline;

    gap: 5px;

    padding: 8px 14px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

}


.stat-value {

    font-size: 15px;

    font-weight: 700;

    color: #18181b;

}


.stat-label {

    font-size: 12px;

    color: #a1a1aa;

}


/* =====================================================
   BUTTON
===================================================== */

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

    transition:
        background 0.15s ease;

}


.btn-primary:hover {

    background: #4338ca;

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
   PANEL
===================================================== */

.panel {

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

    overflow: hidden;

}


/* =====================================================
   TOOLBAR
===================================================== */

.panel-toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    padding: 16px 20px;

    border-bottom: 1px solid #f0f0f3;

}


.search-field {

    display: flex;

    align-items: center;

    gap: 9px;

    width: 100%;

    max-width: 340px;

    height: 38px;

    padding: 0 12px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #fafafa;

}


.search-field:focus-within {

    border-color: #c7d2fe;

    background: #ffffff;

}


.search-field i {

    color: #a1a1aa;

    font-size: 13.5px;

}


.search-field input {

    flex: 1;

    min-width: 0;

    height: 100%;

    border: none;

    outline: none;

    background: transparent;

    font-size: 13.5px;

    color: #18181b;

}


.search-field input::placeholder {

    color: #c3c3cc;

}


.clear-btn {

    border: none;

    background: transparent;

    color: #a1a1aa;

    cursor: pointer;

    display: flex;

}


.result-count {

    flex-shrink: 0;

    font-size: 12.5px;

    color: #a1a1aa;

}


/* =====================================================
   TABLE
===================================================== */

.table-scroll {

    overflow-x: auto;

}


.users-table {

    width: 100%;

    min-width: 760px;

    border-collapse: collapse;

}


.users-table thead th {

    padding: 10px 20px;

    text-align: left;

    font-size: 11px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 0.5px;

    color: #a1a1aa;

    background: #fafafa;

    border-bottom: 1px solid #f0f0f3;

    white-space: nowrap;

}


.users-table tbody td {

    padding: 14px 20px;

    border-bottom: 1px solid #f4f4f6;

    font-size: 13.5px;

    vertical-align: middle;

}


.users-table tbody tr:last-child td {

    border-bottom: none;

}


.users-table tbody tr:hover {

    background: #fafafa;

}


.text-muted {

    color: #71717a;

}


/* =====================================================
   USER
===================================================== */

.user-cell {

    display: flex;

    align-items: center;

    gap: 11px;

}


.avatar {

    width: 36px;

    height: 36px;

    min-width: 36px;

    border-radius: 50%;

    object-fit: cover;

    background: #f0f0f3;

}


.avatar-fallback {

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 12px;

    font-weight: 700;

}


.user-meta {

    display: flex;

    flex-direction: column;

    line-height: 1.35;

}


.user-name {

    font-weight: 600;

    color: #18181b;

}


.user-id {

    font-size: 11.5px;

    color: #a1a1aa;

}


/* =====================================================
   ROLE
===================================================== */

.role-tag {

    display: inline-flex;

    align-items: center;

    gap: 6px;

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


/* =====================================================
   STATUS
===================================================== */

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


/* =====================================================
   ACTIONS
===================================================== */

.col-action {

    width: 1%;

    white-space: nowrap;

}


.action-group {

    display: flex;

    gap: 4px;

}


.icon-btn {

    width: 30px;

    height: 30px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border: none;

    border-radius: 7px;

    background: transparent;

    color: #a1a1aa;

    cursor: pointer;

    transition: all 0.15s ease;

}


.icon-btn:hover {

    background: #eef2ff;

    color: #4f46e5;

}


.icon-btn-danger:hover {

    background: #fef2f2;

    color: #dc2626;

}


/* =====================================================
   EMPTY
===================================================== */

.empty-state {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 4px;

    padding: 48px 20px;

    text-align: center;

}


.empty-state i {

    font-size: 26px;

    color: #d4d4d8;

    margin-bottom: 6px;

}


.empty-state h6 {

    margin: 0;

    font-size: 14px;

    font-weight: 700;

    color: #52525b;

}


.empty-state p {

    margin: 0;

    font-size: 12.5px;

    color: #a1a1aa;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 640px) {

    .users-page {

        padding: 20px 16px 32px;

    }


    .page-header {

        align-items: flex-start;

    }


    .header-actions {

        width: 100%;

        justify-content: space-between;

    }

}

</style>