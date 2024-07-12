<template>
    <MainLayout>
        <div>
            <textarea v-model="text"></textarea>
            <button @click="saveDocument('pdf')">Сохранить как PDF</button>
            <button @click="saveDocument('docx')">Сохранить как Word</button>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";

const text = '';

const saveDocument = (format) => {
    fetch('/generate-document', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ text: text, format: format })
    }).then(response => {
        console.log(response);
    })
    .catch(error => {
        console.error(error);
    });
}
</script>

<style scoped lang="scss">
@import "../../../assets/styles/reset.css";

</style>
