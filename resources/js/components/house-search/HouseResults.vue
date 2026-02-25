<template>
    <div>
        <el-skeleton v-if="loading && results.length === 0" :rows="4" animated />

        <el-alert
            v-else-if="error"
            title="Unable to load results"
            :description="error"
            type="error"
            show-icon
        />

        <el-empty v-else-if="!loading && results.length === 0" description="No results found." />

        <div v-else-if="results.length">
            <HouseResultsTable :results="results" :format-price="formatPrice" />

            <div v-if="nextCursor" class="house-results__footer">
                <span class="house-results__more">More results available.</span>
                <el-button :loading="loadingMore" @click="emit('load-more')">
                    Load more
                </el-button>
            </div>
        </div>
    </div>
</template>

<script setup>
import HouseResultsTable from './HouseResultsTable.vue';

const props = defineProps({
    results: {
        type: Array,
        required: true,
    },
    error: {
        type: String,
        required: true,
    },
    loading: {
        type: Boolean,
        required: true,
    },
    loadingMore: {
        type: Boolean,
        required: true,
    },
    nextCursor: {
        type: [String, Number, Object, null],
        default: null,
    },
    formatPrice: {
        type: Function,
        required: true,
    },
});

const emit = defineEmits(['load-more']);
</script>

<style scoped src="./HouseResults.css"></style>
