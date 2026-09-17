<template>

    <div class="login-page">

        <div class="login-shell">

            <!-- =====================================================
                 BRAND SIDE
            ====================================================== -->

            <div class="brand-side">

                <div class="brand-icon">
                    <i class="bi bi-pc-display"></i>
                </div>

                <h2>Computer Store</h2>

                <p>
                    Manage products, invoices, customers and sales
                    — all from one place.
                </p>

                <ul class="brand-points">

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Real-time sales overview
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Inventory &amp; stock alerts
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Invoices in a few clicks
                    </li>

                </ul>

            </div>


            <!-- =====================================================
                 FORM SIDE
            ====================================================== -->

            <div class="form-side">

                <div class="form-wrap">

                    <h3>Welcome back</h3>

                    <p class="subtitle">
                        Login to your account to continue.
                    </p>


                    <!-- =================================================
                         ERROR
                    ================================================== -->

                    <div
                        v-if="authStore.error"
                        class="error-box"
                    >

                        <i class="bi bi-exclamation-circle"></i>

                        <span>
                            {{ authStore.error }}
                        </span>

                        <button
                            type="button"
                            class="error-close"
                            @click="authStore.clearError()"
                        >
                            <i class="bi bi-x"></i>
                        </button>

                    </div>


                    <!-- =================================================
                         LOGIN FORM
                    ================================================== -->

                    <form @submit.prevent="login">

                        <!-- EMAIL -->
                        <div class="field">

                            <label for="email">
                                Email
                            </label>

                            <div class="input-box">

                                <i class="bi bi-envelope"></i>

                                <input
                                    id="email"
                                    v-model="email"
                                    type="email"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    required
                                />

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div class="field">

                            <label for="password">
                                Password
                            </label>

                            <div class="input-box">

                                <i class="bi bi-lock"></i>

                                <input
                                    id="password"
                                    v-model="password"
                                    :type="
                                        showPassword
                                            ? 'text'
                                            : 'password'
                                    "
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                />

                                <button
                                    type="button"
                                    class="toggle-visibility"
                                    @click="
                                        showPassword =
                                            !showPassword
                                    "
                                >

                                    <i
                                        :class="
                                            showPassword
                                                ? 'bi bi-eye-slash'
                                                : 'bi bi-eye'
                                        "
                                    ></i>

                                </button>

                            </div>

                        </div>


                        <!-- =================================================
                             REMEMBER ME
                        ================================================== -->

                        <div class="field-row">

                            <label class="remember-check">

                                <input
                                    id="remember"
                                    v-model="remember"
                                    type="checkbox"
                                />

                                <span>
                                    Remember me
                                </span>

                            </label>

                        </div>


                        <!-- =================================================
                             LOGIN BUTTON
                        ================================================== -->

                        <button
                            type="submit"
                            class="submit-button"
                            :disabled="authStore.loading"
                        >

                            <span
                                v-if="authStore.loading"
                                class="spinner"
                            ></span>

                            <i
                                v-else
                                class="bi bi-box-arrow-in-right"
                            ></i>

                            {{
                                authStore.loading
                                    ? "Logging in..."
                                    : "Login"
                            }}

                        </button>

                    </form>


                    <!-- =================================================
                         REGISTER
                    ================================================== -->

                    <p class="switch-note">

                        Don't have an account?

                        <router-link
                            :to="{ name: 'Register' }"
                        >
                            Create an account
                        </router-link>

                    </p>


                    <!-- =================================================
                         FOOTER
                    ================================================== -->

                    <p class="footer-note">

                        © {{ new Date().getFullYear() }}
                        Computer Management System

                    </p>

                </div>

            </div>

        </div>

    </div>

</template>


<script setup>

import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/authStore";


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();


// =====================================================
// AUTH STORE
// =====================================================

const authStore = useAuthStore();


// =====================================================
// FORM
// =====================================================

const email = ref("");

const password = ref("");

const showPassword = ref(false);


// =====================================================
// REMEMBER ME
// =====================================================

const remember = ref(
    localStorage.getItem("rememberMe") === "true"
);


// =====================================================
// LOGIN
// =====================================================

const login = async () => {

    // Clear old error
    authStore.clearError();


    // =================================================
    // VALIDATION
    // =================================================

    if (!email.value.trim()) {

        authStore.error =
            "Please enter your email.";

        return;

    }


    if (!password.value) {

        authStore.error =
            "Please enter your password.";

        return;

    }


    try {

        // =================================================
        // LOGIN
        // =================================================

        await authStore.login({

            email: email.value.trim(),

            password: password.value,

            remember: remember.value,

        });


        // =================================================
        // REMEMBER ME
        // =================================================

        if (remember.value) {

            localStorage.setItem(
                "rememberMe",
                "true"
            );

        } else {

            localStorage.removeItem(
                "rememberMe"
            );

        }


        // =================================================
        // ADMIN
        // =================================================

        if (authStore.isAdmin) {

            await router.push({
                name: "AdminDashboard"
            });

            return;

        }


        // =================================================
        // CASHIER
        // =================================================

        if (authStore.isCashier) {

            await router.push({
                name: "CashierDashboard"
            });

            return;

        }


        // =================================================
        // UNKNOWN ROLE
        // =================================================

        authStore.clearAuth();

        authStore.error =
            "Your account does not have a valid role.";

    } catch (error) {

        console.error(
            "Login Error:",
            error.response?.data || error
        );

    }

};

</script>


<style scoped>

/* =====================================================
   PAGE
===================================================== */

.login-page {

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 24px;

    background: #f5f6fb;

    font-family:
        "Inter",
        -apple-system,
        BlinkMacSystemFont,
        sans-serif;

}


/* =====================================================
   LOGIN SHELL
===================================================== */

.login-shell {

    width: 100%;

    max-width: 920px;

    display: grid;

    grid-template-columns: 1fr 1fr;

    border-radius: 22px;

    overflow: hidden;

    background: #ffffff;

    box-shadow:
        0 20px 60px
        rgba(30, 27, 58, 0.1);

}


/* =====================================================
   BRAND SIDE
===================================================== */

.brand-side {

    padding: 48px 40px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    background:
        linear-gradient(
            160deg,
            #6366f1 0%,
            #4f46e5 60%,
            #4338ca 100%
        );

    color: #ffffff;

    position: relative;

    overflow: hidden;

}


.brand-side::after {

    content: "";

    position: absolute;

    width: 260px;

    height: 260px;

    right: -90px;

    bottom: -100px;

    border-radius: 50%;

    background:
        rgba(255, 255, 255, 0.08);

}


.brand-icon {

    width: 54px;

    height: 54px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 22px;

    border-radius: 14px;

    background:
        rgba(255, 255, 255, 0.14);

    font-size: 24px;

    position: relative;

    z-index: 1;

}


.brand-side h2 {

    margin: 0 0 10px;

    font-size: 24px;

    font-weight: 750;

    letter-spacing: -0.3px;

    position: relative;

    z-index: 1;

}


.brand-side > p {

    margin: 0 0 26px;

    color:
        rgba(255, 255, 255, 0.78);

    font-size: 13px;

    line-height: 1.6;

    max-width: 280px;

    position: relative;

    z-index: 1;

}


.brand-points {

    list-style: none;

    margin: 0;

    padding: 0;

    display: flex;

    flex-direction: column;

    gap: 12px;

    position: relative;

    z-index: 1;

}


.brand-points li {

    display: flex;

    align-items: center;

    gap: 9px;

    font-size: 12.5px;

    color:
        rgba(255, 255, 255, 0.92);

}


.brand-points i {

    color: #a5b4fc;

    font-size: 14px;

}


/* =====================================================
   FORM SIDE
===================================================== */

.form-side {

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 48px 40px;

}


.form-wrap {

    width: 100%;

    max-width: 320px;

}


.form-wrap h3 {

    margin: 0 0 6px;

    color: #1e1b3a;

    font-size: 21px;

    font-weight: 750;

    letter-spacing: -0.3px;

}


.subtitle {

    margin: 0 0 26px;

    color: #8b8fa8;

    font-size: 13px;

}


/* =====================================================
   ERROR
===================================================== */

.error-box {

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 11px 12px;

    margin-bottom: 18px;

    border-radius: 10px;

    background: #fef2f2;

    color: #dc2626;

    font-size: 12px;

}


.error-close {

    margin-left: auto;

    border: none;

    background: transparent;

    color: #dc2626;

    line-height: 1;

    cursor: pointer;

}


/* =====================================================
   FIELDS
===================================================== */

.field {

    margin-bottom: 16px;

}


.field label {

    display: block;

    margin-bottom: 6px;

    color: #4b4f6b;

    font-size: 12.5px;

    font-weight: 600;

}


.input-box {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 0 14px;

    height: 44px;

    border: 1.5px solid #e5e7f5;

    border-radius: 10px;

    background: #fafafe;

    transition:
        border-color 0.15s ease,
        background 0.15s ease;

}


.input-box:focus-within {

    border-color: #6366f1;

    background: #ffffff;

}


.input-box i {

    color: #b5b8ca;

    font-size: 14px;

}


.input-box input {

    flex: 1;

    min-width: 0;

    height: 100%;

    border: none;

    outline: none;

    background: transparent;

    color: #1e1b3a;

    font-size: 13.5px;

}


.input-box input::placeholder {

    color: #c3c6d8;

}


/* =====================================================
   PASSWORD VISIBILITY
===================================================== */

.toggle-visibility {

    border: none;

    background: transparent;

    color: #b5b8ca;

    cursor: pointer;

    padding: 4px;

    display: flex;

    align-items: center;

}


.toggle-visibility:hover {

    color: #6366f1;

}


/* =====================================================
   REMEMBER
===================================================== */

.field-row {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 22px;

}


.remember-check {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #6b6f8a;

    font-size: 12.5px;

    cursor: pointer;

}


.remember-check input {

    width: 15px;

    height: 15px;

    accent-color: #6366f1;

    cursor: pointer;

}


/* =====================================================
   SUBMIT
===================================================== */

.submit-button {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    height: 45px;

    border: none;

    border-radius: 10px;

    background: #6366f1;

    color: #ffffff;

    font-size: 13.5px;

    font-weight: 650;

    cursor: pointer;

    box-shadow:
        0 8px 20px
        rgba(99, 102, 241, 0.28);

    transition:
        background 0.15s ease,
        transform 0.15s ease;

}


.submit-button:hover:not(:disabled) {

    background: #4f46e5;

    transform: translateY(-1px);

}


.submit-button:disabled {

    opacity: 0.7;

    cursor: not-allowed;

    transform: none;

}


/* =====================================================
   SPINNER
===================================================== */

.spinner {

    width: 15px;

    height: 15px;

    border: 2px solid
        rgba(255, 255, 255, 0.4);

    border-top-color: #ffffff;

    border-radius: 50%;

    animation:
        spin 0.7s linear infinite;

}


@keyframes spin {

    from {

        transform: rotate(0deg);

    }

    to {

        transform: rotate(360deg);

    }

}


/* =====================================================
   REGISTER LINK
===================================================== */

.switch-note {

    margin: 20px 0 0;

    text-align: center;

    color: #6b6f8a;

    font-size: 12.5px;

}


.switch-note a {

    color: #6366f1;

    font-weight: 650;

    text-decoration: none;

    margin-left: 4px;

}


.switch-note a:hover {

    color: #4f46e5;

    text-decoration: underline;

}


/* =====================================================
   FOOTER
===================================================== */

.footer-note {

    margin: 18px 0 0;

    text-align: center;

    color: #c3c6d8;

    font-size: 11px;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 860px) {

    .login-shell {

        grid-template-columns: 1fr;

        max-width: 420px;

    }


    .brand-side {

        display: none;

    }


    .form-side {

        padding: 40px 32px;

    }

}


@media (max-width: 480px) {

    .login-page {

        padding: 16px;

    }


    .form-side {

        padding: 32px 22px;

    }

}

</style>