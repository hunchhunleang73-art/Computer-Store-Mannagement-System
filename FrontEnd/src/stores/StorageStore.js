import StorageService from "@/services/StorageService";
import { defineStore } from "pinia";

export const useStorageStore =defineStore('storage',{
    state:()=>({
        storages:[],
        storage: null,
        loading :false,
        error : null,
    }),
    actions:{
        //get all
        async fetchStorages(){
            this.loading =true;
            this.error =null;
            try{
                const response = await StorageService.fetchStorages();
                this.storages =response || [];
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        // get one
        async getStorage(id){
            this.loading =true;
            this.error =null;
            try{
                const response = await StorageService.getStorage(id);
                this.storage =response;
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        //create 
        async createStorage(payload){
            this.loading =true;
            this.error =null;
            try{
                const response = await StorageService.createStorage(payload);
                //save 
                this.storage = response;
                this.storages.unshift(response);
                return response;

            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //update
        async updateStorage(id,payload){
            this.loading =true;
            this.error =null;
            try{
                const response = await StorageService.updateStorage(id, payload);
                //find index
                const index = this.storages.findIndex(
                    item =>item.id == id
                );
                //check
                if(index !== -1){
                    this.storages[index] =response;
                }
                return true;

            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        // delete
        async deleteStorage(id){
            this.loading =true;
            this.error= null;
            try{
                await StorageService.deleteStorage(id);
                //find id 
                this.storages = this.storages.filter(
                    item =>item.id != id
                );
                //clear
                if(this.storage && this.storage.id ==id){
                    this.storage = null;
                }
                return true;
            }catch(error){
                this.error = error.response?.data?.message;
            }finally{
                this.loading = false;
            }
        }
    }
});