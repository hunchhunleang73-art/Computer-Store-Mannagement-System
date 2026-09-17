import PurchaseService from "@/services/purchaseService";
import { defineStore } from "pinia";

export const usePurchaseStore = defineStore('purchases', {
    state:()=>({
        purchases:[],
        purchase:null,
        loading: false,
        error: null,
    }),
    actions:{
        //get all
        async fetchPurchases(){
            this.loading= true;
            this.error =null;
            try{
                const response = await PurchaseService.fetchPurchases();
                this.purchases = response || [];
                return response;
            }catch(error){
                this.error= error.response?.data?.message;
                throw error;
            }finally{
                this.loading =false;
            }
        },
        //get one 
        async getPurchase(id){
            this.loading = true;
            this.error= null;
            try{
                const response = await PurchaseService.getPurchase(id);
                this.purchase = response;
                return response; 
            }catch(error){
                this.error = error.response?.data?.message;
                throw error;
            }finally{
                this.loading =false;
            }
        },
        //create 
        async createPurchase(payload){
            this.loading = true;
            this.error = null;
            try{
                const response = await PurchaseService.createPurchase(payload);
                //save
                this.purchase =response;
                this.purchases.unshift(response);
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading = false;
            }
        },
        // update
        async updatePurchase(id, payload){
            this.loading = true;
            this.error = null;
            try{
                const response = await PurchaseService.updatePurchase(id, payload);
                //find Index
                const index = this.purchases.findIndex(
                    item => item.id == id
                );
                //check
                if(index !==-1){
                    this.purchases[index] = response;
                }
                //keep the single-purchase view (e.g. PurchaseDetail) in sync too
                if(this.purchase && this.purchase.id == id){
                    this.purchase = response;
                }
                return response;
            }catch(error){
                this.error = error.response?.data?.message;
                throw error;
            }finally{
                this.loading =false;
            }
        },
        //delete
        async deletePurchase(id){
            this.loading= true;
            this.error =null;
            try{
                await PurchaseService.deletePurchase(id);
                //find id
                this.purchases = this.purchases.filter(
                    item =>item.id != id
                );
                //clear
                if(this.purchase && this.purchase.id == id){
                    this.purchase = null;
                }
                return true;
            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading = false;
            }
        }
    }
});