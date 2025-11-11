<template>
    <li class="c-header-nav-item dropdown">
        <a class="c-header-nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="cil-bell"></i>
            <span class="badge badge-danger ml-auto" v-if="notifications.length > 0">{{ notifications.length }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right pt-0">
            <div class="dropdown-header bg-light py-2"><strong style="color: #36A2EB">Notificaciones</strong></div>
            <div v-if="notifications.length > 0">
                <li v-for="item in listar" :key="item.id">
                    <a class="dropdown-item" href="#" @click="read_at(item.data.datos.subject)">
                        <i class="cil-envelope-closed"></i>&nbsp;&nbsp;&nbsp; {{ item.data.datos.subject }}
                        <!--<span class="ml-3 pull-right text-muted text-sm">{{ item.created_at.diffForHumans() }}</span>-->
                    </a>
                </li>
            </div>
            <div v-else>
                <a>
                    <span>&nbsp;&nbsp;<i class="cil-envelope-open"></i>&nbsp;&nbsp;Sin Notificaciones</span>
                </a>
            </div>
        </div>
    </li>

    
</template>
<script>
    export default {
        props : ['notifications'],
        data(){
            return {
                arrayNotifications:[]
            }
        },
        computed:{
            listar: function(){
                //return this.notifications; 
                //this.arrayNotifications = Object.values(this.notifications[0]);
                if (this.notifications == '') {
                    return this.arrayNotifications = [];
                } else {
                    // Capturo la ultima notificacion agregada
                    this.arrayNotifications= Object.values(this.notifications);

                    // Validacion por indice fuera de rango
                    //if (this.arrayNotifications.length > 3) {
                        // Si el tamaño es > 3 Es cuando las notificaciones son obtenidas del mismo servidor
                    //    return Object.values(this.arrayNotifications[4]);
                    //} else {
                        // Si el tamaño es > 3 Es cuando las notificaciones son obtenidas desdel el canal privado ()
                        return Object.values(this.arrayNotifications);
                    //}
                }
            }
        },
        methods : {
            read_at(){
                
            }
        }
    }
</script>