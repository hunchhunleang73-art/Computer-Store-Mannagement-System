import {
    createRouter,
    createWebHistory
} from "vue-router";

import {
    useAuthStore
} from "@/stores/authStore";


// =====================================================
// DASHBOARDS
// =====================================================

// =====================================================
// AUTH
// =====================================================

import LoginView
    from "@/views/auth/LoginView.vue";

import RegisterView
    from "@/views/auth/RegisterView.vue";


// =====================================================
// USERS
// =====================================================


import CashierDashboard from "@/views/Cashire/dashboard/CashierDashboard.vue";
import AdminDashbord from "@/views/Admin/dashboard/AdminDashbord.vue";
import UserviewDetail from "@/views/Admin/users/UserviewDetail.vue";
import UserList from "@/views/Admin/users/UserList.vue";
import UserCreate from "@/views/Admin/users/UserCreate.vue";
import UserEdit from "@/views/Admin/users/UserEdit.vue";
import BrandList from "@/views/Admin/brands/BrandList.vue";
import BrandDetail from "@/views/Admin/brands/BrandDetail.vue";
import BrandCreate from "@/views/Admin/brands/BrandCreate.vue";
import BrandEdit from "@/views/Admin/brands/BrandEdit.vue";
import CategoryList from "@/views/Admin/categories/CategoryList.vue";
import CategoryDetail from "@/views/Admin/categories/CategoryDetail.vue";
import CategoryCreate from "@/views/Admin/categories/CategoryCreate.vue";
import CategoryEdit from "@/views/Admin/categories/CategoryEdit.vue";
import CustomerTypeList from "@/views/Admin/customerTypes/customerTypeList.vue";
import CustomerTypeDetail from "@/views/Admin/customerTypes/customerTypeDetail.vue";
import CustomerTypeCreate from "@/views/Admin/customerTypes/customerTypeCreate.vue";
import CustomerTypeEdit from "@/views/Admin/customerTypes/customerTypeEdit.vue";
import SupplierList from "@/views/Admin/suppliers/SupplierList.vue";
import SupplierDetail from "@/views/Admin/suppliers/SupplierDetail.vue";
import SupplierCreate from "@/views/Admin/suppliers/SupplierCreate.vue";
import SupplierEdit from "@/views/Admin/suppliers/SupplierEdit.vue";
import AdminCustomerList from "@/views/Admin/customers/CustomerList.vue";
import AdminCustomerDetail from "@/views/Admin/customers/CustomerDetail.vue";
import CustomerEdit from "@/views/Admin/customers/CustomerEdit.vue";
import CustomerCreate from "@/views/Cashire/customers/CustomerCreate.vue";
import CpuList from "@/views/Admin/CPU/CpuList.vue";
import CpuDetail from "@/views/Admin/CPU/CpuDetail.vue";
import CpuCreate from "@/views/Admin/CPU/CpuCreate.vue";
import CpuEdit from "@/views/Admin/CPU/CpuEdit.vue";
import RamList from "@/views/Admin/Ram/RamList.vue";
import RamDetail from "@/views/Admin/Ram/RamDetail.vue";
import RamCreate from "@/views/Admin/Ram/RamCreate.vue";
import RamEdit from "@/views/Admin/Ram/RamEdit.vue";
import StorageList from "@/views/Admin/Storage/StorageList.vue";
import StorageDetail from "@/views/Admin/Storage/StorageDetail.vue";
import StorageCreate from "@/views/Admin/Storage/StorageCreate.vue";
import StorageEdit from "@/views/Admin/Storage/StorageEdit.vue";
import AdminProductList from "@/views/Admin/products/ProductList.vue";
import AdminProductDetail from "@/views/Admin/products/ProductDetail.vue";
import ProductCreate from "@/views/Admin/products/ProductCreate.vue";
import ProductEdit from "@/views/Admin/products/ProductEdit.vue";
import AdminProductSpecificationList from "@/views/Admin/ProductSpecification/ProductSpecificationList.vue";
import AdminProductSpecificationDetail from "@/views/Admin/ProductSpecification/ProductSpecificationDetail.vue";
import ProducctSpecificationCreate from "@/views/Admin/ProductSpecification/ProducctSpecificationCreate.vue";
import ProductSpecificationEdit from "@/views/Admin/ProductSpecification/ProductSpecificationEdit.vue";
import PurchaseList from "@/views/Admin/purchases/PurchaseList.vue";
import PurchaseDetail from "@/views/Admin/purchases/PurchaseDetail.vue";
import PurchaseCreate from "@/views/Admin/purchases/PurchaseCreate.vue";
import PurchaseEdit from "@/views/Admin/purchases/PurchaseEdit.vue";
import AdminInvoiceList from "@/views/Admin/invoices/InvoiceList.vue";
import AdminInvoiceDetail from "@/views/Admin/invoices/InvoiceDetail.vue";
import InvoiceCreate from "@/views/Cashire/invoices/InvoiceCreate.vue";
import CashierInvoiceList from "@/views/Cashire/invoices/InvoiceList.vue";
import CashierInvoiceDetail from "@/views/Cashire/invoices/InvoiceDetail.vue";
import CashierCustomerList from "@/views/Cashire/customers/CustomerList.vue";
import CashierCustomerDetail from "@/views/Cashire/customers/CustomerDetail.vue";
import CashierCustomerCreate from "@/views/Cashire/customers/CustomerCreate.vue";
import CashierProductList from "@/views/Cashire/products/ProductList.vue";
import CashierProductSpecificationList from "@/views/Cashire/ProductSpecifications/ProductSpecificationList.vue";
import CashierProductSpecificationDetail from "@/views/Cashire/ProductSpecifications/ProductSpecificationDetail.vue";
import CashierProductDetail from "@/views/Cashire/products/ProductDetail.vue";
import ActivityList from "@/views/Admin/ActivityLog/ActivityList.vue";
import Report from "@/views/Admin/reports/report.vue";


// =====================================================
// ROUTES
// =====================================================
const adminMeta = {
    requiresAuth: true,
    role: "admin"
}

const sharedMeta = {
    requiresAuth: true,
    role: ["admin", "cashier"]
}

const routes = [

    // =====================================================
    // LOGIN
    // =====================================================

    {
        path: "/login",

        name: "Login",

        component: LoginView,

        meta: {
            guest: true,
        },
    },


    // =====================================================
    // REGISTER
    // =====================================================

    {
        path: "/register",

        name: "Register",

        component: RegisterView,

        meta: {
            guest: true,
        },
    },


    // =====================================================
    // ADMIN DASHBOARD
    // =====================================================

    {
        path: "/admin/dashboard",

        name: "AdminDashboard",

        component: AdminDashbord,

        meta: {
            requiresAuth: true,

            role: "admin",
        },
    },


    // =====================================================
    // CASHIER DASHBOARD
    // =====================================================

    {
        path: "/cashier/dashboard",

        name: "CashierDashboard",

        component: CashierDashboard,

        meta: {
            requiresAuth: true,

            role: ["admin", "cashier"],
        },
    },



    // =====================================================
    // PROFILE
    // =====================================================

    {
        path: "/profile",

        name: "Profile",

        component: () =>
            import(
                "@/views/Profile/ProfileView.vue"
            ),

        meta: {
            requiresAuth: true,
        },
    },

    //Only Admin can access this route

    // =====================================================
    // USER DETAIL
    // =====================================================

    {
        path: "/users/:id",

        name: "UserDetail",

        component: UserviewDetail,

        props: true,

        meta: {
            requiresAuth: true,

            role: "admin",
        },
    },
    // =====================================================
    // USERS
    // =====================================================

    {
        path: "/admin/users",

        name: "Users",

        component: UserList,

        meta: {
            requiresAuth: true,

            role: "admin",
        },
    },
    /// AddNew User
    {
        path:"/admin/users/create",
        name:"AddNewUser",
        component:UserCreate,
        meta :adminMeta
    },
    {
        path:"/admin/users/edit/:id",
        name:"EditUser",
        component:UserEdit,
        meta :adminMeta
    },

    //All Brand
    {
        path:"/admin/brands",
        name:"BrandList",
        component:BrandList,
        meta :adminMeta
    },
    //BrandDetail
    {
        path:"/admin/brands/:id",
        name:"BrandDetail",
        component:BrandDetail,
        meta :adminMeta
    },
    //AddBrand
    {
        path:"/admin/brands/create",
        name:"CreateBrand",
        component:BrandCreate,
        meta :adminMeta
    },
    //BrandEdit
    {
        path:"/admin/brands/:id/edit",
        name:"BrandEdit",
        component:BrandEdit,
        meta :adminMeta
    },
    //All Category
    {
        path: "/admin/categories",
        name:"CategoryList",
        component:CategoryList,
        meta :adminMeta
    },
    //get one 
    {
        path:"/admin/categories/:id",
        name:"CategoryDetail",
        component:CategoryDetail,
        meta :adminMeta
    },
    //create 
    {
        path:"/admin/categories/create",
        name:"CreateCategory",
        component:CategoryCreate,
        meta :adminMeta
    },
    //update
    {
        path:"/admin/categories/:id/edit",
        name:"EditCategory",
        component:CategoryEdit,
        meta :adminMeta
    },
    //all customerType
    {
        path: "/admin/customer-types",
        name: "CustomerTypeList",
        component: CustomerTypeList,
        meta :adminMeta
    },  
    //get one 
    {
        path : "/admin/customer-types/:id",
        name : "CustomerTypeDetail",
        component: CustomerTypeDetail,
        meta :adminMeta
    },
    // create 
    {
        path: "/admin/customer-types/create",
        name : "CreateCustomerType",
        component: CustomerTypeCreate,
        meta :adminMeta
    },
    //update 
    {
        path: "/admin/customer-types/:id/edit",
        name: "EditCustomerType",
        component: CustomerTypeEdit,
        meta :adminMeta
    },
    //All Supplier
    {
        path: "/admin/suppliers",
        name:"SupplierList",
        component:SupplierList,
        meta :adminMeta
    },
    //get one
    {
        path:"/admin/suppliers/:id",
        name:"Supplier",
        component:SupplierDetail,
        meta :adminMeta
    },
    //create
    {
        path:"/admin/suppliers/create",
        name: "CreateSupplier",
        component:SupplierCreate,
        meta :adminMeta
    },
    //update
    {
        path: "/admin/suppliers/:id/edit",
        name :"EditSupplier",
        component:SupplierEdit,
        meta :adminMeta
    },
    //All Customers
    {
        path:"/admin/customers",
        name: "CustomerList",
        component:AdminCustomerList,
        meta : sharedMeta
    },
    //get one 
    {
        path:"/admin/customers/:id",
        name:"Customer",
        component:AdminCustomerDetail,
        meta :sharedMeta
    },
    //creaet
    {
        path:"/admin/customers/create",
        name:"CustomerCreate",
        component:CustomerCreate,
        meta :sharedMeta
    },
    //update 
    {
        path:"/admin/customers/:id/edit",
        name:"EditCustomer",
        component:CustomerEdit,
        meta :adminMeta
    },
    //all CPU
    {
        path:"/admin/cpus",
        name:"CpuList",
        component:CpuList,
        meta :adminMeta
    },
    //get one 
    {
        path:"/admin/cpus/:id",
        name: "Cpu",
        component:CpuDetail,
        meta :adminMeta
    },
    //create
    {
        path:"/admin/cpus/create",
        name:"CpuCreate",
        component:CpuCreate,
        meta :adminMeta
    },
    //update
    {
        path:"/admin/cpus/:id/edit",
        name :"CpuEdit",
        component:CpuEdit,
        meta :adminMeta
    },
    //all rams
    {
        path:"/admin/rams",
        name:"RAMList",
        component:RamList,
        meta :adminMeta
    },
    //get one 
    {
        path:"/admin/rams/:id",
        name:"Ram",
        component:RamDetail,
        meta :adminMeta
    },
    //create 
    {
        path:"/admin/rams/create",
        name:"RamCreate",
        component:RamCreate,
        meta :adminMeta
    },
    //update
    {
        path:"/admin/rams/:id/edit",
        name:"RamEdit",
        component:RamEdit,
        meta :adminMeta
    },
    //All Storage
    {
        path:"/admin/storages",
        name:"StorageList",
        component:StorageList,
        meta :adminMeta
    },
    //get one 
    {
        path:"/admin/storages/:id",
        name:"Storage",
        component:StorageDetail,
        meta :adminMeta
    },
    //create
    {
        path:"/admin/storages/create",
        name:"StorageCreate",
        component:StorageCreate,
        meta :adminMeta
    },
    //update
    {
        path:"/admin/storages/:id/edit",
        name:"StorageEdit",
        component:StorageEdit,
        meta :adminMeta
    },
    //All Products
    {
        path:"/admin/products",
        name:"ProductList",
        component:AdminProductList,
        meta: sharedMeta
    },
    //get one 
    {
        path:"/admin/products/:id",
        name:"Product",
        component:AdminProductDetail,
        meta: sharedMeta
    },
    //create 
    {
        path:"/admin/products/create",
        name:"CreateProduct",
        component:ProductCreate,
        meta :adminMeta
    },
    //update
    {
        path:"/admin/products/:id/edit",
        name:"EditProduct",
        component:ProductEdit,
        meta : adminMeta
    },
    //all productSpecifications
    {
        path:"/admin/product-specifications",
        name:"ProductSpecificationList",
        component:AdminProductSpecificationList,
        meta :sharedMeta
    },
    //get one 
    {
        path :"/admin/product-specifications/:id",
        name: "ProductSpecification",
        component:AdminProductSpecificationDetail,
        meta :sharedMeta
    },
    //create 
    {
        path:"/admin/product-specifications/create",
        name: "ProducrSpecificationCreate",
        component :ProducctSpecificationCreate,
        meta :adminMeta
    },
    //update 
    {
        path:"/admin/product-specifications/:id/edit",
        name:"ProductSpecificationEdit",
        component:ProductSpecificationEdit,
        meta :adminMeta
    },
    //All purchase
    {
        path:"/admin/purchases",
        name:"PurchaseList",
        component:PurchaseList,
        meta :adminMeta
    },
    //get one 
    {
        path:"/admin/purchases/:id",
        name:"Purchase",
        component:PurchaseDetail,
        meta :adminMeta
    },
    //create 
    {
        path:"/admin/purchases/create",
        name:"PurchaseCreate",
        component:PurchaseCreate,
        meta :adminMeta
    },
    // update
    {
        path:"/admin/purchases/:id/edit",
        name:"PurchaseEdit",
        component:PurchaseEdit,
        meta :adminMeta
    },
    //all invoices
    {
        path:"/admin/invoices",
        name:"InvoiceList",
        component: AdminInvoiceList,
        meta : sharedMeta
    },
    //get one 
    {
        path:"/admin/invoices/:id",
        name:"Invoice",
        component:AdminInvoiceDetail,
        meta : sharedMeta
    },
    //create
    {
        path:"/admin/invoices/create",
        name:"InvoiceCreate",
        component:InvoiceCreate,
        meta : sharedMeta
    },
    {
        path: "/admin/activity-logs",
        name: "AdminActivityLogs",
        component: ActivityList,
        meta: {
            requiresAuth: true,
            role: "admin",
        },
    },
    {
        path:"/admin/reports",
        name: "AllReport",
        component: Report
    },











    // Cashire Only Routes
    {
        path: "/cashier/invoices",
        name: "CashierInvoiceList",
        component: CashierInvoiceList,
        meta : sharedMeta
    },
    //get one
    {
        path: "/cashier/invoices/:id",
        name: "CashierInvoice",
        component: CashierInvoiceDetail,
        meta : sharedMeta
    },
    //create
    {
        path: "/cashier/invoices/create",
        name: "CashierInvoiceCreate",
        component: InvoiceCreate,
        meta : sharedMeta
    },
    //Customer All
    {
        path: "/cashier/customers",
        name: "CashierCustomerList",
        component: CashierCustomerList,
        meta : sharedMeta
    },
    //get one
    {
        path: "/cashier/customers/:id",
        name: "CashierCustomer",
        component: CashierCustomerDetail,
        meta : sharedMeta
    },
    //create
    {
        path: "/cashier/customers/create",
        name: "CashierCustomerCreate",
        component: CashierCustomerCreate,
        meta : sharedMeta
    },
    //product all
    {
        path: "/cashier/products",
        name: "CashierProductList",
        component: CashierProductList,
        meta : sharedMeta
    },
    //get one
    {       
        path: "/cashier/products/:id",
        name: "CashierProduct",
        component: CashierProductDetail,
        meta : sharedMeta
    },
    //product specification all
    {
        path: "/cashier/product-specifications",
        name: "CashierProductSpecificationList",
        component: CashierProductSpecificationList,
        meta : sharedMeta   
    },
    //get one
    {
        path: "/cashier/product-specifications/:id",
        name: "CashierProductSpecification",
        component: CashierProductSpecificationDetail,
        meta : sharedMeta
    },


    
    // =====================================================
    // DEFAULT
    // =====================================================

    {
        path: "/",

        redirect: "/login",
    },


    // =====================================================
    // 404
    // =====================================================

    {
        path: "/:pathMatch(.*)*",

        redirect: "/login",
    },

];


// =====================================================
// CREATE ROUTER
// =====================================================

const router = createRouter({

    history: createWebHistory(),

    routes,

});


// =====================================================
// NAVIGATION GUARD
// =====================================================

router.beforeEach(
    async (to, from) => {

        const authStore =
            useAuthStore();


        // =================================================
        // RESTORE AUTH
        // =================================================
        //
        // Your authStore already has restoreAuth()
        // so use it here.
        //
        // =================================================

        authStore.restoreAuth();


        // =================================================
        // TOKEN
        // =================================================

        const token =
            authStore.token;


        console.log(
            "Router token:",
            !!token
        );


        // =================================================
        // RESTORE USER FROM API
        // =================================================

        if (
            token &&
            !authStore.user
        ) {

            try {

                console.log(
                    "Restoring authenticated user..."
                );


                await authStore.fetchUser();


                console.log(
                    "User restored:",
                    authStore.user
                );

            } catch (error) {

                console.warn(
                    "Unable to restore authentication:",
                    error.response?.data ||
                    error
                );


                authStore.clearAuth();


                return {
                    name: "Login",
                };

            }

        }


        // =================================================
        // AUTHENTICATION STATUS
        // =================================================

        const isAuthenticated =
            authStore.isAuthenticated;


        console.log(
            "Authenticated:",
            isAuthenticated
        );


        console.log(
            "Current user:",
            authStore.user
        );


        // =================================================
        // PROTECTED ROUTE
        // =================================================

        if (
            to.meta.requiresAuth &&
            !isAuthenticated
        ) {

            console.log(
                "Protected route -> Login"
            );


            return {
                name: "Login",
            };

        }


        // =================================================
        // GUEST ROUTE
        // =================================================

        if (
            to.meta.guest &&
            isAuthenticated
        ) {

            // =============================================
            // ADMIN
            // =============================================

            if (
                authStore.isAdmin
            ) {

                return {
                    name: "AdminDashboard",
                };

            }


            // =============================================
            // CASHIER
            // =============================================

            if (
                authStore.isCashier
            ) {

                return {
                    name: "CashierDashboard",
                };

            }


            // =============================================
            // INVALID ROLE
            // =============================================

            authStore.clearAuth();


            return {
                name: "Login",
            };

        }


        // =================================================
        // ROLE CHECK
        // =================================================

        if (
            to.meta.role &&
            isAuthenticated
        ) {

            // =============================================
            // REQUIRED ROLE
            // =============================================

            const requiredRole =
                to.meta.role;


            // =============================================
            // CURRENT ROLE
            // =============================================

            let currentRole =
                authStore.user?.role;


            // =============================================
            // SUPPORT OBJECT ROLE
            // =============================================

            if (
                typeof currentRole === "object" &&
                currentRole !== null
            ) {

                currentRole =
                    currentRole.name;

            }


            console.log(
                "Required role:",
                requiredRole
            );


            console.log(
                "Current role:",
                currentRole
            );


            // =============================================
            // CHECK ROLE
            // =============================================

            const hasRole =
                Array.isArray(requiredRole)
                    ? requiredRole.includes(currentRole)
                    : currentRole === requiredRole;


            // =============================================
            // ACCESS DENIED
            // =============================================

            if (!hasRole) {

                console.warn(
                    "User does not have required role."
                );


                // =========================================
                // ADMIN
                // =========================================

                if (
                    authStore.isAdmin
                ) {

                    return {
                        name: "AdminDashboard",
                    };

                }


                // =========================================
                // CASHIER
                // =========================================

                if (
                    authStore.isCashier
                ) {

                    return {
                        name: "CashierDashboard",
                    };

                }


                // =========================================
                // INVALID USER
                // =========================================

                authStore.clearAuth();


                return {
                    name: "Login",
                };

            }

        }


        // =================================================
        // ALLOW
        // =================================================

        return true;

    }
);


// =====================================================
// EXPORT
// =====================================================

export default router;