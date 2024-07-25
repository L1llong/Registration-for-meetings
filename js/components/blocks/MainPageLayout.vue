<template>
    <div class="main-page-layout">
        <div class="main-page-layout__input-container input-container">
            <div class="input-container__search">
                <input
                    v-model="localSearchQuery"
                    type="text"
                    placeholder="Найти собрание"
                    class="input-container__search-input"
                >
                <img
                    src="/js/assets/img/search.png"
                    alt=""
                >
            </div>
            <div class="input-container__btn">
                <button
                    class="input-container__btn-add"
                    @click="createNewMeeting"
                >
                    <div>
                        +
                    </div>
                    <div>
                        Добавить
                    </div>
                </button>
            </div>
            <div
                v-if="currentTab===null || currentTab==='completed'"
                class="input-container__filter"
            >
                <div
                    class="input-container__filter-items"
                    @click="showFilterInput=!showFilterInput"
                >
                    <div>
                        Фильтр
                    </div>
                    <div>
                        <img
                            src="/js/assets/img/filter.svg"
                            alt=""
                        >
                    </div>
                </div>
                <div
                    v-if="showFilterInput"
                    class="input-container__filter-inputs"
                >
                    <div class="input-container__filter-input-group">
                        <label for="date-from">От</label>
                        <input type="date" id="date-from" :value="today" placeholder="От">
                    </div>
                    <div class="input-container__filter-input-group">
                        <label for="date-to">До</label>
                        <input type="date" id="date-to" placeholder="До">
                    </div>
                    <button>Показать</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {computed, ref, watch} from "vue";

const props = defineProps({
    searchQuery: String,
    isHidden: Boolean
});
const emit = defineEmits(['update-search-query', 'toggleHidden']);

const localSearchQuery = ref(props.searchQuery);
const showFilterInput = ref(false);
const today = new Date().toISOString().split('T')[0];

watch(localSearchQuery, (newValue) => {
    emit('update-search-query', newValue);
});

const createNewMeeting = () => {
    window.location.href = '/new_meeting';
};
const currentTab = computed(() => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('tab');
});
</script>

<style scoped lang="scss">

@media (max-width: 1031px) {
    .main-page-layout {
        margin-bottom: 50px !important;
        display: unset !important;
    }

    .main-page-layout__input-container {
        width: unset !important;
        margin: unset !important;
        display: block !important;
    }

    .input-container__search {
        width: 99% !important;
        height: 100px !important;
        margin-bottom: 50px !important;
        border: #888888 1px solid !important;
    }

    .input-container__search img[data-v-4eaff6ac] {
        width: 50px !important;
        height: 50px !important;
    }
}

.main-page-layout {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;

    .main-page-layout__title {
        text-align: center;
        margin: 20px 0;
    }
}

.main-page-layout__input-container {
    width: 70%;
    margin: 0 auto 30px auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
}

.input-container__search {
    width: 70%;
    height: 50px;
    border-radius: 5px;
    position: relative;

    .input-container__search-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        border: 1px solid #CFCED4;
        padding-left: 10px;
        outline: none;
    }

    img {
        position: absolute;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
    }
}

.input-container__btn {
    .input-container__btn-add {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: #6C11C9;
        color: white;
    }
}

.input-container__filter {
    font-size: 20px;
    cursor: pointer;
    position: relative;

    .input-container__filter-items {
        display: flex;
        align-items: center;
    }

    .input-container__filter-inputs {
        display: flex;
        align-items: center;
        flex-direction: column;
        position: absolute;
        bottom:-160px;
        z-index: 1;
        gap: 10px;
        margin-top: 20px;
        padding: 10px;
        border: 1px solid #CFCED4;
        border-radius: 5px;
        background-color: #f9f9f9;

        .input-container__filter-input-group {
            display: flex;
            align-items: center;
            gap: 5px;

            label {
                font-size: 16px;
                color: #333;
            }

            input[type="date"] {
                padding: 10px;
                border: 1px solid #CFCED4;
                border-radius: 5px;
                outline: none;
                font-size: 16px;
                color: #333;
                background-color: #fff;

                &:focus {
                    border-color: #6C11C9;
                }
            }
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #6C11C9;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;

            &:hover {
                background-color: #5a0fa9;
            }
        }
    }
}
</style>
