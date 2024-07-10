<template>
    <MainLayout>
<!--        <div class="block">-->
<!--            <DefaultHeader :username="props.username"/>-->
<!--            Hello from <span>future</span> main page!-->
<!--        </div>-->

    </MainLayout>

</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import GuestList from "../../../components/blocks/GuestList.vue";
const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});

</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.block {
    color: black;
    width: 100vw;
    height: 100vh;
    span {
        color: blue;
    }
}
</style>
