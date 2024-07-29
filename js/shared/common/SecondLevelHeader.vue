<template>
    <div class="second-header">
        <div class="second-header__navbar">
            <ul class="header-list">
                <li
                    v-for="item in headerItems"
                    :key="item.path"
                    :class="{ active: isActive(item.path) }"
                    class="header-list__item"
                >
                    <div class="list__item-content">
                        <a
                            :href="item.path"
                            class="content__link"
                        >
                            {{ item.label }}
                        </a>
                    </div>
                    <div
                        :class="{ active_count: isActive(item.path) }"
                        class="list__item-content-count"
                    >
                        {{ item.count }}
                    </div>
                </li>
            </ul>
            <!--            <div class="sort-block">
                            <div class="header-sort">
                                <div class="header-sort__item">|</div>
                                <img @click="onSortedItem" src="/js/assets/img/sort.png" alt="" class="header-sort__icon">
                                <div class="header-sort__item">Фильтр</div>
                            </div>
                            <ul class="sort__list sorted" id="sort__list">
                                <li>Имя</li>
                                <li>Дата</li>
                                <li>Статус</li>
                            </ul>
                        </div>-->
        </div>
    </div>
</template>

<script setup>
import {ref, computed, onMounted} from 'vue';

const props = defineProps({
    countArray: {
        type: Array,
        default: () => []
    }
});

const currentPath = ref(window.location.pathname + window.location.search);

const isActive = (path) => {
    return currentPath.value === path;
};

onMounted(() => {
    window.addEventListener('popstate', () => {
        currentPath.value = window.location.pathname + window.location.search;
    });
});

const headerItems = computed(() => [
    {path: '/main_page', label: 'Запланированные', count: props.countArray[0]},
    {path: '/main_page?tab=drafts', label: 'Черновики', count: props.countArray[1]},
    {path: '/main_page?tab=basket', label: 'Корзина', count: props.countArray[2]},
    {path: '/main_page?tab=completed', label: 'Завершенные', count: props.countArray[3]}
]);
</script>

<style lang="scss">

@media (max-width: 1031px) {

  .second-header {
    display: none !important;
  }
  .input-container__btn {
    display: none !important;
  }
}

body {
    font-family: 'Inter', sans-serif;
    font-size: 24px;
}

.header-list {
    padding: 0;
    list-style-type: none;
    display: flex;
    color: black;
    font-size: 24px;
    width: 80%;
    justify-content: center;
    gap: 40px;
}

.header-list__item {
    text-align: center;
    padding: 8px 12px;
    border-radius: 15px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.second-header__navbar {
    width: 85%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.content__link {
    text-decoration: none;
    color: black;;
}


.active {
    background-color: #9A41FE;

    a {
        color: white;
    }

.active {
    color: white;
}

.list__item-content-count {
    background-color: #6C11C9;
    color: white;
    width: 15px;
    height: 15px;
    padding: 4px;
    font-size: 12px;
    border-radius: 50%;
}

.header-sort {
    display: flex;
    gap: 20px;
    align-items: center;
    position: relative;
}

.sort-block {
    position: relative;
}

.sorted {
    position: absolute;
    top: 20px;
    left: 10px;
    list-style-type: none;
}

.active_count {
}

.header-sort__icon {
    width: 25px;
    height: 20px;
}

.sort__list {
    display: none;
    list-style-type: none;
    font-size: 12px;
    position: absolute;
}

.sort__list-view {
    display: block;
}
</style>
