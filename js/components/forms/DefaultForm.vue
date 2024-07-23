<template>
    <slot></slot>
</template>

<script setup>

</script>

<style lang="scss">
.register-container div, .login-container div {
    width: 250px;
    border-radius: 20px;
    border: 1px solid #b6b6b6;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: absolute;
    top: 25%;
    padding: 16px;
    box-shadow: 0 3px 5px grey;
}

input[type=text], input[type=password] {
    padding: 15px;
    margin: 5px 0 22px 0;
    display: inline-block;
    border: none;
    background: #f1f1f1;
    font-weight: normal;
    text-align: center;
}

input[type=text]:focus, input[type=password]:focus {
    background-color: #F8F1FF;
    outline: none;
}

button[type=submit] {
    background-color: #6C11C9;
    color: white;
    padding: 8px 28px;
    margin: 8px;
    border: none;
    cursor: pointer;
    opacity: 0.9;
    transition: 0.25s;
    border-radius: 20px;
    font-weight: normal;
}

button[type=submit]:hover {
    opacity: 1;
}
</style>
