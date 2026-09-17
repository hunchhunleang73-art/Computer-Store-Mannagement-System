import RamService from "@/services/RamService";
import { defineStore } from "pinia";

export const useRamStore =defineStore('ram', {
    state:()=>({
        rams:[],
        ram:null,
        loading : false,
        error: null,
    }), 
    actions:{
        //get all
        async fetchRams(){
            this.loading= true;
            this.error= null;
            try{
                const response = await RamService.fetchRams();
                this.rams = response || [];
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //get one 
        async getRam(id){
            this.loading =true;
            this.error= null;
            try{
                const response = await RamService.getRam(id);
                this.ram =response;
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //create
        async createRam(payload){
            this.loading =true;
            this.error =null;
            try{
                const response = await RamService.createRam(payload);
                //save
                this.ram =response;
                //
                this.rams.unshift(response);
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        // update 
        async updateRam(id, payload){
            this.loading =true;
            this.error =null;
            try{
                const response = await RamService.updateRam(id, payload);
                //findIndex
                const index = this.rams.findIndex(
                    item =>item.id == id
                );
                //check
                if(index !==-1){
                    this.rams[index]= response;
                }
                //save update
                this.ram =response;
                return true;
            }catch(error){
                this.error = error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //delete
        async deleteRam(id){
            this.loading =true;
            this.error =null;
            try{
                await RamService.deleteRam(id);
                //search id
                this.rams =this.rams.filter(
                    item => item.id != id
                );
                //clear
                if(this.ram && this.ram.id ==id){
                    this.ram = null;
                }
                return true;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        }
    },
});