<script setup>
import { ref } from "vue";

import UserNavbar from "@/components/user/UserNavbar.vue";
import UserSidebar from "@/components/user/UserSidebar.vue";

const sidebarOpen = ref(false);

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

const closeSidebar = () => {
    sidebarOpen.value = false;
};
</script>

<template>

    <div class="user-layout">

        <!-- ================================================= -->
        <!-- NAVBAR -->
        <!-- ================================================= -->

        <UserNavbar
            @toggle-sidebar="toggleSidebar"
        />

        <!-- ================================================= -->
        <!-- SIDEBAR -->
        <!-- ================================================= -->

        <UserSidebar
            :sidebar-open="sidebarOpen"
            @close-sidebar="closeSidebar"
        />

        <!-- ================================================= -->
        <!-- OVERLAY -->
        <!-- ================================================= -->

        <div
            v-if="sidebarOpen"
            class="sidebar-overlay"
            @click="closeSidebar"
        ></div>

        <!-- ================================================= -->
        <!-- MAIN CONTENT -->
        <!-- ================================================= -->

        <main class="user-main">

            <slot />

        </main>

    </div>

</template>

<style scoped>

.user-layout {
    min-height: 100vh;
    background: #f8f9fa;
}

/* ========================================================= */
/* MAIN CONTENT */
/* ========================================================= */

.user-main {
    min-height: 100vh;
    margin-left: 260px;
    padding-top: 70px;
}

/* ========================================================= */
/* OVERLAY */
/* ========================================================= */

.sidebar-overlay {
    display: none;
}

/* ========================================================= */
/* TABLET / MOBILE */
/* ========================================================= */

@media (max-width: 991.98px) {

    .user-main {
        margin-left: 0;
        padding-top: 70px;
    }

    .sidebar-overlay {
        display: block;
        position: fixed;

        top: 0;
        left: 0;
        right: 0;
        bottom: 0;

        background: rgba(0, 0, 0, 0.45);

        z-index: 1035;
    }

}

</style>