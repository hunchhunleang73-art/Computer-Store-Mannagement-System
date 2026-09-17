import CategoryService from "@/services/categoryService";
import { defineStore } from "pinia";

export const useCategoryStore = defineStore("category", {

    state: () => ({
        categories: [],
        category: null,
        loading: false,
        error: null,
    }),

    actions: {

        // =====================================================
        // GET ALL CATEGORIES
        // =====================================================

        async fetchCategories() {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await CategoryService.fetchCategories();

                this.categories = response || [];

                return this.categories;

            } catch (error) {

                console.error(
                    "Fetch Categories Error:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to fetch categories.";

                throw error;

            } finally {

                this.loading = false;

            }
        },


        // =====================================================
        // GET ONE CATEGORY
        // =====================================================

        async getCategory(id) {

            this.loading = true;
            this.error = null;
            this.category = null;

            try {

                const response =
                    await CategoryService.getCategory(id);

                this.category = response;

                return response;

            } catch (error) {

                console.error(
                    "Get Category Error:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to fetch category.";

                throw error;

            } finally {

                this.loading = false;

            }
        },


        // =====================================================
        // CREATE CATEGORY
        // =====================================================

        async createCategory(payload) {

            this.loading = true;
            this.error = null;

            try {

                console.log(
                    "Creating category payload:",
                    payload
                );

                const response =
                    await CategoryService.createCategory(
                        payload
                    );

                console.log(
                    "Created category:",
                    response
                );

                this.category = response;

                this.categories.unshift(response);

                return response;

            } catch (error) {

                console.error(
                    "Create Category Error:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to create category.";

                // IMPORTANT
                // Send error back to CategoryCreate.vue
                throw error;

            } finally {

                this.loading = false;

            }
        },


        // =====================================================
        // UPDATE CATEGORY
        // =====================================================

        async updateCategory(id, payload) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await CategoryService.updateCategory(
                        id,
                        payload
                    );

                this.category = response;

                const index =
                    this.categories.findIndex(
                        item => item.id == id
                    );

                if (index !== -1) {
                    this.categories[index] = response;
                }

                return response;

            } catch (error) {

                console.error(
                    "Update Category Error:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to update category.";

                throw error;

            } finally {

                this.loading = false;

            }
        },


        // =====================================================
        // DELETE CATEGORY
        // =====================================================

        async deleteCategory(id) {

            this.loading = true;
            this.error = null;

            try {

                await CategoryService.deleteCategory(id);

                this.categories =
                    this.categories.filter(
                        item => item.id != id
                    );

                if (
                    this.category &&
                    this.category.id == id
                ) {
                    this.category = null;
                }

                return true;

            } catch (error) {

                console.error(
                    "Delete Category Error:",
                    error.response?.data || error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to delete category.";

                throw error;

            } finally {

                this.loading = false;

            }
        }

    }

});