<template>
    <main class="c-main" style="background-image: url('assets/img/Fondo_Formularios.jpg');">
            <!-- Breadcrumb -->
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"><b>Home</b></a></li>
                <li class="breadcrumb-item"><b>Notificaciones</b></li>
            </ol>
            <!-- GRILLA Y BUSCADOR -->
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <table class="table table-responsive-lg table-striped table-lg">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>De</th>
                                    <th>Asunto</th>
                                    <th>Recibido</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="notification in arrayCampos" :key="notification.id">
                                    <td>
                                        <template v-if="notification.read_at == null">
                                            <i class="cil-envelope-closed"></i>
                                        </template>
                                        <template v-else>
                                            <i class="cil-envelope-open"></i>
                                        </template>
                                    </td>
                                    <td>
                                        <template v-if="notification.read_at == null">
                                            <b><span v-text="notification.data.datos.from_to"></span></b>
                                        </template>
                                        <template v-else>
                                            <span v-text="notification.data.datos.from_to"></span>
                                        </template>
                                    </td>
                                    <td>
                                        <template v-if="notification.read_at == null">
                                            <b><span v-text="notification.data.datos.subject"></span></b>
                                        </template>
                                        <template v-else>
                                            <span v-text="notification.data.datos.subject"></span>
                                        </template>
                                    </td>
                                    <td>
                                        <template v-if="notification.read_at == null">
                                            <b><span v-text="notification.created_at"></span></b>
                                        </template>
                                        <template v-else>
                                            <span v-text="notification.created_at"></span>
                                        </template>
                                    </td>
                                    <td>
                                        <button type="button" @click="abrirModal('read_at', notification)" class="btn btn-success btn-md">
                                          <i class="cil-magnifying-glass"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!--MODAL DE INSERT Y UPDATE-->
            <div class="modal fade" tabindex="-1" :class="{'mostrar' : modal}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
                <div class="modal-dialog" role="document" style="max-width: 90%; top: 25px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" v-text="tituloModal"></h4>
                            <button type="button" class="close" @click="cerrarModal()" aria-label="Close" style="color: rgb(255, 255, 255);">
                                <span aria-hidden="true"><i class="cil-x"></i></span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div v-show="error" class="alert alert-danger">
                                <ul>
                                    <div v-for="error in errors" :key="error" v-text="error"></div>
                                </ul>
                            </div>

                            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label" for="email-input">Subjet</label>
                                    <div class="col-md-4">
                                        <input type="text" v-model="subject" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-1 form-control-label" for="text-input">Notificación</label>
                                    <div class="col-md-10">
                                        <textarea class="col-md-12" v-model="notification"  rows="20"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" @click="cerrarModal()">
                                <i class="cil-x"></i>&nbsp;Cerrar
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            
        </main>
</template>

<script>
    export default {
        props : ['ruta'],
        data (){
            return {
                // Declara todas la Variables GENERALES
                arrayCampos : [],
                modal : 0,
                tituloModal : '',
                tipoAccion : 0,
                error : 0,
                errors : [],

                //Paginacion GENERAL
                pagination : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'first_item' : 0,
                    'last_item' : 0,
                },
                offset : 3,

                //Busquda GENERAL
                busqueda : '',

                // Campos exclusivas del COMPONENTE
                subject : '',
                notification : ''
            }
        },
        computed:{
        },
        methods : {
            listarCampos (page, busqueda){
                let me = this;
                var url = this.ruta + '/notification';

                axios.get(url).then(function (response) {
                    me.arrayCampos = response.data.table;
                })
                    .catch(function (error) {
                    console.log(error);
                });
            },
            cambiarPagina(page, busqueda){
                let me = this;

                // Actualiza la pagina actual
                me.pagination.current_page = page;

                me.listarCampos(page, busqueda);
            },
            abrirModal(accion, data = []){
                let me = this;

                switch(accion){
                    case 'read_at': {
                        if (data['read_at'] == null) {
                            axios.post(this.ruta + '/notification/read_at',{'id': data['id']}).then(function (response){
                                // Variables
                                me.modal = 1;
                                me.tituloModal = 'MENSAJE: ' + data.data.datos['from_to'];
                                me.tipoAccion = 1;


                                me.subject = data.data.datos['subject'];
                                me.notification = data.data.datos['notification'];

                            }).catch(function (error) {
                                me.error = 1;
                                me.errors = error.response.data.errors;
                                //console.log(error);
                            });
                        } else {
                            me.modal = 1;
                            me.tituloModal = 'MENSAJE: ' + data.data.datos['from_to'];
                            me.tipoAccion = 1;

                            me.subject = data.data.datos['subject'];
                            me.notification = data.data.datos['notification'];
                        }
                                
                         break;
                    }
                }
            },
            cerrarModal(){
                // Variables
                this.modal = 0;
                this.tituloModal = '';
                this.tipoAccion = 0;
                this.error = 0;
                this.errors = [];

                // Campos
                this.reiniciaVaribles();

                this.listarCampos(1, this.busqueda);
            },
            reiniciaVaribles(){
                this.subject = '';
                this.notification = '';
            }
        },
        mounted() {
            this.listarCampos(1, this.busqueda);
        }
    }
</script>