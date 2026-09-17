<template>
    <div class="loading-container">
        <div class="spinner"></div>

        <p>Loading...</p>
    </div>
</template>


<script setup>
// Loading component
</script>


<style scoped>
.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

.spinner {
    width: 40px;
    height: 40px;

    border: 4px solid #e9ecef;
    border-top: 4px solid #0d6efd;

    border-radius: 50%;

    animation: spin 0.8s linear infinite;
}

.loading-container p {
    margin-top: 12px;
    color: #6c757d;
    font-size: 15px;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>