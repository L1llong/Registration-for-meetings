<template>
    <div class="second-header">
        <div class="second-header__navbar">
            <ul class="header-list">
                <li class="header-list__item test">
                    <div class="list__item-content ">
                        <a href="#" class="content__link active ">Запланированные</a>
                    </div>
                    <div class="list__item-content-count none">
                        4
                    </div>
                </li>
                <li class="header-list__item">
                    <div class="list__item-content">
                        <a href="#" class="content__link">Черновики</a>
                    </div>
                    <div class="list__item-content-count">
                        4
                    </div>
                </li>
                <li class="header-list__item">
                    <div class="list__item-content">
                        <a href="#" class="content__link">Корзина</a>
                    </div>
                    <div class="list__item-content-count">
                        4
                    </div>
                </li>
                <li class="header-list__item">
                    <div class="list__item-content">
                        <a href="#" class="content__link">Завершенные</a>
                    </div>
                    <div class="list__item-content-count">
                        4
                    </div>
                </li>
            </ul>

            <div class="header-sort">
                <div class="header-sort__item">
                    |
                </div>
                <img src="/js/assets/img/sort.png" alt="" class="header-sort__icon">
                <div class="header-sort__item">
                    Фильтр
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>

</script>

<style lang="scss">
body {
    font-family: 'Inter', sans-serif;
    font-size: 24px;
}

.header-list {
    list-style-type: none;
    display: flex;
    color: black;
    font-size: 24px;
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
    width: 70%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 24px;
}
.content__link{
    text-decoration: none;
    color: black;;
}
.test {
    background-color: #9A41FE;
    color: white;
}
.active{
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
.header-sort{
    display: flex;
    gap: 20px;
    align-items: center;
}

.none {
    display: none;
}
.header-sort__icon{
    width: 25px;
    height: 20px;
}
</style>
