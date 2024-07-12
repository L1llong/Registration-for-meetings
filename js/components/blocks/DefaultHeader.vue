<template>
    <header class="default-header">
        <img src="/js/assets/img/logo.png" alt="" class="logo__image">
        <nav class="header-menu">
            <ul>
                <li><a href="#">Собрания</a></li>
                <li><a href="/guestlist">Список гостей</a></li>
                <li><a href="/templs">Шаблон</a></li>
            </ul>
        </nav>
        <div class="user-menu">
            <img src="/js/assets/img/user.png" alt="user" class="user-menu__img">
            <p>{{ this.username }}</p>
            <img src="/js/assets/img/expand.png" alt="expand" class="user-menu__img user-menu__expand" >
        </div>
    </header>
</template>

<script>
export default {
    name: "DefaultHeader",
    props: {
        username: {
            type: String,
            default: () => 'Фамилия И.О.',
        }
    }
}
</script>

<style lang="scss" scoped>
.default-header {
    height: 92px;
    font-size: 24px;
    box-shadow: 0 3px 5px grey;
    display: grid;
    grid-template-columns: 20% 60% 20%;
    align-items: center;
    padding-left: 20px;
    padding-right: 20px;
}
nav.header-menu {
    display: flex;
    margin-left: auto;
    margin-right: auto;
}
nav.header-menu ul {
    display: flex;
    flex-direction: row;
    align-items: center;
    padding-left: 0;
    gap: 120px;
    li {
        list-style: none;
        padding: 8px 28px;
        transition: 0.5s;
        border-radius: 16px;
        a {
            text-decoration: none;
            color: black;
        }
    }
    li:hover {
        background-color: #EFEBF4;
        a {
            color: #3A0078;
        }
    }
}
div.user-menu {
    display: flex;
    flex-direction: row;
    align-items: center;
    margin-left: auto;
    margin-right: auto;
}
img.user-menu__img {
    width: 24px;
    margin: 8px;
}
img.user-menu__expand {
    cursor: pointer;
}
</style>
