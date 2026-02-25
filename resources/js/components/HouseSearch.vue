<template>
    <section class="house-search__shell">
        <header class="house-search__header">
            <div>
                <p class="house-search__eyebrow">House Search</p>
                <h1 class="house-search__title">Find your next home</h1>
            </div>
            <p class="house-search__hint">
                Filter by name, bedrooms, bathrooms, storeys, garages, or a price range.
            </p>
        </header>

        <div class="house-search__card">
            <HouseSearchForm
                :form="form"
                :numeric-fields="numericFields"
                :loading="loading"
                :results="results"
                @submit="search"
                @reset="reset"
                @update-field="updateField"
            />
        </div>

        <div class="house-search__card">
            <HouseResults
                :results="results"
                :error="error"
                :loading="loading"
                :loading-more="loadingMore"
                :next-cursor="nextCursor"
                :format-price="formatPrice"
                @load-more="loadMore"
            />
        </div>
    </section>
</template>

<script setup>
import { onMounted } from 'vue';
import HouseResults from './house-search/HouseResults.vue';
import HouseSearchForm from './house-search/HouseSearchForm.vue';
import { useHouses } from '../composables/useHouses';

const {
    numericFields,
    form,
    results,
    loading,
    loadingMore,
    error,
    nextCursor,
    formatPrice,
    search,
    loadMore,
    reset,
} = useHouses();

const updateField = ({ key, value }) => {
    if (Object.prototype.hasOwnProperty.call(form, key)) {
        form[key] = value;
    }
};

onMounted(() => {
    search();
});
</script>

<style scoped src="./HouseSearch.css"></style>
