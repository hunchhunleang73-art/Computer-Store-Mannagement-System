<!-- src/views/categories/CategoryList.vue -->

<template>
    <AdminLayout>

        <div class="categories-page">

            <!-- =====================================================
                 SUCCESS ALERT
            ====================================================== -->

            <div
                v-if="successMessage"
                class="alert-success"
                role="alert"
            >
                <i class="bi bi-check-circle-fill me-2"></i>

                <strong>Success!</strong>

                {{ successMessage }}

                <button
                    type="button"
                    class="btn-close"
                    aria-label="Close"
                    @click="closeSuccessMessage"
                ></button>
            </div>


            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div class="page-header">

                <div>
                    <h1 class="page-title">
                        Categories
                    </h1>

                    <p class="page-subtitle">
                        Manage the categories available in your catalog
                    </p>
                </div>


                <div class="header-actions">

                    <div class="stat-pill">

                        <span class="stat-value">
                            {{ categories.length }}
                        </span>

                        <span class="stat-label">
                            total
                        </span>

                    </div>


                    <button
                        type="button"
                        class="btn-primary"
                        @click="addNewCategory"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Add category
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
                 CATEGORY PANEL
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
                            placeholder="Search by name or description"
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
                        {{ filteredCategories.length }}
                        of
                        {{ categories.length }}
                    </span>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div class="table-scroll">

                    <table class="categories-table">

                        <thead>

                            <tr>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Description
                                </th>

                                <th class="col-action">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr
                                v-for="category in filteredCategories"
                                :key="category.id"
                            >

                                <!-- CATEGORY -->

                                <td>

                                    <div class="category-cell">

                                        <div class="avatar avatar-fallback">

                                            <i class="bi bi-folder"></i>

                                        </div>


                                        <div class="category-meta">

                                            <router-link
                                                :to="`/admin/categories/${category.id}`"
                                                class="category-name"
                                            >
                                                {{ category.name }}
                                            </router-link>


                                            <span class="category-id">
                                                #{{ category.id }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                <!-- DESCRIPTION -->

                                <td class="text-muted">

                                    {{ category.description || "—" }}

                                </td>


                                <!-- ACTION -->

                                <td class="col-action">

                                    <div class="action-group">


                                        <!-- VIEW -->

                                        <router-link
                                            :to="`/admin/categories/${category.id}`"
                                            class="icon-btn"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </router-link>


                                        <!-- EDIT -->

                                        <router-link
                                            :to="`/admin/categories/${category.id}/edit`"
                                            class="icon-btn"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </router-link>


                                        <!-- DELETE -->

                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            :disabled="
                                                deletingId === category.id
                                            "
                                            @click="confirmDelete(category)"
                                        >

                                            <span
                                                v-if="
                                                    deletingId === category.id
                                                "
                                                class="mini-spinner"
                                            ></span>

                                            <i
                                                v-else
                                                class="bi bi-trash"
                                            ></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <!-- =================================================
                                 EMPTY STATE
                            ================================================== -->

                            <tr
                                v-if="
                                    filteredCategories.length === 0
                                "
                            >

                                <td colspan="3">

                                    <div class="empty-state">

                                        <i
                                            :class="
                                                categories.length === 0
                                                    ? 'bi bi-folder2'
                                                    : 'bi bi-search'
                                            "
                                        ></i>


                                        <h6>

                                            {{
                                                categories.length === 0
                                                    ? "No categories yet"
                                                    : "No categories found"
                                            }}

                                        </h6>


                                        <p>

                                            {{
                                                categories.length === 0
                                                    ? 'Click "Add category" to create one.'
                                                    : "Try a different search term."
                                            }}

                                        </p>


                                        <button
                                            v-if="
                                                categories.length > 0 &&
                                                search
                                            "
                                            type="button"
                                            class="clear-search-btn"
                                            @click="search = ''"
                                        >
                                            Clear search
                                        </button>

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
    useCategoryStore
} from "@/stores/categoryStore";

import Loading from "@/components/common/Loading.vue";

import AdminLayout from "@/layouts/AdminLayout.vue";


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();

const route = useRoute();


// =====================================================
// STORE
// =====================================================

const categoryStore = useCategoryStore();

const {
    categories,
    loading,
    error
} = storeToRefs(categoryStore);


// =====================================================
// STATE
// =====================================================

const search = ref("");

const deletingId = ref(null);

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

        successTimer = null;

    }, 4000);

};


// =====================================================
// CLOSE SUCCESS MESSAGE
// =====================================================

const closeSuccessMessage = () => {

    successMessage.value = "";


    if (successTimer) {

        clearTimeout(successTimer);

        successTimer = null;

    }

};


// =====================================================
// CHECK SUCCESS MESSAGE
// =====================================================

const checkSuccessMessage = () => {

    const message = route.query.success;


    if (!message) {

        return;

    }


    showSuccess(String(message));


    // Remove query parameter

    router.replace({
        query: {}
    });

};


// =====================================================
// FILTER CATEGORIES
// =====================================================

const filteredCategories = computed(() => {

    const query = search.value
        .trim()
        .toLowerCase();


    if (!query) {

        return categories.value;

    }


    return categories.value.filter((category) => {

        return (

            category.name
                ?.toLowerCase()
                .includes(query)

            ||

            category.description
                ?.toLowerCase()
                .includes(query)

        );

    });

});


// =====================================================
// ADD CATEGORY
// =====================================================

const addNewCategory = () => {

    router.push("/admin/categories/create");

};


// =====================================================
// DELETE CATEGORY
// =====================================================

const confirmDelete = async (category) => {

    const confirmed = window.confirm(
        `Are you sure you want to delete "${category.name}"?`
    );


    if (!confirmed) {

        return;

    }


    try {

        deletingId.value = category.id;


        await categoryStore.deleteCategory(
            category.id
        );


        // Success message

        showSuccess(
            `"${category.name}" was deleted successfully.`
        );


    } catch (err) {

        console.error(
            "Delete Category Error:",
            err.response?.data || err
        );

    } finally {

        deletingId.value = null;

    }

};


// =====================================================
// LOAD CATEGORIES
// =====================================================

onMounted(async () => {

    try {

        await categoryStore.fetchCategories();

        checkSuccessMessage();

    } catch (err) {

        console.error(
            "Fetch Categories Error:",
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

.categories-page {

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
   Same style as BrandList.vue
===================================================== */

.alert-success {

    display: flex;

    align-items: center;

    gap: 4px;

    margin-bottom: 20px;

    padding: 13px 16px;

    border: none;

    border-left: 4px solid #198754;

    border-radius: 8px;

    background: #f0fdf4;

    color: #166534;

    font-size: 14px;

}


.alert-success .btn-close {

    margin-left: auto;

    border: none;

    background: transparent;

    opacity: 0.6;

    cursor: pointer;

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


/* =====================================================
   TOTAL STAT
===================================================== */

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
   PRIMARY BUTTON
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

    transition: background 0.15s ease;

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

    display: flex;

    border: none;

    background: transparent;

    color: #a1a1aa;

    cursor: pointer;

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


.categories-table {

    width: 100%;

    min-width: 560px;

    border-collapse: collapse;

}


.categories-table thead th {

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


.categories-table tbody td {

    padding: 14px 20px;

    border-bottom: 1px solid #f4f4f6;

    font-size: 13.5px;

    vertical-align: middle;

}


.categories-table tbody tr:last-child td {

    border-bottom: none;

}


.categories-table tbody tr:hover {

    background: #fafafa;

}


.text-muted {

    color: #71717a;

}


/* =====================================================
   CATEGORY CELL
===================================================== */

.category-cell {

    display: flex;

    align-items: center;

    gap: 11px;

}


.avatar {

    width: 36px;

    height: 36px;

    min-width: 36px;

    border-radius: 50%;

}


.avatar-fallback {

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 15px;

}


.category-meta {

    display: flex;

    flex-direction: column;

    line-height: 1.35;

}


.category-name {

    font-weight: 600;

    color: #18181b;

    text-decoration: none;

}


.category-name:hover {

    color: #4f46e5;

    text-decoration: underline;

}


.category-id {

    font-size: 11.5px;

    color: #a1a1aa;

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


.icon-btn:disabled {

    cursor: not-allowed;

    opacity: 0.6;

}


/* =====================================================
   SPINNER
===================================================== */

.mini-spinner {

    width: 13px;

    height: 13px;

    border: 2px solid #e4e4e7;

    border-top-color: #dc2626;

    border-radius: 50%;

    animation: spin 0.6s linear infinite;

}


@keyframes spin {

    to {

        transform: rotate(360deg);

    }

}


/* =====================================================
   EMPTY STATE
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


.clear-search-btn {

    margin-top: 10px;

    padding: 6px 14px;

    border: 1px solid #e4e4e7;

    border-radius: 7px;

    background: #ffffff;

    color: #52525b;

    font-size: 12.5px;

    font-weight: 600;

    cursor: pointer;

}


.clear-search-btn:hover {

    background: #fafafa;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 640px) {

    .categories-page {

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