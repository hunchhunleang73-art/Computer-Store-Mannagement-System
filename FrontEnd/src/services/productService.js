import api from "./axios";

const ProductService ={
    //get all
    async fetchProducts(){
        const response = await api.get("/products");
        return response.data.data;
    },
    //get one 
    async getProduct(id){
        const response = await api.get(`/products/${id}`);
        return response.data.data;
    },
    //create 
    async createproduct(payload){
        const response = await api.post("/products", payload);
        return response.data.data;
    },
    // update 
    async updateProduct(id, payload){
        const response = await api.post(`/products/${id}`, payload);
        return response.data.data;
    },
    // delete
    async deleteProduct(id){
        const response = await api.delete(`/products/${id}`);
        return response.data.data;
    }
};
export default ProductService;