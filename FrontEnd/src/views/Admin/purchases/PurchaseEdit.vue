```vue
<!-- src/views/purchases/PurchaseEdit.vue -->

<template>
    <AdminLayout>
        <div class="container py-4">

            <!-- Header -->
            <div class="page-header">
                <div>
                    <h4 class="page-title">Edit Purchase</h4>
                    <p class="page-subtitle">
                        Update purchase order
                        <span v-if="purchase">
                            {{ purchase.purchase_no }}
                        </span>
                    </p>
                </div>

                <router-link
                    to="/admin/purchases"
                    class="btn-ghost"
                >
                    <i class="bi bi-arrow-left"></i>
                    Back to purchases
                </router-link>
            </div>

            <!-- Loading -->
            <div
                v-if="loadingPage"
                class="state-panel"
            >
                <div
                    class="spinner-border text-primary mb-3"
                    role="status"
                >
                    <span class="visually-hidden">
                        Loading...
                    </span>
                </div>

                <p class="state-text">
                    Loading purchase...
                </p>
            </div>

            <!-- Error -->
            <div
                v-else-if="pageError"
                class="notice notice-error"
            >
                <i class="bi bi-exclamation-triangle"></i>

                <div>
                    <strong>
                        Couldn't load purchase
                    </strong>

                    <div class="notice-detail">
                        {{ pageError }}
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form
                v-else
                @submit.prevent="submitPurchase"
            >

                <!-- Purchase Information -->
                <div class="panel mb-4">

                    <div class="panel-header">
                        <div>
                            <h5>Purchase Information</h5>

                            <p>
                                Update supplier and purchase details.
                            </p>
                        </div>

                        <span
                            v-if="purchase?.purchase_no"
                            class="purchase-number"
                        >
                            {{ purchase.purchase_no }}
                        </span>
                    </div>

                    <div class="panel-body">

                        <div class="row g-3">

                            <!-- Supplier -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Supplier
                                    <span class="required">*</span>
                                </label>

                                <select
                                    v-model="form.supplier_id"
                                    class="form-select"
                                    :class="{
                                        'is-invalid':
                                            errors.supplier_id
                                    }"
                                    required
                                >
                                    <option value="">
                                        Select supplier
                                    </option>

                                    <option
                                        v-for="supplier in suppliers"
                                        :key="supplier.id"
                                        :value="supplier.id"
                                    >
                                        {{ supplier.name }}
                                    </option>
                                </select>

                                <div
                                    v-if="errors.supplier_id"
                                    class="invalid-feedback"
                                >
                                    {{ errors.supplier_id }}
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="col-md-3">
                                <label class="form-label">
                                    Purchase Date
                                    <span class="required">*</span>
                                </label>

                                <input
                                    v-model="form.purchase_date"
                                    type="date"
                                    class="form-control"
                                    :class="{
                                        'is-invalid':
                                            errors.purchase_date
                                    }"
                                    required
                                />

                                <div
                                    v-if="errors.purchase_date"
                                    class="invalid-feedback"
                                >
                                    {{ errors.purchase_date }}
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-3">
                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    v-model="form.status"
                                    class="form-select"
                                >
                                    <option value="Pending">
                                        Pending
                                    </option>

                                    <option value="Received">
                                        Received
                                    </option>

                                    <option value="Cancelled">
                                        Cancelled
                                    </option>
                                </select>
                            </div>

                            <!-- Discount -->
                            <div class="col-md-3">
                                <label class="form-label">
                                    Discount (%)
                                </label>

                                <input
                                    v-model.number="form.discount"
                                    type="number"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    class="form-control"
                                    :class="{
                                        'is-invalid':
                                            errors.discount
                                    }"
                                    placeholder="0"
                                />

                                <div
                                    v-if="errors.discount"
                                    class="invalid-feedback"
                                >
                                    {{ errors.discount }}
                                </div>

                                <div class="form-help">
                                    Enter a percentage from 0 to 100.
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Purchase Items -->
                <div class="panel mb-4">

                    <div class="panel-header panel-header-items">

                        <div>
                            <h5>Purchase Items</h5>

                            <p>
                                Update products, quantities and prices.
                            </p>
                        </div>

                        <button
                            type="button"
                            class="btn-primary"
                            @click="addItem"
                        >
                            <i class="bi bi-plus-lg"></i>
                            Add item
                        </button>

                    </div>

                    <div class="panel-body">

                        <!-- Items -->
                        <div
                            v-for="(item, index) in form.details"
                            :key="item.key"
                            class="purchase-item"
                        >

                            <!-- Number -->
                            <div class="item-number">
                                {{ index + 1 }}
                            </div>

                            <div class="item-content">

                                <div class="row g-3">

                                    <!-- Product Specification -->
                                    <div class="col-lg-6">
                                        <label class="form-label">
                                            Product Specification
                                            <span class="required">*</span>
                                        </label>

                                        <select
                                            v-model="item.product_specification_id"
                                            class="form-select"
                                            :class="{
                                                'is-invalid':
                                                    itemErrors[index]
                                                        ?.product_specification_id
                                            }"
                                            required
                                            @change="updateItemPrice(item)"
                                        >
                                            <option value="">
                                                Select product specification
                                            </option>

                                            <option
                                                v-for="spec in productSpecifications"
                                                :key="spec.id"
                                                :value="spec.id"
                                            >
                                                {{ specificationLabel(spec) }}
                                            </option>
                                        </select>

                                        <div
                                            v-if="
                                                itemErrors[index]
                                                    ?.product_specification_id
                                            "
                                            class="invalid-feedback"
                                        >
                                            {{
                                                itemErrors[index]
                                                    .product_specification_id
                                            }}
                                        </div>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-md-4 col-lg-2">
                                        <label class="form-label">
                                            Quantity
                                            <span class="required">*</span>
                                        </label>

                                        <input
                                            v-model.number="item.qty"
                                            type="number"
                                            min="1"
                                            class="form-control"
                                            :class="{
                                                'is-invalid':
                                                    itemErrors[index]?.qty
                                            }"
                                            required
                                        />

                                        <div
                                            v-if="
                                                itemErrors[index]?.qty
                                            "
                                            class="invalid-feedback"
                                        >
                                            {{
                                                itemErrors[index].qty
                                            }}
                                        </div>
                                    </div>

                                    <!-- Price -->
                                    <div class="col-md-4 col-lg-2">
                                        <label class="form-label">
                                            Unit Price
                                            <span class="required">*</span>
                                        </label>

                                        <input
                                            v-model.number="item.price"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                            class="form-control"
                                            :class="{
                                                'is-invalid':
                                                    itemErrors[index]?.price
                                            }"
                                            required
                                        />

                                        <div
                                            v-if="
                                                itemErrors[index]?.price
                                            "
                                            class="invalid-feedback"
                                        >
                                            {{
                                                itemErrors[index].price
                                            }}
                                        </div>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="col-md-4 col-lg-2">
                                        <label class="form-label">
                                            Subtotal
                                        </label>

                                        <div class="item-subtotal">
                                            {{
                                                formatCurrency(
                                                    itemSubtotal(item)
                                                )
                                            }}
                                        </div>
                                    </div>

                                </div>

                                <!-- Specification Info -->
                                <div
                                    v-if="selectedSpecification(item)"
                                    class="spec-info"
                                >
                                    <span>
                                        <strong>Product:</strong>
                                        {{
                                            selectedSpecification(item)
                                                ?.product?.name || "—"
                                        }}
                                    </span>

                                    <span>
                                        <strong>CPU:</strong>
                                        {{
                                            selectedSpecification(item)
                                                ?.cpu?.name ||
                                            selectedSpecification(item)
                                                ?.cpu?.model ||
                                            "—"
                                        }}
                                    </span>

                                    <span>
                                        <strong>RAM:</strong>
                                        {{
                                            selectedSpecification(item)
                                                ?.ram?.name ||
                                            selectedSpecification(item)
                                                ?.ram?.size ||
                                            "—"
                                        }}
                                    </span>

                                    <span>
                                        <strong>Storage:</strong>
                                        {{
                                            selectedSpecification(item)
                                                ?.storage?.name ||
                                            selectedSpecification(item)
                                                ?.storage?.capacity ||
                                            "—"
                                        }}
                                    </span>

                                    <span>
                                        <strong>Current Stock:</strong>
                                        {{
                                            selectedSpecification(item)
                                                ?.qty ?? 0
                                        }}
                                    </span>
                                </div>

                            </div>

                            <!-- Remove -->
                            <button
                                type="button"
                                class="remove-item"
                                title="Remove item"
                                :disabled="
                                    form.details.length === 1
                                "
                                @click="removeItem(index)"
                            >
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>

                        <!-- Empty -->
                        <div
                            v-if="form.details.length === 0"
                            class="empty-items"
                        >
                            <i class="bi bi-cart"></i>

                            <h6>
                                No purchase items
                            </h6>

                            <p>
                                Add at least one product.
                            </p>

                            <button
                                type="button"
                                class="btn-primary btn-sm"
                                @click="addItem"
                            >
                                <i class="bi bi-plus-lg"></i>
                                Add item
                            </button>
                        </div>

                        <!-- Details Error -->
                        <div
                            v-if="errors.details"
                            class="details-error"
                        >
                            <i class="bi bi-exclamation-circle"></i>

                            {{ errors.details }}
                        </div>

                    </div>
                </div>

                <!-- Summary -->
                <div class="summary-panel">

                    <div class="summary-content">

                        <div class="summary-row">
                            <span>
                                Subtotal
                            </span>

                            <strong>
                                {{ formatCurrency(subtotal) }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>
                                Discount
                                ({{ Number(form.discount || 0) }}%)
                            </span>

                            <strong class="discount-value">
                                -{{ formatCurrency(discountAmount) }}
                            </strong>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-row summary-total">
                            <span>
                                Total
                            </span>

                            <strong>
                                {{ formatCurrency(totalAmount) }}
                            </strong>
                        </div>

                    </div>

                </div>

                <!-- Actions -->
                <div class="form-actions">

                    <router-link
                        :to="`/admin/purchases/${purchaseId}`"
                        class="btn-ghost"
                    >
                        Cancel
                    </router-link>

                    <button
                        type="submit"
                        class="btn-primary"
                        :disabled="purchaseStore.loading"
                    >
                        <span
                            v-if="purchaseStore.loading"
                            class="spinner-border spinner-border-sm"
                        ></span>

                        <i
                            v-else
                            class="bi bi-check-lg"
                        ></i>

                        {{
                            purchaseStore.loading
                                ? "Updating..."
                                : "Update Purchase"
                        }}
                    </button>

                </div>

            </form>
        </div>
    </AdminLayout>
</template>

<script setup>
import {
    computed,
    onMounted,
    reactive,
    ref
} from "vue";

import {
    useRoute,
    useRouter
} from "vue-router";

import Swal from "sweetalert2";

import AdminLayout from "@/layouts/AdminLayout.vue";

import { usePurchaseStore } from "@/stores/purchaseStore";

import {
    useProductSpecificationStore
} from "@/stores/ProductSpecificationStore";

const route = useRoute();
const router = useRouter();

const purchaseStore = usePurchaseStore();

const productSpecificationStore =
    useProductSpecificationStore();

/*
|--------------------------------------------------------------------------
| State
|--------------------------------------------------------------------------
*/

const purchaseId = route.params.id;

const purchase = ref(null);

const suppliers = ref([]);

const loadingPage = ref(true);

const pageError = ref(null);

const errors = reactive({});

const itemErrors = ref([]);

/*
|--------------------------------------------------------------------------
| Form
|--------------------------------------------------------------------------
*/

const form = reactive({
    supplier_id: "",
    purchase_date: "",
    discount: 0,
    status: "Pending",

    details: []
});

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function createItem(
    productSpecificationId = "",
    qty = 1,
    price = 0
) {
    return {
        key: Date.now() + Math.random(),

        product_specification_id:
            productSpecificationId,

        qty: Number(qty) || 1,

        price: Number(price) || 0
    };
}

/*
|--------------------------------------------------------------------------
| Load Purchase
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    try {
        loadingPage.value = true;

        await Promise.all([
            loadPurchase(),
            loadProductSpecifications(),
            loadSuppliers()
        ]);

    } catch (error) {
        console.error(
            "Purchase Edit Load Error:",
            error.response?.data || error
        );

        pageError.value =
            error.response?.data?.message ||
            "Couldn't load purchase.";

    } finally {
        loadingPage.value = false;
    }
});

/*
|--------------------------------------------------------------------------
| Purchase
|--------------------------------------------------------------------------
*/

async function loadPurchase() {
    const response =
        await purchaseStore.getPurchase(
            purchaseId
        );

    purchase.value = response;

    /*
     * Fill main purchase fields.
     */
    form.supplier_id =
        response.supplier_id ??
        response.supplier?.id ??
        "";

    form.purchase_date =
        response.purchase_date ?? "";

    form.discount =
        Number(response.discount ?? 0);

    form.status =
        response.status ?? "Pending";

    /*
     * Fill purchase details.
     */
    const details =
        response.purchaseDetails ||
        response.purchase_details ||
        response.details ||
        [];

    form.details = details.map(detail => {
        return createItem(
            detail.product_specification_id ??
                detail.productSpecification?.id ??
                "",

            detail.qty ?? 1,

            detail.price ?? 0
        );
    });

    /*
     * Ensure at least one row.
     */
    if (form.details.length === 0) {
        form.details.push(
            createItem()
        );
    }
}

/*
|--------------------------------------------------------------------------
| Product Specifications
|--------------------------------------------------------------------------
*/

async function loadProductSpecifications() {
    await productSpecificationStore
        .fetchProductSpecifications();
}

const productSpecifications = computed(() => {
    return (
        productSpecificationStore
            .productSpecifications || []
    );
});

/*
|--------------------------------------------------------------------------
| Suppliers
|--------------------------------------------------------------------------
*/

async function loadSuppliers() {
    try {
        const response =
            await import("@/services/axios");

        const result =
            await response.default.get(
                "/suppliers"
            );

        suppliers.value =
            result.data.data || [];

    } catch (error) {
        console.error(
            "Load Suppliers Error:",
            error.response?.data || error
        );

        throw error;
    }
}

/*
|--------------------------------------------------------------------------
| Specification
|--------------------------------------------------------------------------
*/

function selectedSpecification(item) {
    if (!item.product_specification_id) {
        return null;
    }

    return productSpecifications.value.find(
        spec =>
            String(spec.id) ===
            String(
                item.product_specification_id
            )
    ) || null;
}

function specificationLabel(spec) {
    const productName =
        spec.product?.name ||
        `Product #${spec.product_id}`;

    const cpu =
        spec.cpu?.name ||
        spec.cpu?.model ||
        "No CPU";

    const ram =
        spec.ram?.name ||
        spec.ram?.size ||
        "No RAM";

    const storage =
        spec.storage?.name ||
        spec.storage?.capacity ||
        "No Storage";

    return `${productName} — ${cpu} / ${ram} / ${storage}`;
}

/*
|--------------------------------------------------------------------------
| Price
|--------------------------------------------------------------------------
*/

function updateItemPrice(item) {
    const specification =
        selectedSpecification(item);

    if (!specification) {
        return;
    }

    /*
     * Only automatically set price when
     * adding/changing a specification.
     *
     * Existing price remains unchanged
     * when the page initially loads.
     */
    if (
        specification.price !== undefined &&
        specification.price !== null
    ) {
        item.price =
            Number(specification.price);
    }
}

/*
|--------------------------------------------------------------------------
| Items
|--------------------------------------------------------------------------
*/

function addItem() {
    form.details.push(
        createItem()
    );
}

function removeItem(index) {
    if (form.details.length === 1) {
        return;
    }

    form.details.splice(
        index,
        1
    );
}

/*
|--------------------------------------------------------------------------
| Calculations
|--------------------------------------------------------------------------
*/

function itemSubtotal(item) {
    const qty =
        Number(item.qty) || 0;

    const price =
        Number(item.price) || 0;

    return qty * price;
}

const subtotal = computed(() => {
    return form.details.reduce(
        (sum, item) =>
            sum + itemSubtotal(item),
        0
    );
});

const discountAmount = computed(() => {
    const discount =
        Number(form.discount) || 0;

    return (
        subtotal.value *
        discount /
        100
    );
});

const totalAmount = computed(() => {
    return (
        subtotal.value -
        discountAmount.value
    );
});

/*
|--------------------------------------------------------------------------
| Currency
|--------------------------------------------------------------------------
*/

function formatCurrency(value) {
    const amount =
        Number(value) || 0;

    return new Intl.NumberFormat(
        undefined,
        {
            style: "currency",
            currency: "USD"
        }
    ).format(amount);
}

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

function clearErrors() {
    Object.keys(errors).forEach(
        key =>
            delete errors[key]
    );

    itemErrors.value = [];
}

function validateForm() {
    clearErrors();

    let valid = true;

    /*
     * Supplier
     */
    if (!form.supplier_id) {
        errors.supplier_id =
            "Please select a supplier.";

        valid = false;
    }

    /*
     * Date
     */
    if (!form.purchase_date) {
        errors.purchase_date =
            "Please select a purchase date.";

        valid = false;
    }

    /*
     * Discount
     */
    const discount =
        Number(form.discount);

    if (
        Number.isNaN(discount) ||
        discount < 0 ||
        discount > 100
    ) {
        errors.discount =
            "Discount must be between 0 and 100.";

        valid = false;
    }

    /*
     * Details
     */
    if (!form.details.length) {
        errors.details =
            "Please add at least one purchase item.";

        valid = false;

        return valid;
    }

    form.details.forEach(
        (item, index) => {

            const currentErrors = {};

            if (
                !item.product_specification_id
            ) {
                currentErrors
                    .product_specification_id =
                    "Please select a product specification.";
            }

            if (
                !item.qty ||
                Number(item.qty) < 1
            ) {
                currentErrors.qty =
                    "Quantity must be at least 1.";
            }

            if (
                item.price === "" ||
                item.price === null ||
                item.price === undefined ||
                Number(item.price) < 0
            ) {
                currentErrors.price =
                    "Price must be 0 or greater.";
            }

            if (
                Object.keys(
                    currentErrors
                ).length
            ) {
                itemErrors.value[index] =
                    currentErrors;

                valid = false;
            }
        }
    );

    return valid;
}

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

async function submitPurchase() {
    if (!validateForm()) {

        Swal.fire({
            title: "Check the form",

            text:
                "Please fix the highlighted fields.",

            icon: "warning"
        });

        return;
    }

    const payload = {
        supplier_id:
            Number(form.supplier_id),

        purchase_date:
            form.purchase_date,

        discount:
            Number(form.discount) || 0,

        status:
            form.status,

        details:
            form.details.map(item => ({
                product_specification_id:
                    Number(
                        item.product_specification_id
                    ),

                qty:
                    Number(item.qty),

                price:
                    Number(item.price)
            }))
    };

    console.log(
        "Update Purchase Payload:",
        payload
    );

    try {

        const response =
            await purchaseStore.updatePurchase(
                purchaseId,
                payload
            );

        await Swal.fire({
            title: "Updated!",

            text:
                "Purchase updated successfully.",

            icon: "success",

            confirmButtonColor:
                "#4f46e5"
        });

        router.push(
            `/admin/purchases/${purchaseId}`
        );

    } catch (error) {

        console.error(
            "Update Purchase Error:",
            error.response?.data ||
            error
        );

        /*
         * Laravel validation errors.
         */
        const backendErrors =
            error.response?.data?.errors;

        if (backendErrors) {

            Object.keys(
                backendErrors
            ).forEach(key => {

                const message =
                    Array.isArray(
                        backendErrors[key]
                    )
                        ? backendErrors[key][0]
                        : backendErrors[key];

                /*
                 * details.0.qty
                 * details.0.price
                 */
                const match =
                    key.match(
                        /^details\.(\d+)\.(.+)$/
                    );

                if (match) {

                    const index =
                        Number(match[1]);

                    const field =
                        match[2];

                    if (
                        !itemErrors.value[index]
                    ) {
                        itemErrors.value[index] =
                            {};
                    }

                    itemErrors.value[index][field] =
                        message;

                } else {

                    errors[key] =
                        message;
                }
            });
        }

        Swal.fire({
            title: "Error",

            text:
                error.response?.data?.message ||
                purchaseStore.error ||
                "Couldn't update purchase.",

            icon: "error"
        });
    }
}
</script>

<style lang="scss" scoped>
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

$danger: #c8393c;
$danger-tint: #fbeceb;

/*
|--------------------------------------------------------------------------
| Header
|--------------------------------------------------------------------------
*/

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

.purchase-number {
    display: inline-flex;

    align-items: center;

    padding: 5px 10px;

    border-radius: 100px;

    background: $accent-tint;

    color: $accent-dark;

    font-size: 0.75rem;

    font-weight: 600;
}

/*
|--------------------------------------------------------------------------
| Buttons
|--------------------------------------------------------------------------
*/

.btn-primary {
    display: inline-flex;

    align-items: center;
    justify-content: center;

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

    transition:
        background-color 0.15s ease;

    &:hover {
        background: $accent-dark;

        border-color: $accent-dark;

        color: #fff;
    }

    &:disabled {
        opacity: 0.65;

        cursor: not-allowed;
    }

    &.btn-sm {
        padding: 6px 12px;

        font-size: 0.8125rem;
    }
}

.btn-ghost {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 6px;

    background: transparent;

    border: 1px solid $border;

    border-radius: 8px;

    padding: 8px 14px;

    font-size: 0.875rem;

    color: $muted;

    text-decoration: none;

    &:hover {
        border-color: $faint;

        color: $ink;
    }
}

/*
|--------------------------------------------------------------------------
| Loading
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Notice
|--------------------------------------------------------------------------
*/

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

.notice-error {
    background: $danger-tint;

    border-color:
        rgba(200, 57, 60, 0.18);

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

/*
|--------------------------------------------------------------------------
| Panel
|--------------------------------------------------------------------------
*/

.panel {
    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;

    overflow: hidden;
}

.panel-header {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    padding: 18px;

    border-bottom: 1px solid $border;

    h5 {
        margin: 0 0 3px;

        font-size: 0.95rem;

        font-weight: 600;

        color: $ink;
    }

    p {
        margin: 0;

        color: $muted;

        font-size: 0.8125rem;
    }
}

.panel-header-items {
    gap: 16px;
}

.panel-body {
    padding: 18px;
}

/*
|--------------------------------------------------------------------------
| Form
|--------------------------------------------------------------------------
*/

.form-label {
    display: block;

    margin-bottom: 6px;

    color: $ink;

    font-size: 0.8125rem;

    font-weight: 500;
}

.required {
    color: $danger;
}

.form-control,
.form-select {
    min-height: 38px;

    border-color: $border;

    border-radius: 7px;

    font-size: 0.875rem;

    color: $ink;

    &:focus {
        border-color: $accent;

        box-shadow:
            0 0 0 0.15rem
            rgba(79, 70, 229, 0.1);
    }
}

.form-help {
    margin-top: 5px;

    color: $faint;

    font-size: 0.75rem;
}

.invalid-feedback {
    font-size: 0.75rem;
}

/*
|--------------------------------------------------------------------------
| Purchase Item
|--------------------------------------------------------------------------
*/

.purchase-item {
    display: flex;

    gap: 12px;

    padding: 16px;

    margin-bottom: 12px;

    border: 1px solid $border;

    border-radius: 8px;

    background: $surface;

    &:last-child {
        margin-bottom: 0;
    }
}

.item-number {
    display: flex;

    align-items: center;
    justify-content: center;

    width: 28px;
    height: 28px;

    flex: 0 0 28px;

    border-radius: 50%;

    background: $accent-tint;

    color: $accent-dark;

    font-size: 0.75rem;

    font-weight: 600;
}

.item-content {
    flex: 1;

    min-width: 0;
}

.item-subtotal {
    display: flex;

    align-items: center;

    min-height: 38px;

    color: $ink;

    font-size: 0.875rem;

    font-weight: 600;
}

.remove-item {
    width: 32px;
    height: 32px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    flex: 0 0 32px;

    margin-top: 28px;

    border: none;

    border-radius: 6px;

    background: transparent;

    color: $muted;

    &:hover:not(:disabled) {
        background: $danger-tint;

        color: $danger;
    }

    &:disabled {
        opacity: 0.3;

        cursor: not-allowed;
    }
}

/*
|--------------------------------------------------------------------------
| Specification Info
|--------------------------------------------------------------------------
*/

.spec-info {
    display: flex;

    align-items: center;

    gap: 14px;

    flex-wrap: wrap;

    margin-top: 12px;

    padding: 9px 11px;

    border-radius: 6px;

    background: $canvas;

    color: $muted;

    font-size: 0.75rem;

    span {
        white-space: nowrap;
    }

    strong {
        color: $ink;

        font-weight: 500;
    }
}

/*
|--------------------------------------------------------------------------
| Empty Items
|--------------------------------------------------------------------------
*/

.empty-items {
    text-align: center;

    padding: 50px 20px;

    color: $muted;

    i {
        font-size: 1.8rem;

        color: $faint;
    }

    h6 {
        margin: 12px 0 4px;

        color: $ink;

        font-size: 0.9375rem;

        font-weight: 600;
    }

    p {
        margin: 0 0 16px;

        font-size: 0.8125rem;
    }
}

.details-error {
    margin-top: 14px;

    padding: 10px 12px;

    border-radius: 7px;

    background: $danger-tint;

    color: $danger;

    font-size: 0.8125rem;
}

/*
|--------------------------------------------------------------------------
| Summary
|--------------------------------------------------------------------------
*/

.summary-panel {
    display: flex;

    justify-content: flex-end;

    margin-bottom: 20px;
}

.summary-content {
    width: 100%;

    max-width: 420px;

    padding: 18px;

    border: 1px solid $border;

    border-radius: 10px;

    background: $surface;
}

.summary-row {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 6px 0;

    color: $muted;

    font-size: 0.875rem;

    strong {
        color: $ink;

        font-weight: 600;
    }
}

.discount-value {
    color: $success !important;
}

.summary-divider {
    height: 1px;

    margin: 10px 0;

    background: $border;
}

.summary-total {
    padding-top: 8px;

    span {
        color: $ink;

        font-weight: 600;
    }

    strong {
        font-size: 1.1rem;

        color: $accent;
    }
}

/*
|--------------------------------------------------------------------------
| Form Actions
|--------------------------------------------------------------------------
*/

.form-actions {
    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 10px;

    padding-bottom: 20px;
}

/*
|--------------------------------------------------------------------------
| Responsive
|--------------------------------------------------------------------------
*/

@media (max-width: 768px) {

    .container {
        padding-left: 15px;

        padding-right: 15px;
    }

    .purchase-item {
        align-items: flex-start;
    }

    .item-number {
        display: none;
    }

    .remove-item {
        margin-top: 28px;
    }

    .spec-info {
        gap: 8px;

        span {
            white-space: normal;
        }
    }

    .summary-panel {
        justify-content: stretch;
    }

    .summary-content {
        max-width: none;
    }
}
</style>