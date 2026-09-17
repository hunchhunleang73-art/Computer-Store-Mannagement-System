<!-- src/views/products/ProductDetail.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

           

            <!-- Loading -->
            <div v-if="loading" class="state-panel">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="state-text">Loading product…</p>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="notice notice-error">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <strong>Couldn't load this product</strong>
                    <div class="notice-detail">{{ error }}</div>
                </div>
            </div>

            <!-- Not found -->
            <div v-else-if="!product" class="state-panel">
                <i class="bi bi-box-seam"></i>
                <h6>Product not found</h6>
                <p>It may have been deleted, or the link is out of date.</p>
                <router-link to="/admin/products" class="btn-ghost">Back to products</router-link>
            </div>

            <!-- Content -->
            <div v-else>

                <!-- Header -->
                <div class="page-header">
                    <div>
                        <h4 class="page-title">{{ product.name }}</h4>
                        <p class="page-subtitle">#{{ product.id }}</p>
                    </div>

                    <div class="header-actions">
                         <!-- Back link -->
                        <router-link to="/admin/products" class="back-link">
                            <i class="bi bi-arrow-left"></i>
                            Products
                        </router-link>
                    </div>
                </div>

                <div class="detail-grid">

                    <!-- Image -->
                    <div class="panel image-panel">
                        <img v-if="product.image" :src="product.image" class="product-image" alt="" />
                        <div v-else class="product-image product-image-empty">
                            <i class="bi bi-image"></i>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="panel info-panel">

                        <div class="info-row">
                            <span class="info-label">Brand</span>
                            <span class="info-value">{{ product.brand?.name || product.brand_id || "—" }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Category</span>
                            <span class="info-value">{{ product.category?.name || product.category_id || "—" }}</span>
                        </div>

                        <div class="info-row info-row-block">
                            <span class="info-label">Description</span>
                            <p class="info-description">{{ product.description || "No description provided." }}</p>
                        </div>

                        <div class="info-row" v-if="product.created_at">
                            <span class="info-label">Created</span>
                            <span class="info-value">{{ formatDate(product.created_at) }}</span>
                        </div>

                        <div class="info-row" v-if="product.updated_at">
                            <span class="info-label">Last updated</span>
                            <span class="info-value">{{ formatDate(product.updated_at) }}</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { storeToRefs } from "pinia";
import { useRouter, useRoute } from "vue-router";
import { useProductStore } from "@/stores/productStore";
import AdminLayout from "@/layouts/AdminLayout.vue";

const router = useRouter();
const route = useRoute();

const productStore = useProductStore();
const { products } = storeToRefs(productStore);

const loading = ref(true);
const error = ref("");
const deleting = ref(false);

const productId = computed(() => route.params.id);

const product = computed(() => {
    return products.value.find((item) => String(item.id) === String(productId.value)) || null;
});

const formatDate = (value) => {
    try {
        return new Intl.DateTimeFormat(undefined, {
            dateStyle: "medium",
            timeStyle: "short",
        }).format(new Date(value));
    } catch (err) {
        return value;
    }
};

const confirmDelete = async () => {
    if (!product.value) {
        return;
    }

    const confirmed = window.confirm(`Are you sure you want to delete "${product.value.name}"?`);

    if (!confirmed) {
        return;
    }

    try {
        deleting.value = true;

        await productStore.deleteProduct(product.value.id);

        router.push({
            path: "/admin/products",
            query: { success: `"${product.value.name}" was deleted successfully.` },
        });
    } catch (err) {
        console.error("Delete Product Error:", err.response?.data || err);
    } finally {
        deleting.value = false;
    }
};

onMounted(async () => {
    try {
        if (!products.value.length) {
            await productStore.fetchProducts();
        }
    } catch (err) {
        console.error("Fetch Products Error:", err.response?.data || err);
        error.value = "We couldn't load the product details. Please try again.";
    } finally {
        loading.value = false;
    }
});
</script>

<style lang="scss" scoped>
// ---- tokens (shared with ProductList) -------------------------------------
$ink: #1c1d21;
$muted: #6b7076;
$faint: #9aa0a6;
$border: #e6e7eb;
$surface: #ffffff;
$canvas: #f7f7f8;
$accent: #4f46e5;
$accent-dark: #4338ca;
$danger: #c8393c;
$danger-tint: #fbeceb;

// ---- back link ----------------------------------------------------------
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8125rem;
    color: $muted;
    text-decoration: none;
    margin-bottom: 16px;

    &:hover {
        color: $ink;
    }
}

// ---- header ----------------------------------------------------------
.page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: $ink;
    margin: 0 0 2px;
}

.page-subtitle {
    font-size: 0.8125rem;
    color: $faint;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 8px;
}

// ---- buttons ----------------------------------------------------------
.btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border: 1px solid $border;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 0.8125rem;
    color: $ink;
    text-decoration: none;

    &:hover {
        border-color: $faint;
        background: $canvas;
    }
}

.btn-danger {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border: 1px solid $border;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 0.8125rem;
    color: $danger;

    &:hover {
        background: $danger-tint;
        border-color: rgba(200, 57, 60, 0.3);
    }

    &:disabled {
        opacity: 0.6;
    }
}

// ---- notices / states (shared pattern) ----------------------------------------------------------
.notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 0.875rem;
    border: 1px solid transparent;

    i {
        margin-top: 1px;
        font-size: 1rem;
        flex-shrink: 0;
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

.state-panel {
    border: 1px solid $border;
    border-radius: 10px;
    background: $surface;
    padding: 64px 24px;
    text-align: center;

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

.state-text {
    color: $muted;
    font-size: 0.875rem;
    margin: 0;
}

// ---- detail grid ----------------------------------------------------------
.panel {
    border: 1px solid $border;
    border-radius: 10px;
    background: $surface;
}

.detail-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 20px;
    align-items: start;
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
}

.image-panel {
    padding: 16px;
}

.product-image {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 8px;
    display: block;
    background: $canvas;
}

.product-image-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    color: $faint;
    font-size: 2rem;
}

.info-panel {
    padding: 4px 20px;
}

.info-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 0;
    border-bottom: 1px solid $border;

    &:last-child {
        border-bottom: none;
    }
}

.info-row-block {
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
}

.info-label {
    font-size: 0.8125rem;
    color: $muted;
    flex-shrink: 0;
}

.info-value {
    font-size: 0.875rem;
    color: $ink;
    font-weight: 500;
    text-align: right;
}

.info-description {
    font-size: 0.875rem;
    color: $ink;
    line-height: 1.6;
    margin: 0;
    max-width: 60ch;
}

</style>