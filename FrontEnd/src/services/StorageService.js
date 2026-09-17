import api from "./axios";

const StorageService ={
    //get all
    async fetchStorages(){
        const response = await api.get("/storages");
        return response.data.data;
    },
    //get one 
    async getStorage(id){
        const response = await api.get(`/storages/${id}`);
        return response.data.data;
    },
    //create 
    async createStorage(payload){
        const response = await api.post("/storages",payload);
        return response.data.data;
    },
    //update
    async updateStorage(id, payload){
        const response = await api.put(`/storages/${id}`,payload);
        return response.data.data;
    },
    //delete
    async deleteStorage(id){
        const response = await api.delete(`/storages/${id}`);
        return response.data.data;
    }
};

export default StorageService;