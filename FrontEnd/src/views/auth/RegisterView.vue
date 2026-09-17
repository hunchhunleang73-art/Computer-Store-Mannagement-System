<template>

    <div class="login-page">

        <div class="login-shell">


            <!-- =================================================
                 BRAND
            ================================================== -->

            <div class="brand-side">

                <div class="brand-icon">

                    <i class="bi bi-pc-display"></i>

                </div>


                <h2>
                    Computer Store
                </h2>


                <p>

                    Manage products, invoices,
                    customers and sales —
                    all from one place.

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


            <!-- =================================================
                 FORM
            ================================================== -->

            <div class="form-side">

                <div class="form-wrap">


                    <h3>
                        Create an account
                    </h3>


                    <p class="subtitle">

                        Register a new cashier account.

                    </p>


                    <!-- =================================================
                         AUTH ERROR
                    ================================================== -->

                    <div
                        v-if="authStore.error"
                        class="error-box"
                    >

                        <i
                            class="bi bi-exclamation-circle"
                        ></i>


                        <span>
                            {{ authStore.error }}
                        </span>


                        <button
                            type="button"
                            class="error-close"
                            @click="
                                authStore.clearError()
                            "
                        >

                            <i class="bi bi-x"></i>

                        </button>

                    </div>


                    <!-- =================================================
                         LOCAL ERROR
                    ================================================== -->

                    <div
                        v-if="formError"
                        class="error-box"
                    >

                        <i
                            class="bi bi-exclamation-circle"
                        ></i>


                        <span>
                            {{ formError }}
                        </span>


                        <button
                            type="button"
                            class="error-close"
                            @click="
                                formError = ''
                            "
                        >

                            <i class="bi bi-x"></i>

                        </button>

                    </div>


                    <!-- =================================================
                         SUCCESS
                    ================================================== -->

                    <div
                        v-if="successMessage"
                        class="success-box"
                    >

                        <i
                            class="bi bi-check-circle-fill"
                        ></i>


                        <span>
                            {{ successMessage }}
                        </span>

                    </div>


                    <!-- =================================================
                         REGISTER FORM
                    ================================================== -->

                    <form
                        @submit.prevent="register"
                    >


                        <!-- NAME -->

                        <div class="field">

                            <label>
                                Full name
                            </label>


                            <div class="input-box">

                                <i
                                    class="bi bi-person"
                                ></i>


                                <input
                                    v-model.trim="name"
                                    type="text"
                                    placeholder="John Doe"
                                    autocomplete="name"
                                    required
                                />

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="field">

                            <label>
                                Email
                            </label>


                            <div class="input-box">

                                <i
                                    class="bi bi-envelope"
                                ></i>


                                <input
                                    v-model.trim="email"
                                    type="email"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    required
                                />

                            </div>

                        </div>


                        <!-- ROLE -->

                        <div class="role-info">

                            <i
                                class="bi bi-person-badge"
                            ></i>


                            <div>

                                <strong>
                                    Account type
                                </strong>


                                <span>
                                    Cashier
                                </span>

                            </div>

                        </div>


                        <!-- PASSWORD -->

                        <div class="field">

                            <label>
                                Password
                            </label>


                            <div class="input-box">

                                <i
                                    class="bi bi-lock"
                                ></i>


                                <input
                                    v-model="password"
                                    :type="
                                        showPassword
                                            ? 'text'
                                            : 'password'
                                    "
                                    placeholder="Create a password"
                                    autocomplete="new-password"
                                    minlength="8"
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


                        <!-- CONFIRM PASSWORD -->

                        <div class="field">

                            <label>
                                Confirm password
                            </label>


                            <div class="input-box">

                                <i
                                    class="bi bi-lock"
                                ></i>


                                <input
                                    v-model="confirmPassword"
                                    :type="
                                        showConfirmPassword
                                            ? 'text'
                                            : 'password'
                                    "
                                    placeholder="Re-enter password"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                />


                                <button
                                    type="button"
                                    class="toggle-visibility"
                                    @click="
                                        showConfirmPassword =
                                            !showConfirmPassword
                                    "
                                >

                                    <i
                                        :class="
                                            showConfirmPassword
                                                ? 'bi bi-eye-slash'
                                                : 'bi bi-eye'
                                        "
                                    ></i>

                                </button>

                            </div>

                        </div>


                        <!-- TERMS -->

                        <div class="field-row">

                            <label
                                class="remember-check"
                            >

                                <input
                                    v-model="agreeToTerms"
                                    type="checkbox"
                                />


                                <span>

                                    I agree to the
                                    Terms &amp;
                                    Privacy Policy

                                </span>

                            </label>

                        </div>


                        <!-- REGISTER BUTTON -->

                        <button
                            type="submit"
                            class="submit-button"
                            :disabled="
                                authStore.loading
                            "
                        >

                            <span
                                v-if="
                                    authStore.loading
                                "
                                class="spinner"
                            ></span>


                            <i
                                v-else
                                class="bi bi-person-plus"
                            ></i>


                            {{
                                authStore.loading
                                    ? "Creating account..."
                                    : "Register"
                            }}

                        </button>

                    </form>


                    <!-- =================================================
                         LOGIN
                    ================================================== -->

                    <p class="switch-note">

                        Already have an account?

                        <router-link
                            :to="{
                                name: 'Login'
                            }"
                        >

                            Login

                        </router-link>

                    </p>


                    <!-- FOOTER -->

                    <p class="footer-note">

                        ©
                        {{ new Date().getFullYear() }}
                        Computer Management System

                    </p>

                </div>

            </div>

        </div>

    </div>

</template>


<script setup>

import {
    ref
} from "vue";

import {
    useRouter
} from "vue-router";

import {
    useAuthStore
} from "@/stores/authStore";


// =====================================================
// ROUTER
// =====================================================

const router =
    useRouter();


// =====================================================
// STORE
// =====================================================

const authStore =
    useAuthStore();


// =====================================================
// FORM
// =====================================================

const name =
    ref("");

const email =
    ref("");

const password =
    ref("");

const confirmPassword =
    ref("");

const agreeToTerms =
    ref(false);


// =====================================================
// PASSWORD VISIBILITY
// =====================================================

const showPassword =
    ref(false);

const showConfirmPassword =
    ref(false);


// =====================================================
// MESSAGES
// =====================================================

const formError =
    ref("");

const successMessage =
    ref("");


// =====================================================
// REGISTER
// =====================================================

const register = async () => {


    // Clear messages

    formError.value = "";

    successMessage.value = "";

    authStore.clearError();


    // =================================================
    // PASSWORD LENGTH
    // =================================================

    if (
        password.value.length < 8
    ) {

        formError.value =
            "Password must be at least 8 characters.";

        return;

    }


    // =================================================
    // PASSWORD CONFIRMATION
    // =================================================

    if (
        password.value !==
        confirmPassword.value
    ) {

        formError.value =
            "Passwords do not match.";

        return;

    }


    // =================================================
    // TERMS
    // =================================================

    if (
        !agreeToTerms.value
    ) {

        formError.value =
            "Please agree to the Terms & Privacy Policy.";

        return;

    }


    // =================================================
    // API
    // =================================================

    try {

        const response =
            await authStore.register({

                name:
                    name.value,

                email:
                    email.value,

                password:
                    password.value,

                password_confirmation:
                    confirmPassword.value

            });


        console.log(
            "REGISTER SUCCESS:",
            response
        );


        // =================================================
        // SUCCESS MESSAGE
        // =================================================

        successMessage.value =
            "Account created successfully. Redirecting to login...";


        // =================================================
        // CLEAR FORM
        // =================================================

        name.value = "";

        email.value = "";

        password.value = "";

        confirmPassword.value = "";

        agreeToTerms.value = false;


        // =================================================
        // REDIRECT LOGIN
        // =================================================

        setTimeout(() => {

            router.push({
                name: "Login"
            });

        }, 1200);


    } catch (error) {

        console.error(
            "REGISTER ERROR:",
            error.response?.data || error
        );

    }

};

</script>


<style scoped>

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


.login-shell {

    width: 100%;

    max-width: 920px;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    border-radius: 22px;

    overflow: hidden;

    background: white;

    box-shadow:
        0 20px 60px
        rgba(30, 27, 58, 0.1);

}


/* =====================================================
   BRAND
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

    color: white;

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
        rgba(255,255,255,.14);

    font-size: 24px;

}


.brand-side h2 {

    margin: 0 0 10px;

    font-size: 24px;

    font-weight: 750;

}


.brand-side p {

    margin: 0 0 26px;

    color:
        rgba(255,255,255,.78);

    font-size: 13px;

    line-height: 1.6;

    max-width: 280px;

}


.brand-points {

    list-style: none;

    padding: 0;

    margin: 0;

    display: flex;

    flex-direction: column;

    gap: 12px;

}


.brand-points li {

    display: flex;

    align-items: center;

    gap: 9px;

    font-size: 12.5px;

}


/* =====================================================
   FORM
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

    cursor: pointer;

}


/* =====================================================
   SUCCESS
===================================================== */

.success-box {

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 11px 12px;

    margin-bottom: 18px;

    border-radius: 10px;

    background: #ecfdf5;

    color: #059669;

    font-size: 12px;

}


/* =====================================================
   FIELD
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

    border:
        1.5px solid #e5e7f5;

    border-radius: 10px;

    background: #fafafe;

}


.input-box:focus-within {

    border-color: #6366f1;

    background: white;

}


.input-box > i {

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
   ROLE
===================================================== */

.role-info {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 16px;

    padding: 11px 13px;

    border-radius: 10px;

    background: #f5f3ff;

    border:
        1px solid #e9e7ff;

}


.role-info > i {

    font-size: 18px;

    color: #6366f1;

}


.role-info div {

    display: flex;

    flex-direction: column;

    gap: 2px;

}


.role-info strong {

    font-size: 11px;

    color: #6b6f8a;

}


.role-info span {

    font-size: 13px;

    font-weight: 700;

    color: #4338ca;

}


/* =====================================================
   PASSWORD TOGGLE
===================================================== */

.toggle-visibility {

    border: none;

    background: transparent;

    color: #b5b8ca;

    cursor: pointer;

    padding: 4px;

}


.toggle-visibility:hover {

    color: #6366f1;

}


/* =====================================================
   TERMS
===================================================== */

.field-row {

    margin-bottom: 22px;

}


.remember-check {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #6b6f8a;

    font-size: 12.5px;

}


.remember-check input {

    width: 15px;

    height: 15px;

    accent-color: #6366f1;

}


/* =====================================================
   BUTTON
===================================================== */

.submit-button {

    width: 100%;

    height: 45px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    border: none;

    border-radius: 10px;

    background: #6366f1;

    color: white;

    font-size: 13.5px;

    font-weight: 650;

    cursor: pointer;

}


.submit-button:hover:not(:disabled) {

    background: #4f46e5;

}


.submit-button:disabled {

    opacity: .7;

    cursor: not-allowed;

}


/* =====================================================
   SPINNER
===================================================== */

.spinner {

    width: 15px;

    height: 15px;

    border: 2px solid
        rgba(255,255,255,.4);

    border-top-color: white;

    border-radius: 50%;

    animation:
        spin .7s linear infinite;

}


@keyframes spin {

    from {

        transform:
            rotate(0deg);

    }

    to {

        transform:
            rotate(360deg);

    }

}


/* =====================================================
   LOGIN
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

}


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