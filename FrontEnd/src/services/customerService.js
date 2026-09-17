import api from "./axios";

const CustomerService ={
    //get all
    async fetchCustomers(){
        const respone = await api.get("/customers");
        return respone.data.data;
    },
    //get one
    async getCustomer(id){
        const respone = await api.get(`/customers/${id}`);
        return respone.data.data;
    },
    //create 
    async createCustomer(payload){
        const respone = await api.post("/customers", payload);
        return respone.data.data;
    },
    //update
    async updateCustomer(id, payload){
        const respone = await api.put(`/customers/${id}`, payload);
        return respone.data.data;
    },
    //delete
    async deleteCustomer(id){
        const respone = await api.delete(`/customers/${id}`);
        return respone.data.data;
    }
};
export default CustomerService;