<script setup>

import {
    ref,
    computed,
    onMounted
} from "vue";

import {
    useRouter
} from "vue-router";

import api from "@/services/axios";


// =====================================================
// EMITS
// =====================================================

const emit = defineEmits([
    "toggle-sidebar"
]);


// =====================================================
// ROUTER
// =====================================================

const router = useRouter();


// =====================================================
// BACKEND URL
// =====================================================

const BACKEND_URL = "http://127.0.0.1:8000";


// =====================================================
// USER
// =====================================================

const user = ref({

    id: null,

    name: "Cashier",

    email: "",

    role: "cashier",

    profile_image: null

});


// =====================================================
// STATE
// =====================================================

const loadingUser = ref(false);

const loggingOut = ref(false);

const imageError = ref(false);


// =====================================================
// LOAD USER FROM LOCAL STORAGE
// =====================================================

const loadUserFromStorage = () => {

    try {

        const storedUser =
            localStorage.getItem("user");


        if (!storedUser) {

            return;

        }


        const parsedUser =
            JSON.parse(storedUser);


        /*
        Supports:

        {
            user: {...}
        }

        OR:

        {
            id: 1,
            name: "John"
        }
        */

        const stored =
            parsedUser?.user ||
            parsedUser;


        if (!stored) {

            return;

        }


        user.value = {

            ...user.value,

            ...stored

        };


        imageError.value = false;


        console.log(
            "===================================="
        );

        console.log(
            "USER FROM LOCAL STORAGE:",
            user.value
        );

        console.log(
            "PROFILE IMAGE:",
            user.value.profile_image
        );

        console.log(
            "===================================="
        );

    }

    catch (error) {

        console.error(
            "Unable to read user from localStorage:",
            error
        );

    }

};


// =====================================================
// LOAD CURRENT USER FROM LARAVEL
// =====================================================

const loadCurrentUser = async () => {

    loadingUser.value = true;


    try {

        const response =
            await api.get("/profile");


        console.log(
            "PROFILE API RESPONSE:",
            response.data
        );


        /*
        Supports:

        {
            user: {...}
        }

        OR:

        {...}
        */

        const currentUser =
            response.data?.user ||
            response.data;


        if (!currentUser) {

            return;

        }


        user.value = {

            ...user.value,

            ...currentUser

        };


        imageError.value = false;


        // Save latest user

        localStorage.setItem(
            "user",
            JSON.stringify(user.value)
        );


        console.log(
            "CURRENT USER:",
            user.value
        );

        console.log(
            "PROFILE IMAGE:",
            user.value.profile_image
        );

        console.log(
            "PROFILE IMAGE URL:",
            profileImage.value
        );

    }

    catch (error) {

        console.error(
            "Unable to load current user:",
            error.response?.data ||
            error.message
        );


        /*
        If API fails,
        use cached user.
        */

        loadUserFromStorage();

    }

    finally {

        loadingUser.value = false;

    }

};


// =====================================================
// USER NAME
// =====================================================

const userName = computed(() => {

    return (

        user.value?.name ||

        "Cashier"

    );

});


// =====================================================
// USER EMAIL
// =====================================================

const userEmail = computed(() => {

    return (

        user.value?.email ||

        "Cashier Account"

    );

});


// =====================================================
// USER ROLE
// =====================================================

const userRole = computed(() => {

    const role =
        user.value?.role;


    /*
    Laravel may return:

    role: "cashier"

    OR:

    role: {
        id: 2,
        name: "cashier"
    }
    */

    if (
        role &&
        typeof role === "object"
    ) {

        return (

            role.name ||

            "Cashier"

        );

    }


    return (

        role ||

        "Cashier"

    );

});


// =====================================================
// USER INITIAL
// =====================================================

const userInitial = computed(() => {

    const name =
        userName.value.trim();


    if (!name) {

        return "C";

    }


    return name
        .charAt(0)
        .toUpperCase();

});


// =====================================================
// PROFILE IMAGE URL
// =====================================================

const profileImage = computed(() => {

    let image =
        user.value?.profile_image;


    // No image

    if (!image) {

        return null;

    }


    // Convert to string

    image =
        String(image).trim();


    if (!image) {

        return null;

    }


    // Already full URL

    if (
        image.startsWith("http://") ||
        image.startsWith("https://")
    ) {

        return image;

    }


    // Base64

    if (
        image.startsWith("data:image/")
    ) {

        return image;

    }


    // Remove leading slash

    image =
        image.replace(/^\/+/, "");


    // Remove storage/

    if (
        image.startsWith("storage/")
    ) {

        image =
            image.substring(
                "storage/".length
            );

    }


    // Remove public/

    if (
        image.startsWith("public/")
    ) {

        image =
            image.substring(
                "public/".length
            );

    }


    /*
    Example database:

    profile-images/user.jpg

    Result:

    http://127.0.0.1:8000/storage/profile-images/user.jpg
    */

    return `${BACKEND_URL}/storage/${image}`;

});


// =====================================================
// IMAGE ERROR
// =====================================================

const handleImageError = (event) => {

    console.error(
        "===================================="
    );

    console.error(
        "PROFILE IMAGE FAILED"
    );

    console.error(
        "DATABASE VALUE:",
        user.value?.profile_image
    );

    console.error(
        "GENERATED URL:",
        profileImage.value
    );

    console.error(
        "===================================="
    );


    imageError.value = true;


    if (event?.target) {

        event.target.style.display =
            "none";

    }

};


// =====================================================
// IMAGE SUCCESS
// =====================================================

const handleImageLoad = () => {

    console.log(
        "PROFILE IMAGE LOADED SUCCESSFULLY"
    );

    console.log(
        "IMAGE URL:",
        profileImage.value
    );

};


// =====================================================
// TOGGLE SIDEBAR
// =====================================================

const toggleSidebar = () => {

    emit(
        "toggle-sidebar"
    );

};


// =====================================================
// LOGOUT
// =====================================================

const logout = async () => {

    // Prevent double click

    if (loggingOut.value) {

        return;

    }


    loggingOut.value = true;


    console.log(
        "===================================="
    );

    console.log(
        "LOGOUT STARTED"
    );

    console.log(
        "===================================="


    );


    try {

        // =================================================
        // GET TOKEN
        // =================================================

        const token =
            localStorage.getItem("token") ||
            sessionStorage.getItem("session_token");


        console.log(
            "TOKEN EXISTS:",
            !!token
        );


        // =================================================
        // CALL LARAVEL LOGOUT
        // =================================================

        if (token) {

            try {

                const response =
                    await api.post(
                        "/auth/logout"
                    );


                console.log(
                    "LARAVEL LOGOUT SUCCESS:",
                    response.data
                );

            }

            catch (error) {

                console.error(
                    "LARAVEL LOGOUT FAILED"
                );

                console.error(
                    "STATUS:",
                    error.response?.status
                );

                console.error(
                    "DATA:",
                    error.response?.data
                );

                console.error(
                    "MESSAGE:",
                    error.message
                );


                /*
                IMPORTANT:

                Even if the backend logout fails,
                we still remove the local token.

                This prevents the user from remaining
                logged in on the frontend.
                */

            }

        }

        else {

            console.warn(
                "NO TOKEN FOUND"
            );

        }

    }

    catch (error) {

        console.error(
            "LOGOUT ERROR:",
            error
        );

    }

    finally {

        // =================================================
        // REMOVE LOCAL STORAGE
        // =================================================

        localStorage.removeItem(
            "token"
        );

        localStorage.removeItem(
            "user"
        );


        // =================================================
        // REMOVE SESSION STORAGE
        // =================================================

        sessionStorage.removeItem(
            "session_token"
        );


        // =================================================
        // CLEAR AXIOS AUTHORIZATION
        // =================================================

        if (
            api.defaults.headers &&
            api.defaults.headers.common
        ) {

            delete api
                .defaults
                .headers
                .common
                .Authorization;

        }


        // =================================================
        // RESET USER
        // =================================================

        user.value = {

            id: null,

            name: "Cashier",

            email: "",

            role: "cashier",

            profile_image: null

        };


        imageError.value = false;


        // =================================================
        // CHECK TOKEN REMOVED
        // =================================================

        console.log(
            "TOKEN AFTER LOGOUT:",
            localStorage.getItem("token")
        );

        console.log(
            "USER AFTER LOGOUT:",
            localStorage.getItem("user")
        );


        // =================================================
        // REDIRECT TO LOGIN
        // =================================================

        console.log(
            "REDIRECTING TO LOGIN..."
        );


        /*
        Use a FULL browser redirect here.

        This is more reliable than router.replace()
        when you have authentication guards.
        */

        window.location.href =
            "/auth/login";

    }

};


// =====================================================
// ON MOUNT
// =====================================================

onMounted(async () => {

    /*
    Load cached user first
    */

    loadUserFromStorage();


    /*
    Then get latest user
    from Laravel
    */

    await loadCurrentUser();

});

</script>


<template>

    <!-- ================================================= -->
    <!-- NAVBAR -->
    <!-- ================================================= -->

    <nav
        class="navbar navbar-expand-lg bg-white border-bottom shadow-sm fixed-top"
        style="
            height: 70px;
            z-index: 1040;
        "
    >

        <div
            class="container-fluid px-3 px-lg-4"
        >

            <!-- ================================================= -->
            <!-- LEFT -->
            <!-- ================================================= -->

            <div
                class="d-flex align-items-center"
            >

                <!-- MOBILE SIDEBAR -->

                <button
                    type="button"
                    class="btn btn-light border-0 d-lg-none me-2"
                    @click="toggleSidebar"
                    aria-label="Toggle sidebar"
                >

                    <i
                        class="bi bi-list fs-4"
                    ></i>

                </button>


                <!-- BRAND -->

                <RouterLink
                    to="/cashier/dashboard"
                    class="navbar-brand d-flex align-items-center gap-2 mb-0"
                >

                    <span
                        class="brand-icon bg-primary text-white rounded-3 d-flex align-items-center justify-content-center"
                    >

                        <i
                            class="bi bi-pc-display fs-5"
                        ></i>

                    </span>


                    <span
                        class="fw-bold text-dark d-none d-sm-inline"
                    >

                        Computer Store

                    </span>

                </RouterLink>

            </div>


            <!-- ================================================= -->
            <!-- RIGHT -->
            <!-- ================================================= -->

            <div
                class="d-flex align-items-center gap-2 gap-md-3"
            >

                <!-- ================================================= -->
                <!-- NOTIFICATION -->
                <!-- ================================================= -->

                <button
                    type="button"
                    class="btn btn-light border-0 rounded-circle notification-button d-none d-sm-flex align-items-center justify-content-center"
                    title="Notifications"
                >

                    <i
                        class="bi bi-bell fs-5 text-secondary"
                    ></i>

                </button>


                <!-- ================================================= -->
                <!-- USER DROPDOWN -->
                <!-- ================================================= -->

                <div
                    class="dropdown"
                >

                    <!-- USER BUTTON -->

                    <button
                        type="button"
                        class="btn border-0 bg-transparent d-flex align-items-center gap-2 p-1"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >

                        <!-- ================================================= -->
                        <!-- USER AVATAR -->
                        <!-- ================================================= -->

                        <div
                            class="user-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold overflow-hidden"
                        >

                            <img
                                v-if="
                                    profileImage &&
                                    !imageError
                                "
                                :src="profileImage"
                                :alt="userName"
                                class="profile-image"
                                @load="handleImageLoad"
                                @error="handleImageError"
                            />


                            <!-- FALLBACK -->

                            <span
                                v-else
                            >

                                {{ userInitial }}

                            </span>

                        </div>


                        <!-- ================================================= -->
                        <!-- USER INFO -->
                        <!-- ================================================= -->

                        <div
                            class="text-start d-none d-md-flex flex-column"
                            style="line-height: 1.2;"
                        >

                            <span
                                class="fw-semibold text-dark"
                            >

                                {{ userName }}

                            </span>


                            <small
                                class="text-muted text-capitalize"
                            >

                                {{ userRole }}

                            </small>

                        </div>


                        <!-- ARROW -->

                        <i
                            class="bi bi-chevron-down text-secondary small d-none d-md-inline"
                        ></i>

                    </button>


                    <!-- ================================================= -->
                    <!-- DROPDOWN -->
                    <!-- ================================================= -->

                    <ul
                        class="dropdown-menu dropdown-menu-end shadow border-0 mt-2"
                    >

                        <!-- USER HEADER -->

                        <li
                            class="px-3 py-3"
                        >

                            <div
                                class="d-flex align-items-center gap-3"
                            >

                                <!-- AVATAR -->

                                <div
                                    class="dropdown-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold overflow-hidden"
                                >

                                    <img
                                        v-if="
                                            profileImage &&
                                            !imageError
                                        "
                                        :src="profileImage"
                                        :alt="userName"
                                        class="profile-image"
                                        @load="handleImageLoad"
                                        @error="handleImageError"
                                    />


                                    <span
                                        v-else
                                    >

                                        {{ userInitial }}

                                    </span>

                                </div>


                                <!-- USER DETAILS -->

                                <div
                                    class="overflow-hidden"
                                >

                                    <div
                                        class="fw-semibold text-dark text-truncate"
                                    >

                                        {{ userName }}

                                    </div>


                                    <small
                                        class="text-muted text-truncate d-block"
                                    >

                                        {{ userEmail }}

                                    </small>


                                    <small
                                        class="text-primary text-capitalize"
                                    >

                                        {{ userRole }}

                                    </small>

                                </div>

                            </div>

                        </li>


                        <li>

                            <hr
                                class="dropdown-divider"
                            >

                        </li>


                        <!-- PROFILE -->

                        <li>

                            <RouterLink
                                to="/profile"
                                class="dropdown-item py-2"
                            >

                                <i
                                    class="bi bi-person me-2 text-primary"
                                ></i>

                                My Profile

                            </RouterLink>

                        </li>


                        <!-- DASHBOARD -->

                        <li>

                            <RouterLink
                                to="/cashier/dashboard"
                                class="dropdown-item py-2"
                            >

                                <i
                                    class="bi bi-speedometer2 me-2 text-primary"
                                ></i>

                                Dashboard

                            </RouterLink>

                        </li>


                        <li>

                            <hr
                                class="dropdown-divider"
                            >

                        </li>


                        <!-- ================================================= -->
                        <!-- LOGOUT -->
                        <!-- ================================================= -->

                        <li>

                            <button
                                type="button"
                                class="dropdown-item text-danger py-2"
                                :disabled="loggingOut"
                                @click="logout"
                            >

                                <template
                                    v-if="loggingOut"
                                >

                                    <span
                                        class="spinner-border spinner-border-sm me-2"
                                        role="status"
                                        aria-hidden="true"
                                    ></span>

                                    Logging out...

                                </template>


                                <template
                                    v-else
                                >

                                    <i
                                        class="bi bi-box-arrow-right me-2"
                                    ></i>

                                    Logout

                                </template>

                            </button>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </nav>

</template>


<style scoped>

/* ===================================================== */
/* BRAND */
/* ===================================================== */

.brand-icon {

    width: 40px;
    height: 40px;

    flex-shrink: 0;

}


/* ===================================================== */
/* NOTIFICATION */
/* ===================================================== */

.notification-button {

    width: 42px;
    height: 42px;

}


/* ===================================================== */
/* USER AVATAR */
/* ===================================================== */

.user-avatar {

    width: 42px;
    height: 42px;

    min-width: 42px;
    min-height: 42px;

    border-radius: 50%;

}


/* ===================================================== */
/* DROPDOWN AVATAR */
/* ===================================================== */

.dropdown-avatar {

    width: 52px;
    height: 52px;

    min-width: 52px;
    min-height: 52px;

    border-radius: 50%;

}


/* ===================================================== */
/* PROFILE IMAGE */
/* ===================================================== */

.profile-image {

    width: 100%;
    height: 100%;

    min-width: 100%;
    min-height: 100%;

    display: block;

    object-fit: cover;

    object-position: center;

}


/* ===================================================== */
/* DROPDOWN */
/* ===================================================== */

.dropdown-menu {

    min-width: 270px;

    border-radius: 12px;

}


/* ===================================================== */
/* DROPDOWN ITEM */
/* ===================================================== */

.dropdown-item {

    transition:
        background-color 0.15s ease,
        color 0.15s ease;

}


.dropdown-item:hover {

    background-color: #f8f9fa;

}


.dropdown-item:disabled {

    opacity: 0.65;

    cursor: not-allowed;

}


/* ===================================================== */
/* MOBILE */
/* ===================================================== */

@media (max-width: 575.98px) {

    .brand-icon {

        width: 38px;
        height: 38px;

    }


    .user-avatar {

        width: 40px;
        height: 40px;

        min-width: 40px;
        min-height: 40px;

    }


    .dropdown-menu {

        min-width: 250px;

    }

}

</style>