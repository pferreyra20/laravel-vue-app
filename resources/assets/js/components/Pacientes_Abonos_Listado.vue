<template>
    <main class="c-main" style="background-image: url('assets/img/Fondo_Formularios.jpg');">
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/"><b>Home</b></a></li>
            <li class="breadcrumb-item"><b>Listados de turnos por profesional</b></li>
        </ol>
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <br>
                    <div class="form-group row">
                        <label class="col-md-1 form-control-label">Desde Fecha</label>
                        <div class="col-md-2">
                            <date-picker 
                                input-class="form-control" 
                                v-model="desde_fecha" 
                                valueType = "format"
                  				:formatter="momentFormat">
                            </date-picker>
                        </div>
                        <div class="col-md-2"></div>
                        <label class="col-md-1 form-control-label">Hasta Fecha</label>
                        <div class="col-md-2">
                            <date-picker 
                                input-class="form-control" 
                                v-model="hasta_fecha" 
                                valueType = "format"
                  				:formatter="momentFormat">
                            </date-picker>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label">Tipo de Listados</label>
                        <div class="col-md-9 col-form-label">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" v-model="tipo_listado" value="1">
                                <label class="form-check-label">Todos</label>
                                <label class="col-md-1"></label>
                                <input class="form-check-input" type="radio" v-model="tipo_listado" value="2">
                                <label class="form-check-label">Activos</label>
                                <label class="col-md-1"></label>
                                <input class="form-check-input" type="radio" v-model="tipo_listado" value="3">
                                <label class="form-check-label">Vencidos/Sin Sesiones</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row" v-if="tipo_listado == 2">
                        <label class="col-md-2 form-control-label">Porcentaje de USO (Cantidad)</label>
                        <div class="col-md-2">
                            <select class="form-control" v-model="porcentaje_uso">
                                <option value="1">Todos</option>
                                <option value="2">Ingrese Porcentaje</option>
                            </select>
                        </div>
                        <div class="col-md-1"></div>
                        <template v-if="porcentaje_uso==2">
                            <label class="col-md-1 form-control-label">Porcentaje</label>
                            <div class="col-md-1">
                                <input type="number" v-model="porcentaje" class="form-control" placeholder="" min="0" max="999">
                            </div>
                        </template>
                    </div>
                </div>
                <div class="card-footer">
                    <label class="col-md-10" ></label>
                    <button type="button" class="btn btn-lg btn-success" @click="impresion()">
                       <i class="cib-adobe-acrobat-reader"></i>&nbsp;Generar
                    </button>
                </div>
                <br>
                <br>
            </div>
        </div>
    </main>
</template>

<script>
    import { Browser } from '@capacitor/browser';

    import Moment from "moment";

    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import 'vue2-datepicker/locale/es';

    export default {
        props : ['ruta'],
        data (){
            return {
                desde_fecha : Moment().format('DD-MM-YYYY'),
                hasta_fecha : Moment().format('DD-MM-YYYY'),

                tipo_listado : 1,

                porcentaje_uso : 1,
                porcentaje : 0,

                // Use moment.js instead of the default
                momentFormat: {
                    //[optional] Date to String
                    stringify: (date) => {
                        return date ? Moment(date).format('DD-MM-YYYY') : ''
                    },
                    
                    //[optional]  String to Date
                    parse: (value) => {
                        return value ? Moment(value, 'DD-MM-YYYY').toDate() : ''
                    }
		        }
            }
        },
        components:{
            DatePicker
        },
        methods : {
            impresion(){
                window.open(this.ruta + '/abonos/listado_abonos/'+this.desde_fecha+'/'+this.hasta_fecha+'/'+this.tipo_listado+"/"+this.porcentaje_uso+"/"+this.porcentaje, '_blank');
            },

            async impresion(){ 
            
                const urlDelPDF = this.ruta + '/abonos/listado_abonos/'+ this.desde_fecha + '/' + this.hasta_fecha + '/' + this.tipo_listado + "/" +  this.porcentaje_uso + "/" + this.porcentaje;
                await Browser.open({ url: urlDelPDF });
            }



        },
        mounted() {
        }
    }
</script>
<style>
    .modal-content{
        width: 100% !important;
        position: absolute !important;
    }
    .mostrar{
        display: list-item !important;
        top:0;
        z-index: 9999;
        overflow-y: scroll;
        opacity: 1 !important;
        position: fixed !important;
        background-color: #3c29297a !important;
    }
</style>
