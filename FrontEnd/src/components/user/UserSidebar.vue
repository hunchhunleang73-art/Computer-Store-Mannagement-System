<template>
    <!-- =====================================================
         MOBILE OVERLAY
    ====================================================== -->
    <div
        v-if="sidebarOpen"
        class="sidebar-overlay d-lg-none"
        @click="closeSidebar"
    ></div>


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->
    <aside
        class="user-sidebar"
        :class="{ 'sidebar-open': sidebarOpen }"
    >

        <!-- =================================================
             BRAND
        ================================================== -->
        <div class="sidebar-brand">

            <RouterLink
                to="/cashier/dashboard"
                class="brand-link"
                @click="closeSidebar"
            >
                <div class="brand-icon">
                    <i class="bi bi-pc-display"></i>
                </div>

                <div class="brand-content">
                    <div class="brand-name">
                        Computer Store
                    </div>

                    <div class="brand-subtitle">
                        POS System
                    </div>
                </div>
            </RouterLink>


            <!-- Mobile Close -->
            <button
                type="button"
                class="mobile-close d-lg-none"
                @click="closeSidebar"
            >
                <i class="bi bi-x-lg"></i>
            </button>

        </div>


        <!-- =================================================
             USER CARD
        ================================================== -->
        <div class="user-card">

            <div class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="user-details">

                <div class="user-name text-truncate">
                    {{ userName }}
                </div>

                <span class="user-role">
                    {{ userRole }}
                </span>

            </div>

        </div>


        <!-- =================================================
             NAVIGATION
        ================================================== -->
        <div class="sidebar-scroll">

            <!-- =================================================
                 MAIN MENU
            ================================================== -->
            <div class="menu-section">

                <div class="menu-label">
                    Main Menu
                </div>


                <nav class="sidebar-nav">

                    <!-- =========================================
                         DASHBOARD
                    ========================================== -->
                    <RouterLink
                        to="/cashier/dashboard"
                        class="sidebar-link"
                        :class="{
                            active: route.path === '/cashier/dashboard'
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>

                        <span class="sidebar-text">
                            Dashboard
                        </span>
                    </RouterLink>


                    <!-- =========================================
                         NEW INVOICE
                    ========================================== -->
                    <RouterLink
                        to="/cashier/invoices/create"
                        class="sidebar-link"
                        :class="{
                            active: route.path === '/cashier/invoices/create'
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-plus-circle"></i>
                        </span>

                        <span class="sidebar-text">
                            New Invoice
                        </span>
                    </RouterLink>


                    <!-- =========================================
                         INVOICES
                    ========================================== -->
                    <RouterLink
                        to="/cashier/invoices"
                        class="sidebar-link"
                        :class="{
                            active: isActive('/cashier/invoices')
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-receipt"></i>
                        </span>

                        <span class="sidebar-text">
                            Invoices
                        </span>
                    </RouterLink>


                    <!-- =========================================
                         CUSTOMERS
                    ========================================== -->
                    <RouterLink
                        to="/cashier/customers"
                        class="sidebar-link"
                        :class="{
                            active: isActive('/cashier/customers')
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span class="sidebar-text">
                            Customers
                        </span>
                    </RouterLink>


                    <!-- =========================================
                         PRODUCTS
                    ========================================== -->
                    <RouterLink
                        to="/cashier/products"
                        class="sidebar-link"
                        :class="{
                            active: isActive('/cashier/products')
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-box-seam"></i>
                        </span>

                        <span class="sidebar-text">
                            Products
                        </span>
                    </RouterLink>
                    <!-- =========================================
                        PRODUCT SPECIFICATIONS
                    ========================================== -->
                    <RouterLink
                        to="/cashier/product-specifications"
                        class="sidebar-link"
                        :class="{
                            active: isActive('/cashier/product-specifications')
                        }"
                        @click="closeSidebar"
                    >
                        <span class="sidebar-icon">
                            <i class="bi bi-cpu"></i>
                        </span>

                        <span class="sidebar-text">
                            Specifications
                        </span>
                    </RouterLink>

                </nav>

            </div>
        </div>
        <!-- =================================================
             FOOTER
        ================================================== -->
        <div class="sidebar-footer">

            <!-- Admin Dashboard -->
            <RouterLink
                v-if="isAdmin"
                to="/admin/dashboard"
                class="admin-dashboard-btn"
                @click="closeSidebar"
            >
                <span class="sidebar-icon">
                    <i class="bi bi-speedometer2"></i>
                </span>

                <span>
                    Admin Dashboard
                </span>
            </RouterLink>


            <!-- Logout -->
            <button
                type="button"
                class="logout-btn"
                @click="logout"
            >
                <span class="sidebar-icon">
                    <i class="bi bi-box-arrow-right"></i>
                </span>

                <span>
                    Logout
                </span>
            </button>

        </div>

    </aside>
</template>


<script setup>

import { computed } from "vue";

import {
    useRoute,
    useRouter
} from "vue-router";

import { useAuthStore } from "@/stores/authStore";


// =====================================================
// PROPS
// =====================================================

defineProps({
    sidebarOpen: {
        type: Boolean,
        default: false
    }
});


// =====================================================
// EMITS
// =====================================================

const emit = defineEmits([
    "close-sidebar"
]);


// =====================================================
// ROUTER
// =====================================================

const route = useRoute();

const router = useRouter();


// =====================================================
// AUTH STORE
// =====================================================

const authStore = useAuthStore();


// =====================================================
// USER
// =====================================================

const user = computed(() => {
    return authStore.user || {};
});


// =====================================================
// USER NAME
// =====================================================

const userName = computed(() => {

    return (
        user.value?.name ||
        user.value?.username ||
        "Cashier"
    );

});


// =====================================================
// USER ROLE
// =====================================================

const userRole = computed(() => {

    return (
        user.value?.role?.name ||
        user.value?.role ||
        "Cashier"
    );

});


// =====================================================
// CHECK ADMIN
// =====================================================

const isAdmin = computed(() => {

    const role = String(userRole.value)
        .trim()
        .toLowerCase();

    return role === "admin";

});


// =====================================================
// ACTIVE MENU
// =====================================================

const isActive = (path) => {

    return (
        route.path === path ||
        route.path.startsWith(`${path}/`)
    );

};


// =====================================================
// CLOSE SIDEBAR
// =====================================================

const closeSidebar = () => {

    emit("close-sidebar");

};


// =====================================================
// LOGOUT
// =====================================================

const logout = async () => {

    try {

        await authStore.logout();

    } catch (error) {

        console.error(
            "Logout error:",
            error
        );

    } finally {

        router.push("/login");

    }

};

</script>


<style scoped>

/* =====================================================
   SIDEBAR VARIABLES
===================================================== */

.user-sidebar {

    --sidebar-width: 250px;

    --sidebar-bg: #ffffff;

    --border-color: #e2e8f0;

    --text: #1e293b;

    --text-muted: #64748b;

    --primary: #6366f1;

    --primary-light: #4f46e5;

    --primary-bg: #eef2ff;

    --danger: #ef4444;


    width: var(--sidebar-width);

    height: 100vh;

    position: fixed;

    top: 0;
    left: 0;

    z-index: 1050;

    display: flex;

    flex-direction: column;

    background: var(--sidebar-bg);

    color: var(--text);

    border-right: 1px solid var(--border-color);

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        sans-serif;

    transition:
        transform 0.25s ease;

}


/* =====================================================
   BRAND
===================================================== */

.sidebar-brand {

    height: 76px;

    padding: 15px 17px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom: 1px solid var(--border-color);

}


.brand-link {

    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;

    text-decoration: none;

    color: var(--text);

}


.brand-link:hover {

    color: var(--text);

}


.brand-icon {

    width: 42px;

    height: 42px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #4f46e5
        );

    color: #ffffff;

    font-size: 19px;

    box-shadow:
        0 7px 18px
        rgba(99, 102, 241, .20);

}


.brand-content {

    min-width: 0;

}


.brand-name {

    font-size: 15px;

    font-weight: 700;

    line-height: 1.2;

    white-space: nowrap;

    color: #1e293b;

}


.brand-subtitle {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 11px;

}


/* =====================================================
   MOBILE CLOSE
===================================================== */

.mobile-close {

    width: 34px;

    height: 34px;

    display: flex;

    align-items: center;

    justify-content: center;

    border: 0;

    border-radius: 8px;

    color: #64748b;

    background: transparent;

}


.mobile-close:hover {

    color: #1e293b;

    background: #f1f5f9;

}


/* =====================================================
   USER CARD
===================================================== */

.user-card {

    margin: 14px 12px;

    padding: 11px;

    display: flex;

    align-items: center;

    gap: 11px;

    border-radius: 11px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

}


.user-avatar {

    width: 39px;

    height: 39px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 17px;

}


.user-details {

    min-width: 0;

}


.user-name {

    font-size: 13px;

    font-weight: 600;

    color: #1e293b;

}


.user-role {

    display: inline-block;

    margin-top: 4px;

    padding: 2px 7px;

    border-radius: 20px;

    background: #e2e8f0;

    color: #64748b;

    font-size: 10px;

    font-weight: 500;

    text-transform: capitalize;

}


/* =====================================================
   SCROLL
===================================================== */

.sidebar-scroll {

    flex: 1;

    overflow-y: auto;

    overflow-x: hidden;

    padding: 5px 11px 15px;

}


.sidebar-scroll::-webkit-scrollbar {

    width: 4px;

}


.sidebar-scroll::-webkit-scrollbar-track {

    background: transparent;

}


.sidebar-scroll::-webkit-scrollbar-thumb {

    background: #cbd5e1;

    border-radius: 10px;

}


/* =====================================================
   SECTION
===================================================== */

.menu-section {

    margin-bottom: 18px;

}


.admin-section {

    margin-top: 4px;

}


.account-section {

    margin-top: 8px;

}


.menu-label {

    padding: 0 11px 8px;

    color: #94a3b8;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: .8px;

    text-transform: uppercase;

}


/* =====================================================
   NAV
===================================================== */

.sidebar-nav {

    display: flex;

    flex-direction: column;

    gap: 2px;

}


/* =====================================================
   LINK
===================================================== */

.sidebar-link {

    position: relative;

    min-height: 42px;

    padding: 8px 11px;

    display: flex;

    align-items: center;

    gap: 11px;

    border-radius: 9px;

    color: #64748b;

    text-decoration: none;

    font-size: 13px;

    font-weight: 500;

    transition: all .15s ease;

}


.sidebar-link:hover {

    color: #1e293b;

    background: #f8fafc;

    transform: translateX(2px);

}


.sidebar-icon {

    width: 21px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 16px;

    color: #94a3b8;

    transition: color .15s ease;

}


.sidebar-link:hover .sidebar-icon {

    color: #64748b;

}


/* =====================================================
   ACTIVE
===================================================== */

.sidebar-link.active {

    color: #4f46e5;

    background: #eef2ff;

    font-weight: 600;

}


.sidebar-link.active .sidebar-icon {

    color: #4f46e5;

}


.sidebar-link.active::before {

    content: "";

    position: absolute;

    left: 0;

    top: 8px;

    bottom: 8px;

    width: 3px;

    border-radius: 0 4px 4px 0;

    background: #6366f1;

}


/* =====================================================
   FOOTER
===================================================== */

.sidebar-footer {

    padding: 12px;

    border-top: 1px solid #e2e8f0;

    background: #ffffff;

}


/* =====================================================
   ADMIN DASHBOARD
===================================================== */

.admin-dashboard-btn {

    width: 100%;

    min-height: 42px;

    margin-bottom: 6px;

    padding: 8px 11px;

    display: flex;

    align-items: center;

    gap: 11px;

    border-radius: 9px;

    color: #4f46e5;

    background: #eef2ff;

    border: 1px solid #e0e7ff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition: all .15s ease;

}


.admin-dashboard-btn:hover {

    color: #4338ca;

    background: #e0e7ff;

    transform: translateX(2px);

}


.admin-dashboard-btn .sidebar-icon {

    color: #4f46e5;

}


/* =====================================================
   LOGOUT
===================================================== */

.logout-btn {

    width: 100%;

    min-height: 42px;

    padding: 8px 11px;

    display: flex;

    align-items: center;

    gap: 11px;

    border: 0;

    border-radius: 9px;

    background: transparent;

    color: #64748b;

    font-size: 13px;

    font-weight: 500;

    text-align: left;

    transition: all .15s ease;

}


.logout-btn:hover {

    color: #ef4444;

    background: #fef2f2;

}


.logout-btn:hover .sidebar-icon {

    color: #ef4444;

}


/* =====================================================
   MOBILE OVERLAY
===================================================== */

.sidebar-overlay {

    position: fixed;

    inset: 0;

    z-index: 1040;

    background: rgba(15, 23, 42, .45);

    backdrop-filter: blur(2px);

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 991.98px) {

    .user-sidebar {

        transform: translateX(-100%);

        box-shadow:
            8px 0 30px
            rgba(15, 23, 42, .15);

    }


    .user-sidebar.sidebar-open {

        transform: translateX(0);

    }

}


/* =====================================================
   DESKTOP
===================================================== */

@media (min-width: 992px) {

    .user-sidebar {

        transform: translateX(0);

    }

}

</style>