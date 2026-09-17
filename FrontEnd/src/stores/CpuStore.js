import Cpuservice from "@/services/CpuService";
import { defineStore } from "pinia";

export const useCpuStore = defineStore('cpu', {
    state:()=>({
        cpus :[],
        cpu :null,
        loading :false,
        error: null
    }),
    actions:{
        //get all
        async fetchCpus(){
            this.loading =true;
            this.error =null;
            try{
                const respone = await Cpuservice.fetchCpus();
                this.cpus = respone || [];
                return respone;
            }catch(error){
                this.error = error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        //get one
        async getCpu(id){
            this.loading= true;
            this.error = null;
            try{
                const respone = await Cpuservice.getCpu(id);
                this.cpu =respone;
                return respone;
            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        //create
        async createCpu(payload){
            this.loading =true;
            this.error =null;
            try{
                const respone = await Cpuservice.createCpu(payload);
                this.cpu = respone;
                this.cpus.unshift(respone);
                return respone;
            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //update 
        async updateCpu(id,payload){
            this.loading =true;
            this.error =null;
            try{
                const respone = await Cpuservice.updateCpu(id, payload);
                //findIndex
                const index = this.cpus.findIndex(
                    item => item.id ==id
                );
                //check
                if(index !== -1){
                    this.cpus[index] =respone;
                }
                //save update
                this.cpu = respone;
                return respone;

            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //delete
        async deleteCpu(id){
            this.loading =true;
            this.error =null;
            try{
                await Cpuservice.deleteCpu(id);

                //search id
                this.cpus = this.cpus.filter(
                    item=> item.id !=id
                );
                //clear
                if(this.cpu && this.cpu.id == id){
                    this.cpu =null;
                }
                return true;

            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading =false;
            }
        }
    }
});