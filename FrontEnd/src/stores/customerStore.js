import CustomerService from "@/services/customerService";
import { defineStore } from "pinia";

export const useCustomerStore = defineStore('customers',{
    state:()=>({
        customers :[],
        customer : null,
        loading : false,
        error: null
    }),
    actions:{
        //get All
        async fetchCustomers(){
            this.loading= true;
            this.error = null;
            try{
                const respone = await CustomerService.fetchCustomers();
                this.customers = respone || [];
                return respone;
            }catch(error){
                this.error= error.respone?.data?.message;
            }finally{
                this.loading= false;
            }
        },
        //get one 
        async getCustomeer(id){
            this.loading= true;
            this.error =null;
            try{
                const respone = await CustomerService.getCustomer(id);
                this.customer = respone;
                return respone;

            }catch(error){
                this.error = error.respone?.data?.message;
            }finally{
                this.loading =false;
            }
        },
        //create 
        async createCustomer(payload){
            this.loading =true;
            this.error = null;
            try{
                const respone = await CustomerService.createCustomer(payload);
                this.customer = respone;
                this.customers.unshift(respone);
                return respone;

            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        //update
        async updateCustomer(id, payload){
            this.loading =true;
            this.error= null;
            try{
                const respone = await CustomerService.updateCustomer(id, payload);
                //findIdex
                const index = this.customers.findIndex(
                    item => item.id = id
                );
                //check
                if(index !==-1){
                    this.customers[index] = respone;
                }
                return respone;

            }catch(error){
                this.error =error.respone?.data?.message;
            }finally{
                this.loading = false;
            }
        },
        //delete
        async deleteCustomer(id){
            this.loading =true;
            this.error =null;
            try{
                await CustomerService.deleteCustomer(id);
                //finad id
                this.customers= this.customers.filter(
                    item => item.id !=id
                );
                //clear 
                if(this.customer && this.customer.id ==id){
                    this.customer= null;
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