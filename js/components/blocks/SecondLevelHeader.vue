<template>
    <div class="second-header">
        <div class="second-header__navbar">
            <ul class="header-list">
                <li class="header-list__item test">Запланированные</li>
                <li class="header-list__item">Черновики</li>
                <li class="header-list__item">Корзина</li>
                <li class="header-list__item">Завершенные</li>
            </ul>
            <div class="header-sort">
                | Фильтр
            </div>
        </div>
    </div>
</template>

<script setup>

</script>

<style lang="scss" scoped>
.header-list{
    list-style-type: none;
    display: flex;
    gap:50px;
    color:black;
}
.header-list__item{
    text-align: center;
    padding: 12px 8px;
    border-radius: 15px;
}
.second-header__navbar{
    width: 80%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
}
.test{
    background-color: #9A41FE;
    color: white;
}
</style>
