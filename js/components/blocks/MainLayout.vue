<template>
    <DefaultHeader :username="props.username"/>
    <div class="container">
        <slot>
            <GuestList></GuestList>
        </slot>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";
import GuestList from "./GuestListPage.vue";
const props = defineProps({
    username: String,
});
</script>

<style lang="scss" scoped>
@import "../../assets/styles/reset.css";
.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
    font-weight: bold;
}
</style>
