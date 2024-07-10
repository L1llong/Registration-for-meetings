<template>
    <div class="container">
        <DefaultHeader/>
        <GuestList></GuestList>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";
import GuestList from "./GuestList.vue";
</script>

<style lang="scss" scoped>
.container {
    font-size: 14px;
    margin-left: 40px;
    margin-right: 40px;
    color: black;
}
</style>
