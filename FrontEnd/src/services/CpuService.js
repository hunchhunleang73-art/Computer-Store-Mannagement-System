import api from "./axios"

const Cpuservice = {
    //getAll
    async fetchCpus(){
        const respone = await api.get("/cpus");
        return respone.data.data;
    },
    //get one 
    async getCpu(id){
        const respone = await api.get(`/cpus/${id}`);
        return respone.data.data;
    },
    //create
    async createCpu(payload){
        const respone = await api.post("/cpus", payload);
        return respone.data.data;
    },
    //update 
    async updateCpu(id , payload){
        const respone = await api.put(`/cpus/${id}`, payload);
        return respone.data.data;
    },
    //delete
    async deleteCpu(id){
        const respone = await api.delete(`/cpus/${id}`);
        return respone.data.data;
    }
};

export default Cpuservice;