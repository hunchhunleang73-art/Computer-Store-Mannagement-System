import api from "@/services/axios";


const TOKEN_KEY = "token";
const USER_KEY = "user";

const SESSION_TOKEN_KEY = "session_token";
const SESSION_USER_KEY = "session_user";


const AuthService = {

    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    async login(credentials) {

        return await api.post(
            "auth/login",
            {
                email: credentials.email,
                password: credentials.password,
            }
        );

    },


    /*
    |--------------------------------------------------------------------------
    | Save Authentication
    |--------------------------------------------------------------------------
    */

    saveAuth(token, user, remember = false) {

        /*
        |--------------------------------------------------------------------------
        | Clear old authentication
        |--------------------------------------------------------------------------
        */

        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);

        sessionStorage.removeItem(SESSION_TOKEN_KEY);
        sessionStorage.removeItem(SESSION_USER_KEY);


        /*
        |--------------------------------------------------------------------------
        | Remember Me = localStorage
        |--------------------------------------------------------------------------
        */

        if (remember) {

            localStorage.setItem(
                TOKEN_KEY,
                token
            );

            localStorage.setItem(
                USER_KEY,
                JSON.stringify(user)
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Remember Me = false
        |--------------------------------------------------------------------------
        */

        else {

            sessionStorage.setItem(
                SESSION_TOKEN_KEY,
                token
            );

            sessionStorage.setItem(
                SESSION_USER_KEY,
                JSON.stringify(user)
            );

        }

    },


    /*
    |--------------------------------------------------------------------------
    | Get Token
    |--------------------------------------------------------------------------
    */

    getToken() {

        return (
            localStorage.getItem(TOKEN_KEY) ||
            sessionStorage.getItem(SESSION_TOKEN_KEY)
        );

    },


    /*
    |--------------------------------------------------------------------------
    | Get User
    |--------------------------------------------------------------------------
    */

    getUserFromStorage() {

        const user =
            localStorage.getItem(USER_KEY) ||
            sessionStorage.getItem(SESSION_USER_KEY);


        if (!user) {

            return null;

        }


        try {

            return JSON.parse(user);

        } catch (error) {

            console.error(
                "User JSON Parse Error:",
                error
            );

            return null;

        }

    },


    /*
    |--------------------------------------------------------------------------
    | Logout API
    |--------------------------------------------------------------------------
    */

    async logout() {

        const token = this.getToken();

        if (token) {

            await api.post("/logout");

        }

    },


    /*
    |--------------------------------------------------------------------------
    | Clear Authentication
    |--------------------------------------------------------------------------
    */

    clearAuth() {

        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);

        sessionStorage.removeItem(
            SESSION_TOKEN_KEY
        );

        sessionStorage.removeItem(
            SESSION_USER_KEY
        );

    },

};


export default AuthService;