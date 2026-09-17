import api from "./axios";

const brandService = {

    // =====================================================
    // GET ALL BRANDS
    // =====================================================

    async getBrands() {

        const response =
            await api.get("/brands");

        return response.data.data;

    },


    // =====================================================
    // GET ONE BRAND
    // =====================================================

    async getBrand(id) {

        const response =
            await api.get(`/brands/${id}`);

        return response.data.data;

    },


    // =====================================================
    // CREATE BRAND
    // =====================================================

    async createBrand(data) {

        const response =
            await api.post("/brands", data);

        return response.data.data;

    },


    // =====================================================
    // UPDATE BRAND
    // =====================================================

    async updateBrand(id, data) {

        const response =
            await api.put(
                `/brands/${id}`,
                data
            );

        return response.data.data;

    },


    // =====================================================
    // DELETE BRAND
    // =====================================================

    async deleteBrand(id) {

        const response =
            await api.delete(
                `/brands/${id}`
            );

        return response.data;

    },

};

export default brandService;