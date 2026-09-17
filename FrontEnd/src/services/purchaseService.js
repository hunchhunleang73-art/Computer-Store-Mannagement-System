import api from "./axios";

const PurchaseService = {
    //get all
    async fetchPurchases(){
        const response = await api.get("/purchases");
        return response.data.data;
    },
    //get one 
    async getPurchase(id){
        const response =await api.get(`/purchases/${id}`);
        return response.data.data;
    },
    // create
    async createPurchase(payload){
        const response = await api.post("/purchases", payload);
        return response.data.data;
    },
    //update
    async updatePurchase(id, payload){
        const response = await api.put(`/purchases/${id}`, payload);
        return response.data.data;
    },
    //delete
    async deletePurchase(id){
        const response = await api.delete(`/purchases/${id}`);
        return response.data.data;
    }
};
export default PurchaseService;