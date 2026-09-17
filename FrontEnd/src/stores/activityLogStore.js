import { defineStore } from "pinia";
import { ref, computed } from "vue";
import activityLogService from "@/services/activityLogService";

export const useActivityLogStore = defineStore(
    "activityLog",
    () => {

        /*
        |--------------------------------------------------------------------------
        | STATE
        |--------------------------------------------------------------------------
        */

        const activityLogs = ref([]);

        const selectedActivityLog = ref(null);

        const loading = ref(false);

        const error = ref(null);

        const pagination = ref({
            current_page: 1,
            last_page: 1,
            per_page: 20,
            total: 0,
        });

        const statistics = ref({
            total: 0,
            today: 0,
            create: 0,
            update: 0,
            delete: 0,
            login: 0,
            logout: 0,
        });


        /*
        |--------------------------------------------------------------------------
        | GETTERS
        |--------------------------------------------------------------------------
        */

        const hasActivityLogs = computed(() => {
            return activityLogs.value.length > 0;
        });


        /*
        |--------------------------------------------------------------------------
        | FETCH ACTIVITY LOGS
        |--------------------------------------------------------------------------
        */

        const fetchActivityLogs = async (params = {}) => {

            loading.value = true;
            error.value = null;

            try {

                const response =
                    await activityLogService.getActivityLogs(params);

                /*
                |--------------------------------------------------------------------------
                | Laravel pagination response
                |
                | response
                | └── data
                |     └── data       ← actual logs
                |--------------------------------------------------------------------------
                */

                const paginator = response.data;

                activityLogs.value =
                    paginator?.data || [];

                pagination.value = {
                    current_page:
                        paginator?.current_page || 1,

                    last_page:
                        paginator?.last_page || 1,

                    per_page:
                        paginator?.per_page || 20,

                    total:
                        paginator?.total || 0,
                };

                return response;

            } catch (err) {

                console.error(
                    "Activity Log Fetch Error:",
                    err
                );

                error.value =
                    err.response?.data?.message ||
                    "Failed to retrieve activity logs.";

                throw err;

            } finally {

                loading.value = false;

            }
        };


        /*
        |--------------------------------------------------------------------------
        | FETCH SINGLE ACTIVITY LOG
        |--------------------------------------------------------------------------
        */

        const fetchActivityLog = async (id) => {

            loading.value = true;
            error.value = null;

            try {

                const response =
                    await activityLogService.getActivityLog(id);

                selectedActivityLog.value =
                    response.data;

                return response;

            } catch (err) {

                console.error(
                    "Activity Log Detail Error:",
                    err
                );

                error.value =
                    err.response?.data?.message ||
                    "Failed to retrieve activity log.";

                throw err;

            } finally {

                loading.value = false;

            }
        };


        /*
        |--------------------------------------------------------------------------
        | FETCH STATISTICS
        |--------------------------------------------------------------------------
        */

        const fetchStatistics = async () => {

            try {

                const response =
                    await activityLogService.getStatistics();

                statistics.value = {
                    ...statistics.value,
                    ...(response.data || {}),
                };

                return response;

            } catch (err) {

                console.error(
                    "Activity Log Statistics Error:",
                    err
                );

                error.value =
                    err.response?.data?.message ||
                    "Failed to retrieve activity log statistics.";

                throw err;
            }
        };


        /*
        |--------------------------------------------------------------------------
        | CLEAR SELECTED LOG
        |--------------------------------------------------------------------------
        */

        const clearSelectedActivityLog = () => {
            selectedActivityLog.value = null;
        };


        /*
        |--------------------------------------------------------------------------
        | CLEAR ERROR
        |--------------------------------------------------------------------------
        */

        const clearError = () => {
            error.value = null;
        };


        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        return {

            // State
            activityLogs,
            selectedActivityLog,
            loading,
            error,
            pagination,
            statistics,

            // Getters
            hasActivityLogs,

            // Actions
            fetchActivityLogs,
            fetchActivityLog,
            fetchStatistics,
            clearSelectedActivityLog,
            clearError,
        };
    }
);