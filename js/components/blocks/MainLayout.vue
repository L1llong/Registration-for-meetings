<template>
    <DefaultHeader :username="props.username" :isAdmin="isAdmin"/>
    <div class="container">
        <slot></slot>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";

const props = defineProps({
    username: String,
    isAdmin: Boolean,
});
</script>

<style lang="scss">
@import "../../assets/styles/scss/reset.scss";

@media (max-width: 1031px) {
    .container {
        margin: 0 0 0 35px !important;
        color: unset !important;
        font-weight: unset !important;
        margin-top: 100px;
    }
}

.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    margin-top: 100px;
    color: black;
    font-weight: bold;
	margin-top: 100px;
}
</style>
