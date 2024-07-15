<template>
    <div class="meeting-main-page">

    </div>
</template>

<script setup>
const props=defineProps({

});
</script>

<style scoped lang="scss">
.default-main-page{
    display: flex;
    justify-content: center;
    margin-bottom: 32px;
}
.default-main-page__content{
    width:40%;
    & img{
        width: 100%;
    }
}
.content{
    .content__title {
        font-size: 24px;
        text-align: center;
        margin-top: 32px;
    }
    .content__subtitle {
        text-align: center;
        margin-top: 16px;
        color: #77767E;
    }
    .content__button {
        display: flex;
        justify-content: center;
        margin-top: 32px;

        .content__button a {
            text-decoration: none;
            background: #6C11C9;
            color:white;
            border-radius: 5px;
            display: flex;
            align-items: center;
            border: none;
            padding: 10px 20px;
        }
    }
}
</style>
