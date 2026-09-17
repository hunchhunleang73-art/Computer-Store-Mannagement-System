import api from "./axios"

const CustomerTypeService ={
    //get all
    async fetchCustomerType(){
        const respone = await api.get("/customer-types");
        return respone.data.data;
    },
    //get one 
    async getCustomeType(id){
        const respone = await api.get(`/customer-types/${id}`);
        return respone.data.data;
    },
    //create 
    async createCustomerType(payload){
        const respone = await api.post("/customer-types", payload);
        return respone.data.data;
    },
    // update
    async updateCustomerType(id, payload){
        const respone = await api.put(`/customer-types/${id}`, payload);
        return respone.data.data;
    },
    //delete 
    async deleteCustomerType(id){
        const respone = await api.delete(`/customer-types/${id}`);
        return respone.data.data;
    }
};
export default CustomerTypeService;