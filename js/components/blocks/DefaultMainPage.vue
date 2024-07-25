<template>
    <div class="default-main-page">
        <div class="default-main-page__content">
            <img
                src="/js/assets/img/main-page-default.png"
                alt="Картинка с людьми"
            >
            <div class="content__title">
                Создайте новое собрание
            </div>
            <div class="content__subtitle">
                Добавьте гостей по одному или используйте шаблон,
                <br>
                чтобы добавить сразу много гостей
            </div>
            <div class="content__button">
                <a href="/new_meeting">
                    Добавить новое собрание
                </a>
            </div>
        </div>
    </div>
</template>

<script>

</script>

<style scoped lang="scss">
.default-main-page{
    display: flex;
    justify-content: center;

}
.default-main-page__content{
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
