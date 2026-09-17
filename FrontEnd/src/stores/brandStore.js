import brandService from "@/services/brandService";
import { defineStore } from "pinia";

export const useBrandStore = defineStore("brand", {

    state: () => ({

        brands: [],

        brand: null,

        loading: false,

        error: null,

    }),


    actions: {

        // =====================================================
        // GET ALL
        // =====================================================

        async fetchBrands() {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await brandService.getBrands();

                this.brands = response || [];

            } catch (error) {

                console.error(
                    "Fetch Brands Error:",
                    error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to fetch Brands";

            } finally {

                this.loading = false;

            }

        },


        // =====================================================
        // GET ONE
        // =====================================================

        async getBrand(id) {

            this.loading = true;
            this.error = null;
            this.brand = null;

            try {

                const response =
                    await brandService.getBrand(id);

                this.brand = response;

                return response;

            } catch (error) {

                console.error(
                    "Get Brand Error:",
                    error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to load brand";

                throw error;

            } finally {

                this.loading = false;

            }

        },


        // =====================================================
        // CREATE
        // =====================================================

        async createBrand(data) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await brandService.createBrand(data);

                this.brands.unshift(response);

                return response;

            } catch (error) {

                console.error(
                    "Create Brand Error:",
                    error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to create brand";

                throw error;

            } finally {

                this.loading = false;

            }

        },


        // =====================================================
        // UPDATE
        // =====================================================

        async updateBrand(id, data) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await brandService.updateBrand(
                        id,
                        data
                    );


                // Update current brand

                this.brand = response;


                // Update brand inside list

                const index =
                    this.brands.findIndex(
                        brand => brand.id == id
                    );


                if (index !== -1) {

                    this.brands[index] = response;

                }


                return response;

            } catch (error) {

                console.error(
                    "Update Brand Error:",
                    error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to update brand";

                throw error;

            } finally {

                this.loading = false;

            }

        },


        // =====================================================
        // DELETE
        // =====================================================

        async deleteBrand(id) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await brandService.deleteBrand(id);


                // Remove from brand list

                this.brands =
                    this.brands.filter(
                        brand => brand.id != id
                    );


                // Clear current brand

                if (
                    this.brand &&
                    this.brand.id == id
                ) {

                    this.brand = null;

                }


                return response;

            } catch (error) {

                console.error(
                    "Delete Brand Error:",
                    error
                );

                this.error =
                    error.response?.data?.message ||
                    "Failed to delete brand";

                throw error;

            } finally {

                this.loading = false;

            }

        },

    },

});