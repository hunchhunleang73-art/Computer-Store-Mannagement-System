import api from "./axios";

const InvoiceService ={
    //get all
    async fetchInvoices(){
        const response  =await api.get("/invoices");
        return response.data.data;
    },
    //get one 
    async getInvoice(id){
        const response = await api.get(`/invoices/${id}`);
        return response.data.data;
    },
    async createInvoice(payload){
        const response = await api.post("/invoices", payload);
        return response.data.data;
    },
    async getPaymentStatus(id) {

        const response =
            await api.get(
                `/invoices/${id}/payment-status`
            );

        return response.data.data;
    },

    async updateInvoice(id, payload){
        const response = await api.put(`/invoices/${id}`, payload);
        return response.data.data;
    },
    async deleteInvoice(id){
        const response = await api.delete(`/invoices/${id}`);
        return response.data.data;
    }
};
export default InvoiceService;