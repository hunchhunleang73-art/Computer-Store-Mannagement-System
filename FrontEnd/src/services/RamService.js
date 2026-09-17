import api from "./axios"
import Cpuservice from "./CpuService";

const RamService ={
    //get all
    async fetchRams(){
        const respone  = await api.get("/rams");
        return respone.data.data;
    },
    //get one
    async getRam(id){
        const respone = await api.get(`/rams/${id}`);
        return respone.data.data;
    },
    //create 
    async createRam(payload){
        const respone = await api.post("/rams", payload);
        return respone.data.data;
    },
    //update
    async updateRam(id, payload){
        const respone = await api.put(`/rams/${id}`, payload);
        return respone.data.data;
    },
    //delete
    async deleteRam(id){
        const respone = await api.delete(`/rams/${id}`);
        return respone.data.data;
    },
};

export default RamService;