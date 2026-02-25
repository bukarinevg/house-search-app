<template>
    <div>
        <el-form label-position="top" class="house-search-form" @submit.prevent="handleSubmit">
            <el-form-item label="Name">
                <el-input
                    :model-value="form.name"
                    placeholder="e.g. The Stanley"
                    @update:model-value="onTextInput('name', $event)"
                />
            </el-form-item>

            <el-row :gutter="16">
                <el-col v-for="field in numericFields" :key="field.key" :xs="24" :sm="12" :md="8">
                    <el-form-item :label="field.label">
                        <el-input-number
                            :model-value="form[field.key] === '' ? undefined : form[field.key]"
                            :min="0"
                            class="house-search-form__number"
                            @update:model-value="onNumberInput(field.key, $event)"
                        />
                    </el-form-item>
                </el-col>
            </el-row>

            <div class="house-search-form__actions">
                <el-button type="primary" size="large" :loading="loading" @click="handleSubmit">
                    Search
                </el-button>
                <el-button size="large" @click="handleReset">
                    Reset
                </el-button>
                <span v-if="results.length > 0 && !loading" class="house-search-form__count">
                    Showing: {{ results.length }}
                </span>
            </div>
        </el-form>
    </div>
</template>

<script setup>
const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
    numericFields: {
        type: Array,
        required: true,
    },
    loading: {
        type: Boolean,
        required: true,
    },
    results: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['submit', 'reset', 'update-field']);

const onTextInput = (key, value) => {
    emit('update-field', {key, value: value.trim()});
};

const onNumberInput = (key, rawValue) => {
    const value = rawValue === '' || rawValue === null ? '' : Number(rawValue);
    emit('update-field', {key, value});
};

const handleSubmit = () => emit('submit');
const handleReset = () => emit('reset');
</script>

<style scoped src="./HouseSearchForm.css"></style>
