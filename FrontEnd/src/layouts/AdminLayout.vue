<template>

    <div class="admin-layout">

        <!-- ================================================= -->
        <!-- SIDEBAR -->
        <!-- ================================================= -->

        <AdminSidebar
            :sidebar-open="sidebarOpen"
            @close-sidebar="closeSidebar"
        />


        <!-- ================================================= -->
        <!-- MAIN AREA -->
        <!-- ================================================= -->

        <div class="admin-main">

            <!-- ================================================= -->
            <!-- NAVBAR -->
            <!-- ================================================= -->

            <div class="admin-navbar-wrapper">

                <AdminNavbar
                    @toggle-sidebar="toggleSidebar"
                />

            </div>


            <!-- ================================================= -->
            <!-- SCROLLABLE PAGE CONTENT -->
            <!-- ================================================= -->

            <main class="admin-content">

                <slot />

            </main>

        </div>

    </div>

</template>


<script setup>

import { ref } from "vue";

import AdminSidebar
    from "@/components/admin/AdminSidebar.vue";

import AdminNavbar
    from "@/components/admin/AdminNavbar.vue";


// =====================================================
// SIDEBAR STATE
// =====================================================

const sidebarOpen = ref(false);


// =====================================================
// TOGGLE SIDEBAR
// =====================================================

const toggleSidebar = () => {

    sidebarOpen.value =
        !sidebarOpen.value;

};


// =====================================================
// CLOSE SIDEBAR
// =====================================================

const closeSidebar = () => {

    sidebarOpen.value = false;

};

</script>


<style scoped>

/* =====================================================
   BOX SIZING
===================================================== */

.admin-layout,
.admin-layout *,
.admin-layout *::before,
.admin-layout *::after {
    box-sizing: border-box;
}


/* =====================================================
   MAIN LAYOUT
===================================================== */

.admin-layout {

    position: relative;

    width: 100%;
    max-width: 100%;

    height: 100vh;

    margin: 0;
    padding: 0;

    background: #f8fafc;

    overflow: hidden;
}


/* =====================================================
   MAIN AREA
===================================================== */

.admin-main {

    width: calc(100% - 250px);
    max-width: calc(100% - 250px);

    height: 100vh;

    min-width: 0;

    margin-left: 250px;

    display: flex;
    flex-direction: column;

    overflow: hidden;

    transition:
        width 0.3s ease,
        margin-left 0.3s ease;
}


/* =====================================================
   NAVBAR WRAPPER
===================================================== */

.admin-navbar-wrapper {

    position: relative;

    width: 100%;
    max-width: 100%;

    height: 70px;

    flex: 0 0 70px;

    z-index: 1030;

    overflow: visible;
}


/* =====================================================
   NAVBAR
===================================================== */

.admin-navbar-wrapper :deep(.admin-navbar) {

    width: 100%;
    max-width: 100%;

    height: 70px;

    position: relative;

    top: auto;

    z-index: 1030;
}


/* =====================================================
   SCROLLABLE CONTENT
===================================================== */

.admin-content {

    width: 100%;
    max-width: 100%;

    min-width: 0;

    flex: 1 1 auto;

    min-height: 0;

    padding: 24px;

    background: #f8fafc;

    overflow-y: auto;

    overflow-x: hidden;

    scrollbar-width: thin;
}


/* =====================================================
   WEBKIT SCROLLBAR
===================================================== */

.admin-content::-webkit-scrollbar {

    width: 7px;

}

.admin-content::-webkit-scrollbar-track {

    background: #f8fafc;

}

.admin-content::-webkit-scrollbar-thumb {

    background: #cbd5e1;

    border-radius: 10px;

}

.admin-content::-webkit-scrollbar-thumb:hover {

    background: #94a3b8;

}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 991px) {

    .admin-main {

        width: 100%;
        max-width: 100%;

        margin-left: 0;

    }


    .admin-navbar-wrapper {

        height: 68px;

        flex: 0 0 68px;

    }


    .admin-navbar-wrapper :deep(.admin-navbar) {

        height: 68px;

    }


    .admin-content {

        padding: 20px;

    }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 575px) {

    .admin-navbar-wrapper {

        height: 64px;

        flex: 0 0 64px;

    }


    .admin-navbar-wrapper :deep(.admin-navbar) {

        height: 64px;

    }


    .admin-content {

        padding: 16px 12px;

    }

}


/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 380px) {

    .admin-content {

        padding: 12px 8px;

    }

}

</style>