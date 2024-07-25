<template>
    <DefaultHeader :username="props.username"/>
    <div class="container">
        <slot></slot>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";

const props = defineProps({
    username: String,
});
</script>

<style lang="scss">
@import "../../assets/styles/scss/reset.scss";

.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
    font-weight: bold;
	margin-top: 100px;
}
</style>
