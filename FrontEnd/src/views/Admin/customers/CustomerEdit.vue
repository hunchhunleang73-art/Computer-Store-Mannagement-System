<!-- src/views/customers/CustomerEdit.vue -->

<template>
    <AdminLayout>

        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-1 fw-semibold">Edit Customer</h4>
                    <p class="text-muted small mb-0">Update this customer's information.</p>
                </div>

                <router-link to="/admin/customers" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </router-link>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="card border-0 shadow-sm">
                <div class="card-body py-5 text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mb-0">Loading customer...</p>
                </div>
            </div>

            <!-- Error -->
            <div v-else-if="loadError" class="alert alert-danger border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                    <div>
                        <strong>Error!</strong>
                        <div class="small">{{ loadError }}</div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div v-else class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form @submit.prevent="updateCustomer">

                        <div class="row g-3">

                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Customer Name</label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.name }"
                                    placeholder="Enter customer name"
                                />
                                <div v-if="errors.name" class="invalid-feedback">
                                    {{ errors.name }}
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Gender</label>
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
                                <label class="form-label fw-medium">Customer Type</label>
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
                                <label class="form-label fw-medium">Phone</label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.phone }"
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
                            <button type="submit" class="btn btn-save-category" :disabled="saving">
                                <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="bi bi-check-lg me-1"></i>
                                {{ saving ? "Updating..." : "Update Customer" }}
                            </button>

                            <router-link to="/admin/customers" class="btn btn-outline-secondary">
                                Cancel
                            </router-link>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </AdminLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useCustomerStore } from "@/stores/customerStore";
import { useCustomerTypeStore } from "@/stores/CustomerTypeStore";

const route = useRoute();
const router = useRouter();
const customerStore = useCustomerStore();
const customerTypeStore = useCustomerTypeStore();

const { customerTypes } = storeToRefs(customerTypeStore);

const loading = ref(true);
const loadError = ref("");

const saving = ref(false);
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

const updateCustomer = async () => {
    errors.name = "";
    errors.gender = "";
    errors.customer_type_id = "";
    errors.phone = "";
    errors.email = "";
    errors.address = "";
    submitError.value = "";

    if (!form.name.trim()) {
        errors.name = "Customer name is required.";
        return;
    }

    try {
        saving.value = true;

        const payload = {
            name: form.name.trim(),
            gender: form.gender,
            customer_type_id: form.customer_type_id,
            phone: form.phone.trim(),
            email: form.email.trim() || null,
            address: form.address.trim() || null,
        };

        await customerStore.updateCustomer(route.params.id, payload);

        await router.push({
            path: "/admin/customers",
            query: { success: "Customer updated successfully." },
        });
    } catch (err) {
        console.error("Update Customer Error:", err.response?.data || err);

        const validationErrors = err.response?.data?.errors;
        if (validationErrors) {
            errors.name = validationErrors.name?.[0] || "";
            errors.gender = validationErrors.gender?.[0] || "";
            errors.customer_type_id = validationErrors.customer_type_id?.[0] || "";
            errors.phone = validationErrors.phone?.[0] || "";
            errors.email = validationErrors.email?.[0] || "";
            errors.address = validationErrors.address?.[0] || "";
        }

        submitError.value = err.response?.data?.message || "Failed to update customer.";
    } finally {
        saving.value = false;
    }
};

onMounted(async () => {
    if (customerTypes.value.length === 0) {
        customerTypeStore.fetchCustomerType();
    }

    try {
        loading.value = true;
        loadError.value = "";

        const customer = await customerStore.getCustomeer(route.params.id);

        const source = customer || customerStore.customer;

        if (source) {
            form.name = source.name || "";
            form.gender = source.gender || "";
            form.customer_type_id = source.customer_type_id || "";
            form.phone = source.phone || "";
            form.email = source.email || "";
            form.address = source.address || "";
        } else {
            loadError.value = "Customer not found.";
        }
    } catch (err) {
        console.error("Load Customer Error:", err.response?.data || err);
        loadError.value = err.response?.data?.message || "Failed to load customer.";
    } finally {
        loading.value = false;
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