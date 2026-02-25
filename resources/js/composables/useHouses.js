import { reactive, ref } from 'vue';

const numericFields = [
    { key: 'bedrooms', label: 'Bedrooms' },
    { key: 'bathrooms', label: 'Bathrooms' },
    { key: 'storeys', label: 'Storeys' },
    { key: 'garages', label: 'Garages' },
    { key: 'price_min', label: 'Price Min' },
    { key: 'price_max', label: 'Price Max' },
];

const emptyForm = () => ({
    name: '',
    bedrooms: '',
    bathrooms: '',
    storeys: '',
    garages: '',
    price_min: '',
    price_max: '',
});

const parseNumberField = (value) => {
    if (value === '' || value === null || value === undefined) {
        return null;
    }
    const parsed = Number(value);
    return Number.isFinite(parsed) ? parsed : null;
};

const formatPrice = (value) => {
    if (typeof value !== 'number') {
        return value ?? '-';
    }
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0,
    }).format(value);
};

export const useHouses = () => {
    const form = reactive(emptyForm());

    const results = ref([]);
    const loading = ref(false);
    const loadingMore = ref(false);
    const error = ref('');
    const nextCursor = ref(null);


    const buildParams = (cursor) => {
        const params = {};

        if (form.name) {
            params.name = form.name;
        }

        numericFields.forEach(({ key }) => {
            const parsed = parseNumberField(form[key]);
            if (parsed !== null) {
                params[key] = parsed;
            }
        });

        if (cursor) {
            params.cursor = cursor;
        }

        return params;
    };

    const fetchHouses = async (cursor, append = false) => {
        const params = new URLSearchParams(buildParams(cursor));
        const url = params.toString() ? `/api/houses?${params}` : '/api/houses';

        const response = await fetch(url, {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Request failed');
        }

        const payload = await response.json();
        const data = Array.isArray(payload?.data) ? payload.data : [];
        const cursorValue = payload?.meta?.next_cursor ?? null;

        results.value = append ? results.value.concat(data) : data;
        nextCursor.value = cursorValue;
    };

    const search = async () => {
        loading.value = true;
        error.value = '';
        nextCursor.value = null;

        try {
            await fetchHouses(null, false);
        } catch (err) {
            results.value = [];
            nextCursor.value = null;
            error.value = 'Unable to load results. Please try again.';
        } finally {
            loading.value = false;
        }
    };

    const loadMore = async () => {
        if (!nextCursor.value || loadingMore.value) {
            return;
        }

        loadingMore.value = true;
        error.value = '';

        try {
            await fetchHouses(nextCursor.value, true);
        } catch (err) {
            error.value = 'Unable to load more results. Please try again.';
        } finally {
            loadingMore.value = false;
        }
    };

    const reset = () => {
        Object.assign(form, emptyForm());
        results.value = [];
        error.value = '';
        nextCursor.value = null;
        search();
    };

    return {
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
    };
};
