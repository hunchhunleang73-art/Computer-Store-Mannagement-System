import CustomerTypeService from "@/services/CustomerTypeService";
import { defineStore } from "pinia";

export const useCustomerTypeStore = defineStore('customerType', {
    state:()=>({
        customerTypes: [],
        customerType : null,
        loading : false,
        error : null,
    }),
    actions:{
        //get all
        async fetchCustomerType(){
            this.loading= true;
            this.error =null;
            try{
                const respone = await CustomerTypeService.fetchCustomerType();
                this.customerTypes = respone || [];

            }catch(error){
                this.error = error.respone?.data?.message;
            }finally{
                this.loading= false
            }
        },
        //get one 
        async getCustomerType(id){
            this.loading= true;
            this.error= null;
            this.customerType= null;
            try{
                const respone = await CustomerTypeService.getCustomeType(id);
                this.customerType= respone;
                return respone;
            }catch(error){
                this.error= error.respone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //create 
        async createCustomerType(payload){
            this.loading= true;
            this.error= null;
            try{
                const respone = await CustomerTypeService.createCustomerType(payload)
                //save
                this.customerType = respone;
                //add the frist array
                this.customerType = unshift(respone);
                return respone;

            }catch(error){
                this.error= error.respone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //update
        async updateCustomerType(id, payload){
            this.loading = true;
            this.error= null;
            try{
                const respone = await CustomerTypeService.updateCustomerType(id,payload);
                //save when update already
                this.customerTypes =respone;
                //find index
                const index = this.customerTypes.findIndex(
                    item => item.id == id
                );
                //check
                if(index !== -1){
                    this.customerTypes[index] = respone;
                }
                return respone;
            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //delete
        async deleteCustomerType(id){
            this.loading= true;
            this.error=null;
            try{
                await CustomerTypeService.deleteCustomerType(id);
                //search id 
                this.customerTypes = this.customerTypes.filter(
                    item => item.id !== id
                );
                //clear
                if(this.customerType && this.customerType.id == id){
                    this.customerType = null;
                }
                return true;
            }catch(error){
                this.error= error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        }
    }
});