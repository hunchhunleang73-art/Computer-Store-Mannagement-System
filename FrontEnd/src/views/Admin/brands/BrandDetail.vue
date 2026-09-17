<template>

    <AdminLayout>

        <div class="container py-4">

            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div
                class="d-flex align-items-center justify-content-between mb-4"
            >

                <div>

                    <h4 class="mb-1 fw-semibold">
                        Brand Details
                    </h4>

                    <p class="text-muted small mb-0">
                        View information about this brand.
                    </p>

                </div>


                <!-- BACK BUTTON -->

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    @click="router.back()"
                >

                    <i class="bi bi-arrow-left me-1"></i>

                    Back

                </button>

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
                class="alert alert-danger"
            >

                <i
                    class="bi bi-exclamation-triangle me-2"
                ></i>

                {{ error }}


                <button
                    type="button"
                    class="btn btn-sm btn-danger ms-3"
                    @click="loadBrand"
                >

                    Try Again

                </button>

            </div>


            <!-- =====================================================
                 BRAND NOT FOUND
            ====================================================== -->

            <div
                v-else-if="!brand"
                class="card border-0 shadow-sm"
            >

                <div
                    class="card-body text-center py-5"
                >

                    <i
                        class="bi bi-tag fs-1 text-muted"
                    ></i>


                    <h5 class="mt-3">
                        Brand Not Found
                    </h5>


                    <p class="text-muted">
                        The brand you are looking for
                        does not exist.
                    </p>


                    <router-link
                        to="/brands"
                        class="btn btn-primary"
                    >

                        <i
                            class="bi bi-arrow-left me-1"
                        ></i>

                        Back to Brands

                    </router-link>

                </div>

            </div>


            <!-- =====================================================
                 BRAND DETAIL
            ====================================================== -->

            <div
                v-else
                class="card border-0 shadow-sm"
            >

                <div class="card-body p-4">


                    <!-- =================================================
                         BRAND HEADER
                    ================================================== -->

                    <div
                        class="d-flex align-items-center mb-4"
                    >

                        <!-- ICON -->

                        <div
                            class="brand-icon me-3"
                        >

                            <i class="bi bi-tag"></i>

                        </div>


                        <!-- NAME -->

                        <div>

                            <h3
                                class="mb-1 fw-semibold"
                            >

                                {{ brand.name }}

                            </h3>


                            <span
                                class="badge bg-light text-dark border"
                            >

                                Brand ID:
                                #{{ brand.id }}

                            </span>

                        </div>

                    </div>


                    <hr />


                    <!-- =================================================
                         BRAND INFORMATION
                    ================================================== -->

                    <div
                        class="row g-4 mt-2"
                    >


                        <!-- NAME -->

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Name
                                </div>


                                <div class="info-value">

                                    {{ brand.name }}

                                </div>

                            </div>

                        </div>


                        <!-- ID -->

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Brand ID
                                </div>


                                <div class="info-value">

                                    #{{ brand.id }}

                                </div>

                            </div>

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="col-12">

                            <div class="info-box">

                                <div class="info-label">
                                    Description
                                </div>


                                <div class="info-value">

                                    {{
                                        brand.description ||
                                        "No description available."
                                    }}

                                </div>

                            </div>

                        </div>


                        <!-- CREATED -->

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Created At
                                </div>


                                <div class="info-value">

                                    {{
                                        formatDate(
                                            brand.created_at
                                        )
                                    }}

                                </div>

                            </div>

                        </div>
                        <!-- UPDATED -->

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Updated At
                                </div>


                                <div class="info-value">

                                    {{
                                        formatDate(
                                            brand.updated_at
                                        )
                                    }}

                                </div>

                            </div>

                        </div>

                    </div>


                    <hr class="my-4" />


                </div>

            </div>

        </div>

    </AdminLayout>

</template>


<script setup>

import {
    ref,
    onMounted
} from "vue";

import {
    storeToRefs
} from "pinia";

import {
    useRoute,
    useRouter
} from "vue-router";

import Loading
    from "@/components/common/Loading.vue";

import AdminLayout
    from "@/layouts/AdminLayout.vue";

import {
    useBrandStore
} from "@/stores/brandStore";


// =====================================================
// ROUTER
// =====================================================

const route = useRoute();

const router = useRouter();


// =====================================================
// STORE
// =====================================================

const brandStore = useBrandStore();


// Get reactive store values

const {
    brand,
    loading,
    error
} = storeToRefs(brandStore);


// =====================================================
// DELETE STATE
// =====================================================

const deleting = ref(false);


// =====================================================
// FORMAT DATE
// =====================================================

const formatDate = (value) => {

    if (!value) {

        return "—";

    }


    return new Date(value).toLocaleDateString(
        undefined,
        {
            year: "numeric",
            month: "short",
            day: "numeric",
        }
    );

};


// =====================================================
// LOAD BRAND
// =====================================================

const loadBrand = async () => {

    const id = route.params.id;


    console.log(
        "Loading Brand ID:",
        id
    );


    try {

        await brandStore.getBrand(id);

    } catch (err) {

        console.error(
            "Load Brand Error:",
            err.response?.data || err
        );

    }

};


// =====================================================
// DELETE BRAND
// =====================================================

const confirmDelete = async () => {

    // Make sure brand exists

    if (!brand.value) {

        return;

    }


    // Confirmation

    const confirmed = window.confirm(
        `Delete "${brand.value.name}"? This can't be undone.`
    );


    if (!confirmed) {

        return;

    }


    try {

        deleting.value = true;


        // Delete from API

        await brandStore.deleteBrand(
            brand.value.id
        );


        // Redirect to brand list

        router.push("/brands");


    } catch (err) {

        console.error(
            "Delete Brand Error:",
            err.response?.data || err
        );

    } finally {

        deleting.value = false;

    }

};


// =====================================================
// ON MOUNT
// =====================================================

onMounted(() => {

    loadBrand();

});

</script>


<style lang="scss" scoped>


/* =====================================================
   CARD
===================================================== */

.card {

    border-radius: 12px;

}


/* =====================================================
   BRAND ICON
===================================================== */

.brand-icon {

    width: 70px;

    height: 70px;

    border-radius: 50%;

    background: #f0f6ff;

    border: 1px solid #dee2e6;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #0d6efd;

    font-size: 30px;

}


/* =====================================================
   INFORMATION BOX
===================================================== */

.info-box {

    padding: 18px;

    background: #f8f9fa;

    border: 1px solid #e9ecef;

    border-radius: 10px;

}


/* =====================================================
   INFORMATION LABEL
===================================================== */

.info-label {

    font-size: 0.8rem;

    font-weight: 600;

    text-transform: uppercase;

    color: #6c757d;

    margin-bottom: 6px;

}


/* =====================================================
   INFORMATION VALUE
===================================================== */

.info-value {

    font-size: 1rem;

    font-weight: 500;

    color: #212529;

    word-break: break-word;

}


/* =====================================================
   BUTTON
===================================================== */

.btn {

    border-radius: 6px;

}

</style>