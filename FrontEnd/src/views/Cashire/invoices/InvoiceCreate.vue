<!-- src/views/invoices/InvoiceCreate.vue -->

<template>
  <UserLayout>
    <div class="container py-4">
      <!-- =========================================================
                 PAGE HEADER
            ========================================================== -->

      <div class="page-header">
        <div>
          <h4 class="page-title">Create Invoice</h4>

          <p class="page-subtitle">
            Create a new customer invoice and collect payment.
          </p>
        </div>

        <button
          type="button"
          class="btn-ghost"
          @click="goBack"
          :disabled="saving"
        >
          <i class="bi bi-arrow-left"></i>
          Back to invoices
        </button>
      </div>

      <!-- =========================================================
                 ALERT
            ========================================================== -->

      <div v-if="alert.show" class="notice" :class="`notice-${alert.type}`">
        <i
          class="bi"
          :class="{
            'bi-check-circle-fill': alert.type === 'success',

            'bi-exclamation-triangle-fill': alert.type === 'danger',

            'bi-info-circle-fill': alert.type === 'info',

            'bi-exclamation-circle-fill': alert.type === 'warning',
          }"
        ></i>

        <div class="notice-content">
          <strong>
            {{ alertTitle }}
          </strong>

          <div class="notice-detail">
            {{ alert.message }}
          </div>
        </div>

        <button type="button" class="notice-close" @click="alert.show = false">
          <i class="bi bi-x"></i>
        </button>
      </div>

      <!-- =========================================================
                 LOADING
            ========================================================== -->

      <div v-if="loadingData" class="loading-container">
        <div class="spinner-border text-primary" role="status"></div>

        <p>Loading customers and products...</p>
      </div>

      <!-- =========================================================
                 FORM
            ========================================================== -->

      <form v-else @submit.prevent="createInvoice">
        <!-- =====================================================
                     INVOICE INFORMATION
                ====================================================== -->

        <div class="panel mb-4">
          <div class="panel-header">
            <div>
              <h5>Invoice Information</h5>

              <p>Select the customer and enter invoice details.</p>
            </div>
          </div>

          <div class="panel-body">
            <div class="row g-3">
              <!-- CUSTOMER -->

              <div class="col-md-6">
                <label class="form-label">
                  Customer
                  <span class="required">*</span>
                </label>

                <select
                  v-model="form.customer_id"
                  class="form-select"
                  :class="{
                    'is-invalid': errors.customer_id,
                  }"
                  @change="customerChanged"
                >
                  <option value="">Select customer</option>

                  <option
                    v-for="customer in customers"
                    :key="customer.id"
                    :value="customer.id"
                  >
                    {{ customer.name }}

                    <template v-if="customer.phone">
                      - {{ customer.phone }}
                    </template>
                  </option>
                </select>

                <div v-if="errors.customer_id" class="invalid-feedback">
                  {{ errors.customer_id }}
                </div>
              </div>

              <!-- INVOICE DATE -->

              <div class="col-md-3">
                <label class="form-label">
                  Invoice Date
                  <span class="required">*</span>
                </label>

                <input
                  v-model="form.invoice_date"
                  type="date"
                  class="form-control"
                  :class="{
                    'is-invalid': errors.invoice_date,
                  }"
                />

                <div v-if="errors.invoice_date" class="invalid-feedback">
                  {{ errors.invoice_date }}
                </div>
              </div>

              <!-- STATUS -->

              <div class="col-md-3">
                <label class="form-label"> Status </label>

                <select v-model="form.status" class="form-select">
                  <option value="Pending">Pending</option>

                  <option value="Paid" v-if="form.payment_method === 'CASH'">
                    Paid
                  </option>

                  <option value="Cancelled">Cancelled</option>
                </select>

                <small class="field-help">
                  KHQR payments should remain Pending until payment is
                  confirmed.
                </small>
              </div>
            </div>

            <!-- =================================================
                             CUSTOMER INFORMATION
                        ================================================== -->

            <div v-if="selectedCustomer" class="customer-info">
              <div class="customer-avatar">
                <i class="bi bi-person"></i>
              </div>

              <div class="customer-info-content">
                <div class="customer-name">
                  {{ selectedCustomer.name }}
                </div>

                <div class="customer-details">
                  <span v-if="selectedCustomer.phone">
                    <i class="bi bi-telephone"></i>
                    {{ selectedCustomer.phone }}
                  </span>

                  <span v-if="selectedCustomer.email">
                    <i class="bi bi-envelope"></i>
                    {{ selectedCustomer.email }}
                  </span>

                  <span v-if="selectedCustomer.customer_type">
                    <i class="bi bi-person-badge"></i>

                    {{ selectedCustomer.customer_type.name }}
                  </span>

                  <span v-if="discountPercent > 0" class="customer-discount">
                    <i class="bi bi-percent"></i>

                    {{ discountPercent }}% Discount
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- =====================================================
                     PAYMENT INFORMATION
                ====================================================== -->

        <div class="panel mb-4">
          <div class="panel-header">
            <div>
              <h5>Payment Information</h5>

              <p>Choose how the customer will pay.</p>
            </div>

            <div class="payment-badge">
              <i class="bi bi-shield-check"></i>

              Secure Payment
            </div>
          </div>

          <div class="panel-body">
            <div class="row g-3">
              <!-- PAYMENT METHOD -->

              <div class="col-md-6">
                <label class="form-label">
                  Payment Method
                  <span class="required">*</span>
                </label>

                <div class="payment-methods">
                  <!-- KHQR -->

                  <button
                    type="button"
                    class="payment-method"
                    :class="{
                      active: form.payment_method === 'KHQR',
                    }"
                    @click="selectPaymentMethod('KHQR')"
                  >
                    <div class="payment-method-icon khqr">
                      <i class="bi bi-qr-code"></i>
                    </div>

                    <div class="payment-method-content">
                      <strong> KHQR </strong>

                      <span> Customer pays by QR </span>
                    </div>

                    <div
                      v-if="form.payment_method === 'KHQR'"
                      class="payment-method-check"
                    >
                      <i class="bi bi-check-circle-fill"></i>
                    </div>
                  </button>

                  <!-- CASH -->

                  <button
                    type="button"
                    class="payment-method"
                    :class="{
                      active: form.payment_method === 'CASH',
                    }"
                    @click="selectPaymentMethod('CASH')"
                  >
                    <div class="payment-method-icon cash">
                      <i class="bi bi-cash-stack"></i>
                    </div>

                    <div class="payment-method-content">
                      <strong> Cash </strong>

                      <span> Customer pays cash </span>
                    </div>

                    <div
                      v-if="form.payment_method === 'CASH'"
                      class="payment-method-check"
                    >
                      <i class="bi bi-check-circle-fill"></i>
                    </div>
                  </button>
                </div>
              </div>

              <!-- CURRENCY -->

              <div class="col-md-6">
                <label class="form-label">
                  Payment Currency
                  <span class="required">*</span>
                </label>

                <div class="currency-methods">
                  <!-- USD -->

                  <button
                    type="button"
                    class="currency-card"
                    :class="{
                      active: form.payment_currency === 'USD',
                    }"
                    @click="form.payment_currency = 'USD'"
                  >
                    <div class="currency-symbol">$</div>

                    <div>
                      <strong> USD </strong>

                      <span> US Dollar </span>
                    </div>

                    <i
                      v-if="form.payment_currency === 'USD'"
                      class="bi bi-check-circle-fill"
                    ></i>
                  </button>

                  <!-- KHR -->

                  <button
                    type="button"
                    class="currency-card"
                    :class="{
                      active: form.payment_currency === 'KHR',
                    }"
                    @click="form.payment_currency = 'KHR'"
                  >
                    <div class="currency-symbol">៛</div>

                    <div>
                      <strong> KHR </strong>

                      <span> Cambodian Riel </span>
                    </div>

                    <i
                      v-if="form.payment_currency === 'KHR'"
                      class="bi bi-check-circle-fill"
                    ></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- PAYMENT INFO -->

            <div
              class="payment-note"
              :class="{
                qr: form.payment_method === 'KHQR',
                cash: form.payment_method === 'CASH',
              }"
            >
              <i
                class="bi"
                :class="
                  form.payment_method === 'KHQR' ? 'bi-qr-code' : 'bi-cash-coin'
                "
              ></i>

              <div>
                <strong v-if="form.payment_method === 'KHQR'">
                  KHQR payment
                </strong>

                <strong v-else> Cash payment </strong>

                <p v-if="form.payment_method === 'KHQR'">
                  After creating the invoice, a QR payment window will appear
                  for the customer. The invoice remains Pending until payment is
                  confirmed by the payment provider.
                </p>

                <p v-else>
                  The invoice will be created as a cash payment. You can mark it
                  Paid after receiving the customer's cash.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- =====================================================
                     INVOICE ITEMS
                ====================================================== -->

        <div class="panel mb-4">
          <div class="panel-header panel-header-items">
            <div>
              <h5>Invoice Items</h5>

              <p>Add products and quantities to this invoice.</p>
            </div>

            <button type="button" class="btn-primary" @click="addItem">
              <i class="bi bi-plus-lg"></i>
              Add item
            </button>
          </div>

          <div class="panel-body">
            <!-- =================================================
                             ITEMS
                        ================================================== -->

            <div
              v-for="(item, index) in form.details"
              :key="item.key"
              class="invoice-item"
            >
              <!-- NUMBER -->

              <div class="item-number">
                {{ index + 1 }}
              </div>

              <div class="item-content">
                <div class="row g-3">
                  <!-- PRODUCT SPECIFICATION -->

                  <div class="col-lg-6">
                    <label class="form-label">
                      Product Specification
                      <span class="required">*</span>
                    </label>

                    <select
                      v-model="item.product_specification_id"
                      class="form-select"
                      :class="{
                        'is-invalid': getDetailError(
                          index,
                          'product_specification_id',
                        ),
                      }"
                      @change="productChanged(item)"
                    >
                      <option value="">Select product specification</option>

                      <option
                        v-for="specification in productSpecifications"
                        :key="specification.id"
                        :value="specification.id"
                        :disabled="
                          isSpecificationSelected(specification.id, index)
                        "
                      >
                        {{ specificationLabel(specification) }}
                      </option>
                    </select>

                    <div
                      v-if="getDetailError(index, 'product_specification_id')"
                      class="invalid-feedback"
                    >
                      {{ getDetailError(index, "product_specification_id") }}
                    </div>
                  </div>

                  <!-- QUANTITY -->

                  <div class="col-md-4 col-lg-2">
                    <label class="form-label">
                      Quantity
                      <span class="required">*</span>
                    </label>

                    <input
                      v-model.number="item.qty"
                      type="number"
                      min="1"
                      :max="getAvailableStock(item)"
                      class="form-control"
                      :class="{
                        'is-invalid': getDetailError(index, 'qty'),
                      }"
                      @input="validateQuantity(item)"
                    />

                    <small
                      v-if="getAvailableStock(item) !== null"
                      class="stock-text"
                    >
                      Stock:
                      {{ getAvailableStock(item) }}
                    </small>

                    <div
                      v-if="getDetailError(index, 'qty')"
                      class="invalid-feedback"
                    >
                      {{ getDetailError(index, "qty") }}
                    </div>
                  </div>

                  <!-- UNIT PRICE -->

                  <div class="col-md-4 col-lg-2">
                    <label class="form-label"> Unit Price </label>

                    <div class="item-price">
                      {{
                        formatCurrency(getSelectedSpecification(item)?.price)
                      }}
                    </div>
                  </div>

                  <!-- SUBTOTAL -->

                  <div class="col-md-4 col-lg-2">
                    <label class="form-label"> Subtotal </label>

                    <div class="item-subtotal">
                      {{ formatCurrency(itemSubtotal(item)) }}
                    </div>
                  </div>
                </div>

                <!-- =================================================
                                     SPECIFICATION INFORMATION
                                ================================================== -->

                <div v-if="getSelectedSpecification(item)" class="spec-info">
                  <span>
                    <strong> Product: </strong>

                    {{ productName(getSelectedSpecification(item)) }}
                  </span>

                  <span>
                    <strong> CPU: </strong>

                    {{
                      getSelectedSpecification(item)?.cpu?.name ||
                      getSelectedSpecification(item)?.cpu?.model ||
                      "—"
                    }}
                  </span>

                  <span>
                    <strong> RAM: </strong>

                    {{
                      getSelectedSpecification(item)?.ram?.name ||
                      getSelectedSpecification(item)?.ram?.size ||
                      "—"
                    }}
                  </span>

                  <span>
                    <strong> Storage: </strong>

                    {{
                      getSelectedSpecification(item)?.storage?.name ||
                      getSelectedSpecification(item)?.storage?.capacity ||
                      "—"
                    }}
                  </span>

                  <span>
                    <strong> Current Stock: </strong>

                    {{ getSelectedSpecification(item)?.qty ?? 0 }}
                  </span>
                </div>
              </div>

              <!-- REMOVE -->

              <button
                type="button"
                class="remove-item"
                title="Remove item"
                :disabled="form.details.length === 1"
                @click="removeItem(index)"
              >
                <i class="bi bi-trash"></i>
              </button>
            </div>

            <!-- =================================================
                             EMPTY ITEMS
                        ================================================== -->

            <div v-if="form.details.length === 0" class="empty-items">
              <i class="bi bi-cart-x"></i>

              <h6>No invoice items</h6>

              <p>Add at least one product to create the invoice.</p>

              <button type="button" class="btn-primary btn-sm" @click="addItem">
                <i class="bi bi-plus-lg"></i>
                Add item
              </button>
            </div>

            <!-- GENERAL DETAIL ERROR -->

            <div v-if="errors.details" class="details-error">
              <i class="bi bi-exclamation-circle"></i>

              {{ errors.details }}
            </div>
          </div>
        </div>

        <!-- =====================================================
                     SUMMARY
                ====================================================== -->

        <div class="summary-panel">
          <div class="summary-content">
            <div class="summary-row">
              <span> Subtotal </span>

              <strong>
                {{ formatCurrency(calculatedSubtotal) }}
              </strong>
            </div>

            <div class="summary-row">
              <span>
                Discount

                <template v-if="discountPercent > 0">
                  ({{ discountPercent }}%)
                </template>
              </span>

              <strong class="discount-value">
                -{{ formatCurrency(calculatedDiscount) }}
              </strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row summary-total">
              <span> Total </span>

              <strong>
                {{ formatCurrency(calculatedTotal) }}
              </strong>
            </div>

            <!-- PAYMENT SUMMARY -->

            <div class="payment-summary">
              <div>
                <span> Payment </span>

                <strong>
                  {{ form.payment_method === "KHQR" ? "KHQR" : "Cash" }}
                </strong>
              </div>

              <div>
                <span> Currency </span>

                <strong>
                  {{ form.payment_currency }}
                </strong>
              </div>
            </div>
          </div>
        </div>

        <!-- =====================================================
                     ACTIONS
                ====================================================== -->

        <div class="form-actions">
          <button
            type="button"
            class="btn-ghost"
            :disabled="saving"
            @click="goBack"
          >
            Cancel
          </button>

          <button
            type="submit"
            class="btn-primary"
            :disabled="saving || form.details.length === 0"
          >
            <span v-if="saving" class="spinner-border spinner-border-sm"></span>

            <i v-else class="bi bi-check-lg"></i>

            {{ saving ? "Creating..." : "Create Invoice" }}
          </button>
        </div>
      </form>
    </div>

    <!-- =============================================================
             PAYMENT QR MODAL
        ============================================================= -->

    <div
      v-if="showPaymentModal"
      class="payment-modal-backdrop"
      @click.self="closePaymentModal"
    >
      <div class="payment-modal">
        <!-- MODAL HEADER -->

        <div class="payment-modal-header">
          <div>
            <div class="payment-modal-icon">
              <i class="bi bi-qr-code"></i>
            </div>
          </div>

          <div class="payment-modal-title">
            <h5>Scan to Pay</h5>

            <p>Complete payment using KHQR</p>
          </div>

          <button type="button" class="modal-close" @click="closePaymentModal">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <!-- MODAL BODY -->

        <div class="payment-modal-body">
          <!-- INVOICE -->

          <div class="payment-invoice-info">
            <span> Invoice </span>

            <strong>
              {{ paymentData.invoice_no || "—" }}
            </strong>
          </div>

          <!-- AMOUNT -->

          <div class="payment-amount">
            <span> Amount to Pay </span>

            <strong>
              {{ formatPaymentAmount(paymentData.amount) }}

              <small>
                {{ paymentData.currency || form.payment_currency }}
              </small>
            </strong>
          </div>

          <!-- QR -->

          <div class="qr-container">
            <div v-if="paymentLoading" class="qr-loading">
              <div class="spinner-border text-primary"></div>

              <p>Generating payment QR...</p>
            </div>

            <template v-else>
              <img
                v-if="paymentData.qr_image"
                :src="paymentData.qr_image"
                alt="KHQR Payment QR Code"
                class="payment-qr"
              />

              <img
                v-else-if="paymentData.qr_url"
                :src="paymentData.qr_url"
                alt="KHQR Payment QR Code"
                class="payment-qr"
              />

              <div v-else class="qr-unavailable">
                <i class="bi bi-qr-code"></i>

                <strong> QR code unavailable </strong>

                <p>The payment provider did not return a QR code.</p>
              </div>
            </template>
          </div>

          <!-- PAYMENT REFERENCE -->

          <div v-if="paymentData.payment_reference" class="payment-reference">
            <span> Payment Reference </span>

            <strong>
              {{ paymentData.payment_reference }}
            </strong>
          </div>

          <!-- STATUS -->

          <div class="payment-status" :class="paymentStatusClass">
            <i class="bi" :class="paymentStatusIcon"></i>

            <div>
              <strong>
                {{ paymentStatusTitle }}
              </strong>

              <span>
                {{ paymentStatusMessage }}
              </span>
            </div>
          </div>

          <!-- INSTRUCTIONS -->

          <div class="payment-instructions">
            <div class="instruction">
              <span class="instruction-number"> 1 </span>

              <span> Open your banking app. </span>
            </div>

            <div class="instruction">
              <span class="instruction-number"> 2 </span>

              <span> Scan the KHQR above. </span>
            </div>

            <div class="instruction">
              <span class="instruction-number"> 3 </span>

              <span> Confirm the payment amount. </span>
            </div>

            <div class="instruction">
              <span class="instruction-number"> 4 </span>

              <span> Complete the payment. </span>
            </div>
          </div>
        </div>

        <!-- MODAL FOOTER -->

        <div class="payment-modal-footer">
          <RouterLink
            :to="`/cashier/invoices/${createdInvoiceId}`"
            class="btn-ghost"
            @click="closePaymentModal"
          >
            Close
          </RouterLink>
          <button
            type="button"
            class="btn-primary"
            :disabled="checkingPayment"
            @click="checkPaymentStatus"
          >
            <span
              v-if="checkingPayment"
              class="spinner-border spinner-border-sm"
            ></span>

            <i v-else class="bi bi-arrow-repeat"></i>

            {{ checkingPayment ? "Checking..." : "Check Payment" }}
          </button>
        </div>
      </div>
    </div>
  </UserLayout>
</template>
<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";

import { useRouter } from "vue-router";

import { useInvoiceStore } from "@/stores/invoiceStore";

import api from "@/services/axios";

import QRCode from "qrcode";

import UserLayout from "@/layouts/UserLayout.vue";

// ================================================================
// ROUTER / STORE
// ================================================================

const router = useRouter();

const invoiceStore = useInvoiceStore();

// ================================================================
// CONSTANTS
// ================================================================

// 1 USD = 4,100 KHR
const USD_TO_KHR = 4100;

// ================================================================
// STATE
// ================================================================

const loadingData = ref(false);

const saving = ref(false);

const checkingPayment = ref(false);

const paymentLoading = ref(false);

const customers = ref([]);

const productSpecifications = ref([]);

const errors = ref({});

const showPaymentModal = ref(false);

const createdInvoiceId = ref(null);

const paymentData = ref({});

let itemCounter = 0;

let alertTimer = null;

let paymentPollTimer = null;

// ================================================================
// ALERT
// ================================================================

const alert = ref({
  show: false,

  type: "success",

  message: "",
});

const alertTitle = computed(() => {
  switch (alert.value.type) {
    case "success":
      return "Success";

    case "warning":
      return "Warning";

    case "info":
      return "Information";

    case "danger":
    default:
      return "Couldn't create invoice";
  }
});

// ================================================================
// FORM
// ================================================================

const form = ref({
  customer_id: "",

  status: "Pending",

  payment_method: "KHQR",

  payment_currency: "KHR",

  details: [],
});

// ================================================================
// PAYMENT STATUS
// ================================================================

const paymentStatus = computed(() => {
  const status =
    paymentData.value.status || paymentData.value.payment_status || "Pending";

  return normalizePaymentStatus(status);
});

const paymentStatusClass = computed(() => {
  if (paymentStatus.value === "Paid") {
    return "status-paid";
  }

  if (paymentStatus.value === "Failed" || paymentStatus.value === "Cancelled") {
    return "status-failed";
  }

  return "status-pending";
});

const paymentStatusIcon = computed(() => {
  if (paymentStatus.value === "Paid") {
    return "bi-check-circle-fill";
  }

  if (paymentStatus.value === "Failed" || paymentStatus.value === "Cancelled") {
    return "bi-x-circle-fill";
  }

  return "bi-clock-fill";
});

const paymentStatusTitle = computed(() => {
  if (paymentStatus.value === "Paid") {
    return "Payment received";
  }

  if (paymentStatus.value === "Failed") {
    return "Payment failed";
  }

  if (paymentStatus.value === "Cancelled") {
    return "Payment cancelled";
  }

  return "Waiting for payment";
});

const paymentStatusMessage = computed(() => {
  if (paymentStatus.value === "Paid") {
    return "The invoice has been paid successfully.";
  }

  if (paymentStatus.value === "Failed") {
    return "The payment was not completed.";
  }

  if (paymentStatus.value === "Cancelled") {
    return "The payment was cancelled.";
  }

  return "Ask the customer to scan the QR code and complete payment.";
});

// ================================================================
// NORMALIZE PAYMENT STATUS
// ================================================================

function normalizePaymentStatus(status) {
  const normalized = String(status || "")
    .trim()
    .toLowerCase();

  if (
    normalized === "paid" ||
    normalized === "success" ||
    normalized === "successful" ||
    normalized === "completed"
  ) {
    return "Paid";
  }

  if (normalized === "failed" || normalized === "failure") {
    return "Failed";
  }

  if (normalized === "cancelled" || normalized === "canceled") {
    return "Cancelled";
  }

  return "Pending";
}

// ================================================================
// SELECTED CUSTOMER
// ================================================================

const selectedCustomer = computed(() => {
  if (!form.value.customer_id) {
    return null;
  }

  return (
    customers.value.find(
      (customer) => String(customer.id) === String(form.value.customer_id),
    ) || null
  );
});

// ================================================================
// CUSTOMER DISCOUNT
// ================================================================

const discountPercent = computed(() => {
  const discount = selectedCustomer.value?.customer_type?.discount;

  return Number(discount || 0);
});

// ================================================================
// SUBTOTAL
// ================================================================

const calculatedSubtotal = computed(() => {
  return form.value.details.reduce((total, item) => {
    return total + itemSubtotal(item);
  }, 0);
});

// ================================================================
// DISCOUNT
// ================================================================

const calculatedDiscount = computed(() => {
  return calculatedSubtotal.value * (discountPercent.value / 100);
});

// ================================================================
// TOTAL USD
// ================================================================

const calculatedTotal = computed(() => {
  return calculatedSubtotal.value - calculatedDiscount.value;
});

// ================================================================
// PAYMENT AMOUNT
// ================================================================

const paymentAmount = computed(() => {
  const total = Number(calculatedTotal.value || 0);

  if (form.value.payment_currency === "KHR") {
    return Math.max(Math.round(total * USD_TO_KHR), 100);
  }

  return Number(total.toFixed(2));
});

// ================================================================
// PAYMENT CURRENCY LABEL
// ================================================================

const paymentCurrencyLabel = computed(() => {
  return form.value.payment_currency || "USD";
});

// ================================================================
// ROUTE PREFIX
// ================================================================

function getRoutePrefix() {
  return router.currentRoute.value.path.startsWith("/cashier/")
    ? "/cashier"
    : "/admin";
}

// ================================================================
// LOAD DATA
// ================================================================

async function loadData() {
  loadingData.value = true;

  try {
    const [customerResponse, specificationResponse] = await Promise.all([
      api.get("/customers"),

      api.get("/product-specifications"),
    ]);

    customers.value = customerResponse.data?.data || [];

    productSpecifications.value = specificationResponse.data?.data || [];
  } catch (error) {
    console.error("Load invoice data error:", error);

    showAlert(
      "danger",
      error.response?.data?.message || "Failed to load customers or products.",
    );
  } finally {
    loadingData.value = false;
  }
}

// ================================================================
// PAYMENT METHOD
// ================================================================

function selectPaymentMethod(method) {
  form.value.payment_method = method;

  if (method === "KHQR") {
    form.value.status = "Pending";
  }

  clearErrors();
}

// ================================================================
// PAYMENT CURRENCY
// ================================================================

function selectPaymentCurrency(currency) {
  if (currency !== "USD" && currency !== "KHR") {
    return;
  }

  form.value.payment_currency = currency;

  clearErrors();
}

// ================================================================
// ADD ITEM
// ================================================================

function addItem() {
  form.value.details.push({
    key: ++itemCounter,

    product_specification_id: "",

    qty: 1,
  });
}

// ================================================================
// REMOVE ITEM
// ================================================================

function removeItem(index) {
  form.value.details.splice(index, 1);

  clearErrors();
}

// ================================================================
// CUSTOMER CHANGED
// ================================================================

function customerChanged() {
  clearErrors();
}

// ================================================================
// PRODUCT CHANGED
// ================================================================

function productChanged(item) {
  clearErrors();

  const specification = getSelectedSpecification(item);

  if (!specification) {
    item.qty = 1;

    return;
  }

  const stock = Number(specification.qty || 0);

  if (stock <= 0) {
    showAlert("warning", "This product is out of stock.");

    item.qty = 1;

    return;
  }

  if (Number(item.qty) > stock) {
    item.qty = stock;
  }
}

// ================================================================
// GET SPECIFICATION
// ================================================================

function getSelectedSpecification(item) {
  if (!item.product_specification_id) {
    return null;
  }

  return (
    productSpecifications.value.find(
      (specification) =>
        String(specification.id) === String(item.product_specification_id),
    ) || null
  );
}

// ================================================================
// PRODUCT NAME
// ================================================================

function productName(specification) {
  return (
    specification?.product?.name ||
    specification?.product_name ||
    `Specification #${specification?.id}`
  );
}

// ================================================================
// SPECIFICATION LABEL
// ================================================================

function specificationLabel(specification) {
  const name = productName(specification);

  const cpu = specification?.cpu?.name || specification?.cpu?.model || "No CPU";

  const ram = specification?.ram?.name || specification?.ram?.size || "No RAM";

  const storage =
    specification?.storage?.name ||
    specification?.storage?.capacity ||
    "No Storage";

  return `${name} — ${cpu} / ${ram} / ${storage}`;
}

// ================================================================
// AVAILABLE STOCK
// ================================================================

function getAvailableStock(item) {
  const specification = getSelectedSpecification(item);

  if (!specification) {
    return null;
  }

  return Number(specification.qty || 0);
}

// ================================================================
// DUPLICATE CHECK
// ================================================================

function isSpecificationSelected(specificationId, currentIndex) {
  return form.value.details.some((item, index) => {
    if (index === currentIndex) {
      return false;
    }

    return String(item.product_specification_id) === String(specificationId);
  });
}

// ================================================================
// VALIDATE QUANTITY
// ================================================================

function validateQuantity(item) {
  const stock = getAvailableStock(item);

  if (stock === null) {
    return;
  }

  if (Number(item.qty) < 1 || !item.qty) {
    item.qty = 1;
  }

  if (Number(item.qty) > stock) {
    item.qty = stock;

    showAlert("warning", `Only ${stock} item(s) available in stock.`);
  }
}

// ================================================================
// ITEM SUBTOTAL
// ================================================================

function itemSubtotal(item) {
  const specification = getSelectedSpecification(item);

  if (!specification) {
    return 0;
  }

  const price = Number(specification.price || 0);

  const qty = Number(item.qty || 0);

  return price * qty;
}

// ================================================================
// FORMAT USD
// ================================================================

function formatCurrency(value) {
  return new Intl.NumberFormat("en-US", {
    style: "currency",

    currency: "USD",

    minimumFractionDigits: 2,

    maximumFractionDigits: 2,
  }).format(Number(value || 0));
}

// ================================================================
// FORMAT KHR
// ================================================================

function formatKHR(value) {
  return new Intl.NumberFormat("km-KH", {
    minimumFractionDigits: 0,

    maximumFractionDigits: 0,
  }).format(Math.round(Number(value || 0)));
}

// ================================================================
// FORMAT PAYMENT AMOUNT
// ================================================================

function formatPaymentAmount(value) {
  if (paymentData.value.currency === "USD") {
    return formatCurrency(value);
  }

  return formatKHR(value);
}

// ================================================================
// FORMAT DISPLAY PAYMENT AMOUNT
// ================================================================

function formatDisplayPaymentAmount() {
  return formatPaymentAmount(paymentData.value.amount);
}

// ================================================================
// DETAIL ERROR
// ================================================================

function getDetailError(index, field) {
  const key = `details.${index}.${field}`;

  return errors.value[key] || "";
}

// ================================================================
// CLEAR ERRORS
// ================================================================

function clearErrors() {
  errors.value = {};
}

// ================================================================
// CREATE INVOICE
// ================================================================

async function createInvoice() {
  clearErrors();

  // ------------------------------------------------------------
  // CUSTOMER
  // ------------------------------------------------------------

  if (!form.value.customer_id) {
    errors.value.customer_id = "Please select a customer.";

    showAlert("danger", "Please select a customer.");

    return;
  }

  // ------------------------------------------------------------
  // ITEMS
  // ------------------------------------------------------------

  if (form.value.details.length === 0) {
    errors.value.details = "Please add at least one product.";

    showAlert("danger", "Please add at least one product.");

    return;
  }

  // ------------------------------------------------------------
  // KHQR
  // ------------------------------------------------------------

  if (form.value.payment_method === "KHQR") {
    form.value.status = "Pending";
  }

  // ------------------------------------------------------------
  // VALIDATE ITEMS
  // ------------------------------------------------------------

  for (let i = 0; i < form.value.details.length; i++) {
    const item = form.value.details[i];

    if (!item.product_specification_id) {
      errors.value[`details.${i}.product_specification_id`] =
        "Please select a product.";

      showAlert("danger", `Please select a product for item ${i + 1}.`);

      return;
    }

    const qty = Number(item.qty);

    if (!Number.isInteger(qty) || qty < 1) {
      errors.value[`details.${i}.qty`] = "Quantity must be at least 1.";

      showAlert("danger", `Invalid quantity for item ${i + 1}.`);

      return;
    }

    const stock = getAvailableStock(item);

    if (stock !== null && qty > stock) {
      errors.value[`details.${i}.qty`] = `Only ${stock} item(s) available.`;

      showAlert("danger", `Not enough stock for item ${i + 1}.`);

      return;
    }
  }

  // ------------------------------------------------------------
  // DUPLICATES
  // ------------------------------------------------------------

  const ids = form.value.details.map((item) =>
    String(item.product_specification_id),
  );

  const uniqueIds = new Set(ids);

  if (uniqueIds.size !== ids.length) {
    showAlert("danger", "You cannot add the same product specification twice.");

    return;
  }

  // ------------------------------------------------------------
  // PAYLOAD
  // ------------------------------------------------------------

  const payload = {
    customer_id: Number(form.value.customer_id),

    status: form.value.status,

    payment_method: form.value.payment_method,

    payment_currency: form.value.payment_currency,

    details: form.value.details.map((item) => ({
      product_specification_id: Number(item.product_specification_id),

      qty: Number(item.qty),
    })),
  };

  console.log("Creating invoice payload:", payload);

  saving.value = true;

  try {
    const createdInvoice = await invoiceStore.createInvoice(payload);

    if (!createdInvoice?.id) {
      throw new Error("Invoice was created but no invoice ID was returned.");
    }

    createdInvoiceId.value = createdInvoice.id;

    // ========================================================
    // KHQR
    // ========================================================

    if (form.value.payment_method === "KHQR") {
      await generatePaymentQr(createdInvoice);

      return;
    }

    // ========================================================
    // CASH
    // ========================================================

    showAlert("success", "Invoice created successfully.");

    setTimeout(() => {
      router.push(`${getRoutePrefix()}/invoices/${createdInvoice.id}`);
    }, 700);
  } catch (error) {
    console.error("Create invoice error:", error);

    if (error.response?.status === 422) {
      errors.value = normalizeValidationErrors(error.response.data?.errors);

      showAlert("danger", error.response.data?.message || "Validation failed.");
    } else {
      showAlert(
        "danger",
        error.response?.data?.message ||
          error.message ||
          "Failed to create invoice.",
      );
    }
  } finally {
    saving.value = false;
  }
}

// ================================================================
// GET PAYMENT AMOUNT FOR CURRENCY
// ================================================================

function getPaymentAmountForCurrency() {
  const total = Number(calculatedTotal.value || 0);

  if (form.value.payment_currency === "USD") {
    return Number(total.toFixed(2));
  }

  return Math.max(Math.round(total * USD_TO_KHR), 100);
}

// ================================================================
// GENERATE PAYMENT QR
// ================================================================

async function generatePaymentQr(invoice) {
  showPaymentModal.value = true;

  paymentLoading.value = true;

  // ============================================================
  // SELECTED CURRENCY
  // ============================================================

  const selectedCurrency = form.value.payment_currency || "KHR";

  // ============================================================
  // FIXED AMOUNT
  // ============================================================

  const fixedAmount = getPaymentAmountForCurrency();

  console.log("====================================");

  console.log("KHQR PAYMENT");

  console.log("Invoice:", invoice.invoice_no);

  console.log("Invoice ID:", invoice.id);

  console.log("Currency:", selectedCurrency);

  console.log("Amount:", fixedAmount);

  console.log("Invoice status:", invoice.status);

  console.log("====================================");

  // ============================================================
  // INITIAL PAYMENT DATA
  // ============================================================

  paymentData.value = {
    invoice_id: invoice.id,

    invoice_no: invoice.invoice_no,

    amount: fixedAmount,

    currency: selectedCurrency,

    status: "Pending",

    payment_status: "pending",

    qr: null,

    qr_image: null,

    qr_url: null,

    payment_reference: null,

    transaction_id: null,

    transaction_hash: null,

    md5: null,

    paid_at: null,
  };

  try {
    // ========================================================
    // REQUEST QR FROM LARAVEL
    // ========================================================

    const response = await api.post(`/invoices/${invoice.id}/payment/qr`, {
      currency: selectedCurrency,

      amount: fixedAmount,
    });

    console.log("KHQR response:", response.data);

    const data = response.data?.data || response.data || {};

    // ========================================================
    // IMPORTANT:
    //
    // BACKEND CAN RETURN:
    //
    // status: false
    // message: "This invoice has already been paid."
    //
    // This is NOT a QR generation failure.
    // ========================================================

    const backendMessage = String(response.data?.message || "");

    const backendInvoiceStatus = data.status;

    const backendPaymentStatus = data.payment_status;

    const alreadyPaid =
      backendMessage.toLowerCase().includes("already been paid") ||
      String(backendInvoiceStatus || "").toLowerCase() === "paid" ||
      String(backendPaymentStatus || "").toLowerCase() === "paid";

    // ========================================================
    // ALREADY PAID
    // ========================================================

    if (alreadyPaid) {
      console.warn("Invoice is already paid.");

      paymentData.value = {
        ...paymentData.value,

        invoice_id: data.invoice_id || invoice.id,

        invoice_no: data.invoice_no || invoice.invoice_no,

        status: "Paid",

        payment_status: "paid",

        paid_at: data.paid_at || null,
      };

      stopPaymentPolling();

      showAlert("success", "This invoice has already been paid.");

      return;
    }

    // ========================================================
    // QR IMAGE
    // ========================================================

    let generatedQrImage = data.qr_image || null;

    // ========================================================
    // GENERATE QR IMAGE FROM RAW KHQR
    // ========================================================

    if (data.qr && typeof data.qr === "string") {
      try {
        generatedQrImage = await QRCode.toDataURL(data.qr, {
          width: 320,

          margin: 2,

          errorCorrectionLevel: "M",
        });
      } catch (qrError) {
        console.error("Frontend QR generation error:", qrError);

        // Don't fail the whole payment
        // if backend already returned
        // a valid QR string.
      }
    }

    // ========================================================
    // SAVE QR DATA
    // ========================================================

    paymentData.value = {
      ...paymentData.value,

      invoice_id: invoice.id,

      invoice_no: invoice.invoice_no,

      amount: fixedAmount,

      currency: selectedCurrency,

      status: normalizePaymentStatus(
        data.status ?? data.payment_status ?? "Pending",
      ),

      payment_status: data.payment_status ?? "pending",

      payment_reference: data.payment_reference ?? data.transaction_id ?? null,

      transaction_id: data.transaction_id ?? data.payment_reference ?? null,

      transaction_hash: data.transaction_hash ?? null,

      qr: data.qr ?? null,

      qr_image: generatedQrImage ?? null,

      qr_url: data.qr_url ?? null,

      md5: data.md5 ?? null,

      paid_at: data.paid_at ?? null,
    };

    // ========================================================
    // CHECK WHETHER QR WAS ACTUALLY GENERATED
    // ========================================================

    if (
      !paymentData.value.qr &&
      !paymentData.value.qr_image &&
      !paymentData.value.qr_url
    ) {
      console.error("Backend did not return QR data.", response.data);

      paymentData.value = {
        ...paymentData.value,

        status: "Failed",

        payment_status: "failed",
      };

      showAlert("danger", "The server did not return a valid payment QR code.");

      return;
    }

    // ========================================================
    // START POLLING
    // ========================================================

    startPaymentPolling(invoice.id);
  } catch (error) {
    console.error("Generate payment QR error:", error);

    const responseData = error.response?.data;

    const httpStatus = error.response?.status;

    const message = String(responseData?.message || error.message || "");

    console.error("QR HTTP status:", httpStatus);

    console.error("QR server response:", responseData);

    // ========================================================
    // IMPORTANT:
    //
    // Axios enters catch when Laravel returns
    // HTTP 4xx/5xx.
    //
    // If backend says invoice is already paid,
    // DO NOT mark it Failed.
    // ========================================================

    const data = responseData?.data || {};

    const alreadyPaid =
      message.toLowerCase().includes("already been paid") ||
      String(data.status || "").toLowerCase() === "paid" ||
      String(data.payment_status || "").toLowerCase() === "paid";

    // ========================================================
    // ALREADY PAID
    // ========================================================

    if (alreadyPaid) {
      paymentData.value = {
        ...paymentData.value,

        invoice_id: data.invoice_id || invoice.id,

        invoice_no: data.invoice_no || invoice.invoice_no,

        status: "Paid",

        payment_status: "paid",

        paid_at: data.paid_at || null,
      };

      stopPaymentPolling();

      showAlert("success", "This invoice has already been paid.");

      return;
    }

    // ========================================================
    // REAL QR ERROR
    // ========================================================

    paymentData.value = {
      ...paymentData.value,

      amount: fixedAmount,

      currency: selectedCurrency,

      status: "Failed",

      payment_status: "failed",
    };

    showAlert(
      "danger",
      responseData?.message ||
        error.message ||
        "Unable to generate the payment QR code.",
    );
  } finally {
    paymentLoading.value = false;
  }
}

// ================================================================
// CHECK PAYMENT STATUS
// ================================================================

async function checkPaymentStatus() {
  if (!createdInvoiceId.value) {
    console.warn("No invoice ID available.");

    return;
  }

  if (checkingPayment.value) {
    return;
  }

  checkingPayment.value = true;

  try {
    const response = await api.get(
      `/invoices/${createdInvoiceId.value}/payment/status`,
    );

    console.log("Payment status response:", response.data);

    const data = response.data?.data || response.data || {};

    const newStatus = normalizePaymentStatus(
      data.status ?? data.payment_status ?? paymentData.value.status,
    );

    paymentData.value = {
      ...paymentData.value,

      status: newStatus,

      payment_status: data.payment_status ?? paymentData.value.payment_status,

      payment_reference:
        data.payment_reference ?? paymentData.value.payment_reference,

      transaction_id: data.transaction_id ?? paymentData.value.transaction_id,

      transaction_hash:
        data.transaction_hash ?? paymentData.value.transaction_hash,

      amount: paymentData.value.amount,

      currency: paymentData.value.currency,

      qr: paymentData.value.qr,

      qr_image: paymentData.value.qr_image,

      qr_url: paymentData.value.qr_url,

      md5: paymentData.value.md5,

      paid_at: data.paid_at ?? paymentData.value.paid_at ?? null,
    };

    // ========================================================
    // PAID
    // ========================================================

    if (newStatus === "Paid") {
      console.log("Payment successfully received.");

      stopPaymentPolling();

      showAlert("success", "Payment received successfully.");

      setTimeout(() => {
        router.push(`${getRoutePrefix()}/invoices/${createdInvoiceId.value}`);
      }, 1000);

      return;
    }

    // ========================================================
    // FAILED
    // ========================================================

    if (newStatus === "Failed") {
      console.warn("Payment failed.");

      stopPaymentPolling();

      showAlert("danger", "The payment was not completed.");

      return;
    }

    // ========================================================
    // CANCELLED
    // ========================================================

    if (newStatus === "Cancelled") {
      console.warn("Payment cancelled.");

      stopPaymentPolling();

      showAlert("warning", "The payment was cancelled.");

      return;
    }

    console.log("Payment is still pending...");
  } catch (error) {
    console.error("Check payment status error:", error);

    if (error.response) {
      console.error("HTTP status:", error.response.status);

      console.error("Server response:", error.response.data);
    }
  } finally {
    checkingPayment.value = false;
  }
}

// ================================================================
// PAYMENT POLLING
// ================================================================

function startPaymentPolling(invoiceId) {
  stopPaymentPolling();

  paymentPollTimer = setInterval(async () => {
    // ------------------------------------------------
    // ALREADY PAID
    // ------------------------------------------------

    if (paymentStatus.value === "Paid") {
      stopPaymentPolling();

      return;
    }

    // ------------------------------------------------
    // FAILED / CANCELLED
    // ------------------------------------------------

    if (
      paymentStatus.value === "Failed" ||
      paymentStatus.value === "Cancelled"
    ) {
      stopPaymentPolling();

      return;
    }

    try {
      const response = await api.get(`/invoices/${invoiceId}/payment/status`);

      const data = response.data?.data || response.data || {};

      const newStatus = normalizePaymentStatus(
        data.status ?? data.payment_status ?? paymentData.value.status,
      );

      paymentData.value = {
        ...paymentData.value,

        status: newStatus,

        payment_status: data.payment_status ?? paymentData.value.payment_status,

        payment_reference:
          data.payment_reference ?? paymentData.value.payment_reference,

        transaction_id: data.transaction_id ?? paymentData.value.transaction_id,

        transaction_hash:
          data.transaction_hash ?? paymentData.value.transaction_hash,

        amount: paymentData.value.amount,

        currency: paymentData.value.currency,

        qr: paymentData.value.qr,

        qr_image: paymentData.value.qr_image,

        qr_url: paymentData.value.qr_url,

        md5: paymentData.value.md5,

        paid_at: data.paid_at ?? paymentData.value.paid_at ?? null,
      };

      // =================================================
      // PAID
      // =================================================

      if (newStatus === "Paid") {
        stopPaymentPolling();

        showAlert("success", "Payment received successfully.");

        setTimeout(() => {
          router.push(`${getRoutePrefix()}/invoices/${invoiceId}`);
        }, 1000);
      }

      // =================================================
      // FAILED
      // =================================================
      else if (newStatus === "Failed") {
        stopPaymentPolling();

        showAlert("danger", "The KHQR payment failed.");
      }

      // =================================================
      // CANCELLED
      // =================================================
      else if (newStatus === "Cancelled") {
        stopPaymentPolling();

        showAlert("warning", "The KHQR payment was cancelled.");
      }
    } catch (error) {
      /*
       * Do not destroy QR
       * if polling fails.
       */

      console.error("Payment polling error:", error);
    }
  }, 5000);
}

// ================================================================
// STOP PAYMENT POLLING
// ================================================================

function stopPaymentPolling() {
  if (paymentPollTimer) {
    clearInterval(paymentPollTimer);

    paymentPollTimer = null;
  }
}

// ================================================================
// CLOSE PAYMENT MODAL
// ================================================================

function closePaymentModal() {
  showPaymentModal.value = false;

  stopPaymentPolling();
}

// ================================================================
// REOPEN EXISTING QR
// ================================================================

function reopenPaymentModal() {
  if (!createdInvoiceId.value) {
    return;
  }

  if (
    !paymentData.value.qr &&
    !paymentData.value.qr_image &&
    !paymentData.value.qr_url
  ) {
    showAlert("warning", "QR code is not available.");

    return;
  }

  showPaymentModal.value = true;

  if (paymentStatus.value === "Pending" && !paymentPollTimer) {
    startPaymentPolling(createdInvoiceId.value);
  }
}

// ================================================================
// NORMALIZE VALIDATION ERRORS
// ================================================================

function normalizeValidationErrors(serverErrors) {
  const normalized = {};

  if (!serverErrors) {
    return normalized;
  }

  Object.keys(serverErrors).forEach((key) => {
    const value = serverErrors[key];

    normalized[key] = Array.isArray(value) ? value[0] : value;
  });

  return normalized;
}

// ================================================================
// SHOW ALERT
// ================================================================

function showAlert(type, message) {
  if (alertTimer) {
    clearTimeout(alertTimer);
  }

  alert.value = {
    show: true,

    type,

    message,
  };

  alertTimer = setTimeout(() => {
    alert.value.show = false;
  }, 4000);
}

// ================================================================
// BACK
// ================================================================

function goBack() {
  if (saving.value) {
    return;
  }

  stopPaymentPolling();

  router.back();
}

// ================================================================
// MOUNT
// ================================================================

onMounted(() => {
  loadData();

  addItem();
});

// ================================================================
// UNMOUNT
// ================================================================

onBeforeUnmount(() => {
  stopPaymentPolling();

  if (alertTimer) {
    clearTimeout(alertTimer);
  }
});
</script>
<style lang="scss" scoped>
// ================================================================
// VARIABLES
// ================================================================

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
$success-tint: #eaf7f2;

$danger: #c8393c;
$danger-tint: #fbeceb;

$warning: #b7791f;
$warning-tint: #fff8e7;

$info: #2563eb;
$info-tint: #eff6ff;

// ================================================================
// HEADER
// ================================================================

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

// ================================================================
// BUTTONS
// ================================================================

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

  cursor: pointer;

  transition:
    background-color 0.15s ease,
    border-color 0.15s ease;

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
  cursor: pointer;

  line-height: 1.3;

  transition:
    border-color 0.15s ease,
    color 0.15s ease,
    background-color 0.15s ease;

  &:hover {
    border-color: $faint;
    color: $ink;

    background: $canvas;
  }

  &:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }
}

// ================================================================
// ALERT
// ================================================================

.notice {
  display: flex;
  align-items: flex-start;

  gap: 10px;

  border-radius: 8px;

  padding: 12px 14px;

  font-size: 0.875rem;

  margin-bottom: 20px;

  border: 1px solid transparent;
}

.notice-content {
  flex: 1;
  min-width: 0;
}

.notice-content strong {
  display: block;

  color: $ink;

  font-size: 0.875rem;
}

.notice-detail {
  color: $muted;

  font-size: 0.8125rem;

  margin-top: 2px;
}

.notice-close {
  width: 28px;
  height: 28px;

  display: flex;
  align-items: center;
  justify-content: center;

  border: none;

  background: transparent;
  color: inherit;

  cursor: pointer;

  border-radius: 6px;

  margin-top: -4px;
  margin-right: -5px;

  font-size: 1rem;

  opacity: 0.7;

  &:hover {
    opacity: 1;

    background: rgba(0, 0, 0, 0.05);
  }
}

.notice-success {
  background: $success-tint;

  border-color: rgba(18, 128, 92, 0.18);

  color: $success;
}

.notice-error,
.notice-danger {
  background: $danger-tint;

  border-color: rgba(200, 57, 60, 0.18);

  color: $danger;
}

.notice-warning {
  background: $warning-tint;

  border-color: rgba(183, 121, 31, 0.18);

  color: $warning;
}

.notice-info {
  background: $info-tint;

  border-color: rgba(37, 99, 235, 0.18);

  color: $info;
}

// ================================================================
// LOADING
// ================================================================

.loading-container {
  min-height: 400px;

  display: flex;
  flex-direction: column;

  align-items: center;
  justify-content: center;

  gap: 15px;

  color: $muted;
}

.loading-container p {
  margin: 0;
}

// ================================================================
// PANEL
// ================================================================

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

  padding: 18px;

  border-bottom: 1px solid $border;
}

.panel-header h5 {
  margin: 0 0 3px;

  font-size: 0.95rem;

  font-weight: 600;

  color: $ink;
}

.panel-header p {
  margin: 0;

  color: $muted;

  font-size: 0.8125rem;
}

.panel-header-items {
  gap: 16px;
}

.panel-body {
  padding: 18px;
}

// ================================================================
// FORM
// ================================================================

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

    box-shadow: 0 0 0 0.15rem rgba(79, 70, 229, 0.1);
  }
}

.invalid-feedback {
  font-size: 0.75rem;
}

.field-help {
  display: block;

  margin-top: 5px;

  color: $muted;

  font-size: 0.7rem;
}

// ================================================================
// CUSTOMER
// ================================================================

.customer-info {
  display: flex;
  align-items: center;

  gap: 12px;

  margin-top: 18px;

  padding: 12px 14px;

  border-radius: 8px;

  border: 1px solid rgba(79, 70, 229, 0.15);

  background: $accent-tint;
}

.customer-avatar {
  width: 38px;
  height: 38px;

  display: flex;
  align-items: center;
  justify-content: center;

  flex: 0 0 38px;

  border-radius: 8px;

  background: $accent;
  color: #fff;

  font-size: 1rem;
}

.customer-info-content {
  min-width: 0;
}

.customer-name {
  color: $ink;

  font-size: 0.875rem;

  font-weight: 600;
}

.customer-details {
  display: flex;

  align-items: center;

  flex-wrap: wrap;

  gap: 12px;

  margin-top: 4px;

  color: $muted;

  font-size: 0.75rem;
}

.customer-details span {
  display: inline-flex;

  align-items: center;

  gap: 5px;
}

.customer-discount {
  color: $accent;

  font-weight: 600;
}

// ================================================================
// PAYMENT
// ================================================================

.payment-badge {
  display: inline-flex;

  align-items: center;

  gap: 5px;

  padding: 5px 9px;

  border-radius: 6px;

  background: $success-tint;

  color: $success;

  font-size: 0.7rem;

  font-weight: 600;
}

.payment-methods {
  display: grid;

  grid-template-columns: repeat(2, minmax(0, 1fr));

  gap: 10px;
}

.payment-method {
  position: relative;

  display: flex;

  align-items: center;

  gap: 10px;

  width: 100%;

  padding: 12px;

  background: $surface;

  border: 1px solid $border;

  border-radius: 8px;

  text-align: left;

  cursor: pointer;

  transition:
    border-color 0.15s ease,
    background-color 0.15s ease;
}

.payment-method:hover {
  border-color: #c9cad0;
}

.payment-method.active {
  border-color: $accent;

  background: $accent-tint;
}

.payment-method-icon {
  width: 36px;
  height: 36px;

  flex: 0 0 36px;

  display: flex;

  align-items: center;
  justify-content: center;

  border-radius: 8px;

  font-size: 1rem;
}

.payment-method-icon.khqr {
  background: $accent-tint;
  color: $accent;
}

.payment-method-icon.cash {
  background: $success-tint;
  color: $success;
}

.payment-method-content {
  display: flex;

  flex-direction: column;

  gap: 2px;

  min-width: 0;
}

.payment-method-content strong {
  color: $ink;

  font-size: 0.8125rem;
}

.payment-method-content span {
  color: $muted;

  font-size: 0.7rem;
}

.payment-method-check {
  margin-left: auto;

  color: $accent;

  font-size: 1rem;
}

.currency-methods {
  display: grid;

  grid-template-columns: repeat(2, minmax(0, 1fr));

  gap: 10px;
}

.currency-card {
  display: flex;

  align-items: center;

  gap: 10px;

  width: 100%;

  padding: 11px 12px;

  background: $surface;

  border: 1px solid $border;

  border-radius: 8px;

  text-align: left;

  cursor: pointer;

  transition:
    border-color 0.15s ease,
    background-color 0.15s ease;
}

.currency-card:hover {
  border-color: #c9cad0;
}

.currency-card.active {
  border-color: $accent;

  background: $accent-tint;
}

.currency-symbol {
  width: 34px;
  height: 34px;

  display: flex;

  align-items: center;
  justify-content: center;

  border-radius: 7px;

  background: $canvas;

  color: $ink;

  font-size: 1rem;

  font-weight: 700;
}

.currency-card > div:nth-child(2) {
  display: flex;

  flex-direction: column;

  gap: 1px;
}

.currency-card strong {
  color: $ink;

  font-size: 0.8125rem;
}

.currency-card span {
  color: $muted;

  font-size: 0.7rem;
}

.currency-card > i {
  margin-left: auto;

  color: $accent;
}

.payment-note {
  display: flex;

  align-items: flex-start;

  gap: 10px;

  margin-top: 16px;

  padding: 11px 12px;

  border-radius: 7px;
}

.payment-note.qr {
  background: $accent-tint;

  color: $accent;
}

.payment-note.cash {
  background: $success-tint;

  color: $success;
}

.payment-note > i {
  font-size: 1rem;

  margin-top: 2px;
}

.payment-note strong {
  display: block;

  color: $ink;

  font-size: 0.8125rem;
}

.payment-note p {
  margin: 3px 0 0;

  color: $muted;

  font-size: 0.75rem;

  line-height: 1.5;
}

// ================================================================
// INVOICE ITEM
// ================================================================

.invoice-item {
  display: flex;

  gap: 12px;

  padding: 16px;

  margin-bottom: 12px;

  border: 1px solid $border;

  border-radius: 8px;

  background: $surface;
}

.invoice-item:last-child {
  margin-bottom: 0;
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

// ================================================================
// PRICE
// ================================================================

.item-price {
  display: flex;

  align-items: center;

  min-height: 38px;

  padding: 0 10px;

  border: 1px solid $border;

  border-radius: 7px;

  background: $canvas;

  color: $ink;

  font-size: 0.875rem;

  font-weight: 600;
}

.item-subtotal {
  display: flex;

  align-items: center;

  min-height: 38px;

  padding: 0 10px;

  border: 1px solid rgba(79, 70, 229, 0.15);

  border-radius: 7px;

  background: $accent-tint;

  color: $accent;

  font-size: 0.875rem;

  font-weight: 600;

  white-space: nowrap;
}

// ================================================================
// STOCK
// ================================================================

.stock-text {
  display: block;

  margin-top: 4px;

  color: $muted;

  font-size: 0.7rem;
}

// ================================================================
// REMOVE
// ================================================================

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

  cursor: pointer;
}

.remove-item:hover:not(:disabled) {
  background: $danger-tint;

  color: $danger;
}

.remove-item:disabled {
  opacity: 0.3;

  cursor: not-allowed;
}

// ================================================================
// SPECIFICATION INFO
// ================================================================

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
}

.spec-info span {
  white-space: nowrap;
}

.spec-info strong {
  color: $ink;

  font-weight: 500;
}

// ================================================================
// EMPTY
// ================================================================

.empty-items {
  text-align: center;

  padding: 50px 20px;

  color: $muted;
}

.empty-items i {
  font-size: 1.8rem;

  color: $faint;
}

.empty-items h6 {
  margin: 12px 0 4px;

  color: $ink;

  font-size: 0.9375rem;

  font-weight: 600;
}

.empty-items p {
  margin: 0 0 16px;

  font-size: 0.8125rem;
}

// ================================================================
// DETAILS ERROR
// ================================================================

.details-error {
  margin-top: 14px;

  padding: 10px 12px;

  border-radius: 7px;

  background: $danger-tint;

  color: $danger;

  font-size: 0.8125rem;
}

// ================================================================
// SUMMARY
// ================================================================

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
}

.summary-row strong {
  color: $ink;

  font-weight: 600;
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
}

.summary-total span {
  color: $ink;

  font-weight: 600;
}

.summary-total strong {
  font-size: 1.1rem;

  color: $accent;
}

.payment-summary {
  margin-top: 14px;

  padding-top: 12px;

  border-top: 1px solid $border;
}

.payment-summary > div {
  display: flex;

  align-items: center;

  justify-content: space-between;

  padding: 4px 0;
}

.payment-summary span {
  color: $muted;

  font-size: 0.75rem;
}

.payment-summary strong {
  color: $ink;

  font-size: 0.75rem;
}

// ================================================================
// FORM ACTIONS
// ================================================================

.form-actions {
  display: flex;

  align-items: center;

  justify-content: flex-end;

  gap: 10px;

  padding-bottom: 20px;
}

// ================================================================
// PAYMENT MODAL
// ================================================================

.payment-modal-backdrop {
  position: fixed;

  inset: 0;

  z-index: 2000;

  display: flex;

  align-items: center;

  justify-content: center;

  padding: 20px;

  background: rgba(15, 23, 42, 0.58);

  backdrop-filter: blur(3px);
}

.payment-modal {
  width: 100%;

  max-width: 470px;

  max-height: 92vh;

  overflow-y: auto;

  border-radius: 14px;

  background: $surface;

  box-shadow: 0 24px 70px rgba(0, 0, 0, 0.2);
}

.payment-modal-header {
  display: flex;

  align-items: center;

  gap: 12px;

  padding: 18px;

  border-bottom: 1px solid $border;
}

.payment-modal-icon {
  width: 42px;
  height: 42px;

  display: flex;

  align-items: center;
  justify-content: center;

  border-radius: 10px;

  background: $accent-tint;

  color: $accent;

  font-size: 1.25rem;
}

.payment-modal-title {
  flex: 1;
}

.payment-modal-title h5 {
  margin: 0;

  color: $ink;

  font-size: 1rem;

  font-weight: 600;
}

.payment-modal-title p {
  margin: 2px 0 0;

  color: $muted;

  font-size: 0.75rem;
}

.modal-close {
  width: 32px;
  height: 32px;

  display: flex;

  align-items: center;
  justify-content: center;

  border: none;

  border-radius: 7px;

  background: transparent;

  color: $muted;

  cursor: pointer;
}

.modal-close:hover {
  background: $canvas;

  color: $ink;
}

// ================================================================
// PAYMENT MODAL BODY
// ================================================================

.payment-modal-body {
  padding: 20px;
}

.payment-invoice-info {
  display: flex;

  align-items: center;
  justify-content: space-between;

  gap: 15px;

  padding: 10px 12px;

  border-radius: 8px;

  background: $canvas;
}

.payment-invoice-info span {
  color: $muted;

  font-size: 0.75rem;
}

.payment-invoice-info strong {
  color: $ink;

  font-size: 0.8rem;
}

.payment-amount {
  text-align: center;

  padding: 18px 10px 12px;
}

.payment-amount span {
  display: block;

  color: $muted;

  font-size: 0.75rem;
}

.payment-amount strong {
  display: block;

  margin-top: 3px;

  color: $accent;

  font-size: 1.8rem;

  font-weight: 700;
}

.payment-amount small {
  font-size: 0.9rem;

  font-weight: 600;
}

// ================================================================
// QR
// ================================================================

.qr-container {
  min-height: 260px;

  display: flex;

  align-items: center;

  justify-content: center;

  padding: 15px;

  border: 1px solid $border;

  border-radius: 12px;

  background: #fff;
}

.payment-qr {
  display: block;

  width: 250px;

  height: 250px;

  object-fit: contain;
}

.qr-loading {
  display: flex;

  flex-direction: column;

  align-items: center;

  justify-content: center;

  gap: 10px;

  color: $muted;
}

.qr-loading p {
  margin: 0;

  font-size: 0.75rem;
}

.qr-unavailable {
  display: flex;

  flex-direction: column;

  align-items: center;

  justify-content: center;

  text-align: center;

  color: $muted;
}

.qr-unavailable i {
  font-size: 2.5rem;

  color: $faint;
}

.qr-unavailable strong {
  margin-top: 8px;

  color: $ink;

  font-size: 0.875rem;
}

.qr-unavailable p {
  margin: 4px 0 0;

  font-size: 0.75rem;
}

// ================================================================
// PAYMENT REFERENCE
// ================================================================

.payment-reference {
  display: flex;

  align-items: center;
  justify-content: space-between;

  gap: 15px;

  margin-top: 12px;

  padding: 9px 11px;

  border-radius: 7px;

  background: $canvas;
}

.payment-reference span {
  color: $muted;

  font-size: 0.7rem;
}

.payment-reference strong {
  color: $ink;

  font-size: 0.7rem;

  word-break: break-all;
}

// ================================================================
// PAYMENT STATUS
// ================================================================

.payment-status {
  display: flex;

  align-items: flex-start;

  gap: 10px;

  margin-top: 12px;

  padding: 11px 12px;

  border-radius: 8px;
}

.payment-status > i {
  margin-top: 2px;
}

.payment-status > div {
  display: flex;

  flex-direction: column;

  gap: 2px;
}

.payment-status strong {
  font-size: 0.8rem;

  color: $ink;
}

.payment-status span {
  font-size: 0.7rem;

  color: $muted;
}

.status-pending {
  background: $warning-tint;
}

.status-pending > i {
  color: $warning;
}

.status-paid {
  background: $success-tint;
}

.status-paid > i {
  color: $success;
}

.status-failed {
  background: $danger-tint;
}

.status-failed > i {
  color: $danger;
}

// ================================================================
// INSTRUCTIONS
// ================================================================

.payment-instructions {
  margin-top: 14px;

  display: flex;

  flex-direction: column;

  gap: 7px;
}

.instruction {
  display: flex;

  align-items: center;

  gap: 8px;

  color: $muted;

  font-size: 0.72rem;
}

.instruction-number {
  width: 20px;
  height: 20px;

  display: inline-flex;

  align-items: center;
  justify-content: center;

  flex: 0 0 20px;

  border-radius: 50%;

  background: $accent-tint;

  color: $accent;

  font-size: 0.65rem;

  font-weight: 600;
}

// ================================================================
// MODAL FOOTER
// ================================================================

.payment-modal-footer {
  display: flex;

  align-items: center;

  justify-content: flex-end;

  gap: 8px;

  padding: 14px 18px;

  border-top: 1px solid $border;
}

// ================================================================
// RESPONSIVE
// ================================================================

@media (max-width: 768px) {
  .container {
    padding-left: 15px;
    padding-right: 15px;
  }

  .page-header {
    align-items: stretch;

    flex-direction: column;
  }

  .page-header .btn-ghost {
    align-self: flex-start;
  }

  .panel-header-items {
    align-items: stretch;

    flex-direction: column;
  }

  .payment-methods,
  .currency-methods {
    grid-template-columns: 1fr;
  }

  .invoice-item {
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
  }

  .spec-info span {
    white-space: normal;
  }

  .customer-info {
    align-items: flex-start;
  }

  .customer-details {
    flex-direction: column;

    align-items: flex-start;

    gap: 5px;
  }

  .summary-panel {
    justify-content: stretch;
  }

  .summary-content {
    max-width: none;
  }

  .form-actions {
    justify-content: stretch;
  }

  .form-actions button {
    flex: 1;
  }

  .payment-modal-backdrop {
    padding: 10px;
  }

  .payment-modal {
    max-height: 95vh;
  }

  .payment-qr {
    width: 220px;
    height: 220px;
  }
}
</style>
