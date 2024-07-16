<template>
    <div class="second-header">
        <div class="second-header__navbar">
            <ul class="header-list">
                <li class="header-list__item" :class="{ active: isActive('/main_page') }">
                    <div class="list__item-content ">
                        <a href="/main_page" class="content__link" >Запланированные</a>
                    </div>
                    <div :class="{ active_count: isActive('/main_page') }" class="list__item-content-count">
                        4
                    </div>
                </li>
                <li class="header-list__item" :class="{ active: isActive('/main_page?tab=drafts') }">
                    <div class="list__item-content">
                        <a href="/main_page?tab=drafts" class="content__link" >Черновики</a>
                    </div>
                    <div :class="{ active_count: isActive('/main_page?tab=drafts') }" class="list__item-content-count">
                        4
                    </div>
                </li>
                <li class="header-list__item" :class="{ active: isActive('/main_page?tab=basket') }">
                    <div class="list__item-content">
                        <a href="/main_page?tab=basket" class="content__link" >Корзина</a>
                    </div>
                    <div :class="{ active_count: isActive('/main_page?tab=basket') }" class="list__item-content-count">
                        4
                    </div>
                </li>
                <li class="header-list__item" :class="{ active: isActive('/main_page?tab=completed') }">
                    <div class="list__item-content">
                        <a href="/main_page?tab=completed" class="content__link" >Завершенные</a>
                    </div>
                    <div :class="{ active_count: isActive('/main_page?tab=completed') }" class="list__item-content-count">
                        4
                    </div>
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const currentPath = ref(window.location.pathname + window.location.search);

const isActive = (path) => {
    return currentPath.value === path;
};

onMounted(() => {
    window.addEventListener('popstate', () => {
        currentPath.value = window.location.pathname + window.location.search;
    });
});
</script>

<style lang="scss">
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
    gap:40px;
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
    a{
        color: white;
    }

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
.sort-block{
    position: relative;
}
.sorted{
    position: absolute;
    top:20px;
    left:10px;
    list-style-type: none;
}
.active_count {
    display: none;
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
