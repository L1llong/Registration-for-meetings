<template>
  <header class="default-header">
    <img src="/js/assets/img/logo.png" alt="" class="logo__image">
    <nav class="header-menu">
      <ul>
        <li><a href="/main_page">Собрания</a></li>
        <li><a href="/guestlist">Список гостей</a></li>
        <li><a href="/templs">Шаблон</a></li>
      </ul>
    </nav>
    <div class="user-menu">
      <img src="/js/assets/img/User.svg" alt="user" class="user-menu__img">
      <p>{{ props.username }}</p>
      <img src="/js/assets/img/Vector.svg" alt="user" class="user-menu__img">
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
}

.default-header {
  font-size: 24px;
  box-shadow: 0 3px 5px grey;
  //display: grid;
  //grid-template-columns: 20% 60% 20%;
  //align-items: center;
  //padding-left: 20px;
  //padding-right: 20px;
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
  //display: flex;
  //flex-direction: row;
  //align-items: center;
  //margin-left: auto;
  //margin-right: auto;
  display: flex;
  align-items: center;
  margin-left: auto;
}

img.user-menu__img {
  //width: 24px;
  //margin: 8px;
}

img.user-menu__expand {
  cursor: pointer;
}
</style>
