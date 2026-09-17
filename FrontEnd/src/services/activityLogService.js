import api from "@/services/axios";

const activityLogService = {

    // Get activity logs
    async getActivityLogs(params = {}) {
        const response = await api.get("/activity-logs", {
            params,
        });

        return response.data;
    },

    // Get single activity log
    async getActivityLog(id) {
        const response = await api.get(`/activity-logs/${id}`);

        return response.data;
    },

    // Get statistics
    async getStatistics() {
        const response = await api.get("/activity-logs/statistics");

        return response.data;
    },
};

export default activityLogService;