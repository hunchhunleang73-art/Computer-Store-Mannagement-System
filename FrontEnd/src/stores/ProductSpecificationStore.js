import ProductSpecificationService from "@/services/ProductSpecificationService";
import { defineStore } from "pinia";

export const useProductSpecificationStore =defineStore('productspecification',{
    state:()=>({
        productSpecifications:[],
        productSpecification: null,
        laoding: false,
        error : null,
    }),
    actions:{
        //get all
        async fetchProductSpecifications(){
            this.laoding = true;
            this.error =null;
            try{
                const response = await ProductSpecificationService.fetchProductSpeccifications();
                this.productSpecifications = response ||[];
                return response;
            }catch(error){
                this.error = error.response?.data?.message;
            }finally{
                this.laoding =false;
            }
        },
        // get one
        async getProductSpecification(id){
            this.laoding = true;
            this.error = null;
            try{
                const response = await ProductSpecificationService.getProductSpecification(id);
                this.productSpecification =response;
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.laoding =false;
            }
        },
        // create 
        async createProductSpecification(payload){
            this.laoding =true;
            this.error =null;
            try{
                const response = await ProductSpecificationService.createproductSpecification(payload);
                this.productSpecification =response;
                this.productSpecifications.unshift(response);
                return response;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.laoding =false;
            }
        },
        // update
        async updateProductSpecification(id,payload){
            this.laoding =true;
            this.error =null;
            try{
                const response = await ProductSpecificationService.updateProductSpecification(id, payload);
                //find index
                const index = this.productSpecifications.findIndex(
                    item =>item.id == id
                );
                //check
                if(index !==-1){
                    this.productSpecifications[index] =response;
                }
                return true;
            }catch(error){
                this.error =error.response?.data?.message;
            }finally{
                this.laoding =false;
            }
        },
        // delete
        async deleteProductSpecification(id){
            this.laoding =true;
            this.error =null;
            try{
                await ProductSpecificationService.deleteProductSpecification(id);
                //find id 
                this.productSpecifications = this.productSpecifications.filter(
                    item=>item.id != id
                );
                //clear
                if(this.productSpecification && this.productSpecification.id == id){
                    this.productSpecification = null;
                }
                return true;
            }catch(error){
                this.error = error.response?.data?.message;
            }finally{
                this.laoding = false;
            }
        }
    }
});