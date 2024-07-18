<template>
    <div class="basicInfo">
        <div
            class="basicInfo__header"
            @click="toggleForm"
        >
            <h2>
                Основная информация
            </h2>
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
import { ref } from 'vue';
const isFormVisible = ref(true)

const toggleForm = () => {
    isFormVisible.value = !isFormVisible.value
}

const inputs = ref([
    { id: 'name', label: 'Наименование', type: 'text', value: '', isVisible: true },
    { id: 'location', label: 'Место', type: 'text', value: '', isVisible: true },
    { id: 'time', label: 'Время', type: 'time', value: '', isVisible: true },
    { id: 'date', label: 'Дата', type: 'date', value: '', isVisible: true },
]);

const hideInputAndShowText = (input) => {
    input.isVisible = false;
};

const showInputAgain = (input) => {
    input.isVisible = true;
};
</script>

<style lang="scss">
.basicInfo {
    padding-left: 20px;
}

.basicInfo__header {
    display: flex;
    width: fit-content;
    cursor: pointer
}
</style>
