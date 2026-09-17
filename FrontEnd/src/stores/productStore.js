import ProductService from "@/services/productService";
import { defineStore } from "pinia";

export const useProductStore = defineStore('products', {
    state:()=>({
        products :[],
        product:null,
        loading:false,
        error : null,
    }),
    actions:{
        //get all
        async fetchProducts(){
            this.loading =true;
            this.error= null;
            try{
                const response = await ProductService.fetchProducts();
                this.products= response || [];
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading =false;
            }
        },
        //get one 
        async getProduct(id){
            this.loading =true;
            this.error =null;
            try{
                const response = await ProductService.getProduct(id);
                this.product =response;
                return response;

            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading = false;
            }
        },
        // create
        async createProduct(payload){
            this.loading =true;
            this.error = null;
            try{
                const response = await ProductService.createproduct(payload);
                //save 
                this.product =response;
                //
                this.products.unshift(response);
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading =false;
            }
        },
        //update
        async updateProduct(id, payload){
            this.loading =true;
            this.error =null;
            try{
                const response  = await ProductService.updateProduct(id,payload);
                //find index
                const index = this.products.findIndex(
                    item => item.id ==id
                );
                // /check
                if(index !==-1){
                    this.products[index] =response;
                }
                 this.product = response;

                return response;
            }catch(error){
                this.error =error.response?.data?.message;
                throw error;
            }finally{
                this.loading = false;
            }
        },
        //delete
        async deleteProduct(id){
            this.loading = true;
            this.error =null;
            try{
                await ProductService.deleteProduct(id);
                //find id
                this.products = this.products.filter(
                    item=>item.id != id
                );
                //clear
                if(this.product && this.product.id ==id){
                    this.product = null;
                }
                return true;
            }catch(error){
                this.error = error.response?.data?.message;
                throw error;
            }finally{
                this.loading = false;
            }
        }
    }
});