<template>
<!--    <div>-->
<!--        <input type="checkbox" v-model="checked" @change="sendCheckboxState" />-->
<!--        <h1>test</h1>-->
<!--    </div>-->
</template>

<script setup>
// import { ref, onMounted, onUnmounted } from 'vue';
//
// const checked = ref(false);
// const ws = new WebSocket('ws://172.18.141.119:8009');
//
// const sendCheckboxState = () => {
//     ws.send(JSON.stringify({ checked: checked.value }));
// };
//
// onMounted(() => {
//     ws.onmessage = (event) => {
//         const data = JSON.parse(event.data);
//         checked.value = data.checked;
//     };
//
//     ws.onopen = () => {
//         console.log('WebSocket connection established');
//     };
//
//     ws.onerror = (error) => {
//         console.error('WebSocket error:', error);
//     };
//
//     ws.onclose = () => {
//         console.log('WebSocket connection closed');
//     };
// });
//
// onUnmounted(() => {
//     ws.close();
// });
</script>
