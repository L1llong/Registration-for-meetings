<template>
    <div class="default-main-page">
        <MainPageLayout
            :start-date = "startDate"
            :end-date = "endDate"
            @meetings-changed = "$emit('meetingsChanged', $event)"
        />
        <div class="default-main-page__content">
            <img
                src="/js/assets/img/main-page-default.svg"
                alt="Картинка с людьми"
            >
            <div class="content__title">
                Создайте новое собрание
            </div>
            <div class="content__subtitle">
                Не нашлось собраний за заданный период,
                <br>
                попробуйте изменить или создайте новое
            </div>
            <div class="content__button">
                <a href="/new_meeting">
                    Добавить новое собрание
                </a>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainPageLayout from "./MainPageLayout.vue";
const props= defineProps({
    startDate: {
        type: String,
        required: true
    },
    endDate: {
        type: String,
        required: true
    }
});
const emit = defineEmits(['meetingsChanged'])
</script>

<style scoped lang="scss">
.default-main-page{
    align-items: center;

}
.main-page-layout{
    margin-bottom: 0;
}
.default-main-page__content{
    margin:0 auto;
    width:40%;
    & img{
        width: 100%;
    }
}
.content{
    &__title {
        font-size: 24px;
        text-align: center;
        margin-top: 32px;
    }
    &__subtitle {
        text-align: center;
        margin-top: 16px;
        color: #77767E;
    }
    &__button {
        display: flex;
        justify-content: center;
        margin-top: 32px;

        & a {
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
