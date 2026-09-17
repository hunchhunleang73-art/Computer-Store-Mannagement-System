<template>
    <aside class="admin-sidebar" :class="{ 'sidebar-open': sidebarOpen }">

        <!-- Logo -->
        <div class="sidebar-header">
            <RouterLink to="/admin/dashboard" class="brand" @click="closeSidebar">
                <div class="brand-icon">
                    <i class="bi bi-pc-display-horizontal"></i>
                </div>
                <div class="brand-info">
                    <h5>Computer Store</h5>
                    <span>Admin Panel</span>
                </div>
            </RouterLink>
        </div>

        <!-- Menu -->
        <div class="sidebar-content">

            <!-- Main Menu -->
            <div class="menu-section">
                <div class="section-title">Main Menu</div>

                <RouterLink to="/admin/dashboard" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-grid-1x2-fill"></i></span>
                        <span class="link-text">Dashboard</span>
                    </span>
                </RouterLink>

                <RouterLink to="/cashier/dashboard" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-cash-coin"></i></span>
                        <span class="link-text">Cashier Dashboard</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/users" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-people-fill"></i></span>
                        <span class="link-text">Users</span>
                    </span>
                </RouterLink>
            </div>

            <!-- Catalog: products, categories, brands, specs -->
            <div class="menu-section">
                <div class="section-title">Catalog</div>

                <RouterLink to="/admin/products" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-box-seam-fill"></i></span>
                        <span class="link-text">Products</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/categories" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-grid-fill"></i></span>
                        <span class="link-text">Categories</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/brands" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-tags-fill"></i></span>
                        <span class="link-text">Brands</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/product-specifications" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-list-check"></i></span>
                        <span class="link-text">Specifications</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/cpus" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-cpu-fill"></i></span>
                        <span class="link-text">CPUs</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/rams" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-memory"></i></span>
                        <span class="link-text">RAM</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/storages" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-device-hdd-fill"></i></span>
                        <span class="link-text">Storage</span>
                    </span>
                </RouterLink>
            </div>

            <!-- Sales: customers, customer types, invoices, purchases, suppliers -->
            <div class="menu-section">
                <div class="section-title">Sales</div>

                <RouterLink to="/admin/customers" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-person-heart"></i></span>
                        <span class="link-text">Customers</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/customer-types" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-person-badge-fill"></i></span>
                        <span class="link-text">Customer Types</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/invoices" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-receipt"></i></span>
                        <span class="link-text">Invoices</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/purchases" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-cart-check-fill"></i></span>
                        <span class="link-text">Purchases</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/suppliers" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-truck"></i></span>
                        <span class="link-text">Suppliers</span>
                    </span>
                </RouterLink>
            </div>

            <!-- System: activity logs, reports -->
            <div class="menu-section">
                <div class="section-title">System</div>

                <RouterLink to="/admin/activity-logs" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-clock-history"></i></span>
                        <span class="link-text">Activity Logs</span>
                    </span>
                </RouterLink>

                <RouterLink to="/admin/reports" class="sidebar-link" @click="closeSidebar">
                    <span class="link-left">
                        <span class="link-icon"><i class="bi bi-bar-chart-fill"></i></span>
                        <span class="link-text">Reports</span>
                    </span>
                </RouterLink>
            </div>

        </div>

        <!-- User profile -->
        <div class="sidebar-footer">
            <RouterLink to="/profile" class="admin-profile" @click="closeSidebar">

                <div class="profile-avatar">
                    <img
                        v-if="userAvatar"
                        :src="userAvatar"
                        :alt="userName"
                        class="profile-image"
                        @error="handleImageError"
                    />
                    <i v-else class="bi bi-person-fill"></i>
                    <span class="online-dot"></span>
                </div>

                <div class="profile-info">
                    <strong>{{ userName }}</strong>
                    <span>{{ userRole }}</span>
                </div>

                <span class="profile-more">
                    <i class="bi bi-box-arrow-right"></i>
                </span>

            </RouterLink>
        </div>

    </aside>
</template>

<script setup>
import { computed } from "vue";
import { useAuthStore } from "@/stores/authStore";

const authStore = useAuthStore();

const props = defineProps({
    sidebarOpen: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(["close-sidebar"]);

const closeSidebar = () => {
    emit("close-sidebar");
};

const currentUser = computed(() => authStore.user || {});

const userName = computed(
    () => currentUser.value.name || currentUser.value.username || "Administrator"
);

const userRole = computed(() => {
    const role = currentUser.value.role;

    if (typeof role === "object" && role !== null && role.name) {
        return role.name;
    }

    return role || "Admin";
});

const userAvatar = computed(() => {
    const image = currentUser.value.profile_image;
    if (!image) return null;

    if (image.startsWith("http://") || image.startsWith("https://")) {
        return image;
    }

    return `http://localhost:8000/storage/${image.replace(/^\/+/, "")}`;
});

const handleImageError = (event) => {
    console.error("Profile image failed to load:", event.target.src);
    event.target.style.display = "none";
};
</script>

<style scoped>
.admin-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 240px;
    height: 100vh;
    display: flex;
    flex-direction: column;
    background: #ffffff;
    color: #4b4f6b;
    border-right: 1px solid #eef0f7;
    z-index: 1000;
    overflow: hidden;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Header / brand */
.sidebar-header {
    height: 70px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    width: 100%;
    text-decoration: none;
}

.brand-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #6366f1;
    color: #ffffff;
    font-size: 17px;
}

.brand-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.brand-info h5 {
    margin: 0;
    color: #1e1b3a;
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

.brand-info span {
    margin-top: 1px;
    color: #a6a9c1;
    font-size: 10px;
}

/* Content */
.sidebar-content {
    flex: 1;
    padding: 14px 12px;
    overflow-y: auto;
}

.menu-section {
    margin-bottom: 22px;
}

.section-title {
    padding: 0 12px;
    margin-bottom: 6px;
    color: #b5b8ca;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
}

/* Links */
.sidebar-link {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
    min-height: 38px;
    padding: 6px 10px;
    margin-bottom: 2px;
    border-radius: 9px;
    color: #6b6f8a;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.15s ease, color 0.15s ease;
}

.link-left {
    display: flex;
    align-items: center;
    gap: 11px;
}

.link-icon {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    color: #a6a9c1;
    font-size: 14px;
    transition: background 0.15s ease, color 0.15s ease;
}

.link-text {
    white-space: nowrap;
}

.sidebar-link:hover {
    background: #f7f7fc;
    color: #1e1b3a;
}

.sidebar-link:hover .link-icon {
    color: #6366f1;
}

.sidebar-link.router-link-active {
    background: #6366f1;
    color: #ffffff;
    font-weight: 600;
}

.sidebar-link.router-link-active .link-icon {
    color: #ffffff;
}

/* Footer / profile */
.sidebar-footer {
    flex-shrink: 0;
    padding: 12px;
    border-top: 1px solid #f1f1f7;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: 10px;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease;
}

.admin-profile:hover {
    background: #f7f7fc;
}

.profile-avatar {
    position: relative;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 50%;
    background: #6366f1;
    color: #ffffff;
    font-size: 15px;
}

.profile-image {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 50%;
}

.online-dot {
    position: absolute;
    right: -1px;
    bottom: 0;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    border: 2px solid #ffffff;
    z-index: 2;
}

.profile-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 0;
}

.profile-info strong {
    overflow: hidden;
    color: #1e1b3a;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.profile-info span {
    margin-top: 1px;
    color: #a6a9c1;
    font-size: 10px;
}

.profile-more {
    width: 26px;
    height: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #c3c6d8;
    font-size: 12px;
    transition: color 0.15s ease;
}

.admin-profile:hover .profile-more {
    color: #6366f1;
}

/* Scrollbar */
.sidebar-content::-webkit-scrollbar {
    width: 4px;
}

.sidebar-content::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-content::-webkit-scrollbar-thumb {
    background: #e2e3ee;
    border-radius: 10px;
}

/* Mobile */
@media (max-width: 991px) {
    .admin-sidebar {
        transform: translateX(-100%);
        box-shadow: none;
    }

    .admin-sidebar.sidebar-open {
        transform: translateX(0);
        box-shadow: 8px 0 30px rgba(30, 27, 58, 0.12);
    }
}

@media (max-width: 575px) {
    .admin-sidebar {
        width: 260px;
    }
}
</style>