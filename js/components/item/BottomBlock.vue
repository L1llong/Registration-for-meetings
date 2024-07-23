<template>
    <div class="comment">
        <span>
            Комментарий:
        </span>
        <input
            type="text"
            placeholder="Введите комментарий"
            class="input input-comment"
        >
    </div>
    <br>
    <button
        class="mark-btn"
        @click="$emit('close-markModal')"
    >
        Отметить
    </button>
</template>
