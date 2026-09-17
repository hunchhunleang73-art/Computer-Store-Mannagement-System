<!-- src/views/productSpecifications/ProductSpecificationEdit.vue -->

<template>
    <AdminLayout>

        <div class="spec-form-page">

            <!-- =====================================================
                 LOADING
            ====================================================== -->

            <div v-if="loading" class="loading-card">
                <div class="spinner"></div>
                <p>Loading specification...</p>
            </div>


            <!-- =====================================================
                 NOT FOUND
            ====================================================== -->

            <div
                v-else-if="notFound"
                class="empty-state standalone"
            >
                <i class="bi bi-inbox"></i>

                <h6>
                    Specification not found
                </h6>

                <p>
                    This product specification may have been removed.
                </p>

                <button
                    type="button"
                    class="btn-secondary"
                    @click="goBack"
                >
                    <i class="bi bi-arrow-left"></i>
                    Back to list
                </button>
            </div>


            <!-- =====================================================
                 MAIN CONTENT
            ====================================================== -->

            <div v-else>

                <!-- =================================================
                     HEADER
                ================================================== -->

                <div class="page-header">

                    <div class="header-left">

                        <button
                            type="button"
                            class="back-btn"
                            title="Back"
                            @click="goBack"
                        >
                            <i class="bi bi-arrow-left"></i>
                        </button>

                        <div>
                            <h1 class="page-title">
                                Edit Specification #{{ route.params.id }}
                            </h1>

                            <p class="page-subtitle">
                                Update this product specification
                            </p>
                        </div>

                    </div>

                </div>


                <!-- =================================================
                     GENERAL ERROR
                ================================================== -->

                <div
                    v-if="submitError"
                    class="error-banner"
                >
                    <i class="bi bi-exclamation-triangle"></i>

                    {{ submitError }}
                </div>


                <!-- =================================================
                     FORM PANEL
                ================================================== -->

                <form @submit.prevent="handleSubmit">

                    <div class="panel">

                        <div class="panel-toolbar">

                            <div>
                                <h6 class="panel-title">
                                    Specification Details
                                </h6>

                                <span class="panel-subtitle">
                                    Update the product and its components
                                </span>
                            </div>

                        </div>


                        <div class="form-grid">

                            <!-- PRODUCT -->

                            <div class="form-group">

                                <label class="form-label">
                                    Product
                                    <span class="required">*</span>
                                </label>

                                <select
                                    v-model="form.product_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.product_id }"
                                >
                                    <option :value="null" disabled>
                                        Select a product
                                    </option>

                                    <option
                                        v-for="product in products"
                                        :key="product.id"
                                        :value="product.id"
                                    >
                                        {{ product.name }}
                                    </option>
                                </select>

                                <span v-if="errors.product_id" class="field-error">
                                    {{ errors.product_id[0] }}
                                </span>

                            </div>


                            <!-- CPU -->

                            <div class="form-group">

                                <label class="form-label">
                                    CPU
                                    <span class="required">*</span>
                                </label>

                                <select
                                    v-model="form.cpu_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.cpu_id }"
                                >
                                    <option :value="null" disabled>
                                        Select a CPU
                                    </option>

                                    <option
                                        v-for="cpu in cpus"
                                        :key="cpu.id"
                                        :value="cpu.id"
                                    >
                                        {{ cpu.name }}
                                    </option>
                                </select>

                                <span v-if="errors.cpu_id" class="field-error">
                                    {{ errors.cpu_id[0] }}
                                </span>

                            </div>


                            <!-- RAM -->

                            <div class="form-group">

                                <label class="form-label">
                                    RAM
                                    <span class="required">*</span>
                                </label>

                                <select
                                    v-model="form.ram_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.ram_id }"
                                >
                                    <option :value="null" disabled>
                                        Select a RAM module
                                    </option>

                                    <option
                                        v-for="ram in rams"
                                        :key="ram.id"
                                        :value="ram.id"
                                    >
                                        {{ ram.name }}
                                    </option>
                                </select>

                                <span v-if="errors.ram_id" class="field-error">
                                    {{ errors.ram_id[0] }}
                                </span>

                            </div>


                            <!-- STORAGE -->

                            <div class="form-group">

                                <label class="form-label">
                                    Storage
                                    <span class="required">*</span>
                                </label>

                                <select
                                    v-model="form.storage_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.storage_id }"
                                >
                                    <option :value="null" disabled>
                                        Select a storage option
                                    </option>

                                    <option
                                        v-for="storage in storages"
                                        :key="storage.id"
                                        :value="storage.id"
                                    >
                                        {{ storage.name }}
                                    </option>
                                </select>

                                <span v-if="errors.storage_id" class="field-error">
                                    {{ errors.storage_id[0] }}
                                </span>

                            </div>


                            <!-- PRICE -->

                            <div class="form-group">

                                <label class="form-label">
                                    Price
                                    <span class="required">*</span>
                                </label>

                                <div
                                    class="input-with-icon"
                                    :class="{ 'is-invalid': errors.price }"
                                >
                                    <span class="input-icon">$</span>

                                    <input
                                        v-model.number="form.price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-input"
                                        placeholder="0.00"
                                    />
                                </div>

                                <span v-if="errors.price" class="field-error">
                                    {{ errors.price[0] }}
                                </span>

                            </div>


                            <!-- QTY -->

                            <div class="form-group">

                                <label class="form-label">
                                    Quantity
                                    <span class="required">*</span>
                                </label>

                                <input
                                    v-model.number="form.qty"
                                    type="number"
                                    min="0"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.qty }"
                                    placeholder="0"
                                />

                                <span v-if="errors.qty" class="field-error">
                                    {{ errors.qty[0] }}
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- =============================================
                         FOOTER ACTIONS
                    ============================================== -->

                    <div class="form-footer">

                        <button
                            type="button"
                            class="btn-outline"
                            @click="goBack"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn-primary"
                            :disabled="submitting"
                        >
                            <span
                                v-if="submitting"
                                class="mini-spinner"
                            ></span>
                            <i v-else class="bi bi-check-lg"></i>
                            {{ submitting ? "Saving..." : "Save Changes" }}
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </AdminLayout>
</template>


<script setup>

import { reactive, ref, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";

import AdminLayout from "@/layouts/AdminLayout.vue";

import { useProductSpecificationStore }
    from "@/stores/ProductSpecificationStore";

import { useProductStore } from "@/stores/productStore";
import { useCpuStore } from "@/stores/CpuStore";
import { useRamStore } from "@/stores/RamStore";
import { useStorageStore } from "@/stores/StorageStore";


/*
|--------------------------------------------------------------------------
| Router
|--------------------------------------------------------------------------
*/

const router = useRouter();

const route = useRoute();


/*
|--------------------------------------------------------------------------
| Stores
|--------------------------------------------------------------------------
*/

const ProductSpecificationStore =
    useProductSpecificationStore();

const productStore = useProductStore();

const cpuStore = useCpuStore();

const ramStore = useRamStore();

const storageStore = useStorageStore();


/*
|--------------------------------------------------------------------------
| Dropdown Data
|--------------------------------------------------------------------------
*/

const products = ref([]);

const cpus = ref([]);

const rams = ref([]);

const storages = ref([]);


/*
|--------------------------------------------------------------------------
| Page State
|--------------------------------------------------------------------------
*/

const loading = ref(true);

const notFound = ref(false);


/*
|--------------------------------------------------------------------------
| Form State
|--------------------------------------------------------------------------
*/

const form = reactive({

    product_id: null,

    cpu_id: null,

    ram_id: null,

    storage_id: null,

    price: null,

    qty: null,

});


/*
|--------------------------------------------------------------------------
| Submission State
|--------------------------------------------------------------------------
*/

const submitting = ref(false);

const submitError = ref("");

const errors = ref({});


/*
|--------------------------------------------------------------------------
| Navigation
|--------------------------------------------------------------------------
*/

const goBack = () => {

    router.push("/admin/product-specifications");

};


/*
|--------------------------------------------------------------------------
| Submit Form
|--------------------------------------------------------------------------
*/

const handleSubmit = async () => {

    submitError.value = "";

    errors.value = {};


    try {

        submitting.value = true;


        await ProductSpecificationStore
            .updateProductSpecification(
                route.params.id,
                { ...form }
            );


        router.push({

            path: "/admin/product-specifications",

            query: {
                success: "Product specification updated successfully."
            }

        });


    } catch (err) {

        if (err.response?.status === 422) {

            errors.value = err.response.data.errors || {};

        } else {

            submitError.value =
                err.response?.data?.message
                || "Something went wrong while saving. Please try again.";

        }

        console.error(
            "Update Product Specification Error:",
            err.response?.data || err
        );

    } finally {

        submitting.value = false;

    }

};


/*
|--------------------------------------------------------------------------
| Fill Form With Existing Data
|--------------------------------------------------------------------------
*/

const fillForm = (specification) => {

    form.product_id = specification.product_id ?? null;

    form.cpu_id = specification.cpu_id ?? null;

    form.ram_id = specification.ram_id ?? null;

    form.storage_id = specification.storage_id ?? null;

    form.price = specification.price ?? null;

    form.qty = specification.qty ?? null;

};


/*
|--------------------------------------------------------------------------
| Load Specification And Dropdown Data
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    try {

        const [
            specification,
            productList,
            cpuList,
            ramList,
            storageList
        ] = await Promise.all([

            ProductSpecificationStore
                .getProductSpecification(route.params.id),

            productStore.fetchProducts(),

            cpuStore.fetchCpus(),

            ramStore.fetchRams(),

            storageStore.fetchStorages(),

        ]);


        products.value =
            productStore.products || productList || [];

        cpus.value =
            cpuStore.cpus || cpuList || [];

        rams.value =
            ramStore.rams || ramList || [];

        storages.value =
            storageStore.storages || storageList || [];


        if (!specification) {

            notFound.value = true;

        } else {

            fillForm(specification);

        }


    } catch (err) {

        notFound.value = true;

        console.error(
            "Load Product Specification Error:",
            err
        );

    } finally {

        loading.value = false;

    }

});

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.spec-form-page {

    max-width: 800px;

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
   HEADER
===================================================== */

.page-header {

    display: flex;

    align-items: flex-start;

    margin-bottom: 24px;

}


.header-left {

    display: flex;

    align-items: flex-start;

    gap: 14px;

}


.back-btn {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 38px;

    height: 38px;

    min-width: 38px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #52525b;

    cursor: pointer;

    transition: all 0.15s ease;

}


.back-btn:hover {

    background: #fafafa;

    color: #18181b;

}


.page-title {

    margin: 0 0 4px;

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -0.4px;

    color: #18181b;

}


.page-subtitle {

    margin: 0;

    font-size: 13.5px;

    color: #8b8fa8;

}


/* =====================================================
   LOADING
===================================================== */

.loading-card {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 14px;

    padding: 64px 20px;

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

    color: #a1a1aa;

    font-size: 13.5px;

}


.spinner {

    width: 28px;

    height: 28px;

    border: 3px solid #e4e4e7;

    border-top-color: #4f46e5;

    border-radius: 50%;

    animation: spin 0.7s linear infinite;

}


.mini-spinner {

    width: 13px;

    height: 13px;

    border: 2px solid rgba(255, 255, 255, 0.4);

    border-top-color: #ffffff;

    border-radius: 50%;

    animation: spin 0.6s linear infinite;

}


@keyframes spin {

    to {

        transform: rotate(360deg);

    }

}


/* =====================================================
   ERROR
===================================================== */

.error-banner {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 13px 16px;

    margin-bottom: 20px;

    border-radius: 10px;

    background: #fef2f2;

    color: #dc2626;

    font-size: 13.5px;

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


.empty-state.standalone {

    border: 1px solid #e4e4e7;

    border-radius: 12px;

    background: #ffffff;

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


.btn-secondary {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 38px;

    padding: 0 16px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #18181b;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    margin-top: 10px;

}


.btn-secondary:hover {

    background: #fafafa;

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


.panel-toolbar {

    padding: 16px 20px;

    border-bottom: 1px solid #f0f0f3;

}


.panel-title {

    margin: 0;

    font-size: 14px;

    font-weight: 700;

    color: #18181b;

}


.panel-subtitle {

    font-size: 12px;

    color: #a1a1aa;

}


/* =====================================================
   FORM GRID
===================================================== */

.form-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 20px;

    padding: 20px;

}


.form-group {

    display: flex;

    flex-direction: column;

    gap: 6px;

}


.form-label {

    font-size: 12.5px;

    font-weight: 600;

    color: #52525b;

}


.required {

    color: #dc2626;

}


.form-select,
.form-input {

    width: 100%;

    height: 40px;

    padding: 0 12px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #fafafa;

    font-size: 13.5px;

    color: #18181b;

    outline: none;

    transition: all 0.15s ease;

}


.form-select:focus,
.form-input:focus {

    border-color: #c7d2fe;

    background: #ffffff;

}


.form-select.is-invalid,
.input-with-icon.is-invalid {

    border-color: #fca5a5;

    background: #fef2f2;

}


.input-with-icon {

    display: flex;

    align-items: center;

    gap: 6px;

    height: 40px;

    padding: 0 12px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #fafafa;

    transition: all 0.15s ease;

}


.input-with-icon:focus-within {

    border-color: #c7d2fe;

    background: #ffffff;

}


.input-icon {

    font-size: 13.5px;

    color: #a1a1aa;

}


.input-with-icon .form-input {

    height: auto;

    padding: 0;

    border: none;

    background: transparent;

}


.field-error {

    font-size: 11.5px;

    color: #dc2626;

}


/* =====================================================
   FOOTER
===================================================== */

.form-footer {

    display: flex;

    justify-content: flex-end;

    gap: 10px;

    margin-top: 20px;

}


.btn-outline {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 40px;

    padding: 0 18px;

    border: 1px solid #e4e4e7;

    border-radius: 8px;

    background: #ffffff;

    color: #18181b;

    font-size: 13.5px;

    font-weight: 600;

    cursor: pointer;

    transition: all 0.15s ease;

}


.btn-outline:hover {

    background: #fafafa;

    border-color: #d4d4d8;

}


.btn-primary {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    height: 40px;

    padding: 0 20px;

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


.btn-primary:disabled {

    cursor: not-allowed;

    opacity: 0.7;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 640px) {

    .spec-form-page {

        padding: 20px 16px 32px;

    }


    .form-grid {

        grid-template-columns: 1fr;

    }


    .form-footer {

        flex-direction: column-reverse;

    }


    .btn-outline,
    .btn-primary {

        width: 100%;

        justify-content: center;

    }

}

</style>