<template>
    <div v-show="hidden" class="modal__container">
        <div class="modal__container-content">
            <img @click="$emit('toggleHidden')" src="/js/assets/img/exit.png">
            <h1>Новый гость</h1>
            <div class="content__input">
                <input type="text" v-model="newGuest.fullName" placeholder="ФИО">
            </div>
            <div class="content__input">
                <input type="text" v-model="newGuest.position" placeholder="Должность">
            </div>
            <div v-if="newGuest.fullName.length > 0 && newGuest.position.length > 0" class="content__checkbox">
                <input @click="$emit('toggleCheckbox')" type="checkbox" class="checkbox">
                <span>Добавить заместителя</span>
            </div>
            <div class="assistance__block" v-if="checkboxOn">
                <h2 class="assistance__block-h2">Заместители</h2>
                <div class="assistance__block-form">
                    <div class="assistance__block-input">
                        <div class="content__input">
                            <input type="text" v-model="assistance.fullName" placeholder="ФИО">
                        </div>
                        <div class="content__input">
                            <input type="text" v-model="assistance.position" placeholder="Должность">
                        </div>
                    </div>
                    <div class="assistance__block-btn">
                        <button @click="addAssistance">+</button>
                    </div>
                </div>
                <div class="assistance__list">
                    <div class="assistance__list-item" v-for="assistant in newGuest.assistance" :key="assistant.id">
                        {{ assistant.fullName }} - {{ assistant.position }}
                    </div>
                </div>
            </div>
            <div class="content__btn">
                <button @click="$emit('createGuest', newGuest)">Создать</button>
            </div>
        </div>
        <div class="modal__container-bg" @click="$emit('toggleHidden')"></div>
    </div>
</template>

<script>
export default {
    props: {
        hidden: Boolean,
        newGuest: Object,
        assistance: Object,
        checkboxOn: Boolean,
        guests: Array
    },
    methods: {
        addAssistance() {
            const newAssistant = {
                id: this.newGuest.assistance.length + 1,
                fullName: this.assistance.fullName,
                position: this.assistance.position,
            };
            this.newGuest.assistance.push(newAssistant);
            this.assistance.fullName = '';
            this.assistance.position = '';
        }
    }
}
</script>



<style lang="scss">
.modal__container{
    position: fixed;
    top:0;
    left: 0;
    width:100%;
    height: 100%;
}
.modal__container-bg{
    position: absolute;
    top:0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: gray;
    opacity: 0.8;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    z-index: 0;
}
.modal__container-content{
    position: relative;
    width: 25%;
    min-width: 300px;
    background-color: white;
    z-index: 1;
    margin: 6% auto;
    border-radius: 20px;
    padding-bottom: 30px;
    & img{
        position: absolute;
        top:10px;
        right: 10px;
    }
    & h1{
        text-align: center;
        padding-top: 20px;
    }

}
.content__checkbox{
    width: 70%;
    margin: 0 auto;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    & span{
        margin-left: 10px;
        font-size: 16px;
    }
    & input{
        width: 20px;
        height: 20px;
    }
}
.content__input {
    width: 75%;
    margin: 0 auto;
    margin-bottom: 30px;
    & input {
        width: 100%;
        height: 40px;
        border: none;
        background-color: #F8F1FF;
        border-radius: 5px;
        &::placeholder {
            padding-left: 16px;
        }
        &:focus {
            border: 1px solid #666;
            box-shadow: none;
        }
    }
}
.content__btn{
    width: 30%;
    margin: 0 auto;
    & button{
        width: 100%;
        height: 30px;
        border: none;
        border-radius: 5px;
        background-color: #9A41FE;
        color:white;
        min-width: 80px;
    }
}
.assistance__block{
    margin-top: 20px;
    &-h2{
        text-align: center;
    }
    .assistance__block-input{
        width: 80%;
        height: 80%;
    }
    & .assistance__block-h2{
        text-align: center;
    }
    & .assistance__block-form{
        display: flex;
        align-items: center;
        width: 90%;
        margin:0 auto;
    }
    .assistance__block-btn{
        & > button{

            background-color:#9A41FE;
            color:white;
            border: none;
            border-radius: 5px;
            width: 24px;
            height: 24px;
        }

    }
}
.assistance__list {
    width: 80%;
    margin: 0 auto;
    padding: 0;
    list-style: none;

    .assistance__list-item {
        text-align: center;
        width: 60%;

        &:last-child {
            margin-bottom: 20px;
        }
    }
}
</style>
