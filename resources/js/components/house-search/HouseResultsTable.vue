<template>
    <el-table :data="results" stripe class="house-results__table">
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="name" label="Name" min-width="220" />
        <el-table-column label="Price" min-width="140">
            <template #default="scope">
                {{ formatPrice(scope.row.price) }}
            </template>
        </el-table-column>
        <el-table-column prop="bedrooms" label="Bedrooms" width="120" />
        <el-table-column prop="bathrooms" label="Bathrooms" width="120" />
        <el-table-column prop="storeys" label="Storeys" width="120" />
        <el-table-column prop="garages" label="Garages" width="120" />
    </el-table>
</template>

<script setup>
const props = defineProps({
    results: {
        type: Array,
        required: true,
    },
    formatPrice: {
        type: Function,
        required: true,
    },
});
</script>

<style scoped src="./HouseResultsTable.css"></style>
