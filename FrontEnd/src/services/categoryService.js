import api from "./axios"

const CategoryService = {
    async fetchCategories(){
        const respone =  await api.get("/categories");
        return respone.data.data;
    },
    async getCategory(id){
        const respone = await api.get(`/categories/${id}`);

        return respone.data.data;
    },
    async createCategory(payload){
        const respone= await api.post("/categories", payload);
        return respone.data.data;
    },
    async updateCategory(id, payload){
        const respone = await api.put(`/categories/${id}`, payload);
        return respone.data.data;
    },
    async deleteCategory(id){
        const respone = await api.delete(`/categories/${id}`);
        return respone.data.data;
    }

};
export default CategoryService;