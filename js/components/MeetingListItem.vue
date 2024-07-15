<template>
<tr class="meeting-list-item">
    <td>
        <input type="checkbox">
    </td>
    <td>
        {{meeting.name}}
    </td>
    <td>
        {{meeting.place}}
    </td>
    <td>
        {{meeting.date}}
    </td>
    <td>
        {{meeting.startTime}}
    </td>
    <td>
        {{meeting.guestsCount}}
    </td>
    <td>
        <img src="/js/assets/img/ellipsis.svg" alt="...">
    </td>
</tr>
</template>
<script setup>
const props=defineProps({
    meeting: {
        type: Object,
        required: true
    }
});
</script>

<style scoped lang="scss">

</style>
