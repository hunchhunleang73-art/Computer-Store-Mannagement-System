import { defineStore } from "pinia";
import api from "@/services/axios";

export const useAuthStore = defineStore("auth", {

    // =====================================================
    // STATE
    // =====================================================

    state: () => ({

        user: (() => {
            try {
                const user = localStorage.getItem("user");
                return user ? JSON.parse(user) : null;
            } catch (error) {
                console.error("USER PARSE ERROR:", error);
                return null;
            }
        })(),

        token: localStorage.getItem("token") || null,

        loading: false,

        error: ""

    }),

    // =====================================================
    // GETTERS
    // =====================================================

    getters: {

        isAuthenticated: (state) => {
            return !!state.token && !!state.user;
        },

        role: (state) => {

            const role = state.user?.role;

            if (!role) return null;

            return typeof role === "object"
                ? role.name
                : role;
        },

        isAdmin() {
            return (
                this.role &&
                this.role.toLowerCase() === "admin"
            );
        },

        isCashier() {
            return (
                this.role &&
                this.role.toLowerCase() === "cashier"
            );
        }

    },

    // =====================================================
    // ACTIONS
    // =====================================================

    actions: {

        // =================================================
        // CLEAR ERROR
        // =================================================

        clearError() {
            this.error = "";
        },

        // =================================================
        // LOGIN
        // =================================================

        async login(credentials) {

            this.loading = true;
            this.error = "";

            try {

                const response = await api.post(
                    "/auth/login",
                    credentials
                );

                const data = response.data?.data;

                const token = data?.token;
                const user = data?.user;

                if (!token) {
                    throw new Error(
                        "Login token was not returned."
                    );
                }

                if (!user) {
                    throw new Error(
                        "User information was not returned."
                    );
                }

                this.token = token;
                this.user = user;

                localStorage.setItem(
                    "token",
                    token
                );

                localStorage.setItem(
                    "user",
                    JSON.stringify(user)
                );

                api.defaults.headers.common.Authorization =
                    `Bearer ${token}`;

                console.log("LOGIN SUCCESS");
                console.log("USER:", user);
                console.log("ROLE:", this.role);

                return response.data;

            } catch (error) {

                console.error(
                    "LOGIN ERROR:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    error.message ||
                    "Login failed.";

                throw error;

            } finally {

                this.loading = false;

            }

        },

        // =================================================
        // REGISTER
        // =================================================

        async register(formData) {

            this.loading = true;
            this.error = "";

            try {

                const response = await api.post(
                    "/auth/register",
                    {
                        name: formData.name,
                        email: formData.email,
                        password: formData.password,
                        password_confirmation:
                            formData.password_confirmation
                    }
                );

                if (
                    response.data?.status !== true
                ) {
                    throw new Error(
                        response.data?.message ||
                        "Registration failed."
                    );
                }

                return response.data;

            } catch (error) {

                if (
                    error.response?.data?.errors
                ) {

                    const errors =
                        error.response.data.errors;

                    const firstError =
                        Object.values(errors)[0];

                    this.error =
                        Array.isArray(firstError)
                            ? firstError[0]
                            : firstError;

                } else {

                    this.error =
                        error.response?.data?.message ||
                        error.message ||
                        "Registration failed.";

                }

                throw error;

            } finally {

                this.loading = false;

            }

        },

        // =================================================
        // LOGOUT
        // =================================================

        async logout() {

            try {

                if (this.token) {
                    await api.post("/auth/logout");
                }

            } catch (error) {

                console.error(
                    "LOGOUT ERROR:",
                    error.response?.data || error
                );

            } finally {

                this.clearAuth();

            }

        },

        // =================================================
        // CLEAR AUTH
        // =================================================

        clearAuth() {

            this.user = null;
            this.token = null;
            this.error = "";

            localStorage.removeItem("token");
            localStorage.removeItem("user");

            delete api.defaults.headers.common.Authorization;

        },

        // =================================================
        // RESTORE AUTH
        // =================================================

        restoreAuth() {

            const token =
                localStorage.getItem("token");

            const user =
                localStorage.getItem("user");

            if (!token || !user) {
                return;
            }

            try {

                this.token = token;
                this.user = JSON.parse(user);

                api.defaults.headers.common.Authorization =
                    `Bearer ${token}`;

            } catch (error) {

                console.error(
                    "RESTORE AUTH ERROR:",
                    error
                );

                this.clearAuth();

            }

        },

        // =================================================
        // FETCH USER
        // =================================================

        async fetchUser() {

            if (!this.token) {
                return null;
            }

            try {

                const response =
                    await api.get("/user");

                this.user =
                    response.data?.data ||
                    response.data;

                localStorage.setItem(
                    "user",
                    JSON.stringify(this.user)
                );

                console.log(
                    "FETCH USER SUCCESS:",
                    this.user
                );

                return this.user;

            } catch (error) {

                console.error(
                    "FETCH USER ERROR:",
                    error.response?.data || error
                );

                this.clearAuth();

                throw error;

            }

        }

    }

});