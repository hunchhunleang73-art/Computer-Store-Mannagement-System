<!-- src/views/products/ProductCreate.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">


            <!-- Header -->
            <div class="page-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="page-title">Add product</h4>
                    <p class="page-subtitle">Create a new product in your catalog</p>
                </div>
                 <!-- Back link -->
                <router-link to="/admin/products" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Products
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
                    <router-link to="/admin/products" class="btn-ghost">Cancel</router-link>
                    <button type="submit" class="btn-primary" :disabled="submitting">
                        <span v-if="submitting" class="spinner-border spinner-border-sm"></span>
                        <i v-else class="bi bi-check-lg"></i>
                        Save product
                    </button>
                </div>

            </form>

        </div>

    </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount } from "vue";
import { useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import { useProductStore } from "@/stores/productStore";
import { useBrandStore } from "@/stores/brandStore";
import { useCategoryStore } from "@/stores/categoryStore";
import AdminLayout from "@/layouts/AdminLayout.vue";

const router = useRouter();

const productStore = useProductStore();
const brandStore = useBrandStore();
const categoryStore = useCategoryStore();

const { brands } = storeToRefs(brandStore);
const { categories } = storeToRefs(categoryStore);

const fileInput = ref(null);
const imageFile = ref(null);
const imagePreview = ref("");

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
    imagePreview.value = URL.createObjectURL(file);
};

const removeImage = () => {
    imageFile.value = null;

    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
    }

    imagePreview.value = "";

    if (fileInput.value) {
        fileInput.value.value = "";
    }
};

const buildPayload = () => {
    const payload = new FormData();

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

        await productStore.createProduct(buildPayload());

        router.push({
            path: "/admin/products",
            query: { success: `"${form.name}" was created successfully.` },
        });
    } catch (err) {
        console.error("Create Product Error:", err.response?.data || err);
        submitError.value = err.response?.data?.message || "Something went wrong. Please try again.";
    } finally {
        submitting.value = false;
    }
};

onMounted(async () => {
    try {
        await Promise.all([
            brands.value.length ? Promise.resolve() : brandStore.fetchBrands(),
            categories.value.length ? Promise.resolve() : categoryStore.fetchCategories(),
        ]);
    } catch (err) {
        console.error("Fetch Brands/Categories Error:", err.response?.data || err);
    }
});

onBeforeUnmount(() => {
    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
    }
});
</script>

<style lang="scss" scoped>
// ---- tokens (shared with ProductList / ProductDetail) -------------------------------------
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
    font-size: 0.875rem;
    color: $muted;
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