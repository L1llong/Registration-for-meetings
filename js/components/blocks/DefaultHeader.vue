<template>
    <header class="default-header">
        <a href="/main_page">
            <img
                src="/js/assets/img/logo.png"
                alt=""
                class="logo__image"
            >
        </a>
        <nav class="header-menu">
            <ul>
                <li>
                    <a href="/main_page">
                        Собрания
                    </a>
                </li>
                <li>
                    <a href="/guestlist">
                        Список гостей
                    </a>
                </li>
                <li>
                    <a href="/templs">
                        Шаблоны
                    </a>
                </li>
            </ul>
        </nav>
        <div class="user-menu">
            <img
                src="/js/assets/img/User.svg"
                alt="user"
                class="user-menu__img"
            >
            <p>
                {{ username }}
            </p>
            <img
                src="/js/assets/img/Vector.svg"
                alt="user"
                class="user-menu__img user-menu__expand"
                @click="toggleMenu"
            >
            <div
                v-show="showMenu"
                class="dropdown-menu"
            >
                <a
                    v-show="isAdmin"
                    href="/admin"
                    class="dropdown-item"
                >
                    Панель администратора
                </a>
                <a
                    href="/logout"
                    class="dropdown-item"
                >
                    Выйти
                </a>
            </div>
        </div>
    </header>
</template>

<script setup>
import {ref} from 'vue';

const props = defineProps({
    username: {
        type: String,
        default: () => 'Фамилия И.О.'
    },
    isAdmin: {
        type: Boolean,
        default: () => false,
    },
});

const showMenu = ref(false);

const toggleMenu = () => {
    showMenu.value = !showMenu.value;
};
</script>

<style lang="scss" scoped>

@media (max-width: 1031px) {
    .default-header {
        width: 100%;
        font-size: 50px !important;

        nav.header-menu {
            display: unset;
            margin-left: unset;
        }

        ul li:nth-child(n+2) {
            display: none;
        }

        img.user-menu__img {
            width: 50px;
        }
    }

    .dropdown-menu {
        top: 150px !important;
        font-size: unset !important;
        right: 0 !important;
    }
}

@media (min-width: 1032px) {
    .default-header {
        top: 0;
        position: fixed;
        background: white;
        z-index: 1000;
        width: 98%;
    }
}

.default-header {
    font-size: 24px;
    box-shadow: 0 3px 5px grey;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

nav.header-menu {
    display: flex;
    margin-left: auto;
}

nav.header-menu ul {
    display: flex;
    gap: 120px;
    margin: 0;
    padding: 0;
    align-items: center;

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
    align-items: center;
    margin-left: auto;
}

img.user-menu__img {
    width: 24px;
    margin: 8px;
}

img.user-menu__expand {
    cursor: pointer;
}

.dropdown-menu {
    position: absolute;
    background-color: white;
    box-shadow: 0 3px 5px grey;
    z-index: 1;
    top: 85px;
    right: 30px;
    font-size: 16px;
    min-width: 180px;
    text-align: center;
}

.dropdown-menu .dropdown-item {
    display: block;
    padding: 12px 16px;
    text-decoration: none;
    color: black;
    transition-duration: 0.25s;
}

.dropdown-menu .dropdown-item:hover {
    background-color: #EFEBF4;
}
</style>
