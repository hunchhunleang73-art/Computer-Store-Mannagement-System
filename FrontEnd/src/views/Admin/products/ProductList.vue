<!-- src/views/products/ProductList.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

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

            <!-- Header -->
            <div class="page-header">
                <div>
                    <h4 class="page-title">Products</h4>
                    <p class="page-subtitle">Manage the products in your catalog</p>
                </div>

                <router-link to="/admin/products/create" class="btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Add product
                </router-link>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="state-panel">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="state-text">Loading products…</p>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="notice notice-error">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <strong>Couldn't load products</strong>
                    <div class="notice-detail">{{ error }}</div>
                </div>
            </div>

            <!-- Panel -->
            <div v-else class="panel">

                <!-- Toolbar -->
                <div class="toolbar">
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
                            class="search-clear"
                            aria-label="Clear search"
                            @click="search = ''"
                        >
                            <i class="bi bi-x"></i>
                        </button>
                    </div>

                    <div class="toolbar-meta">
                        <span class="count-pill">{{ products.length }} total</span>
                        <span v-if="search" class="result-count">
                            {{ filteredProducts.length }} match{{ filteredProducts.length === 1 ? "" : "es" }}
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-wrap">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th class="col-image"></th>
                                <th>Product</th>
                                <th>Brand</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Actions</th>
                                <th class="col-action"></th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="product in filteredProducts" :key="product.id">

                                <!-- Image -->
                                <td class="col-image">
                                    <img
                                        v-if="product.image"
                                        :src="product.image"
                                        class="thumb"
                                        width="40"
                                        height="40"
                                        alt=""
                                    />
                                    <div v-else class="thumb thumb-empty">
                                        <i class="bi bi-image"></i>
                                    </div>
                                </td>

                                <!-- Product -->
                                <td>
                                    <router-link
                                        :to="`/admin/products/${product.id}`"
                                        class="product-name"
                                    >
                                        {{ product.name }}
                                    </router-link>
                                    <div class="product-id">#{{ product.id }}</div>
                                </td>

                                <!-- Brand -->
                                <td class="cell-muted">
                                    {{ product.brand?.name || product.brand_id || "—" }}
                                </td>

                                <!-- Category -->
                                <td class="cell-muted">
                                    {{ product.category?.name || product.category_id || "—" }}
                                </td>

                                <!-- Description -->
                                <td class="cell-muted cell-description">
                                    {{
                                        product.description?.length > 50
                                            ? product.description.substring(0, 50) + "…"
                                            : product.description || "—"
                                    }}
                                </td>

                                <!-- Action -->
                                <td class="col-action">
                                    <div class="row-actions">
                                        <router-link
                                            :to="`/admin/products/${product.id}`"
                                            class="icon-btn"
                                            title="View"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </router-link>

                                        <router-link
                                            :to="`/admin/products/${product.id}/edit`"
                                            class="icon-btn"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </router-link>

                                        <button
                                            type="button"
                                            class="icon-btn icon-btn-danger"
                                            title="Delete"
                                            :disabled="deletingId === product.id"
                                            @click="confirmDelete(product)"
                                        >
                                            <span
                                                v-if="deletingId === product.id"
                                                class="spinner-border spinner-border-sm"
                                            ></span>
                                            <i v-else class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>

                            </tr>

                            <!-- Empty state -->
                            <tr v-if="filteredProducts.length === 0">
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i :class="products.length === 0 ? 'bi bi-box-seam' : 'bi bi-search'"></i>
                                        <h6>{{ products.length === 0 ? "No products yet" : "No matches found" }}</h6>
                                        <p>
                                            {{
                                                products.length === 0
                                                    ? 'Add your first product to get started.'
                                                    : "Try a different search term."
                                            }}
                                        </p>
                                        <router-link
                                            v-if="products.length === 0"
                                            to="/admin/products/create"
                                            class="btn-primary btn-sm"
                                        >
                                            <i class="bi bi-plus-lg"></i>
                                            Add product
                                        </router-link>
                                        <button
                                            v-else-if="search"
                                            type="button"
                                            class="btn-ghost"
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
import { ref, computed, onMounted, onBeforeUnmount } from "vue";
import { storeToRefs } from "pinia";
import { useRouter, useRoute } from "vue-router";
import { useProductStore } from "@/stores/productStore";
import AdminLayout from "@/layouts/AdminLayout.vue";

const router = useRouter();
const route = useRoute();

const productStore = useProductStore();
const { products, loading, error } = storeToRefs(productStore);

const search = ref("");
const deletingId = ref(null);
const successMessage = ref("");
let successTimer = null;

const showSuccess = (message) => {
    successMessage.value = message;

    if (successTimer) {
        clearTimeout(successTimer);
    }

    successTimer = setTimeout(() => {
        successMessage.value = "";
        successTimer = null;
    }, 4000);
};

const closeSuccessMessage = () => {
    successMessage.value = "";

    if (successTimer) {
        clearTimeout(successTimer);
        successTimer = null;
    }
};

const checkSuccessMessage = () => {
    const message = route.query.success;

    if (!message) {
        return;
    }

    showSuccess(String(message));

    router.replace({ query: {} });
};

const filteredProducts = computed(() => {
    const query = search.value.trim().toLowerCase();

    if (!query) {
        return products.value;
    }

    return products.value.filter((product) => {
        return (
            product.name?.toLowerCase().includes(query) ||
            product.description?.toLowerCase().includes(query) ||
            product.brand?.name?.toLowerCase().includes(query) ||
            product.category?.name?.toLowerCase().includes(query)
        );
    });
});

const confirmDelete = async (product) => {
    const confirmed = window.confirm(`Are you sure you want to delete "${product.name}"?`);

    if (!confirmed) {
        return;
    }

    try {
        deletingId.value = product.id;

        await productStore.deleteProduct(product.id);

        showSuccess(`"${product.name}" was deleted successfully.`);
    } catch (err) {
        console.error("Delete Product Error:", err.response?.data || err);
    } finally {
        deletingId.value = null;
    }
};

onMounted(async () => {
    try {
        await productStore.fetchProducts();
        checkSuccessMessage();
    } catch (err) {
        console.error("Fetch Products Error:", err.response?.data || err);
    }
});

onBeforeUnmount(() => {
    if (successTimer) {
        clearTimeout(successTimer);
    }
});
</script>

<style lang="scss" scoped>
// ---- tokens -------------------------------------------------------------
$ink: #1c1d21;
$muted: #6b7076;
$faint: #9aa0a6;
$border: #e6e7eb;
$surface: #ffffff;
$canvas: #f7f7f8;
$accent: #4f46e5;
$accent-dark: #4338ca;
$accent-tint: #eef0fd;
$success: #12805c;
$success-tint: #e9f7f1;
$danger: #c8393c;
$danger-tint: #fbeceb;

// ---- page header ----------------------------------------------------------
.page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: $ink;
    margin: 0 0 2px;
}

.page-subtitle {
    font-size: 0.875rem;
    color: $muted;
    margin: 0;
}

// ---- buttons ----------------------------------------------------------
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: $accent;
    color: #fff;
    border: 1px solid $accent;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    line-height: 1.3;
    transition: background-color 0.15s ease;

    &:hover {
        background: $accent-dark;
        border-color: $accent-dark;
        color: #fff;
    }

    &.btn-sm {
        padding: 6px 12px;
        font-size: 0.8125rem;
    }
}

.btn-ghost {
    background: transparent;
    border: 1px solid $border;
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 0.8125rem;
    color: $muted;

    &:hover {
        border-color: $faint;
        color: $ink;
    }
}

// ---- notices ----------------------------------------------------------
.notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 0.875rem;
    margin-bottom: 20px;
    border: 1px solid transparent;

    i {
        margin-top: 1px;
        font-size: 1rem;
        flex-shrink: 0;
    }
}

.notice-success {
    background: $success-tint;
    border-color: rgba(18, 128, 92, 0.18);
    color: darken($success, 5%);

    span {
        flex: 1;
        color: $ink;
    }
}

.notice-error {
    background: $danger-tint;
    border-color: rgba(200, 57, 60, 0.18);
    color: $danger;

    strong {
        color: $ink;
        display: block;
        font-size: 0.875rem;
    }
}

.notice-detail {
    color: $muted;
    font-size: 0.8125rem;
    margin-top: 2px;
}

.notice-close {
    background: none;
    border: none;
    color: inherit;
    opacity: 0.6;
    padding: 0;
    margin-left: auto;
    line-height: 1;

    &:hover {
        opacity: 1;
    }
}

// ---- state panel (loading) ----------------------------------------------------------
.state-panel {
    border: 1px solid $border;
    border-radius: 10px;
    background: $surface;
    padding: 64px 24px;
    text-align: center;
}

.state-text {
    color: $muted;
    font-size: 0.875rem;
    margin: 0;
}

// ---- panel / table ----------------------------------------------------------
.panel {
    border: 1px solid $border;
    border-radius: 10px;
    background: $surface;
    overflow: hidden;
}

.toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 14px 18px;
    border-bottom: 1px solid $border;
}

.search-field {
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 320px;
    width: 100%;
    background: $canvas;
    border: 1px solid $border;
    border-radius: 8px;
    padding: 7px 10px;

    i {
        color: $faint;
        font-size: 0.9rem;
    }

    input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.875rem;
        color: $ink;
        width: 100%;

        &::placeholder {
            color: $faint;
        }
    }
}

.search-clear {
    background: none;
    border: none;
    color: $faint;
    padding: 0;
    line-height: 1;

    &:hover {
        color: $ink;
    }
}

.toolbar-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8125rem;
}

.count-pill {
    background: $accent-tint;
    color: $accent-dark;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 100px;
    font-size: 0.75rem;
}

.result-count {
    color: $muted;
}

.table-wrap {
    overflow-x: auto;
}

.product-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;

    thead th {
        text-align: left;
        font-weight: 500;
        color: $muted;
        font-size: 0.75rem;
        padding: 10px 18px;
        border-bottom: 1px solid $border;
        white-space: nowrap;
    }

    tbody td {
        padding: 10px 18px;
        border-bottom: 1px solid $border;
        vertical-align: middle;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    tbody tr:hover {
        background: $canvas;
    }

    .col-image {
        width: 56px;
    }

    .col-action {
        width: 1%;
        white-space: nowrap;
    }
}

.thumb {
    border-radius: 6px;
    object-fit: cover;
    display: block;
}

.thumb-empty {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: $canvas;
    color: $faint;
    font-size: 0.9rem;
}

.product-name {
    font-weight: 500;
    color: $ink;
    text-decoration: none;

    &:hover {
        color: $accent;
    }
}

.product-id {
    color: $faint;
    font-size: 0.75rem;
    margin-top: 1px;
}

.cell-muted {
    color: $muted;
}

.cell-description {
    max-width: 260px;
}

// ---- row actions ----------------------------------------------------------
.row-actions {
    display: flex;
    align-items: center;
    gap: 2px;
}

.icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: none;
    background: transparent;
    border-radius: 6px;
    color: $muted;
    text-decoration: none;
    font-size: 0.9rem;

    &:hover {
        background: $canvas;
        color: $ink;
    }

    &:disabled {
        opacity: 0.5;
    }
}

.icon-btn-danger:hover {
    background: $danger-tint;
    color: $danger;
}

// ---- empty state ----------------------------------------------------------
.empty-state {
    text-align: center;
    padding: 56px 24px;

    i {
        font-size: 1.75rem;
        color: $faint;
    }

    h6 {
        margin: 14px 0 4px;
        font-weight: 600;
        color: $ink;
        font-size: 0.9375rem;
    }

    p {
        color: $muted;
        font-size: 0.8125rem;
        margin: 0 0 16px;
    }
}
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


// ---- transition ----------------------------------------------------------
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

@media (max-width: 768px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }

    .cell-description {
        display: none;
    }
}
</style>