import api from "./axios";
//get All users
const getUsers = ()=>{
    return api.get("/users");
};

export default {
    getUsers,
};