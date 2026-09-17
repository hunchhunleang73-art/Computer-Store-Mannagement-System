import axios from "axios";

const api = axios.create({
  baseURL: "http://127.0.0.1:8000/api",

  headers: {
    Accept: "application/json",
  },
});

// =====================================================
// REQUEST INTERCEPTOR
// =====================================================

api.interceptors.request.use(
  (config) => {
    /*
        |--------------------------------------------------------------------------
        | GET TOKEN
        |--------------------------------------------------------------------------
        */

    const token =
      localStorage.getItem("token") || sessionStorage.getItem("session_token");

    /*
        |--------------------------------------------------------------------------
        | ADD BEARER TOKEN
        |--------------------------------------------------------------------------
        */

    if (token) {
      config.headers = config.headers || {};

      config.headers.Authorization = `Bearer ${token}`;
    }

    /*
        |--------------------------------------------------------------------------
        | FORM DATA
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | Do NOT set Content-Type manually for FormData.
        |
        | The browser/Axios will automatically create:
        |
        | multipart/form-data; boundary=....
        |
        */

    if (config.data instanceof FormData) {
      delete config.headers["Content-Type"];
    } else {
      /*
            |-------------------------------------------------
            | Normal JSON requests
            |-------------------------------------------------
            */

      config.headers["Content-Type"] = "application/json";
    }

    return config;
  },

  (error) => {
    return Promise.reject(error);
  },
);

// =====================================================
// RESPONSE INTERCEPTOR
// =====================================================

api.interceptors.response.use(
  (response) => {
    return response;
  },

  (error) => {
    const requestConfig = error.config;
    const isTransportError = !error.response && requestConfig;

    if (isTransportError && !requestConfig._networkRetry) {
      requestConfig._networkRetry = true;

      return new Promise((resolve) => {
        window.setTimeout(resolve, 300);
      }).then(() => api.request(requestConfig));
    }

    if (error.response?.status === 401) {
      console.warn("Unauthorized - token expired or invalid.");

      error.message =
        error.response.data?.message ||
        "Your session has expired. Please log in again.";
    }

    if (isTransportError) {
      error.message =
        "Cannot connect to the backend. Please check that Laravel is running on port 8000.";
    }

    return Promise.reject(error);
  },
);

export default api;
