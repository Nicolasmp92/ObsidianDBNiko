<template>
   <div>
        <div>
            <h1>HOLA A TODOS</h1>
        </div>

   </div>


</template>

<script>
    import axios from 'axios';

    export default {


        created() {
            console.log( this.registrosProcesos());

        },


        data: {
           procesos: [],
        },



        methods:{

            registrosProcesos(){
                axios.get('ProcesosVivo/Cerezas/VueVivo')
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    console.log(error.response);
                });
            }

        }

    }
</script>
