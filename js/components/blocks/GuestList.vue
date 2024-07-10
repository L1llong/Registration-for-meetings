<template>
    <div class="guest__page">
        <div class="guest__container">
            <div class="guest__container-layout">
                <h1>Список гостей</h1>
                <div class="input__btn-container">
                    <div class="container__search">
                        <input v-model="search" class="container__search-input" type="text" placeholder="Найти по ФИО">
                        <img src="/js/assets/img/search.png" alt="">
                    </div>
                    <div class="guest__btn">
                        <button @click="hidden=!hidden">Добавить нового гостя</button>
                    </div>
                </div>

            </div>
            <div v-if="filteredGuests.length>0" class="guest__container__table">
                <table class="guest-list">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>ФИО</th>
                        <th>Должность</th>
                        <th>Заместители</th>
                    </tr>
                    </thead>
                    <tbody >
                    <!--@delete="deleteGuest(guest.id)"-->
                    <GuestListItem v-for="guest in filteredGuests" :key="guest.id" :item="guest"/>
                    </tbody>
                </table>
            </div>
            <div v-else class="list__else">
                <h2>Похоже, таких гостей нет</h2>
            </div>
        </div>
    </div>
    <div v-show="hidden" class="modal__container">
        <div class="modal__container-content">
            <img @click="hidden=!hidden" src="/js/assets/img/exit.png">
            <h1>Новый гость</h1>
            <div>
                <input type="text" v-model="newGuest.fullName" value="{{newGuest.fullName}}" placeholder="ФИО">
            </div>
            <div>
                <input type="text" v-model="newGuest.fullName" value="{{newGuest.fullName}}" placeholder="Должность">
            </div>


        </div>
        <div class="modal__container-bg" @click="hidden=!hidden">

        </div>
    </div>
</template>

<script>
import GuestListItem from "../item/GuestListItem.vue";
import { defineComponent,computed,ref } from "vue";
export default defineComponent({
    components: { GuestListItem },
    setup() {
        const hidden=ref(false);
        const search=ref('');
        const newGuest=ref({
            fullName:'',
            position:'',
            assintance:[]
        })
        const guests = [
            {
                id: 1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 2, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 3, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 4, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 5, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 6, fullName: 'Хитрый Иван Алексеевич', position: 'Управляющая компания', assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },]

        const filteredGuests = computed(() => {
            if (search.value === '') {
                return guests;
            } else {
                return guests.filter(item =>
                    item.fullName.toLowerCase().includes(search.value.toLowerCase())
                );
            }
        });
        const deleteGuest=(id)=>{
            const index= guests.findIndex((item)=>item.id===id)
            if(index!==-1){
                guests.splice(index,1)
            }
        }

        return {
            guests,
            search,
            filteredGuests,
            hidden,
            newGuest
        };
    }
});
</script>

<style lang="scss">
.guest__page{
    font-size: 16px;
}
.guest__container{
    font-weight: 600;

}
.guest__container-layout {
    margin: 32px 0;
    h1 {
        text-align: center;
    }
}

.container__search {
    width: 60%;
    height: 50px;
    border-radius: 5px;

    position: relative;

    &-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        padding: 10px 5px 0 5px;
        border-color: #CFCED4;
    }

    img {
        position: absolute;
        top: 60%;
        transform: translateY(-60%);
        right: 0;
    }
}

.guest__container {
    width: 80%;
    margin: 0 auto;
}

.guest-list {
    width: 100%;
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.guest-list th {
    color: #666;
    text-align: left;
    padding: 8px;
}

.guest-list td {
    border-bottom: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.guest-list tr:last-child td {
    border-bottom: none;
}
.guest__btn{
& button{
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #EFEBF4;
    color:#3A0078
}

}
.input__btn-container{
    margin: 30px 0;
    display: flex;
    align-items: center;
    justify-content: space-around;
}
.list__else{
    & h2{
        text-align: center;
        font-style: italic;
        margin-top: 40px;
    }
}
.modal__container{
    position: fixed;
    top:0;
    left: 0;
    width:1550px;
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
    width: 30%;
    min-height: 500px;
    background-color: white;
    z-index: 1;
    margin: 96px auto;
    border-radius: 20px;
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

</style>
