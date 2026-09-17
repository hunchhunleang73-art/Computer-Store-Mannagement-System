import { defineStore } from "pinia";
import api from "@/services/axios";

export const useUserStore = defineStore("user", {

    state: () => ({
        users: [],
        loading: false,
        error: null,
    }),

    actions: {

        clearError() {
            this.error = null;
        },

        async fetchUsers() {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await api.get("/users");

                this.users =
                    response.data.data || [];

                return response.data;

            } catch (error) {

                this.error =
                    error.response?.data?.message ||
                    "Failed to fetch users.";

                throw error;

            } finally {

                this.loading = false;

            }

        },

        async getUser(id) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await api.get(`/users/${id}`);

                return response.data.data;

            } catch (error) {

                this.error =
                    error.response?.data?.message ||
                    "Failed to fetch user.";

                throw error;

            } finally {

                this.loading = false;

            }

        },

        async createUser(userData) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await api.post(
                        "/users",
                        userData
                    );

                return response.data;

            } catch (error) {

                this.error =
                    error.response?.data?.message ||
                    "Failed to create user.";

                throw error;

            } finally {

                this.loading = false;

            }

        },

        async updateUser(id, userData) {

            this.loading = true;
            this.error = null;

            try {

                let response;

                if (
                    userData instanceof FormData
                ) {

                    if (
                        !userData.has("_method")
                    ) {

                        userData.append(
                            "_method",
                            "PUT"
                        );

                    }

                    response =
                        await api.post(
                            `/users/${id}`,
                            userData
                        );

                } else {

                    response =
                        await api.put(
                            `/users/${id}`,
                            userData
                        );

                }

                return response.data;

            } catch (error) {

                this.error =
                    error.response?.data?.message ||
                    "Failed to update user.";

                throw error;

            } finally {

                this.loading = false;

            }

        },

        async deleteUser(id) {

            this.loading = true;
            this.error = null;

            try {

                await api.delete(`/users/${id}`);

                // Remove deleted user immediately from Pinia state
                this.users = this.users.filter(
                    user => user.id !== id
                );

                return true;

            } catch (error) {

                this.error =
                    error.response?.data?.message ||
                    "Failed to delete user.";

                throw error;

            } finally {

                this.loading = false;

            }
        },

            },

});