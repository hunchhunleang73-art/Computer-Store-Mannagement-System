<template>
    <AdminLayout>

        <div class="activity-page">

            <!-- =====================================================
                 ALERT
            ====================================================== -->

            <transition name="alert">
                <div
                    v-if="alertMessage"
                    class="alert-box"
                    :class="`alert-${alertType}`"
                    role="alert"
                >
                    <i
                        :class="
                            alertType === 'success'
                                ? 'bi bi-check-circle-fill'
                                : alertType === 'error'
                                    ? 'bi bi-exclamation-circle-fill'
                                    : 'bi bi-info-circle-fill'
                        "
                    ></i>

                    <div class="alert-content">
                        {{ alertMessage }}
                    </div>

                    <button
                        type="button"
                        class="alert-close"
                        @click="clearAlert"
                    >
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </transition>


            <!-- =====================================================
                 PAGE HEADER
            ====================================================== -->

            <div class="page-header">

                <div>
                    <h1>
                        Activity logs
                    </h1>

                    <p>
                        Every create, update, delete and sign-in event, in the order it happened.
                    </p>
                </div>

            </div>


            <!-- =====================================================
                 STATISTICS STRIP
            ====================================================== -->

            <div class="stats-strip">

                <div class="stat-cell stat-cell-total">
                    <span>Total</span>
                    <strong>{{ formatNumber(statistics.total) }}</strong>
                </div>

                <div class="stat-cell stat-cell-today">
                    <span>Today</span>
                    <strong>{{ formatNumber(statistics.today) }}</strong>
                </div>

                <div class="stat-cell stat-cell-create">
                    <span>Created</span>
                    <strong>{{ formatNumber(statistics.create) }}</strong>
                </div>

                <div class="stat-cell stat-cell-update">
                    <span>Updated</span>
                    <strong>{{ formatNumber(statistics.update) }}</strong>
                </div>

                <div class="stat-cell stat-cell-delete">
                    <span>Deleted</span>
                    <strong>{{ formatNumber(statistics.delete) }}</strong>
                </div>

                <div class="stat-cell stat-cell-login">
                    <span>Logins</span>
                    <strong>{{ formatNumber(statistics.login) }}</strong>
                </div>

            </div>


            <!-- =====================================================
                 MAIN PANEL
            ====================================================== -->

            <div class="panel">

                <!-- =================================================
                     TOOLBAR
                ================================================== -->

                <div class="panel-toolbar">

                    <div class="toolbar-left">

                        <!-- Search -->
                        <div class="search-box">

                            <i class="bi bi-search"></i>

                            <input
                                v-model="searchInput"
                                type="text"
                                placeholder="Search activity logs"
                                @keyup.enter="applyFilters"
                            />

                            <button
                                v-if="searchInput"
                                type="button"
                                class="search-clear"
                                @click="clearSearch"
                            >
                                <i class="bi bi-x-circle-fill"></i>
                            </button>

                        </div>


                        <!-- Action Filter -->
                        <select
                            v-model="selectedAction"
                            class="filter-select"
                            @change="applyFilters"
                        >
                            <option value="">All actions</option>
                            <option value="CREATE">Create</option>
                            <option value="UPDATE">Update</option>
                            <option value="DELETE">Delete</option>
                            <option value="LOGIN">Login</option>
                            <option value="LOGOUT">Logout</option>
                            <option value="REGISTER">Register</option>
                        </select>


                        <!-- Module Filter -->
                        <select
                            v-model="selectedModule"
                            class="filter-select"
                            @change="applyFilters"
                        >
                            <option value="">All modules</option>
                            <option value="AUTH">Authentication</option>
                            <option value="USER">User</option>
                            <option value="PROFILE">Profile</option>
                            <option value="PRODUCT">Product</option>
                            <option value="PRODUCT_SPECIFICATION">Product Specification</option>
                            <option value="INVOICE">Invoice</option>
                            <option value="CUSTOMER">Customer</option>
                            <option value="CUSTOMER_TYPE">Customer Type</option>
                            <option value="SUPPLIER">Supplier</option>
                            <option value="PURCHASE">Purchase</option>
                            <option value="BRAND">Brand</option>
                            <option value="CATEGORY">Category</option>
                            <option value="CPU">CPU</option>
                            <option value="RAM">RAM</option>
                            <option value="STORAGE">Storage</option>
                        </select>

                    </div>


                    <!-- Toolbar Right -->
                    <div class="toolbar-right">

                        <span class="result-count">
                            {{ formatNumber(pagination.total) }}
                            {{ pagination.total === 1 ? "result" : "results" }}
                        </span>

                        <button
                            type="button"
                            class="refresh-btn"
                            :disabled="loading"
                            @click="refreshLogs"
                            title="Refresh"
                        >
                            <i
                                class="bi bi-arrow-clockwise"
                                :class="{ 'spin': loading }"
                            ></i>
                        </button>

                    </div>

                </div>


                <!-- =================================================
                     LOADING
                ================================================== -->

                <div v-if="loading && !activityLogs.length" class="loading-panel">
                    <div class="spinner"></div>
                    <p>Loading activity logs</p>
                </div>


                <!-- =================================================
                     ERROR
                ================================================== -->

                <div v-else-if="error" class="error-panel">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <div>
                        <h3>Couldn't load activity logs</h3>
                        <p>{{ error }}</p>
                    </div>

                    <button type="button" class="retry-btn" @click="loadLogs">
                        Try again
                    </button>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div v-else-if="activityLogs.length" class="table-wrapper">

                    <table class="activity-table">

                        <thead>
                            <tr>
                                <th class="th-id">#</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Description</th>
                                <th>IP address</th>
                                <th>Date &amp; time</th>
                                <th class="th-action"></th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr v-for="(log, index) in activityLogs" :key="log.id">

                                <td class="cell-number">{{ index + 1 }}</td>

                                <!-- User -->
                                <td>
                                    <div class="user-cell">

                                        <div class="user-avatar">
                                            <img
                                                v-if="log.user?.profile_image"
                                                :src="profileImage(log.user.profile_image)"
                                                :alt="log.user?.name || 'User'"
                                                @error="handleImageError"
                                            />
                                            <span v-else>{{ getInitials(log.user?.name) }}</span>
                                        </div>

                                        <div class="user-info">
                                            <strong>{{ log.user?.name || "System" }}</strong>
                                            <small>{{ log.user?.email || "System action" }}</small>
                                        </div>

                                    </div>
                                </td>

                                <!-- Action -->
                                <td>
                                    <span class="action-tag" :class="actionClass(log.action)">
                                        {{ formatAction(log.action) }}
                                    </span>
                                </td>

                                <!-- Module -->
                                <td>
                                    <span class="module-tag">{{ formatModule(log.module) }}</span>
                                </td>

                                <!-- Description -->
                                <td>
                                    <div class="description-cell" :title="log.description">
                                        {{ log.description || "—" }}
                                    </div>
                                </td>

                                <!-- IP -->
                                <td>
                                    <span class="ip-address">{{ log.ip_address || "—" }}</span>
                                </td>

                                <!-- Date -->
                                <td>
                                    <div class="date-cell">
                                        <strong>{{ formatDate(log.created_at) }}</strong>
                                        <small>{{ formatTime(log.created_at) }}</small>
                                    </div>
                                </td>

                                <!-- View -->
                                <td class="action-cell">
                                    <button
                                        type="button"
                                        class="icon-btn"
                                        title="View details"
                                        @click="openDetails(log)"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                    <!-- Load more -->
                    <div v-if="canLoadMore" class="load-more-row">
                        <button
                            type="button"
                            class="load-more-btn"
                            :disabled="loadingMore"
                            @click="loadMore"
                        >
                            <span v-if="loadingMore" class="spinner spinner-sm"></span>
                            <span v-else>Load more</span>
                        </button>
                    </div>

                </div>


                <!-- =================================================
                     EMPTY STATE
                ================================================== -->

                <div v-else class="empty-state">

                    <i class="bi bi-activity"></i>

                    <h3>No activity logs found</h3>

                    <p v-if="hasFilters">No activities match your current filters.</p>
                    <p v-else>System activities will appear here automatically.</p>

                    <button
                        v-if="hasFilters"
                        type="button"
                        class="clear-filter-btn"
                        @click="clearFilters"
                    >
                        Clear filters
                    </button>

                </div>

            </div>

        </div>


        <!-- =====================================================
             DETAIL MODAL
        ====================================================== -->

        <div
            v-if="selectedLog"
            class="modal-backdrop-custom"
            @click.self="closeDetails"
        >

            <div class="activity-modal">

                <!-- Modal Header -->
                <div class="modal-header-custom">

                    <div>
                        <span class="modal-id">Log #{{ selectedLog.id }}</span>
                        <h2>Activity details</h2>
                    </div>

                    <button type="button" class="modal-close" @click="closeDetails">
                        <i class="bi bi-x-lg"></i>
                    </button>

                </div>

                <!-- Modal Body -->
                <div class="modal-body-custom">

                    <!-- Summary -->
                    <div class="detail-summary">

                        <span class="action-tag" :class="actionClass(selectedLog.action)">
                            {{ formatAction(selectedLog.action) }}
                        </span>

                        <h3>{{ selectedLog.description || "—" }}</h3>

                        <p>{{ formatDateTime(selectedLog.created_at) }}</p>

                    </div>

                    <!-- Basic Information -->
                    <div class="detail-section">

                        <h4>Basic information</h4>

                        <div class="detail-grid">

                            <div class="detail-item">
                                <span>Log ID</span>
                                <strong>#{{ selectedLog.id }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Module</span>
                                <strong>{{ formatModule(selectedLog.module) }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Action</span>
                                <strong>{{ formatAction(selectedLog.action) }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>User</span>
                                <strong>{{ selectedLog.user?.name || "System" }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Email</span>
                                <strong>{{ selectedLog.user?.email || "—" }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>IP address</span>
                                <strong>{{ selectedLog.ip_address || "—" }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Date</span>
                                <strong>{{ formatDate(selectedLog.created_at) }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Time</span>
                                <strong>{{ formatTime(selectedLog.created_at) }}</strong>
                            </div>

                        </div>

                    </div>

                    <!-- Description -->
                    <div class="detail-section">
                        <h4>Description</h4>
                        <div class="description-box">{{ selectedLog.description || "—" }}</div>
                    </div>

                    <!-- Old Values -->
                    <div v-if="hasValues(selectedLog.old_values)" class="detail-section">
                        <h4>Previous values</h4>
                        <pre class="json-box">{{ formatJson(selectedLog.old_values) }}</pre>
                    </div>

                    <!-- New Values -->
                    <div v-if="hasValues(selectedLog.new_values)" class="detail-section">
                        <h4>New values</h4>
                        <pre class="json-box">{{ formatJson(selectedLog.new_values) }}</pre>
                    </div>

                    <!-- User Agent -->
                    <div v-if="selectedLog.user_agent" class="detail-section">
                        <h4>User agent</h4>
                        <div class="user-agent-box">{{ selectedLog.user_agent }}</div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer-custom">
                    <button type="button" class="close-modal-btn" @click="closeDetails">
                        Close
                    </button>
                </div>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>
import {
    computed,
    onMounted,
    ref,
} from "vue";

import {
    storeToRefs,
} from "pinia";

import AdminLayout from "@/layouts/AdminLayout.vue";

import {
    useActivityLogStore,
} from "@/stores/activityLogStore";


// ================================================================
// STORE
// ================================================================

const activityLogStore = useActivityLogStore();

const {
    activityLogs,
    loading,
    error,
    pagination,
    statistics,
} = storeToRefs(activityLogStore);


// ================================================================
// STATE
// ================================================================

const searchInput = ref("");
const selectedAction = ref("");
const selectedModule = ref("");
const selectedLog = ref(null);

const alertMessage = ref("");
const alertType = ref("success");
let alertTimer = null;

const currentPage = ref(1);
const loadingMore = ref(false);

const PER_PAGE = 25;


// ================================================================
// COMPUTED
// ================================================================

const hasFilters = computed(() => {
    return Boolean(
        searchInput.value ||
        selectedAction.value ||
        selectedModule.value
    );
});

const canLoadMore = computed(() => {
    return (
        pagination.value.current_page <
        pagination.value.last_page
    );
});


// ================================================================
// LOAD DATA
// ================================================================

const buildParams = (page) => ({
    page,
    per_page: PER_PAGE,
    search: searchInput.value.trim() || undefined,
    action: selectedAction.value || undefined,
    module: selectedModule.value || undefined,
});

const loadLogs = async () => {
    currentPage.value = 1;

    try {
        await activityLogStore.fetchActivityLogs(
            buildParams(1)
        );
    } catch (err) {
        console.error("Activity log page error:", err);
    }
};

const loadMore = async () => {
    if (loadingMore.value || !canLoadMore.value) {
        return;
    }

    loadingMore.value = true;

    try {
        await activityLogStore.fetchActivityLogs(
            buildParams(currentPage.value + 1),
            { append: true }
        );

        currentPage.value += 1;
    } catch (err) {
        console.error("Activity log load more error:", err);
    } finally {
        loadingMore.value = false;
    }
};

const loadStatistics = async () => {
    try {
        await activityLogStore.fetchStatistics();
    } catch (err) {
        console.error("Activity log statistics error:", err);
    }
};

const refreshLogs = async () => {
    await Promise.all([
        loadLogs(),
        loadStatistics(),
    ]);

    showAlert("Activity logs refreshed.", "success");
};


// ================================================================
// FILTERS
// ================================================================

const applyFilters = async () => {
    await loadLogs();
};

const clearSearch = async () => {
    searchInput.value = "";
    await loadLogs();
};

const clearFilters = async () => {
    searchInput.value = "";
    selectedAction.value = "";
    selectedModule.value = "";
    await loadLogs();
};


// ================================================================
// DETAIL
// ================================================================

const openDetails = (log) => {
    selectedLog.value = log;
};

const closeDetails = () => {
    selectedLog.value = null;
};


// ================================================================
// FORMATTING
// ================================================================

const formatNumber = (value) => {
    return new Intl.NumberFormat("en-US").format(Number(value || 0));
};

const formatAction = (action) => {
    if (!action) return "—";

    const normalized = String(action).trim().toUpperCase();

    const labels = {
        CREATE: "Create",
        UPDATE: "Update",
        DELETE: "Delete",
        LOGIN: "Login",
        LOGOUT: "Logout",
        REGISTER: "Register",
    };

    return labels[normalized]
        || normalized.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
};

const formatModule = (module) => {
    if (!module) return "—";

    const normalized = String(module).trim().toUpperCase().replace(/\s+/g, "_");

    const labels = {
        AUTH: "Authentication",
        USER: "User",
        PROFILE: "Profile",
        PRODUCT: "Product",
        PRODUCT_SPECIFICATION: "Product Specification",
        INVOICE: "Invoice",
        CUSTOMER: "Customer",
        CUSTOMER_TYPE: "Customer Type",
        SUPPLIER: "Supplier",
        PURCHASE: "Purchase",
        BRAND: "Brand",
        CATEGORY: "Category",
        CPU: "CPU",
        RAM: "RAM",
        STORAGE: "Storage",
    };

    return labels[normalized]
        || normalized.replace(/_/g, " ").toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
};

const actionClass = (action) => {
    const normalized = String(action || "").toUpperCase();

    return {
        CREATE: "action-create",
        UPDATE: "action-update",
        DELETE: "action-delete",
        LOGIN: "action-login",
        LOGOUT: "action-logout",
        REGISTER: "action-register",
    }[normalized] || "action-default";
};

const formatDate = (date) => {
    if (!date) return "—";
    const parsed = new Date(date);
    if (Number.isNaN(parsed.getTime())) return "—";
    return parsed.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
};

const formatTime = (date) => {
    if (!date) return "—";
    const parsed = new Date(date);
    if (Number.isNaN(parsed.getTime())) return "—";
    return parsed.toLocaleTimeString("en-US", { hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: true });
};

const formatDateTime = (date) => {
    if (!date) return "—";
    return `${formatDate(date)} · ${formatTime(date)}`;
};

const formatJson = (value) => {
    if (!value) return "{}";
    try {
        return JSON.stringify(value, null, 2);
    } catch (err) {
        return String(value);
    }
};

const hasValues = (value) => {
    if (!value) return false;
    if (typeof value === "object" && !Array.isArray(value)) {
        return Object.keys(value).length > 0;
    }
    if (Array.isArray(value)) return value.length > 0;
    return Boolean(value);
};


// ================================================================
// USER
// ================================================================

const getInitials = (name) => {
    if (!name) return "S";
    return String(name)
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map(word => word.charAt(0))
        .join("")
        .toUpperCase();
};

const profileImage = (image) => {
    if (!image) return "";
    if (image.startsWith("http://") || image.startsWith("https://")) return image;
    if (image.startsWith("/storage/")) return `http://127.0.0.1:8000${image}`;
    if (image.startsWith("storage/")) return `http://127.0.0.1:8000/${image}`;
    return `http://127.0.0.1:8000/storage/${image}`;
};

const handleImageError = (event) => {
    event.target.style.display = "none";
};


// ================================================================
// ALERT
// ================================================================

const showAlert = (message, type = "success") => {
    alertMessage.value = message;
    alertType.value = type;

    if (alertTimer) clearTimeout(alertTimer);

    alertTimer = setTimeout(() => {
        clearAlert();
    }, 3500);
};

const clearAlert = () => {
    alertMessage.value = "";
};


// ================================================================
// INITIAL LOAD
// ================================================================

onMounted(async () => {
    await Promise.all([
        loadLogs(),
        loadStatistics(),
    ]);
});
</script>


<style scoped>
/* ================================================================
   TOKENS
================================================================ */

.activity-page {
    --ink: #16181d;
    --muted: #6b7078;
    --faint: #9a9fa6;
    --line: #e3e4e2;
    --surface: #ffffff;
    --canvas: #f8f8f6;
    --mono: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    --sans: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

    --c-create: #0d7a4f;
    --c-update: #b3660a;
    --c-delete: #c0332a;
    --c-login: #1d5fbf;
    --c-logout: #6b7078;
    --c-register: #7440c9;
    --c-accent: #0d7a6e;

    max-width: 1180px;
    margin: 0 auto;
    padding: 40px 24px 56px;
    font-family: var(--sans);
    color: var(--ink);
}


/* ================================================================
   ALERT
================================================================ */

.alert-box {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    font-size: 13px;
}

.alert-success { background: #f0f9f4; color: #0d7a4f; border-color: #cdeadb; }
.alert-error   { background: #fdf2f1; color: #c0332a; border-color: #f5d4d1; }
.alert-info    { background: #eff5fc; color: #1d5fbf; border-color: #cfe0f5; }

.alert-content { flex: 1; font-weight: 500; }

.alert-close {
    border: 0;
    background: transparent;
    color: inherit;
    font-size: 18px;
    cursor: pointer;
    opacity: 0.6;
}
.alert-close:hover { opacity: 1; }

.alert-enter-active, .alert-leave-active { transition: all 0.2s ease; }
.alert-enter-from, .alert-leave-to { opacity: 0; transform: translateY(-6px); }


/* ================================================================
   HEADER
================================================================ */

.page-header {
    margin-bottom: 28px;
}

.page-header h1 {
    margin: 0;
    font-size: 26px;
    font-weight: 600;
    letter-spacing: -0.01em;
}

.page-header p {
    margin: 6px 0 0;
    color: var(--muted);
    font-size: 14px;
}


/* ================================================================
   STATS STRIP
================================================================ */

.stats-strip {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    border: 1px solid var(--line);
    border-radius: 10px;
    background: var(--surface);
    margin-bottom: 20px;
    overflow: hidden;
}

.stat-cell {
    position: relative;
    padding: 14px 16px;
    border-left: 1px solid var(--line);
}

.stat-cell:first-child { border-left: 0; }

.stat-cell::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 2px;
}

.stat-cell-total::before   { background: var(--ink); }
.stat-cell-today::before   { background: var(--c-login); }
.stat-cell-create::before  { background: var(--c-create); }
.stat-cell-update::before  { background: var(--c-update); }
.stat-cell-delete::before  { background: var(--c-delete); }
.stat-cell-login::before   { background: var(--c-accent); }

.stat-cell span {
    display: block;
    color: var(--muted);
    font-size: 11.5px;
    margin-bottom: 4px;
}

.stat-cell strong {
    display: block;
    font-size: 19px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}


/* ================================================================
   PANEL
================================================================ */

.panel {
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: var(--surface);
}


/* ================================================================
   TOOLBAR
================================================================ */

.panel-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 16px;
    border-bottom: 1px solid var(--line);
}

.toolbar-left {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 0;
}

.search-box {
    position: relative;
    width: 260px;
}

.search-box > i {
    position: absolute;
    top: 50%;
    left: 11px;
    transform: translateY(-50%);
    color: var(--faint);
    font-size: 13px;
}

.search-box input {
    width: 100%;
    height: 36px;
    padding: 0 34px;
    border: 1px solid var(--line);
    border-radius: 7px;
    outline: none;
    background: var(--canvas);
    color: var(--ink);
    font-size: 13px;
}

.search-box input:focus {
    background: var(--surface);
    border-color: var(--c-accent);
}

.search-clear {
    position: absolute;
    top: 50%;
    right: 8px;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: var(--faint);
    cursor: pointer;
    padding: 2px;
}
.search-clear:hover { color: var(--muted); }

.filter-select {
    height: 36px;
    padding: 0 30px 0 10px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--canvas);
    color: var(--ink);
    font-size: 13px;
    cursor: pointer;
}
.filter-select:focus { border-color: var(--c-accent); outline: none; }

.toolbar-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.result-count {
    color: var(--muted);
    font-size: 12.5px;
    white-space: nowrap;
}

.refresh-btn {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface);
    color: var(--muted);
    cursor: pointer;
}
.refresh-btn:hover:not(:disabled) { border-color: var(--ink); color: var(--ink); }
.refresh-btn:disabled { opacity: 0.5; cursor: not-allowed; }

.spin { animation: spin 0.8s linear infinite; }

@keyframes spin { to { transform: rotate(360deg); } }


/* ================================================================
   TABLE
================================================================ */

.table-wrapper { width: 100%; overflow-x: auto; }

.activity-table {
    width: 100%;
    min-width: 1000px;
    border-collapse: collapse;
}

.activity-table thead th {
    padding: 10px 14px;
    background: var(--canvas);
    border-bottom: 1px solid var(--line);
    color: var(--muted);
    font-size: 11px;
    font-weight: 600;
    text-align: left;
    white-space: nowrap;
}

.activity-table tbody td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
    font-size: 13px;
}

.activity-table tbody tr:last-child td { border-bottom: 0; }
.activity-table tbody tr:hover { background: var(--canvas); }

.th-id { width: 44px; }
.th-action { width: 56px; }

.cell-number {
    color: var(--faint);
    font-family: var(--mono);
    font-size: 12px !important;
}


/* ================================================================
   USER CELL
================================================================ */

.user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 170px;
}

.user-avatar {
    width: 32px;
    height: 32px;
    min-width: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 50%;
    background: var(--canvas);
    border: 1px solid var(--line);
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
}

.user-avatar img { width: 100%; height: 100%; object-fit: cover; }

.user-info strong {
    display: block;
    max-width: 130px;
    overflow: hidden;
    font-size: 13px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-info small {
    display: block;
    max-width: 150px;
    margin-top: 1px;
    overflow: hidden;
    color: var(--faint);
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}


/* ================================================================
   TAGS
================================================================ */

.action-tag {
    display: inline-block;
    padding: 3px 8px 3px 9px;
    border-left: 2px solid;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.action-create   { color: var(--c-create);   border-color: var(--c-create); }
.action-update   { color: var(--c-update);   border-color: var(--c-update); }
.action-delete   { color: var(--c-delete);   border-color: var(--c-delete); }
.action-login    { color: var(--c-login);    border-color: var(--c-login); }
.action-logout   { color: var(--c-logout);   border-color: var(--c-logout); }
.action-register { color: var(--c-register); border-color: var(--c-register); }
.action-default  { color: var(--muted);      border-color: var(--line); }

.module-tag {
    display: inline-block;
    color: var(--muted);
    font-size: 12.5px;
    white-space: nowrap;
}


/* ================================================================
   MISC CELLS
================================================================ */

.description-cell {
    max-width: 250px;
    overflow: hidden;
    color: var(--ink);
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ip-address {
    color: var(--muted);
    font-family: var(--mono);
    font-size: 11.5px;
    white-space: nowrap;
}

.date-cell strong {
    display: block;
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
}

.date-cell small {
    display: block;
    margin-top: 1px;
    color: var(--faint);
    font-family: var(--mono);
    font-size: 11px;
    white-space: nowrap;
}

.action-cell { text-align: center; }

.icon-btn {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--line);
    border-radius: 6px;
    background: var(--surface);
    color: var(--muted);
    cursor: pointer;
}
.icon-btn:hover { border-color: var(--ink); color: var(--ink); }


/* ================================================================
   LOAD MORE
================================================================ */

.load-more-row {
    display: flex;
    justify-content: center;
    padding: 16px;
    border-top: 1px solid var(--line);
}

.load-more-btn {
    min-width: 130px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface);
    color: var(--ink);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
}
.load-more-btn:hover:not(:disabled) { border-color: var(--ink); }
.load-more-btn:disabled { opacity: 0.6; cursor: not-allowed; }

.spinner-sm {
    width: 15px;
    height: 15px;
    border-width: 2px;
}


/* ================================================================
   LOADING / ERROR / EMPTY
================================================================ */

.loading-panel,
.empty-state {
    min-height: 280px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 30px;
}

.loading-panel p { margin: 12px 0 0; color: var(--muted); font-size: 13px; }

.spinner {
    width: 26px;
    height: 26px;
    border: 3px solid var(--line);
    border-top-color: var(--ink);
    border-radius: 50%;
    animation: spin 0.75s linear infinite;
}

.error-panel {
    min-height: 280px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 30px;
}

.error-panel > i { font-size: 20px; color: var(--c-delete); }
.error-panel h3 { margin: 0 0 4px; font-size: 15px; }
.error-panel p { margin: 0; color: var(--muted); font-size: 13px; }

.retry-btn {
    margin-left: 8px;
    padding: 8px 14px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface);
    color: var(--ink);
    font-size: 12.5px;
    cursor: pointer;
}
.retry-btn:hover { border-color: var(--ink); }

.empty-state > i { font-size: 26px; color: var(--faint); margin-bottom: 12px; }
.empty-state h3 { margin: 0; font-size: 15px; font-weight: 600; }
.empty-state p { max-width: 380px; margin: 6px 0 0; color: var(--muted); font-size: 13px; }

.clear-filter-btn {
    margin-top: 14px;
    padding: 8px 13px;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface);
    color: var(--ink);
    font-size: 12.5px;
    cursor: pointer;
}
.clear-filter-btn:hover { border-color: var(--ink); }


/* ================================================================
   MODAL
================================================================ */

.modal-backdrop-custom {
    position: fixed;
    z-index: 2000;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(22, 24, 29, 0.5);
}

.activity-modal {
    width: 100%;
    max-width: 720px;
    max-height: calc(100vh - 40px);
    overflow: hidden;
    border-radius: 12px;
    background: #ffffff;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color: #16181d;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
}

.modal-header-custom {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 20px;
    border-bottom: 1px solid #e3e4e2;
}

.modal-id {
    display: block;
    color: #9a9fa6;
    font-family: "IBM Plex Mono", ui-monospace, monospace;
    font-size: 11px;
    margin-bottom: 4px;
}

.modal-header-custom h2 { margin: 0; font-size: 18px; font-weight: 600; }

.modal-close {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 7px;
    background: #f8f8f6;
    color: #6b7078;
    cursor: pointer;
}
.modal-close:hover { background: #e3e4e2; }

.modal-body-custom {
    max-height: calc(100vh - 180px);
    overflow-y: auto;
    padding: 20px;
}

.modal-footer-custom {
    display: flex;
    justify-content: flex-end;
    padding: 14px 20px;
    border-top: 1px solid #e3e4e2;
}

.close-modal-btn {
    padding: 8px 15px;
    border: 1px solid #e3e4e2;
    border-radius: 7px;
    background: #ffffff;
    color: #16181d;
    font-size: 13px;
    cursor: pointer;
}
.close-modal-btn:hover { border-color: #16181d; }

.detail-summary {
    padding: 14px 16px;
    margin-bottom: 20px;
    border: 1px solid #e3e4e2;
    border-radius: 8px;
    background: #f8f8f6;
}

.detail-summary h3 { margin: 8px 0 3px; font-size: 14px; font-weight: 600; }
.detail-summary p { margin: 0; color: #9a9fa6; font-size: 11px; }

.detail-section { margin-top: 20px; }

.detail-section h4 {
    margin: 0 0 10px;
    color: #6b7078;
    font-size: 12px;
    font-weight: 600;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.detail-item {
    padding: 10px 12px;
    border: 1px solid #e3e4e2;
    border-radius: 7px;
}

.detail-item span {
    display: block;
    margin-bottom: 3px;
    color: #9a9fa6;
    font-size: 10.5px;
}

.detail-item strong {
    display: block;
    overflow: hidden;
    font-size: 12.5px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.description-box,
.user-agent-box {
    padding: 12px;
    border: 1px solid #e3e4e2;
    border-radius: 7px;
    background: #f8f8f6;
    color: #40444b;
    font-size: 12.5px;
    line-height: 1.6;
    word-break: break-word;
}

.json-box {
    max-height: 230px;
    overflow: auto;
    padding: 12px;
    margin: 0;
    border-radius: 7px;
    background: #16181d;
    color: #e3e4e2;
    font-family: "IBM Plex Mono", ui-monospace, monospace;
    font-size: 11px;
    line-height: 1.6;
    white-space: pre-wrap;
    word-break: break-word;
}


/* ================================================================
   RESPONSIVE
================================================================ */

@media (max-width: 1024px) {
    .stats-strip { grid-template-columns: repeat(3, 1fr); }
    .stat-cell:nth-child(4) { border-left: 0; }
}

@media (max-width: 800px) {
    .panel-toolbar { align-items: stretch; flex-direction: column; }
    .toolbar-left { flex-direction: column; align-items: stretch; }
    .search-box { width: 100%; }
    .toolbar-right { justify-content: space-between; }
}

@media (max-width: 560px) {
    .activity-page { padding: 28px 16px 44px; }
    .stats-strip { grid-template-columns: repeat(2, 1fr); }
    .stat-cell:nth-child(3) { border-left: 0; }
    .detail-grid { grid-template-columns: 1fr; }
    .modal-body-custom { padding: 16px; max-height: calc(100vh - 160px); }
}
</style>