<template>
    <header class="default-header">
        <img src="/js/assets/img/logo.png" alt="" class="logo__image">
        <nav class="header-menu">
            <ul>
                <li><a href="#">Собрания</a></li>
                <li><a href="#">Список гостей</a></li>
                <li><a href="#">Шаблон</a></li>
            </ul>
        </nav>
        <div class="user-menu">
            <img src="/js/assets/img/user.png" alt="user" class="user-menu__img">
            <p>{{ props.username }}</p>
            <img src="/js/assets/img/expand.png" alt="user" class="user-menu__img">
        </div>
    </header>
</template>

<script setup>
const props = defineProps({
    username: {
        type: String,
        default: () => 'Фамилия И.О.'
    },
});
</script>

<style lang="scss" scoped>
.default-header {
    height: 10%;
    width: 100vw;
    border-bottom: solid 1px #dddddd;
    font-size: 24px;
    display: grid;
    grid-template-columns: 20% 60% 20%;
    align-items: center;
    padding: 0 20px;

}
nav.header-menu {
    display: flex;
    justify-content: space-between;
}
nav.header-menu ul {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 120px;
    li {
        list-style: none;
        a {
            text-decoration: none;
            color: black;
        }
    }
}
div.user-menu {
    display: flex;
    flex-direction: row;
    align-items: center;
}
img.user-menu__img {
    width: 24px;
}
</style>
