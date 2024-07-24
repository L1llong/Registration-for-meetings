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

@media (min-width: 1032px) {
    .container {
        margin-top: 100px;
    }
}

.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
    font-weight: bold;
}
</style>
