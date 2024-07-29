<template>
    <div
        class="modal-mask"
        @click.stop
    >
        <div class="modal-wrapper">
            <div class="modal-container">
                <p>
                    <span class="info">
                        {{ message }}
                    </span>
                    <br>
                    Подтвердите,пожалуйста.
                    <br>
                </p>
                <div class="modal-footer">
                    <button @click="$emit('cancel')">
                        Отменить
                    </button>
                    <button @click="$emit('confirm')">
                        Подтвердить
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    message: {
        type: String,
        required: true
    }
});
</script>

<style scoped lang="scss">
.modal-mask {
    position: fixed;
    z-index: 9998;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: table;
    transition: opacity 0.3s ease;
}

.modal-wrapper {
    display: table-cell;
    vertical-align: middle;
}

.modal-container {
    width: 300px;
    margin: 0px auto;
    padding: 20px 30px;
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.33);
    transition: all 0.3s ease;
    font-family: Helvetica, Arial, sans-serif;
    text-align: center;
    font-weight: normal;
}

.modal-footer {
    display: flex;
    justify-content: space-between;

    button {
        background-color: #EFEBF4;
        color: #3A0078;
        border-radius: 10px;
        border: none;
        padding: 10px 20px;
        transition: 0.3s;
    }

    button:hover {
        background-color: #e7e3f5;
    }
}
.info{
    color:red;
    margin-bottom: 20px;
}
</style>
