<template>
    <div class="block">
        Hello from <span>future</span> main page!
        <img src="../../../assets/img/logo.png" alt="" class="logo__image">
        <second-level-header></second-level-header>
    </div>
</template>

<script setup>

import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.block {
    color: red;

    span {
        color: blue;
    }
}

</style>
