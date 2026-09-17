import api from "./axios"

const SupplierService = {
    //get all
    async fetchSuppliers(){
        const respone = await api.get("/suppliers");
        return respone.data.data;
    },
    //get one
    async getSupplier(id){
        const respone = await api.get(`/suppliers/${id}`);
        return respone.data.data;
    } ,
    //cerate 
    async createSupplier(payload){
        const respone = await api.post("/suppliers", payload);
        return respone.data.data;
    },
    //update
    async updateSupplier(id, payload){
        const respone = await api.put(`/suppliers/${id}`, payload);
        return respone.data.data;
    },
    //delete 
    async deleteSupplier(id){
        const respone = await api.delete(`/suppliers/${id}`);
        return respone.data.data;
    }
};

export default SupplierService;
