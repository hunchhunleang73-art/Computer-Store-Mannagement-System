import SupplierService from "@/services/supplierService";
import { defineStore } from "pinia";

export const useSupplierStore = defineStore('suppliers', {
    state: ()=>({
        suppliers : [],
        supplier : null,
        loading : false,
        error : null,
    }),
    actions:{
        //get all
        async  fetchSuppliers(){
            this.loading= true;
            this.error = null;
            try{
                const respone = await SupplierService.fetchSuppliers();
                this.suppliers= respone || [];
                return respone;
            }catch(error){
                this.error= error.resone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //get one
        async getsupplier(id){
            this.loading=true;
            this.error =null;
            try{
                const respone = await SupplierService.getSupplier(id);
                this.supplier = respone;
                return respone;
            }catch(error){
                this.error = error.resone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //create
        async createsupplier(payload){
            this.loading= true;
            this.error =null;
            try{
                const respone = await SupplierService.createSupplier(payload);
                //save
                this.supplier = respone;
                //add the first array
                this.supplier.unshift(respone);
                return respone;
            }catch(error){
                this.error = error.resone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //update 
        async updateSupplier(id, payload){
            this.loading = true;
            this.error= null;
            try{
                const respone = await SupplierService.updateSupplier(id, payload);
                //findIndex
                const index = this.suppliers.findIndex(
                    item => item.id == id
                );
                //check
                if(index !==-1){
                    this.suppliers[index]=respone;
                }
                //save after update
                this.supplier = respone;
                return true;
            }catch(error){
                this.error = error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        async deleteSupplier(id){
            this.loading =true;
            this.error = null;
            try{
                await SupplierService.deleteSupplier(id);
                //search id
                this.suppliers =
                    this.suppliers.filter(
                        item => item.id != id
                    );

                if (
                    this.supplier &&
                    this.supplier.id == id
                ) {
                    this.supplier = null;
                }
                return true;
            }catch(error){
                this.error = error.respone?.data?.message;
            }finally{
                this.loading= false;
            }
        }
    }
});