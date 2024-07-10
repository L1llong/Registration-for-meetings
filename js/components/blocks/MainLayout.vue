<template>
        <DefaultHeader/>
    <div class="container">
        <slot>

        </slot>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";
</script>

<style lang="scss" scoped>
//.container {
//    font-size: 14px;
//
//    color: black;
//}
.container {
    font-size: 14px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
}

</style>
