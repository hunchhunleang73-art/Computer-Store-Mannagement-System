import api from "./axios";

const ProductSpecificationService = {
    //get app
    async fetchProductSpeccifications(){
        const response = await api.get("/product-specifications");
        return response.data.data;
    },
    //get one 
    async getProductSpecification(id){
        const response = await api.get(`/product-specifications/${id}`);
        return response.data.data;
    },
    // create 
    async createproductSpecification(payloaad){
        const response  = await api.post("/product-specifications",payloaad);
        return response.data.data;
    },
    //update
    async updateProductSpecification(id, payload){
        const response = await api.put(`/product-specifications/${id}`, payload);
        return response.data.data;
    },
    //delete 
    async deleteProductSpecification(id){
        const response = await api.delete(`/product-specifications/${id}`);
        return response.data.data;
    }
};

export default ProductSpecificationService;