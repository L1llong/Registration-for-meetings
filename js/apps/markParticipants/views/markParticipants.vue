<template>
    <DefaultHeader/>
    <div class="markParticipants">
        <div class="markParticipants__header">
            <h1>Совещание у Раиса Республики Алтынстан</h1>
            <button>Начать отметку</button>
        </div>
        <input data-v-630cfbf1="" class="search" type="search" placeholder="Найти по имени">
    </div>
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
</script>

<style lang="scss">
@import "../../../assets/styles/scss/reset.scss";
@media (max-width: 992px) {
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
    .markParticipants {
        width: 100%;
        font-size: 30px;
        button {
            font-size: 50px;
        }
    }
}
.markParticipants{
    padding: 0 20px;
    margin-top: 50px;
}

.markParticipants__header {
    display: flex;
    align-items: center;
    justify-content: space-between;

}
button {
    color: white;
    background-color: #6C11C9;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 20px;
}

</style>
