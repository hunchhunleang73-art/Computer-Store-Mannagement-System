<!-- src/views/customers/CustomerCreate.vue -->

<template>
    <UserLayout>
        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Create Customer</h4>
                    <p class="text-muted small mb-0">Add a new customer to your catalog.</p>
                </div>

                <router-link to="/cashier/customers" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form @submit.prevent="createCustomer" novalidate>

                        <div class="row g-3">

                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Customer Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.name }"
                                    maxlength="100"
                                    placeholder="Enter customer name"
                                />
                                <div v-if="errors.name" class="invalid-feedback">
                                    {{ errors.name }}
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Gender <span class="text-danger">*</span>
                                </label>
                                <select
                                    v-model="form.gender"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.gender }"
                                >
                                    <option value="" disabled>Select gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <div v-if="errors.gender" class="invalid-feedback">
                                    {{ errors.gender }}
                                </div>
                            </div>

                            <!-- Customer Type -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Customer Type <span class="text-danger">*</span>
                                </label>
                                <select
                                    v-model="form.customer_type_id"
                                    class="form-select"
                                    :class="{ 'is-invalid': errors.customer_type_id }"
                                >
                                    <option value="" disabled>Select customer type</option>
                                    <option
                                        v-for="type in customerTypes"
                                        :key="type.id"
                                        :value="type.id"
                                    >
                                        {{ type.name }}
                                    </option>
                                </select>
                                <div v-if="errors.customer_type_id" class="invalid-feedback">
                                    {{ errors.customer_type_id }}
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    Phone <span class="text-danger">*</span>
                                </label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.phone }"
                                    maxlength="20"
                                    placeholder="Enter phone number"
                                />
                                <div v-if="errors.phone" class="invalid-feedback">
                                    {{ errors.phone }}
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email</label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.email }"
                                    maxlength="255"
                                    placeholder="Enter email address"
                                />
                                <div v-if="errors.email" class="invalid-feedback">
                                    {{ errors.email }}
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="col-12">
                                <label class="form-label fw-medium">Address</label>
                                <textarea
                                    v-model="form.address"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.address }"
                                    rows="4"
                                    maxlength="255"
                                    placeholder="Enter customer address"
                                ></textarea>
                                <div v-if="errors.address" class="invalid-feedback">
                                    {{ errors.address }}
                                </div>
                            </div>

                        </div>

                        <div v-if="submitError" class="alert alert-danger py-2 mt-3 mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ submitError }}
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-save-category" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ loading ? "Saving..." : "Save Customer" }}
                            </button>

                            <router-link to="/cashier/customers" class="btn btn-outline-secondary">
                                Cancel
                            </router-link>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </UserLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import { useCustomerStore } from "@/stores/customerStore";
import { useCustomerTypeStore } from "@/stores/CustomerTypeStore";
import UserLayout from "@/layouts/UserLayout.vue";

const router = useRouter();
const customerStore = useCustomerStore();
const customerTypeStore = useCustomerTypeStore();

const { customerTypes } = storeToRefs(customerTypeStore);

const loading = ref(false);
const submitError = ref("");

const errors = reactive({
    name: "",
    gender: "",
    customer_type_id: "",
    phone: "",
    email: "",
    address: "",
});

const form = reactive({
    name: "",
    gender: "",
    customer_type_id: "",
    phone: "",
    email: "",
    address: "",
});

// =====================================================
// CLIENT-SIDE VALIDATION
// Mirrors the backend rules so obvious mistakes are
// caught before hitting the API:
//   customer_type_id : required
//   name              : required | min:3 | max:100
//   gender            : required | in:Male,Female
//   phone             : required | max:20
//   email             : nullable | email | max:255
//   address           : nullable | max:255
// =====================================================

const resetErrors = () => {
    errors.name = "";
    errors.gender = "";
    errors.customer_type_id = "";
    errors.phone = "";
    errors.email = "";
    errors.address = "";
};

const validate = () => {
    resetErrors();

    let isValid = true;

    const name = form.name.trim();
    if (!name) {
        errors.name = "The name field is required.";
        isValid = false;
    } else if (name.length < 3) {
        errors.name = "The name must be at least 3 characters.";
        isValid = false;
    } else if (name.length > 100) {
        errors.name = "The name must not be greater than 100 characters.";
        isValid = false;
    }

    if (!form.gender) {
        errors.gender = "The gender field is required.";
        isValid = false;
    } else if (!["Male", "Female"].includes(form.gender)) {
        errors.gender = "The selected gender is invalid.";
        isValid = false;
    }

    if (!form.customer_type_id) {
        errors.customer_type_id = "The customer type field is required.";
        isValid = false;
    }

    const phone = form.phone.trim();
    if (!phone) {
        errors.phone = "The phone field is required.";
        isValid = false;
    } else if (phone.length > 20) {
        errors.phone = "The phone must not be greater than 20 characters.";
        isValid = false;
    }

    const email = form.email.trim();
    if (email) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            errors.email = "The email must be a valid email address.";
            isValid = false;
        } else if (email.length > 255) {
            errors.email = "The email must not be greater than 255 characters.";
            isValid = false;
        }
    }

    if (form.address.trim().length > 255) {
        errors.address = "The address must not be greater than 255 characters.";
        isValid = false;
    }

    return isValid;
};

// =====================================================
// APPLY SERVER-SIDE VALIDATION ERRORS
// The API returns { status:false, message: { field: [msg] } }
// on a 422, or { status:false, message: "..." } on a 500.
// =====================================================

const applyServerErrors = (payload) => {
    if (!payload || typeof payload !== "object" || Array.isArray(payload)) {
        return false;
    }

    let applied = false;

    Object.keys(errors).forEach((field) => {
        const fieldErrors = payload[field];
        if (Array.isArray(fieldErrors) && fieldErrors.length > 0) {
            errors[field] = fieldErrors[0];
            applied = true;
        }
    });

    return applied;
};

const createCustomer = async () => {
    submitError.value = "";

    if (!validate()) {
        return;
    }

    try {
        loading.value = true;

        const payload = {
            name: form.name.trim(),
            gender: form.gender,
            customer_type_id: form.customer_type_id,
            phone: form.phone.trim(),
            email: form.email.trim() || null,
            address: form.address.trim() || null,
        };

        await customerStore.createCustomer(payload);

        await router.push({
            path: "/cashier/customers",
            query: { success: "Customer created successfully." },
        });
    } catch (err) {
        console.error("Create Customer Error:", err.response?.data || err);

        const responseMessage = err.response?.data?.message;

        if (!applyServerErrors(responseMessage)) {
            submitError.value =
                typeof responseMessage === "string"
                    ? responseMessage
                    : "Failed to create customer.";
        } else {
            submitError.value = "Please fix the errors below and try again.";
        }
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    if (customerTypes.value.length === 0) {
        customerTypeStore.fetchCustomerType();
    }
});
</script>

<style lang="scss" scoped>
.card {
    border-radius: 12px;
}

.form-control,
.form-select {
    border-radius: 6px;
}

.btn {
    border-radius: 6px;
}

.btn-save-category {
    background-color: #6366f1;
    border-color: #6366f1;
    color: #ffffff;
    font-weight: 500;

    &:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    &:focus,
    &:active {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    &:disabled {
        background-color: #a5b4fc;
        border-color: #a5b4fc;
        color: #ffffff;
        opacity: 0.75;
    }
}
</style>