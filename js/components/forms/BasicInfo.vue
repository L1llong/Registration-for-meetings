<template>
    <div class="basic-info">
        <div class="basic-info__header" @click="toggleForm" style="cursor: pointer">
            <h2>Основная информация</h2>
            <img
                :class="{ rotated: isFormVisible }"
                src="/js/assets/img/Vector.svg"
                alt=""
                style="margin-left: 10px"
            >
        </div>

        <form v-if="isFormVisible">
            <div
                v-for="(input, index) in inputs"
                :key="index"
            >
                <label :for="input.id">
                    {{ input.label }}
                </label>
                <input
                    :type="input.type"
                    :id="input.id"
                    :name="input.name"
                    v-if="input.isVisible"
                    v-model="input.value"
                    @keydown.enter="hideInputAndShowText(input)"
                    @blur="emit('updateData', { id: input.id, value: input.value })"
                >
                <span
                    v-if="!input.isVisible"
                    @dblclick="showInputAgain(input)"
                >
                    {{ input.value }}
                </span>
                <br>
            </div>
        </form>
    </div>
</template>

<script setup>
import {computed, defineProps, ref} from 'vue';

const props = defineProps({
    data: {
        type: Array,
        default: () => [
            {
                name: '',
                place: '',
                time: '',
                date: '',
            }
        ]
    },
});

const emit = defineEmits('updateData');

const isFormVisible = ref(true);
const toggleForm = () => {
    isFormVisible.value = !isFormVisible.value;
}

function formatDate(dateString) {
    if (dateString === '') {
        return null;
    }
    const [day, month, year] = dateString.split('-').map(Number);
    const fullYear = year < 100 ? 2000 + year : year;
    const date = new Date(fullYear, month - 1, day);
    date.setDate(date.getDate() + 1);
    return date.toISOString().slice(0, 10);
}

const inputs = computed(() => (
    [
        { id: 'name', label: 'Наименование', type: 'text', value: props.data[0].name, isVisible: true },
        { id: 'place', label: 'Место', type: 'text', value: props.data[0].place, isVisible: true },
        { id: 'time', label: 'Время', type: 'time', value: props.data[0].time, isVisible: true },
        { id: 'date', label: 'Дата', type: 'date', value: formatDate(props.data[0].date), isVisible: true },
    ]
));

const hideInputAndShowText = (input) => {
    input.isVisible = false;
};

const showInputAgain = (input) => {
    input.isVisible = true;
};
</script>

<style lang="scss">
.basic-info {
    padding-left: 20px;
}

.basic-info__header {
    display: flex;
    width: fit-content;
    cursor: pointer
}
</style>
