```vue
<template>
  <nav
    class="navbar navbar-expand-lg bg-white border-bottom shadow-sm admin-navbar"
  >
    <div class="container-fluid navbar-container px-3 px-md-4">
      <!-- ================================================= -->
      <!-- LEFT -->
      <!-- ================================================= -->

      <div class="navbar-left d-flex align-items-center">
        <!-- MOBILE MENU -->

        <button
          type="button"
          class="btn btn-light d-lg-none me-2 menu-button"
          @click="toggleSidebar"
          title="Open menu"
        >
          <i class="bi bi-list fs-5"></i>
        </button>

        <!-- TITLE -->

        <div class="navbar-title d-flex flex-column">
          <span class="fw-bold text-dark"> Computer Store </span>

          <small class="text-secondary"> Administration </small>
        </div>
      </div>

      <!-- ================================================= -->
      <!-- RIGHT -->
      <!-- ================================================= -->

      <div class="navbar-right d-flex align-items-center gap-2">
        <!-- ================================================= -->
        <!-- NOTIFICATION -->
        <!-- ================================================= -->

        <div class="dropdown notification-dropdown">
          <button
            type="button"
            class="btn btn-light position-relative d-flex align-items-center justify-content-center notification-button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            title="Notifications"
          >
            <i
              class="bi bi-bell text-secondary"
              :class="{
                'bell-shake': unreadCount > 0,
              }"
            ></i>

            <!-- UNREAD BADGE -->

            <span
              v-if="unreadCount > 0"
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-count"
            >
              {{ unreadCount > 99 ? "99+" : unreadCount }}
            </span>
          </button>

          <!-- ================================================= -->
          <!-- NOTIFICATION DROPDOWN -->
          <!-- ================================================= -->

          <div
            class="dropdown-menu dropdown-menu-end shadow border-0 notification-menu"
          >
            <!-- HEADER -->

            <div
              class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom"
            >
              <div>
                <strong class="small"> Notifications </strong>

                <div class="text-muted notification-subtitle">
                  Recent activity
                </div>
              </div>

              <span v-if="unreadCount > 0" class="badge bg-danger rounded-pill">
                {{ unreadCount }}
              </span>
            </div>

            <!-- ================================================= -->
            <!-- LOADING -->
            <!-- ================================================= -->

            <div v-if="notificationLoading" class="text-center text-muted py-4">
              <div class="spinner-border spinner-border-sm mb-2"></div>

              <div class="small">Loading notifications...</div>
            </div>

            <!-- ================================================= -->
            <!-- NO NOTIFICATIONS -->
            <!-- ================================================= -->

            <div
              v-else-if="notifications.length === 0"
              class="text-center text-muted py-4 px-3"
            >
              <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>

              <div class="small">No new notifications</div>
            </div>

            <!-- ================================================= -->
            <!-- NOTIFICATIONS -->
            <!-- ================================================= -->

            <div v-else class="notification-list">
              <div
                v-for="notification in notifications"
                :key="notification.id"
                class="notification-item"
                :class="{
                  'notification-unread': !notification.read,
                }"
                @click="openNotification(notification)"
              >
                <!-- ICON -->

                <div
                  class="notification-icon d-flex align-items-center justify-content-center"
                >
                  <i class="bi bi-receipt"></i>
                </div>

                <!-- CONTENT -->

                <div class="notification-content">
                  <div class="fw-semibold notification-title">
                    New Invoice Created
                  </div>

                  <div class="text-muted notification-message">
                    Invoice

                    <strong>
                      {{ notification.invoice_no }}
                    </strong>

                    was created by

                    <strong>
                      {{ notification.cashier_name }}
                    </strong>
                  </div>

                  <div class="notification-meta">
                    Amount:

                    <strong>
                      ${{ Number(notification.total_amount || 0).toFixed(2) }}
                    </strong>

                    ·

                    {{ formatNotificationDate(notification.created_at) }}
                  </div>
                </div>

                <!-- UNREAD DOT -->

                <div
                  v-if="!notification.read"
                  class="notification-unread-dot"
                  title="Unread"
                ></div>
              </div>
            </div>

            <!-- ================================================= -->
            <!-- FOOTER -->
            <!-- ================================================= -->

            <div v-if="notifications.length > 0" class="border-top text-center">
              <button
                type="button"
                class="btn btn-sm btn-link text-decoration-none"
                :disabled="notificationClearing"
                @click.stop="clearNotifications"
              >
                <span
                  v-if="notificationClearing"
                  class="spinner-border spinner-border-sm me-1"
                ></span>

                {{
                  notificationClearing ? "Clearing..." : "Clear notifications"
                }}
              </button>
            </div>
          </div>
        </div>

        <!-- ================================================= -->
        <!-- DIVIDER -->
        <!-- ================================================= -->

        <div class="vr mx-1 navbar-divider"></div>

        <!-- ================================================= -->
        <!-- PROFILE DROPDOWN -->
        <!-- ================================================= -->

        <div class="dropdown profile-dropdown">
          <!-- PROFILE BUTTON -->

          <button
            type="button"
            class="btn btn-light d-flex align-items-center gap-2 border-0 profile-button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
          >
            <!-- AVATAR -->

            <div class="profile-avatar">
              <img
                v-if="profileImage"
                :src="profileImage"
                :alt="displayName"
                @error="handleImageError"
              />

              <span v-else>
                {{ userInitials }}
              </span>
            </div>

            <!-- USER INFO -->

            <div class="text-start d-none d-sm-flex flex-column profile-info">
              <strong class="text-dark">
                {{ displayName }}
              </strong>

              <span class="text-secondary d-flex align-items-center gap-1">
                <i class="bi bi-shield-check text-primary"></i>

                {{ displayRole }}
              </span>
            </div>

            <!-- ARROW -->

            <i class="bi bi-chevron-down text-secondary ms-1 profile-arrow"></i>
          </button>

          <!-- PROFILE MENU -->

          <div
            class="dropdown-menu dropdown-menu-end shadow border-0 p-2 profile-menu"
          >
            <!-- HEADER -->

            <div class="px-2 py-2">
              <div class="d-flex align-items-center">
                <div class="dropdown-avatar me-2">
                  <img
                    v-if="profileImage"
                    :src="profileImage"
                    :alt="displayName"
                    @error="handleImageError"
                  />

                  <span v-else>
                    {{ userInitials }}
                  </span>
                </div>

                <div class="overflow-hidden dropdown-user-info">
                  <div
                    class="fw-semibold text-dark text-truncate dropdown-name"
                  >
                    {{ displayName }}
                  </div>

                  <div class="text-muted text-truncate dropdown-email">
                    {{ displayEmail }}
                  </div>
                </div>
              </div>
            </div>

            <hr class="dropdown-divider" />

            <!-- PROFILE -->

            <button
              type="button"
              class="dropdown-item rounded d-flex align-items-center gap-2 py-2"
              @click="goToProfile"
            >
              <i class="bi bi-person text-secondary"></i>

              <span> My Profile </span>
            </button>

            <!-- SETTINGS -->

            <button
              type="button"
              class="dropdown-item rounded d-flex align-items-center gap-2 py-2"
              @click="goToSettings"
            >
              <i class="bi bi-gear text-secondary"></i>

              <span> Settings </span>
            </button>

            <hr class="dropdown-divider" />

            <!-- LOGOUT -->

            <button
              type="button"
              class="dropdown-item rounded d-flex align-items-center gap-2 py-2 text-danger"
              :disabled="loggingOut"
              @click="logout"
            >
              <span
                v-if="loggingOut"
                class="spinner-border spinner-border-sm"
              ></span>

              <i v-else class="bi bi-box-arrow-right"></i>

              <span>
                {{ loggingOut ? "Logging out..." : "Logout" }}
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from "vue";

import { useRouter } from "vue-router";

import api from "@/services/axios";

import { useAuthStore } from "@/stores/authStore";

// =====================================================
// ROUTER
// =====================================================

const router = useRouter();

// =====================================================
// AUTH STORE
// =====================================================

const authStore = useAuthStore();

// =====================================================
// EMIT
// =====================================================

const emit = defineEmits(["toggle-sidebar"]);

// =====================================================
// NOTIFICATIONS
// =====================================================

const notifications = ref([]);

const notificationInterval = ref(null);

const notificationLoading = ref(false);

const notificationClearing = ref(false);

const notificationRequestRunning = ref(false);

// =====================================================
// CLEARED NOTIFICATIONS
// =====================================================
//
// These IDs are hidden locally after clicking
// "Clear notifications".
//
// Laravel remains the source of truth for read/unread.
//

const clearedNotificationIds = ref(new Set());

// =====================================================
// UNREAD COUNT
// =====================================================

const unreadCount = computed(() => {
  return notifications.value.filter(
    (notification) => notification.read === false,
  ).length;
});

// =====================================================
// LOAD NOTIFICATIONS
// =====================================================

const loadNotifications = async () => {
  // -------------------------------------------------
  // Check logged-in user
  // -------------------------------------------------

  if (!authStore.user) {
    return;
  }

  // -------------------------------------------------
  // Admin only
  // -------------------------------------------------

  if (!authStore.isAdmin) {
    return;
  }

  // -------------------------------------------------
  // Prevent overlapping requests
  // -------------------------------------------------

  if (notificationRequestRunning.value) {
    return;
  }

  notificationRequestRunning.value = true;

  try {
    /*
        |--------------------------------------------------------------------------
        | Show loading only when there are no existing notifications
        |--------------------------------------------------------------------------
        */

    if (notifications.value.length === 0) {
      notificationLoading.value = true;
    }

    // -------------------------------------------------
    // Request notifications
    // -------------------------------------------------

    const response = await api.get("/admin/notifications");

    // -------------------------------------------------
    // Get notifications safely
    // -------------------------------------------------

    const serverNotifications = Array.isArray(response.data?.notifications)
      ? response.data.notifications
      : [];

    // -------------------------------------------------
    // Normalize notification data
    // -------------------------------------------------

    const normalizedNotifications = serverNotifications.map((notification) => ({
      ...notification,

      /*
                    |--------------------------------------------------------------------------
                    | Always use numeric ID
                    |--------------------------------------------------------------------------
                    */

      id: Number(notification.id),

      /*
                    |--------------------------------------------------------------------------
                    | Convert Laravel Boolean / Integer / String
                    |--------------------------------------------------------------------------
                    */

      read:
        notification.read === true ||
        notification.read === 1 ||
        notification.read === "1",
    }));

    // -------------------------------------------------
    // Remove locally cleared notifications
    // -------------------------------------------------

    notifications.value = normalizedNotifications.filter(
      (notification) => !clearedNotificationIds.value.has(notification.id),
    );

    // -------------------------------------------------
    // Debug
    // -------------------------------------------------

    console.log("Notifications loaded:", notifications.value);

    console.log("Unread notifications:", unreadCount.value);
  } catch (error) {
    console.error("Notification loading error:", error.response?.data || error);
  } finally {
    notificationLoading.value = false;

    notificationRequestRunning.value = false;
  }
};

// =====================================================
// OPEN NOTIFICATION
// =====================================================

const openNotification = async (notification) => {
  if (!notification) {
    return;
  }

  try {
    // -------------------------------------------------
    // Mark notification as read
    // -------------------------------------------------

    if (!notification.read) {
      try {
        await api.patch(`/admin/notifications/${notification.id}/read`);

        /*
                |--------------------------------------------------------------------------
                | Only update UI after backend succeeds
                |--------------------------------------------------------------------------
                */

        notification.read = true;

        /*
                |--------------------------------------------------------------------------
                | Force Vue to update the array
                |--------------------------------------------------------------------------
                */

        notifications.value = [...notifications.value];
      } catch (error) {
        console.warn(
          "Unable to mark notification as read:",
          error.response?.data || error,
        );

        /*
                |--------------------------------------------------------------------------
                | Do NOT pretend it was read.
                |--------------------------------------------------------------------------
                */

        return;
      }
    }

    // -------------------------------------------------
    // Navigate to invoice
    // -------------------------------------------------

    if (notification.invoice_no) {
      /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            |--------------------------------------------------------------------------
            | Change this route if your project uses another
            | InvoiceDetail route name or parameter.
            |--------------------------------------------------------------------------
            */

      await router.push({
        name: "Invoice",

        params: {
          id: notification.invoice_id,
        },
      });
    }
  } catch (error) {
    console.error("Open notification error:", error);
  }
};

// =====================================================
// CLEAR NOTIFICATIONS
// =====================================================
//
// This clears the notifications from the current navbar
// only.
//
// It does NOT delete them from Laravel.
//

const clearNotifications = () => {
  notifications.value.forEach((notification) => {
    clearedNotificationIds.value.add(Number(notification.id));
  });

  notifications.value = [];
};

// =====================================================
// FORMAT DATE
// =====================================================

const formatNotificationDate = (date) => {
  if (!date) {
    return "";
  }

  try {
    /*
        |--------------------------------------------------------------------------
        | Laravel format:
        | 2026-09-12 23:28:30
        |--------------------------------------------------------------------------
        */

    const parsedDate = new Date(String(date).replace(" ", "T"));

    if (Number.isNaN(parsedDate.getTime())) {
      return date;
    }

    return parsedDate.toLocaleString("en-GB", {
      day: "2-digit",
      month: "2-digit",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  } catch (error) {
    return date;
  }
};

// =====================================================
// START NOTIFICATION CHECK
// =====================================================

onMounted(() => {
  /*
    |--------------------------------------------------------------------------
    | Load immediately
    |--------------------------------------------------------------------------
    */

  loadNotifications();

  /*
    |--------------------------------------------------------------------------
    | Check every 5 seconds
    |--------------------------------------------------------------------------
    */

  notificationInterval.value = setInterval(() => {
    loadNotifications();
  }, 5000);
});

// =====================================================
// STOP NOTIFICATION CHECK
// =====================================================

onUnmounted(() => {
  if (notificationInterval.value) {
    clearInterval(notificationInterval.value);

    notificationInterval.value = null;
  }
});

// =====================================================
// LOGOUT
// =====================================================

const loggingOut = ref(false);

// =====================================================
// IMAGE ERROR
// =====================================================

const imageError = ref(false);

// =====================================================
// IMAGE ERROR HANDLER
// =====================================================

const handleImageError = () => {
  imageError.value = true;
};

// =====================================================
// USER NAME
// =====================================================

const displayName = computed(() => {
  return authStore.user?.name || "Administrator";
});

// =====================================================
// USER EMAIL
// =====================================================

const displayEmail = computed(() => {
  return authStore.user?.email || "admin@example.com";
});

// =====================================================
// USER ROLE
// =====================================================

const displayRole = computed(() => {
  const role = authStore.user?.role;

  if (typeof role === "object" && role !== null) {
    return role?.name || "admin";
  }

  return role || "admin";
});

// =====================================================
// USER INITIALS
// =====================================================

const userInitials = computed(() => {
  if (!authStore.user?.name) {
    return "U";
  }

  return authStore.user.name
    .trim()
    .split(/\s+/)
    .map((name) => name.charAt(0))
    .slice(0, 2)
    .join("")
    .toUpperCase();
});

// =====================================================
// PROFILE IMAGE
// =====================================================

const profileImage = computed(() => {
  if (!authStore.user) {
    return "";
  }

  if (!authStore.user.profile_image) {
    return "";
  }

  if (imageError.value) {
    return "";
  }

  let image = String(authStore.user.profile_image).trim();

  if (!image) {
    return "";
  }

  // -------------------------------------------------
  // Full URL
  // -------------------------------------------------

  if (
    image.startsWith("http://") ||
    image.startsWith("https://") ||
    image.startsWith("data:")
  ) {
    return image;
  }

  // -------------------------------------------------
  // Remove leading slash
  // -------------------------------------------------

  image = image.replace(/^\/+/, "");

  // -------------------------------------------------
  // Already contains storage/
  // -------------------------------------------------

  if (image.startsWith("storage/")) {
    return `http://127.0.0.1:8000/${image}`;
  }

  // -------------------------------------------------
  // Normal Laravel storage path
  // -------------------------------------------------

  return `http://127.0.0.1:8000/storage/${image}`;
});

// =====================================================
// SIDEBAR
// =====================================================

const toggleSidebar = () => {
  emit("toggle-sidebar");
};

// =====================================================
// PROFILE
// =====================================================

const goToProfile = async () => {
  await router.push({
    name: "Profile",
  });
};

// =====================================================
// SETTINGS
// =====================================================

const goToSettings = async () => {
  await router.push("/admin/settings");
};

// =====================================================
// LOGOUT
// =====================================================

const logout = async () => {
  if (loggingOut.value) {
    return;
  }

  loggingOut.value = true;

  try {
    await authStore.logout();
  } catch (error) {
    console.error("Logout error:", error.response?.data || error);
  } finally {
    loggingOut.value = false;

    await router.push({
      name: "Login",
    });
  }
};
</script>

<style scoped>
/* =====================================================
   BOX SIZING
===================================================== */

.admin-navbar,
.admin-navbar *,
.admin-navbar *::before,
.admin-navbar *::after {
  box-sizing: border-box;
}

/* =====================================================
   NAVBAR
===================================================== */

.admin-navbar {
  position: sticky;

  top: 0;

  width: 100%;

  max-width: 100%;

  min-width: 0;

  height: 70px;

  padding: 0;

  z-index: 1030;

  overflow: visible;
}

/* =====================================================
   NAVBAR CONTAINER
===================================================== */

.navbar-container {
  width: 100%;

  max-width: 100%;

  min-width: 0;

  height: 100%;

  margin: 0;

  display: flex;

  align-items: center;

  justify-content: space-between;

  overflow: visible;
}

/* =====================================================
   LEFT
===================================================== */

.navbar-left {
  min-width: 0;

  flex: 1 1 auto;

  overflow: hidden;
}

.navbar-title {
  min-width: 0;

  overflow: hidden;
}

.navbar-title span,
.navbar-title small {
  overflow: hidden;

  text-overflow: ellipsis;

  white-space: nowrap;
}

.navbar-title span {
  font-size: 17px;
}

.navbar-title small {
  font-size: 10px;
}

/* =====================================================
   RIGHT
===================================================== */

.navbar-right {
  flex: 0 0 auto;

  min-width: 0;

  margin-left: 12px;
}

/* =====================================================
   MENU BUTTON
===================================================== */

.menu-button {
  flex-shrink: 0;

  width: 40px;

  height: 40px;

  display: flex;

  align-items: center;

  justify-content: center;
}

/* =====================================================
   NOTIFICATION
===================================================== */

.notification-dropdown {
  position: relative;

  flex-shrink: 0;
}

.notification-button {
  width: 40px;

  height: 40px;

  flex-shrink: 0;
}

.notification-count {
  min-width: 18px;

  height: 18px;

  padding: 2px 5px;

  font-size: 9px;

  display: flex;

  align-items: center;

  justify-content: center;
}

/* =====================================================
   NOTIFICATION MENU
===================================================== */

.notification-menu {
  width: 380px;

  max-width: calc(100vw - 24px);

  margin-top: 10px !important;

  border-radius: 12px;

  padding: 0;

  overflow: hidden;
}

/* =====================================================
   NOTIFICATION LIST
===================================================== */

.notification-list {
  max-height: 360px;

  overflow-y: auto;
}

/* =====================================================
   NOTIFICATION ITEM
===================================================== */

.notification-item {
  position: relative;

  display: flex;

  gap: 10px;

  padding: 12px;

  border-bottom: 1px solid #f1f1f1;

  transition: background-color 0.2s ease;

  cursor: pointer;
}

.notification-item:hover {
  background-color: #f8f9fa;
}

.notification-unread {
  background-color: #f5f8ff;
}

.notification-unread:hover {
  background-color: #eef4ff;
}

/* =====================================================
   UNREAD DOT
===================================================== */

.notification-unread-dot {
  width: 7px;

  height: 7px;

  min-width: 7px;

  margin-top: 5px;

  border-radius: 50%;

  background-color: #dc3545;
}

/* =====================================================
   NOTIFICATION ICON
===================================================== */

.notification-icon {
  width: 36px;

  height: 36px;

  min-width: 36px;

  border-radius: 50%;

  background: #eef2ff;

  color: #4f46e5;

  font-size: 15px;
}

/* =====================================================
   NOTIFICATION CONTENT
===================================================== */

.notification-content {
  min-width: 0;

  flex: 1;
}

.notification-title {
  font-size: 12px;

  color: #212529;
}

.notification-message {
  font-size: 11px;

  line-height: 1.5;
}

.notification-meta {
  margin-top: 3px;

  font-size: 10px;

  color: #8a8f98;
}

.notification-subtitle {
  font-size: 10px;
}

/* =====================================================
   BELL ANIMATION
===================================================== */

.bell-shake {
  animation: bellShake 0.8s ease-in-out infinite;
}

@keyframes bellShake {
  0% {
    transform: rotate(0deg);
  }

  20% {
    transform: rotate(-12deg);
  }

  40% {
    transform: rotate(12deg);
  }

  60% {
    transform: rotate(-8deg);
  }

  80% {
    transform: rotate(8deg);
  }

  100% {
    transform: rotate(0deg);
  }
}

/* =====================================================
   DIVIDER
===================================================== */

.navbar-divider {
  height: 30px;

  flex-shrink: 0;
}

/* =====================================================
   PROFILE DROPDOWN
===================================================== */

.profile-dropdown {
  flex-shrink: 0;

  min-width: 0;
}

/* =====================================================
   PROFILE BUTTON
===================================================== */

.profile-button {
  max-width: 100%;

  padding: 4px 8px;
}

/* =====================================================
   PROFILE AVATAR
===================================================== */

.profile-avatar {
  width: 38px;

  height: 38px;

  border-radius: 50%;

  background: #eef5ff;

  color: #0d6efd;

  display: flex;

  align-items: center;

  justify-content: center;

  flex-shrink: 0;

  overflow: hidden;

  font-size: 13px;

  font-weight: 700;
}

.profile-avatar img {
  width: 100%;

  height: 100%;

  object-fit: cover;

  display: block;
}

/* =====================================================
   PROFILE INFO
===================================================== */

.profile-info {
  min-width: 0;

  max-width: 140px;
}

.profile-info strong,
.profile-info span {
  max-width: 100%;

  overflow: hidden;

  text-overflow: ellipsis;

  white-space: nowrap;
}

.profile-info strong {
  font-size: 12px;
}

.profile-info span {
  font-size: 10px;
}

/* =====================================================
   ARROW
===================================================== */

.profile-arrow {
  flex-shrink: 0;

  font-size: 10px;
}

/* =====================================================
   PROFILE MENU
===================================================== */

.profile-menu {
  width: 260px;

  max-width: calc(100vw - 24px);

  margin-top: 10px !important;

  border-radius: 12px;

  overflow: hidden;
}

/* =====================================================
   DROPDOWN ITEM
===================================================== */

.dropdown-item {
  font-size: 13px;

  min-width: 0;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
}

/* =====================================================
   DROPDOWN AVATAR
===================================================== */

.dropdown-avatar {
  width: 42px;

  height: 42px;

  border-radius: 50%;

  background: #eef5ff;

  color: #0d6efd;

  display: flex;

  align-items: center;

  justify-content: center;

  flex-shrink: 0;

  overflow: hidden;

  font-size: 15px;

  font-weight: 700;
}

.dropdown-avatar img {
  width: 100%;

  height: 100%;

  object-fit: cover;

  display: block;
}

/* =====================================================
   DROPDOWN USER
===================================================== */

.dropdown-user-info {
  min-width: 0;

  max-width: 180px;
}

.dropdown-name,
.dropdown-email {
  overflow: hidden;

  text-overflow: ellipsis;

  white-space: nowrap;
}

.dropdown-name {
  font-size: 13px;
}

.dropdown-email {
  font-size: 11px;
}

/* =====================================================
   BUTTONS
===================================================== */

.btn-light {
  background-color: transparent;
}

.btn-light:hover {
  background-color: #f8f9fa;
}

/* =====================================================
   TABLET
===================================================== */

@media (max-width: 991px) {
  .admin-navbar {
    height: 68px;
  }
}

/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 575px) {
  .admin-navbar {
    height: 64px;
  }

  .navbar-container {
    padding-left: 12px !important;

    padding-right: 12px !important;
  }

  .navbar-right {
    gap: 4px !important;

    margin-left: 8px;
  }

  .navbar-divider {
    margin-left: 2px !important;

    margin-right: 2px !important;
  }

  .profile-button {
    padding: 3px 4px;
  }

  .profile-arrow {
    margin-left: 0 !important;
  }

  .notification-button {
    width: 38px;

    height: 38px;
  }

  .profile-avatar {
    width: 36px;

    height: 36px;
  }

  .notification-menu {
    width: 320px;

    max-width: calc(100vw - 20px);
  }
}

/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 380px) {
  .navbar-container {
    padding-left: 8px !important;

    padding-right: 8px !important;
  }

  .navbar-right {
    margin-left: 4px;

    gap: 2px !important;
  }

  .notification-button {
    width: 36px;

    height: 36px;
  }

  .profile-avatar {
    width: 34px;

    height: 34px;
  }

  .profile-arrow {
    display: none;
  }

  .notification-menu {
    width: 290px;
  }
}
</style>
