<!-- src/views/products/ProductEdit.vue -->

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

            <!-- Load error -->
            <div v-else-if="loadError" class="notice notice-error">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <strong>Couldn't load this product</strong>
                    <div class="notice-detail">{{ loadError }}</div>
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
            <template v-else>

                <!-- Header -->
                <div class="page-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                    <div>
                        <h4 class="page-title">Edit product</h4>
                        <p class="page-subtitle">#{{ product.id }}</p>
                    </div>
                    <!-- Back link -->
                    <router-link :to="`/admin/products/${productId}`" class="back-link">
                        <i class="bi bi-arrow-left"></i>
                        Product
                    </router-link>

                </div>

                <!-- Error -->
                <div v-if="submitError" class="notice notice-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div>
                        <strong>Couldn't save this product</strong>
                        <div class="notice-detail">{{ submitError }}</div>
                    </div>
                </div>

                <form class="form-grid" @submit.prevent="handleSubmit">

                    <!-- Image -->
                    <div class="panel image-panel">
                        <label class="field-label">Image</label>

                        <div class="image-drop" :class="{ 'has-image': imagePreview }" @click="triggerFilePicker">
                            <img v-if="imagePreview" :src="imagePreview" alt="" class="image-preview" />
                            <div v-else class="image-placeholder">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <span>Click to upload</span>
                                <span class="image-hint">PNG or JPG, up to 5MB</span>
                            </div>
                        </div>

                        <input
                            ref="fileInput"
                            type="file"
                            accept="image/*"
                            class="d-none"
                            @change="handleImageChange"
                        />

                        <button v-if="imagePreview" type="button" class="btn-ghost btn-sm remove-image" @click="removeImage">
                            <i class="bi bi-trash"></i>
                            Remove image
                        </button>
                    </div>

                    <!-- Fields -->
                    <div class="panel fields-panel">

                        <div class="field">
                            <label class="field-label" for="name">Name</label>
                            <input
                                id="name"
                                v-model.trim="form.name"
                                type="text"
                                class="field-input"
                                :class="{ 'field-invalid': errors.name }"
                                placeholder="e.g. Wireless Headphones"
                                @blur="validateField('name')"
                            />
                            <span v-if="errors.name" class="field-error">{{ errors.name }}</span>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label class="field-label" for="brand">Brand</label>
                                <select id="brand" v-model="form.brand_id" class="field-input">
                                    <option value="">Select a brand</option>
                                    <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                                        {{ brand.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="field">
                                <label class="field-label" for="category">Category</label>
                                <select id="category" v-model="form.category_id" class="field-input">
                                    <option value="">Select a category</option>
                                    <option v-for="category in categories" :key="category.id" :value="category.id">
                                        {{ category.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field-label" for="description">Description</label>
                            <textarea
                                id="description"
                                v-model.trim="form.description"
                                class="field-input field-textarea"
                                rows="5"
                                placeholder="Describe the product…"
                            ></textarea>
                        </div>

                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <router-link :to="`/admin/products/${productId}`" class="btn-ghost">Cancel</router-link>
                        <button type="submit" class="btn-primary" :disabled="submitting">
                            <span v-if="submitting" class="spinner-border spinner-border-sm"></span>
                            <i v-else class="bi bi-check-lg"></i>
                            Save changes
                        </button>
                    </div>

                </form>

            </template>

        </div>

    </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import { storeToRefs } from "pinia";
import { useProductStore } from "@/stores/productStore";
import { useBrandStore } from "@/stores/brandStore";
import { useCategoryStore } from "@/stores/categoryStore";
import AdminLayout from "@/layouts/AdminLayout.vue";

const router = useRouter();
const route = useRoute();

const productStore = useProductStore();
const brandStore = useBrandStore();
const categoryStore = useCategoryStore();

const { products, product: fetchedProduct } = storeToRefs(productStore);
const { brands } = storeToRefs(brandStore);
const { categories } = storeToRefs(categoryStore);

const productId = computed(() => route.params.id);

const product = computed(() => {
    if (fetchedProduct.value && String(fetchedProduct.value.id) === String(productId.value)) {
        return fetchedProduct.value;
    }

    return products.value.find((item) => String(item.id) === String(productId.value)) || null;
});

const loading = ref(true);
const loadError = ref("");

const fileInput = ref(null);
const imageFile = ref(null);
const imagePreview = ref("");
const imageRemoved = ref(false);

const submitting = ref(false);
const submitError = ref("");

const form = reactive({
    name: "",
    brand_id: "",
    category_id: "",
    description: "",
});

const errors = reactive({
    name: "",
});

const populateForm = (item) => {
    if (!item) {
        return;
    }

    form.name = item.name || "";
    form.brand_id = item.brand_id || item.brand?.id || "";
    form.category_id = item.category_id || item.category?.id || "";
    form.description = item.description || "";

    imagePreview.value = item.image || "";
    imageFile.value = null;
    imageRemoved.value = false;
};

const validateField = (field) => {
    if (field === "name") {
        errors.name = form.name ? "" : "Product name is required.";
    }
};

const validateForm = () => {
    validateField("name");

    return !errors.name;
};

const triggerFilePicker = () => {
    fileInput.value?.click();
};

const handleImageChange = (event) => {
    const file = event.target.files?.[0];

    if (!file) {
        return;
    }

    imageFile.value = file;
    imageRemoved.value = false;
    imagePreview.value = URL.createObjectURL(file);
};

const removeImage = () => {
    imageFile.value = null;
    imageRemoved.value = true;

    if (imagePreview.value?.startsWith("blob:")) {
        URL.revokeObjectURL(imagePreview.value);
    }

    imagePreview.value = "";

    if (fileInput.value) {
        fileInput.value.value = "";
    }
};

const buildPayload = () => {
    const payload = new FormData();

    payload.append("_method", "PUT");
    payload.append("name", form.name);
    payload.append("description", form.description || "");

    if (form.brand_id) {
        payload.append("brand_id", form.brand_id);
    }

    if (form.category_id) {
        payload.append("category_id", form.category_id);
    }

    if (imageFile.value) {
        payload.append("image", imageFile.value);
    } else if (imageRemoved.value) {
        payload.append("remove_image", "1");
    }

    return payload;
};

const handleSubmit = async () => {
    submitError.value = "";

    if (!validateForm()) {
        return;
    }

    try {
        submitting.value = true;

        await productStore.updateProduct(productId.value, buildPayload());

        router.push({
            path: `/admin/products`,
            query: { success: `"${form.name}" was updated successfully.` },
        });
    } catch (err) {
        console.error("Update Product Error:", err.response?.data || err);
        submitError.value = productStore.error || err.response?.data?.message || "Something went wrong. Please try again.";
    } finally {
        submitting.value = false;
    }
};

watch(product, (item) => {
    if (item) {
        populateForm(item);
    }
});

onMounted(async () => {
    try {
        const tasks = [productStore.getProduct(productId.value)];

        if (!brands.value.length && typeof brandStore.fetchBrands === "function") {
            tasks.push(brandStore.fetchBrands());
        }

        if (!categories.value.length && typeof categoryStore.fetchCategories === "function") {
            tasks.push(categoryStore.fetchCategories());
        }

        await Promise.all(tasks);

        if (product.value) {
            populateForm(product.value);
        }
    } catch (err) {
        console.error("Fetch Product Error:", err.response?.data || err);
        loadError.value = productStore.error || "We couldn't load this product. Please try again.";
    } finally {
        loading.value = false;
    }
});

onBeforeUnmount(() => {
    if (imagePreview.value?.startsWith("blob:")) {
        URL.revokeObjectURL(imagePreview.value);
    }
});
</script>

<style lang="scss" scoped>
// ---- tokens (shared with ProductList / ProductDetail / ProductCreate) -------------------------------------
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

// ---- back link / header ----------------------------------------------------------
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

.page-header {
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

// ---- state panel ----------------------------------------------------------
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

// ---- notices ----------------------------------------------------------
.notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 0.875rem;
    border: 1px solid transparent;
    margin-bottom: 20px;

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

// ---- form layout ----------------------------------------------------------
.form-grid {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}

.panel {
    border: 1px solid $border;
    border-radius: 10px;
    background: $surface;
    padding: 20px;
}

.form-actions {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 4px;
}

// ---- image upload ----------------------------------------------------------
.image-panel {
    align-self: start;
}

.image-drop {
    border: 1px dashed $border;
    border-radius: 8px;
    aspect-ratio: 1 / 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    overflow: hidden;
    background: $canvas;
    margin-top: 8px;

    &:hover {
        border-color: $accent;
    }

    &.has-image {
        border-style: solid;
        cursor: default;
    }
}

.image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    color: $faint;
    font-size: 0.8125rem;
    text-align: center;
    padding: 12px;

    i {
        font-size: 1.5rem;
        margin-bottom: 4px;
    }
}

.image-hint {
    font-size: 0.6875rem;
    color: $faint;
}

.remove-image {
    width: 100%;
    justify-content: center;
    margin-top: 10px;
}

// ---- fields ----------------------------------------------------------
.fields-panel {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.field-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

@media (max-width: 560px) {
    .field-row {
        grid-template-columns: 1fr;
    }
}

.field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.field-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: $ink;
}

.field-input {
    border: 1px solid $border;
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 0.875rem;
    color: $ink;
    background: $surface;
    width: 100%;
    outline: none;

    &:focus {
        border-color: $accent;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    &::placeholder {
        color: $faint;
    }
}

.field-textarea {
    resize: vertical;
    min-height: 100px;
    line-height: 1.5;
}

.field-invalid {
    border-color: $danger;

    &:focus {
        box-shadow: 0 0 0 3px rgba(200, 57, 60, 0.1);
    }
}

.field-error {
    font-size: 0.75rem;
    color: $danger;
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
    padding: 8px 16px;
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.3;

    &:hover {
        background: $accent-dark;
        border-color: $accent-dark;
    }

    &:disabled {
        opacity: 0.6;
    }
}

.btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border: 1px solid $border;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 0.875rem;
    color: $ink;
    text-decoration: none;

    &:hover {
        border-color: $faint;
        background: $canvas;
    }

    &.btn-sm {
        padding: 6px 12px;
        font-size: 0.8125rem;
    }
}
</style>